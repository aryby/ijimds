<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReviewerSubmissionAssignment;

class ReviewerDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $assignments = $user->reviewerAssignments()->with(['submission.user', 'editor'])->latest('invited_at')->get();
        return view('reviewer.dashboard', compact('assignments'));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('reviewer.profile', compact('user'));
    }

    public function notifications()
    {
        $user = auth()->user();
        $notifications = $user->notifications()->latest()->paginate(20);
        $unreadCount = $user->unreadNotifications()->count();
        
        return view('reviewer.notifications', compact('notifications', 'unreadCount'));
    }

    public function support()
    {
        return view('reviewer.support');
    }

    public function markNotificationAsRead($id)
    {
        $user = auth()->user();
        $notification = $user->notifications()->find($id);
        
        if ($notification) {
            $notification->markAsRead();
            return response()->json(['success' => true]);
        }
        
        return response()->json(['success' => false], 404);
    }

    public function markAllNotificationsAsRead()
    {
        $user = auth()->user();
        $user->unreadNotifications->markAsRead();
        
        return redirect()->back()->with('success', 'All notifications marked as read.');
    }

    public function assignments()
    {
        $user = auth()->user();
        $assignments = $user->reviewerAssignments()
            ->with(['submission.user', 'editor'])
            ->whereIn('status', ['invited', 'agreed'])
            ->latest('invited_at')
            ->get();
        return view('reviewer.assignments', compact('assignments'));
    }

    public function completed()
    {
        $user = auth()->user();
        $assignments = $user->reviewerAssignments()
            ->with(['submission.user', 'editor'])
            ->whereIn('status', ['submitted', 'completed'])
            ->latest('agreed_at')
            ->get();
        return view('reviewer.completed', compact('assignments'));
    }

    public function show($assignmentId)
    {
        $assignment = auth()->user()->reviewerAssignments()->with('submission.user')->findOrFail($assignmentId);
        return view('reviewer.assignment_show', compact('assignment'));
    }

    public function recommendForm($assignmentId)
    {
        $assignment = auth()->user()->reviewerAssignments()->with('submission.user')->findOrFail($assignmentId);
        return view('reviewer.assignment_recommend', compact('assignment'));
    }

    public function submitRecommendation(Request $request, $assignmentId)
    {
        $assignment = auth()->user()->reviewerAssignments()->findOrFail($assignmentId);
        $request->validate([
            'recommendation' => 'required|string|max:255',
            'reviewer_comments' => 'nullable|string|max:2000',
        ]);
        $assignment->update([
            'recommendation' => $request->recommendation,
            'reviewer_comments' => $request->reviewer_comments,
            'status' => 'submitted',
            'agreed_at' => $assignment->agreed_at ?? now(),
        ]);
        return redirect()->route('reviewer.assignment.show', $assignment->id)->with('success', 'Recommendation submitted successfully.');
    }

    public function viewComments($assignmentId)
    {
        $assignment = auth()->user()->reviewerAssignments()->findOrFail($assignmentId);
        return view('reviewer.assignment_comments', compact('assignment'));
    }

    public function acceptAssignment(Request $request, $assignmentId)
    {
        $assignment = ReviewerSubmissionAssignment::with(['reviewer', 'submission'])->findOrFail($assignmentId);
        
        // Validate token
        $expectedToken = hash('sha256', $assignment->id . 'accept' . $assignment->reviewer_id . config('app.key'));
        if ($request->token !== $expectedToken) {
            abort(403, 'Invalid token');
        }
        
        // Update assignment status
        $assignment->update([
            'status' => 'agreed',
            'agreed_at' => now(),
        ]);
        
        return view('reviewer.assignment_accepted', compact('assignment'));
    }

    public function declineAssignment(Request $request, $assignmentId)
    {
        $assignment = ReviewerSubmissionAssignment::with(['reviewer', 'submission'])->findOrFail($assignmentId);
        
        // Validate token
        $expectedToken = hash('sha256', $assignment->id . 'decline' . $assignment->reviewer_id . config('app.key'));
        if ($request->token !== $expectedToken) {
            abort(403, 'Invalid token');
        }
        
        // Update assignment status
        $assignment->update([
            'status' => 'declined',
            'declined_at' => now(),
        ]);
        
        return view('reviewer.assignment_declined', compact('assignment'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $user = auth()->user();
        
        if (empty($query)) {
            return response()->json(['results' => []]);
        }
        
        // Search in assignments
        $assignments = $user->reviewerAssignments()
            ->with(['submission.user'])
            ->whereHas('submission', function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('abstract', 'like', "%{$query}%");
            })
            ->orWhere('status', 'like', "%{$query}%")
            ->limit(5)
            ->get()
            ->map(function($assignment) {
                return [
                    'id' => $assignment->id,
                    'title' => $assignment->submission->title,
                    'type' => 'assignment',
                    'status' => $assignment->status,
                    'url' => route('reviewer.assignment.show', $assignment->id),
                    'author' => $assignment->submission->user->name,
                    'submitted_at' => $assignment->submission->created_at->format('M d, Y')
                ];
            });
        
        return response()->json(['results' => $assignments]);
    }
} 