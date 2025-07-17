<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\IssueController;
use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\Admin\SubmissionController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\AuthorDashboardController;
use App\Http\Controllers\ReviewerDashboardController;
use Illuminate\Support\Facades\Auth; // Added this import for the new debug route

// Test route for debugging
Route::get('/test', function() {
    return 'Laravel routing is working! Current time: ' . now();
})->name('test');

// Test dropdown route
Route::get('/test-dropdown', function() {
    return view('test-dropdown');
})->name('test.dropdown');

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'index'])->name('about');
Route::get('/aims-scope', [HomeController::class, 'aimsScope'])->name('aims-scope');
Route::get('/editorial-board', [HomeController::class, 'editorialBoard'])->name('editorial-board');
Route::get('/ethical-policies', [HomeController::class, 'ethicalPolicies'])->name('ethical-policies');
Route::get('/guide-for-authors', [HomeController::class, 'guideForAuthors'])->name('guide-for-authors');
Route::get('/call-for-papers', [HomeController::class, 'callForPapers'])->name('call-for-papers');
Route::get('/open-access', [HomeController::class, 'openAccess'])->name('open-access');
Route::get('/make-submission', [HomeController::class, 'makeSubmission'])->name('make-submission');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');

// Journal content
Route::get('/current-issues', [HomeController::class, 'currentIssues'])->name('current-issues');
Route::get('/issues', [HomeController::class, 'issues'])->name('issues');
Route::get('/issues/{issue:slug}', [HomeController::class, 'issue'])->name('issue.show');
Route::get('/browse/articles', [HomeController::class, 'articles'])->name('articles');
Route::get('/articles/{article:slug}', [HomeController::class, 'article'])->name('article.show');
Route::get('/articles/{article:slug}/download', [HomeController::class, 'downloadArticle'])->name('article.download');
Route::get('/category/{slug}', [HomeController::class, 'category'])->name('category.show');
Route::get('/authors', [HomeController::class, 'authors'])->name('authors');
Route::get('/authors/{id}', [HomeController::class, 'author'])->name('author.show');

// Dashboard route (for authenticated users) - redirects based on role
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->role === 'admin' || $user->role === 'editor') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'reviewer') {
        return redirect()->route('reviewer.dashboard');
    } else {
        return redirect()->route('author.dashboard');
    }
})->middleware(['auth'])->name('dashboard');

// Admin Routes (protected by auth and role middleware)
Route::middleware(['auth', 'role:admin,editor'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Temporary debug route
    Route::get('/debug/article/{id}', function($id) {
        $article = \App\Models\Article::with('authors')->findOrFail($id);
        echo "Article: " . $article->title . "<br>";
        echo "Authors count: " . $article->authors->count() . "<br>";
        foreach($article->authors as $author) {
            echo "Author: " . $author->name . ", Corresponding: " . ($author->pivot->is_corresponding_author ? 'Yes' : 'No') . "<br>";
        }
        dd($article->authors->toArray());
    });
    
    // Articles
    Route::resource('articles', ArticleController::class);
    
    // Issues
    Route::resource('issues', IssueController::class);
    
    // Authors
    Route::resource('authors', AuthorController::class);
    
    // Submissions
    Route::resource('submissions', SubmissionController::class);
    
    // Reviewer Management Routes
    Route::post('submissions/{submission}/assign-reviewer', [SubmissionController::class, 'assignReviewer'])->name('submissions.assign-reviewer');
    Route::post('submissions/{submission}/create-and-assign-reviewer', [SubmissionController::class, 'createAndAssignReviewer'])->name('submissions.create-and-assign-reviewer');
    Route::post('submissions/{submission}/unassign-reviewer', [SubmissionController::class, 'unassignReviewer'])->name('submissions.unassign-reviewer');
    Route::post('submissions/{submission}/assign-all-reviewers', [SubmissionController::class, 'assignAllReviewers'])->name('submissions.assign-all-reviewers');
    Route::post('submissions/{submission}/assign-selected-reviewers', [SubmissionController::class, 'assignSelectedReviewers'])->name('submissions.assign-selected-reviewers');
    Route::post('submissions/{submission}/send-invitations', [SubmissionController::class, 'sendInvitations'])->name('submissions.send-invitations');
    
    // Suggested Reviewers Management Routes
    Route::get('submissions/{submission}/suggested-reviewers/{reviewer}', [SubmissionController::class, 'getSuggestedReviewer'])->name('submissions.suggested-reviewers.show');
    Route::post('submissions/{submission}/suggested-reviewers', [SubmissionController::class, 'storeSuggestedReviewer'])->name('submissions.suggested-reviewers.store');
    Route::put('submissions/{submission}/suggested-reviewers/{reviewer}', [SubmissionController::class, 'updateSuggestedReviewer'])->name('submissions.suggested-reviewers.update');
    Route::delete('submissions/{submission}/suggested-reviewers/{reviewer}', [SubmissionController::class, 'destroySuggestedReviewer'])->name('submissions.suggested-reviewers.destroy');

    // Contacts
    Route::resource('contacts', \App\Http\Controllers\Admin\ContactController::class);
    // Answers (nested under contacts for context)
    Route::resource('contacts.answers', \App\Http\Controllers\Admin\AnswerController::class)->shallow();

    // Admin mark all notifications as read
    Route::get('/notifications/readall', function() {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.readall');

    // Categories
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);

    // Users
    Route::get('users/export', [\App\Http\Controllers\Admin\UserController::class, 'export'])->name('users.export');
    Route::post('users/bulk-email', [\App\Http\Controllers\Admin\UserController::class, 'bulkEmail'])->name('users.bulk-email');
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);

    // Editorial Board Management
    Route::resource('editorial-board', \App\Http\Controllers\Admin\EditorialBoardController::class);
    Route::post('editorial-board/update-order', [\App\Http\Controllers\Admin\EditorialBoardController::class, 'updateOrder'])->name('editorial-board.update-order');
    
    // Correction management
    Route::post('corrections/comment/{commentId}/reminder', [\App\Http\Controllers\Admin\CorrectionController::class, 'sendReminder'])->name('corrections.comment.reminder');
    Route::post('corrections/{correctionId}/reminders', [\App\Http\Controllers\Admin\CorrectionController::class, 'sendAllReminders'])->name('corrections.reminders');
    Route::post('corrections/{correctionId}/complete', [\App\Http\Controllers\Admin\CorrectionController::class, 'markComplete'])->name('corrections.complete');
    Route::get('corrections/{correctionId}', [\App\Http\Controllers\Admin\CorrectionController::class, 'show'])->name('corrections.show');
});

// Author Dashboard
Route::middleware(['auth'])->prefix('author')->name('author.')->group(function () {
    Route::get('/dashboard', [AuthorDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [AuthorDashboardController::class, 'profile'])->name('profile');
    Route::post('/profile', [AuthorDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/notifications', [AuthorDashboardController::class, 'notifications'])->name('notifications');
    Route::get('/support', [AuthorDashboardController::class, 'support'])->name('support');
    Route::post('/notifications/mark-read/{id}', [AuthorDashboardController::class, 'markNotificationAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [AuthorDashboardController::class, 'markAllNotificationsAsRead'])->name('notifications.mark-all-read');
    
    // Author Submissions (for authors to submit and view their own submissions)
    Route::resource('submissions', App\Http\Controllers\Author\SubmissionController::class)->only(['index', 'create', 'store', 'show']);
    
    // Additional submission actions
    Route::get('/submissions/{submission}/edit', [App\Http\Controllers\Author\SubmissionController::class, 'edit'])->name('submissions.edit');
    Route::put('/submissions/{submission}', [App\Http\Controllers\Author\SubmissionController::class, 'update'])->name('submissions.update');
    Route::get('/submissions/{submission}/revise', [App\Http\Controllers\Author\SubmissionController::class, 'revise'])->name('submissions.revise');
    Route::post('/submissions/{submission}/revise', [App\Http\Controllers\Author\SubmissionController::class, 'submitRevision'])->name('submissions.revise.submit');
    Route::get('/submissions/{submission}/download', [App\Http\Controllers\Author\SubmissionController::class, 'download'])->name('submissions.download');
    Route::post('/submissions/save-draft', [App\Http\Controllers\Author\SubmissionController::class, 'saveAsDraft'])->name('submissions.save-draft');
    Route::post('/submissions/preview', [App\Http\Controllers\Author\SubmissionController::class, 'preview'])->name('submissions.preview');
    Route::post('/submissions/{submission}/submit-draft', [App\Http\Controllers\Author\SubmissionController::class, 'submitDraft'])->name('submissions.submit-draft');
    Route::post('/submissions/{submission}/send-submission', [App\Http\Controllers\Author\SubmissionController::class, 'sendSubmission'])->name('submissions.send-submission');
    Route::delete('/submissions/{submission}/delete-draft', [App\Http\Controllers\Author\SubmissionController::class, 'deleteDraft'])->name('submissions.delete-draft');

    // Submission Corrections
    Route::get('/submissions/{submission}/corrections/create', [App\Http\Controllers\Author\SubmissionCorrectionController::class, 'create'])->name('submissions.corrections.create');
    Route::post('/submissions/{submission}/corrections', [App\Http\Controllers\Author\SubmissionCorrectionController::class, 'store'])->name('submissions.corrections.store');
    Route::get('/submissions/{submission}/corrections/{correction}', [App\Http\Controllers\Author\SubmissionCorrectionController::class, 'show'])->name('submissions.corrections.show');
    Route::get('/submissions/{submission}/corrections/{correction}/edit', [App\Http\Controllers\Author\SubmissionCorrectionController::class, 'edit'])->name('submissions.corrections.edit');
    Route::put('/submissions/{submission}/corrections/{correction}', [App\Http\Controllers\Author\SubmissionCorrectionController::class, 'update'])->name('submissions.corrections.update');
    Route::delete('/submissions/{submission}/corrections/{correction}', [App\Http\Controllers\Author\SubmissionCorrectionController::class, 'destroy'])->name('submissions.corrections.destroy');
});

// Reviewer Dashboard and Actions
Route::middleware(['auth', 'role:reviewer'])->prefix('reviewer')->name('reviewer.')->group(function () {
    Route::get('/dashboard', [ReviewerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ReviewerDashboardController::class, 'profile'])->name('profile');
    Route::get('/assignments', [ReviewerDashboardController::class, 'assignments'])->name('assignments');
    Route::get('/completed', [ReviewerDashboardController::class, 'completed'])->name('completed');
    Route::get('/notifications', [ReviewerDashboardController::class, 'notifications'])->name('notifications');
    Route::get('/support', [ReviewerDashboardController::class, 'support'])->name('support');
    Route::post('/notifications/mark-read/{id}', [ReviewerDashboardController::class, 'markNotificationAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [ReviewerDashboardController::class, 'markAllNotificationsAsRead'])->name('notifications.mark-all-read');
    Route::get('/assignment/{assignment}', [ReviewerDashboardController::class, 'show'])->name('assignment.show');
    Route::get('/assignment/{assignment}/recommend', [ReviewerDashboardController::class, 'recommendForm'])->name('assignment.recommend.form');
    Route::post('/assignment/{assignment}/recommend', [ReviewerDashboardController::class, 'submitRecommendation'])->name('assignment.recommend.submit');
    Route::get('/assignment/{assignment}/comments', [ReviewerDashboardController::class, 'viewComments'])->name('assignment.comments');
    
    // Assignment acceptance/decline routes (no auth required for email links)
    Route::get('/assignment/{assignment}/accept', [ReviewerDashboardController::class, 'acceptAssignment'])->name('assignment.accept');
    Route::get('/assignment/{assignment}/decline', [ReviewerDashboardController::class, 'declineAssignment'])->name('assignment.decline');
    
    // Correction review routes
    Route::get('/corrections/{correction}', [App\Http\Controllers\Reviewer\CorrectionController::class, 'show'])->name('corrections.show');
    Route::get('/corrections/{correction}/comment', [App\Http\Controllers\Reviewer\CorrectionController::class, 'comment'])->name('corrections.comment');
    Route::post('/corrections/{correction}/comment', [App\Http\Controllers\Reviewer\CorrectionController::class, 'storeComment'])->name('corrections.comment.store');
    
    // Submission view for reviewers (limited access)
    Route::get('/submissions/{submission}', [ReviewerDashboardController::class, 'viewSubmission'])->name('submissions.show');
    
    // Search functionality
    Route::get('/search', [ReviewerDashboardController::class, 'search'])->name('search');
    
    // Express interest in new submissions
    Route::post('/express-interest/{submission}', [ReviewerDashboardController::class, 'expressInterest'])->name('express-interest');
});



require __DIR__.'/auth.php';
