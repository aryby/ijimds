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
        
        // Get correction assignments that need review
        $correctionAssignments = \App\Models\CorrectionReviewerComment::where('reviewer_id', $user->id)
            ->with(['correction.submission.user', 'correction.user', 'reviewer', 'editor'])
            ->whereIn('status', ['invited', 'agreed'])
            ->latest('invited_at')
            ->get();
        
        return view('reviewer.dashboard', compact('assignments', 'correctionAssignments'));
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
        
        // Get pending review invitations
        $pendingInvitations = $user->reviewerAssignments()
            ->where('status', 'invited')
            ->with(['submission.user', 'submission.category'])
            ->latest('invited_at')
            ->get();
        
        // Get pending correction assignments
        $pendingCorrections = \App\Models\CorrectionReviewerComment::where('reviewer_id', $user->id)
            ->whereIn('status', ['invited', 'agreed'])
            ->with(['correction.submission.user', 'correction.user'])
            ->latest('invited_at')
            ->get();
        
        // Get recent submission assignments (last 30 days)
        $recentAssignments = $user->reviewerAssignments()
            ->where('invited_at', '>=', now()->subDays(30))
            ->with(['submission.user', 'submission.category'])
            ->latest('invited_at')
            ->limit(10)
            ->get();
        
        // Get new submissions that might interest this reviewer (last 14 days)
        $newSubmissions = \App\Models\Submission::where('status', 'submitted')
            ->where('submission_date', '>=', now()->subDays(14))
            ->whereDoesntHave('reviewerAssignments', function($query) use ($user) {
                $query->where('reviewer_id', $user->id);
            })
            ->with(['user', 'category'])
            ->latest('submission_date')
            ->limit(10)
            ->get();
        
        return view('reviewer.notifications', compact(
            'notifications', 
            'unreadCount', 
            'pendingInvitations', 
            'pendingCorrections', 
            'recentAssignments',
            'newSubmissions'
        ));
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

    public function expressInterest(Request $request, $submissionId)
    {
        $user = auth()->user();
        $submission = \App\Models\Submission::findOrFail($submissionId);
        
        // Check if reviewer is already assigned to this submission
        $existingAssignment = $user->reviewerAssignments()
            ->where('submission_id', $submissionId)
            ->first();
            
        if ($existingAssignment) {
            return response()->json([
                'success' => false,
                'message' => 'You are already assigned to this submission.'
            ]);
        }
        
        // Create a notification for the admin about reviewer interest
        $adminUsers = \App\Models\User::where('role', 'admin')->get();
        
        foreach ($adminUsers as $admin) {
            $admin->notify(new \App\Notifications\ReviewerInterestNotification($submission, $user));
        }
        
        // Log the interest expression
        \Log::info('Reviewer expressed interest in submission', [
            'reviewer_id' => $user->id,
            'reviewer_name' => $user->name,
            'submission_id' => $submissionId,
            'submission_title' => $submission->title
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Interest expressed successfully. The editorial team will be notified.'
        ]);
    }

    public function assignments()
    {
        $user = auth()->user();
        $assignments = $user->reviewerAssignments()
            ->with(['submission.user', 'editor'])
            ->whereIn('status', ['invited', 'agreed'])
            ->latest('invited_at')
            ->get();
            
        // Get correction assignments that need review
        $correctionAssignments = \App\Models\CorrectionReviewerComment::where('reviewer_id', $user->id)
            ->with(['correction.submission.user', 'correction.user', 'reviewer', 'editor'])
            ->whereIn('status', ['invited', 'agreed'])
            ->latest('invited_at')
            ->get();
            
        return view('reviewer.assignments', compact('assignments', 'correctionAssignments'));
    }

    public function completed()
    {
        $user = auth()->user();
        $assignments = $user->reviewerAssignments()
            ->with(['submission.user', 'editor'])
            ->whereIn('status', ['submitted', 'completed'])
            ->latest('agreed_at')
            ->get();
            
        // Get completed correction assignments
        $completedCorrections = \App\Models\CorrectionReviewerComment::where('reviewer_id', $user->id)
            ->with(['correction.submission.user', 'correction.user', 'reviewer', 'editor'])
            ->where('status', 'completed')
            ->latest('reviewed_at')
            ->get();
            
        return view('reviewer.completed', compact('assignments', 'completedCorrections'));
    }

    public function show($assignmentId)
    {
        $assignment = auth()->user()->reviewerAssignments()->with('submission.user')->findOrFail($assignmentId);
        
        // Get corrections for this submission that this reviewer needs to review
        $correctionAssignments = \App\Models\CorrectionReviewerComment::where('reviewer_id', auth()->id())
            ->whereHas('correction', function($query) use ($assignment) {
                $query->where('submission_id', $assignment->submission_id);
            })
            ->with(['correction.submission.user', 'correction.user'])
            ->latest('invited_at')
            ->get();
            
        return view('reviewer.assignment_show', compact('assignment', 'correctionAssignments'));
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
        
        // Get corrections for this submission that this reviewer has reviewed
        $correctionAssignments = \App\Models\CorrectionReviewerComment::where('reviewer_id', auth()->id())
            ->whereHas('correction', function($query) use ($assignment) {
                $query->where('submission_id', $assignment->submission_id);
            })
            ->with(['correction.submission.user', 'correction.user'])
            ->latest('invited_at')
            ->get();
            
        return view('reviewer.assignment_comments', compact('assignment', 'correctionAssignments'));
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

    public function viewSubmission($submissionId)
    {
        $user = auth()->user();
        
        // Check if the reviewer has any assignment for this submission
        $assignment = $user->reviewerAssignments()
            ->with(['submission.user', 'submission.category'])
            ->where('submission_id', $submissionId)
            ->first();
            
        // Also check if they have correction assignments for this submission
        $correctionAssignment = \App\Models\CorrectionReviewerComment::where('reviewer_id', $user->id)
            ->whereHas('correction', function($query) use ($submissionId) {
                $query->where('submission_id', $submissionId);
            })
            ->with(['correction.submission.user', 'correction.submission.category'])
            ->first();
        
        if (!$assignment && !$correctionAssignment) {
            abort(403, 'You do not have access to view this submission.');
        }
        
        // Get the submission from either assignment or correction
        $submission = $assignment ? $assignment->submission : $correctionAssignment->correction->submission;
        
        return view('reviewer.submission_show', compact('submission', 'assignment', 'correctionAssignment'));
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