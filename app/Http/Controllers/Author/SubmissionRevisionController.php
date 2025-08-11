<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\SubmissionRevision;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SubmissionRevisionController extends Controller
{
    /**
     * Show the form for creating a new revision
     */
    public function create(Submission $submission)
    {
        // Ensure the author can only create revisions for their own submissions
        if ($submission->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        // Check if submission can have revisions
        if (!in_array($submission->status, ['under_review', 'revision_requested'])) {
            return redirect()->route('author.submissions.show', $submission)
                ->with('error', 'Revisions can only be created for submissions under review or requiring revision.');
        }

        $categories = Category::active()->get();
        $nextVersion = SubmissionRevision::getNextVersionNumber($submission->id);
        
        return view('author.submissions.revisions.create', compact('submission', 'categories', 'nextVersion'));
    }

    /**
     * Store a newly created revision
     */
    public function store(Request $request, Submission $submission)
    {
        // Ensure the author can only create revisions for their own submissions
        if ($submission->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        // Check if submission can have revisions
        if (!in_array($submission->status, ['under_review', 'revision_requested'])) {
            return redirect()->route('author.submissions.show', $submission)
                ->with('error', 'Revisions can only be created for submissions under review or requiring revision.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'abstract' => 'required|string',
            'keywords' => 'nullable|string',
            'manuscript_file' => 'required|file|mimes:pdf,doc,docx|max:10240',
            'supplementary_files' => 'nullable|file|mimes:zip,rar|max:10240',
            'response_to_reviewers' => 'required|string',
            'change_summary' => 'required|string',
            'cover_letter' => 'nullable|string',
        ]);

        $nextVersion = SubmissionRevision::getNextVersionNumber($submission->id);

        $data = [
            'submission_id' => $submission->id,
            'user_id' => Auth::id(),
            'version_number' => $nextVersion,
            'title' => $request->title,
            'abstract' => $request->abstract,
            'keywords' => $request->keywords,
            'response_to_reviewers' => $request->response_to_reviewers,
            'change_summary' => $request->change_summary,
            'cover_letter' => $request->cover_letter,
            'status' => 'submitted',
            'submission_date' => now(),
        ];

        // Handle manuscript file upload
        if ($request->hasFile('manuscript_file')) {
            $filename = uniqid() . '.' . $request->file('manuscript_file')->getClientOriginalExtension();
            $request->file('manuscript_file')->move(public_path('uploads/revisions/manuscripts'), $filename);
            $data['manuscript_file'] = 'uploads/revisions/manuscripts/' . $filename;
        }

        // Handle supplementary files upload
        if ($request->hasFile('supplementary_files')) {
            $filename = uniqid() . '.' . $request->file('supplementary_files')->getClientOriginalExtension();
            $request->file('supplementary_files')->move(public_path('uploads/revisions/supplementary'), $filename);
            $data['supplementary_files'] = 'uploads/revisions/supplementary/' . $filename;
        }

        $revision = SubmissionRevision::create($data);

        // Create revision reviewer comment assignments for all assigned reviewers
        $assignedReviewers = $submission->reviewerAssignments()->where('status', '!=', 'declined')->get();
        foreach ($assignedReviewers as $assignment) {
            \App\Models\RevisionReviewerComment::create([
                'revision_id' => $revision->id,
                'reviewer_id' => $assignment->reviewer_id,
                'editor_id' => $assignment->editor_id,
                'status' => 'invited',
                'invited_at' => now(),
            ]);
        }

        /* // Send notification emails to assigned reviewers
        $this->sendRevisionNotificationEmails($revision, $assignedReviewers);

        // Send Laravel notifications to reviewers for notification center
        foreach ($assignedReviewers as $assignment) {
            $assignment->reviewer->notify(new \App\Notifications\RevisionSubmittedNotification($revision));
        } */

        // Update submission status to indicate a revision has been submitted
        $submission->update(['status' => 'under_review']);

        return redirect()->route('author.submissions.show', $submission)
            ->with('success', "Revision version {$nextVersion} submitted successfully! Reviewers have been notified.");
    }

    /**
     * Send revision notification emails to reviewers
     */
    private function sendRevisionNotificationEmails($revision, $assignments)
    {
        foreach ($assignments as $assignment) {
            try {
                $this->sendRevisionNotificationEmail($revision, $assignment->reviewer);
            } catch (\Exception $e) {
                \Log::error('Failed to send revision notification email', [
                    'revision_id' => $revision->id,
                    'reviewer_id' => $assignment->reviewer_id,
                    'error' => $e->getMessage()
                ]);
            }
        }
    }

    /**
     * Send revision notification email to a specific reviewer
     */
    private function sendRevisionNotificationEmail($revision, $reviewer)
    {
        try {
            \App\Helpers\EmailHelper::sendRevisionNotificationEmail($revision, $reviewer);
        } catch (\Exception $e) {
            \Log::error('Failed to send revision notification email', [
                'revision_id' => $revision->id,
                'reviewer_email' => $reviewer->email,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Display the specified revision
     */
    public function show(Submission $submission, SubmissionRevision $revision)
    {
        // Ensure the author can only view revisions for their own submissions
        if ($submission->user_id !== Auth::id() || $revision->submission_id !== $submission->id) {
            abort(403, 'Unauthorized access.');
        }

        $revision->load(['reviewerComments.reviewer', 'reviewerComments.editor']);
        
        return view('author.submissions.revisions.show', compact('submission', 'revision'));
    }

    /**
     * Show the form for editing a revision (only drafts can be edited)
     */
    public function edit(Submission $submission, SubmissionRevision $revision)
    {
        // Ensure the author can only edit revisions for their own submissions
        if ($submission->user_id !== Auth::id() || $revision->submission_id !== $submission->id) {
            abort(403, 'Unauthorized access.');
        }

        // Only draft revisions can be edited
        if (!$revision->isDraft()) {
            return redirect()->route('author.submissions.revisions.show', [$submission, $revision])
                ->with('error', 'Only draft revisions can be edited.');
        }

        $categories = Category::active()->get();
        
        return view('author.submissions.revisions.edit', compact('submission', 'revision', 'categories'));
    }

    /**
     * Update the specified revision
     */
    public function update(Request $request, Submission $submission, SubmissionRevision $revision)
    {
        // Ensure the author can only update revisions for their own submissions
        if ($submission->user_id !== Auth::id() || $revision->submission_id !== $submission->id) {
            abort(403, 'Unauthorized access.');
        }

        // Only draft revisions can be updated
        if (!$revision->isDraft()) {
            return redirect()->route('author.submissions.revisions.show', [$submission, $revision])
                ->with('error', 'Only draft revisions can be edited.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'abstract' => 'required|string',
            'keywords' => 'nullable|string',
            'manuscript_file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'supplementary_files' => 'nullable|file|mimes:zip,rar|max:10240',
            'response_to_reviewers' => 'required|string',
            'change_summary' => 'required|string',
            'cover_letter' => 'nullable|string',
        ]);

        $data = $request->except(['manuscript_file', 'supplementary_files']);

        // Handle manuscript file upload
        if ($request->hasFile('manuscript_file')) {
            // Delete old file if exists
            if ($revision->manuscript_file) {
                if (file_exists(public_path($revision->manuscript_file))) {
                    unlink(public_path($revision->manuscript_file));
                }
            }
            $filename = uniqid() . '.' . $request->file('manuscript_file')->getClientOriginalExtension();
            $request->file('manuscript_file')->move(public_path('uploads/revisions/manuscripts'), $filename);
            $data['manuscript_file'] = 'uploads/revisions/manuscripts/' . $filename;
        }

        // Handle supplementary files upload
        if ($request->hasFile('supplementary_files')) {
            // Delete old file if exists
            if ($revision->supplementary_files) {
                if (file_exists(public_path($revision->supplementary_files))) {
                    unlink(public_path($revision->supplementary_files));
                }
            }
            $filename = uniqid() . '.' . $request->file('supplementary_files')->getClientOriginalExtension();
            $request->file('supplementary_files')->move(public_path('uploads/revisions/supplementary'), $filename);
            $data['supplementary_files'] = 'uploads/revisions/supplementary/' . $filename;
        }

        $revision->update($data);

        return redirect()->route('author.submissions.revisions.show', [$submission, $revision])
            ->with('success', 'Revision updated successfully!');
    }

    /**
     * Remove the specified revision (only drafts can be deleted)
     */
    public function destroy(Submission $submission, SubmissionRevision $revision)
    {
        // Ensure the author can only delete revisions for their own submissions
        if ($submission->user_id !== Auth::id() || $revision->submission_id !== $submission->id) {
            abort(403, 'Unauthorized access.');
        }

        // Only draft revisions can be deleted
        if (!$revision->isDraft()) {
            return redirect()->route('author.submissions.show', $submission)
                ->with('error', 'Only draft revisions can be deleted.');
        }

        // Delete associated files
        if ($revision->manuscript_file) {
            if (file_exists(public_path($revision->manuscript_file))) {
                unlink(public_path($revision->manuscript_file));
            }
        }
        if ($revision->supplementary_files) {
            if (file_exists(public_path($revision->supplementary_files))) {
                unlink(public_path($revision->supplementary_files));
            }
        }

        $revision->delete();

        return redirect()->route('author.submissions.show', $submission)
            ->with('success', 'Revision deleted successfully!');
    }
}
