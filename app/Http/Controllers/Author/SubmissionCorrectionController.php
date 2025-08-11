<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\SubmissionCorrection;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SubmissionCorrectionController extends Controller
{
    /**
     * Show the form for creating a new correction
     */
    public function create(Submission $submission)
    {
        // Ensure the author can only create corrections for their own submissions
        if ($submission->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        // Check if submission can have corrections
        if (!in_array($submission->status, ['under_review', 'revision_requested'])) {
            return redirect()->route('author.submissions.show', $submission)
                ->with('error', 'Corrections can only be created for submissions under review or requiring revision.');
        }

        $categories = Category::active()->get();
        $nextVersion = SubmissionCorrection::getNextVersionNumber($submission->id);
        
        return view('author.submissions.corrections.create', compact('submission', 'categories', 'nextVersion'));
    }

    /**
     * Store a newly created correction
     */
    public function store(Request $request, Submission $submission)
    {
        // Ensure the author can only create corrections for their own submissions
        if ($submission->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        // Check if submission can have corrections
        if (!in_array($submission->status, ['under_review', 'revision_requested'])) {
            return redirect()->route('author.submissions.show', $submission)
                ->with('error', 'Corrections can only be created for submissions under review or requiring revision.');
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

        $nextVersion = SubmissionCorrection::getNextVersionNumber($submission->id);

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
            $request->file('manuscript_file')->move(public_path('uploads/corrections/manuscripts'), $filename);
            $data['manuscript_file'] = 'uploads/corrections/manuscripts/' . $filename;
        }

        // Handle supplementary files upload
        if ($request->hasFile('supplementary_files')) {
            $filename = uniqid() . '.' . $request->file('supplementary_files')->getClientOriginalExtension();
            $request->file('supplementary_files')->move(public_path('uploads/corrections/supplementary'), $filename);
            $data['supplementary_files'] = 'uploads/corrections/supplementary/' . $filename;
        }

        $correction = SubmissionCorrection::create($data);

        // Create correction reviewer comment assignments for all assigned reviewers
        $assignedReviewers = $submission->reviewerAssignments()->where('status', '!=', 'declined')->get();
        foreach ($assignedReviewers as $assignment) {
            \App\Models\CorrectionReviewerComment::create([
                'correction_id' => $correction->id,
                'reviewer_id' => $assignment->reviewer_id,
                'editor_id' => $assignment->editor_id,
                'status' => 'invited',
                'invited_at' => now(),
            ]);
        }

        // Send notification emails to assigned reviewers
        $this->sendCorrectionNotificationEmails($correction, $assignedReviewers);

        // Send Laravel notifications to reviewers for notification center
        foreach ($assignedReviewers as $assignment) {
            $assignment->reviewer->notify(new \App\Notifications\CorrectionSubmittedNotification($correction));
        }

        // Update submission status to indicate a correction has been submitted
        $submission->update(['status' => 'under_review']);

        return redirect()->route('author.submissions.show', $submission)
            ->with('success', "Correction version {$nextVersion} submitted successfully! Reviewers have been notified.");
    }

    /**
     * Send correction notification emails to reviewers
     */
    private function sendCorrectionNotificationEmails($correction, $assignments)
    {
        foreach ($assignments as $assignment) {
            try {
                $this->sendCorrectionNotificationEmail($correction, $assignment->reviewer);
            } catch (\Exception $e) {
                \Log::error('Failed to send correction notification email', [
                    'correction_id' => $correction->id,
                    'reviewer_id' => $assignment->reviewer_id,
                    'error' => $e->getMessage()
                ]);
            }
        }
    }

    /**
     * Send correction notification email to a specific reviewer
     */
    private function sendCorrectionNotificationEmail($correction, $reviewer)
    {
        try {
            \App\Helpers\EmailHelper::sendCorrectionNotificationEmail($correction, $reviewer);
        } catch (\Exception $e) {
            \Log::error('Failed to send correction notification email', [
                'correction_id' => $correction->id,
                'reviewer_email' => $reviewer->email,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Display the specified correction
     */
    public function show(Submission $submission, SubmissionCorrection $correction)
    {
        // Ensure the author can only view corrections for their own submissions
        if ($submission->user_id !== Auth::id() || $correction->submission_id !== $submission->id) {
            abort(403, 'Unauthorized access.');
        }

        $correction->load(['reviewerComments.reviewer', 'reviewerComments.editor']);
        
        return view('author.submissions.corrections.show', compact('submission', 'correction'));
    }

    /**
     * Show the form for editing a correction (only drafts can be edited)
     */
    public function edit(Submission $submission, SubmissionCorrection $correction)
    {
        // Ensure the author can only edit corrections for their own submissions
        if ($submission->user_id !== Auth::id() || $correction->submission_id !== $submission->id) {
            abort(403, 'Unauthorized access.');
        }

        // Only draft corrections can be edited
        if (!$correction->isDraft()) {
            return redirect()->route('author.submissions.corrections.show', [$submission, $correction])
                ->with('error', 'Only draft corrections can be edited.');
        }

        $categories = Category::active()->get();
        
        return view('author.submissions.corrections.edit', compact('submission', 'correction', 'categories'));
    }

    /**
     * Update the specified correction
     */
    public function update(Request $request, Submission $submission, SubmissionCorrection $correction)
    {
        // Ensure the author can only update corrections for their own submissions
        if ($submission->user_id !== Auth::id() || $correction->submission_id !== $submission->id) {
            abort(403, 'Unauthorized access.');
        }

        // Only draft corrections can be updated
        if (!$correction->isDraft()) {
            return redirect()->route('author.submissions.corrections.show', [$submission, $correction])
                ->with('error', 'Only draft corrections can be edited.');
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
            if ($correction->manuscript_file) {
                if (file_exists(public_path($correction->manuscript_file))) {
                    unlink(public_path($correction->manuscript_file));
                }
            }
            $filename = uniqid() . '.' . $request->file('manuscript_file')->getClientOriginalExtension();
            $request->file('manuscript_file')->move(public_path('uploads/corrections/manuscripts'), $filename);
            $data['manuscript_file'] = 'uploads/corrections/manuscripts/' . $filename;
        }

        // Handle supplementary files upload
        if ($request->hasFile('supplementary_files')) {
            // Delete old file if exists
            if ($correction->supplementary_files) {
                if (file_exists(public_path($correction->supplementary_files))) {
                    unlink(public_path($correction->supplementary_files));
                }
            }
            $filename = uniqid() . '.' . $request->file('supplementary_files')->getClientOriginalExtension();
            $request->file('supplementary_files')->move(public_path('uploads/corrections/supplementary'), $filename);
            $data['supplementary_files'] = 'uploads/corrections/supplementary/' . $filename;
        }

        $correction->update($data);

        return redirect()->route('author.submissions.corrections.show', [$submission, $correction])
            ->with('success', 'Correction updated successfully!');
    }

    /**
     * Remove the specified correction (only drafts can be deleted)
     */
    public function destroy(Submission $submission, SubmissionCorrection $correction)
    {
        // Ensure the author can only delete corrections for their own submissions
        if ($submission->user_id !== Auth::id() || $correction->submission_id !== $submission->id) {
            abort(403, 'Unauthorized access.');
        }

        // Only draft corrections can be deleted
        if (!$correction->isDraft()) {
            return redirect()->route('author.submissions.show', $submission)
                ->with('error', 'Only draft corrections can be deleted.');
        }

        // Delete associated files
        if ($correction->manuscript_file) {
            if (file_exists(public_path($correction->manuscript_file))) {
                unlink(public_path($correction->manuscript_file));
            }
        }
        if ($correction->supplementary_files) {
            if (file_exists(public_path($correction->supplementary_files))) {
                unlink(public_path($correction->supplementary_files));
            }
        }

        $correction->delete();

        return redirect()->route('author.submissions.show', $submission)
            ->with('success', 'Correction deleted successfully!');
    }
}
