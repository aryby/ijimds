<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Issue;
use App\Models\Author;
use App\Models\Submission;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthorDashboardController extends Controller
{
    // Remove the constructor with middleware call
    
    public function index()
    {
        $user = auth()->user();
        
        if (!$user || !$user->canAccessAuthorDashboard()) {
            abort(403, 'Unauthorized access to author dashboard.');
        }
        
        // Get author-specific stats
        $stats = [
            'total' => Submission::where('user_id', $user->id)->count(),
            'submitted' => Submission::where('user_id', $user->id)->where('status', 'submitted')->count(),
            'under_review' => Submission::where('user_id', $user->id)->where('status', 'under_review')->count(),
            'accepted' => Submission::where('user_id', $user->id)->where('status', 'accepted')->count(),
            'rejected' => Submission::where('user_id', $user->id)->where('status', 'rejected')->count(),
            'published_articles' => Article::where('user_id', $user->id)->where('status', 'published')->count(),
            'total_articles' => Article::where('user_id', $user->id)->count(),
        ];

        // Get recent submissions for the current user
        $recent_submissions = Submission::where('user_id', $user->id)
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        // Get recent published articles for the current user
        $recent_articles = Article::where('user_id', $user->id)
            ->where('status', 'published')
            ->with(['category', 'authors'])
            ->latest()
            ->take(5)
            ->get();

        // Get recent issues for reference
        $recent_issues = Issue::published()->latest()->take(3)->get();

        return view('author.dashboard', compact('stats', 'recent_submissions', 'recent_articles', 'recent_issues'));
    }

    public function profile()
    {
        $user = auth()->user();
        
        if (!$user->canAccessAuthorDashboard()) {
            abort(403, 'Unauthorized access to author dashboard.');
        }
        $author = Author::where('email', $user->email)->first();
        
        return view('author.profile', compact('user', 'author'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->canAccessAuthorDashboard()) {
            abort(403, 'Unauthorized access to author dashboard.');
        }
        
        $author = Author::where('email', $user->email)->first();

        // Validate user data
        $userData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
        ]);

        // Validate author data
        $authorData = $request->validate([
            'author_name' => 'required|string|max:255',
            'author_email' => ['required', 'email', Rule::unique('authors')->ignore($author->id ?? 0)],
            'affiliation' => 'nullable|string|max:500',
            'bio' => 'nullable|string|max:2000',
            'orcid' => 'nullable|string|max:255',
        ]);

        // Update user
        $user->update($userData);

        // Update or create author record
        if ($author) {
            $author->update([
                'name' => $authorData['author_name'],
                'email' => $authorData['author_email'],
                'affiliation' => $authorData['affiliation'],
                'bio' => $authorData['bio'],
                'orcid' => $authorData['orcid'],
            ]);
        } else {
            Author::create([
                'name' => $authorData['author_name'],
                'email' => $authorData['author_email'],
                'affiliation' => $authorData['affiliation'],
                'bio' => $authorData['bio'],
                'orcid' => $authorData['orcid'],
                'is_active' => true,
            ]);
        }

        return redirect()->route('author.profile')->with('success', 'Profile updated successfully!');
    }

    public function notifications()
    {
        $user = auth()->user();
        
        if (!$user->canAccessAuthorDashboard()) {
            abort(403, 'Unauthorized access to author dashboard.');
        }
        
        $notifications = $user->notifications()->latest()->paginate(20);
        $unreadCount = $user->unreadNotifications()->count();
        
        return view('author.notifications', compact('notifications', 'unreadCount'));
    }

    public function support()
    {
        if (!auth()->user()->canAccessAuthorDashboard()) {
            abort(403, 'Unauthorized access to author dashboard.');
        }
        
        return view('author.support');
    }

    public function markNotificationAsRead($id)
    {
        if (!auth()->user()->canAccessAuthorDashboard()) {
            abort(403, 'Unauthorized access to author dashboard.');
        }
        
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
        if (!auth()->user()->canAccessAuthorDashboard()) {
            abort(403, 'Unauthorized access to author dashboard.');
        }
        
        $user = auth()->user();
        $user->unreadNotifications->markAsRead();
        
        return redirect()->back()->with('success', 'All notifications marked as read.');
    }
} 