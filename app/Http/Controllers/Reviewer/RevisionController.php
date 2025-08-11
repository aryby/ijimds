<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use App\Models\SubmissionRevision;
use App\Models\RevisionReviewerComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RevisionController extends Controller
{
    /**
     * Display the specified revision for review
     */
    public function show(SubmissionRevision $revision, Request $request)
    {
        // Check if the reviewer is assigned to review this revision
        $reviewerComment = RevisionReviewerComment::where('revision_id', $revision->id)
            ->where('reviewer_id', Auth::id())
            ->first();

        if (!$reviewerComment) {
            abort(403, 'You are not assigned to review this revision.');
        }

        // Handle accept action via AJAX
        if ($request->isMethod('post') && $request->input('action') === 'accept') {
            if ($reviewerComment->status === 'invited') {
                $reviewerComment->update([
                    'status' => 'agreed',
                    'agreed_at' => now(),
                ]);
                
                return response()->json(['success' => true, 'message' => 'Review assignment accepted successfully']);
            }
            
            return response()->json(['success' => false, 'message' => 'Cannot accept this assignment']);
        }

        $revision->load(['submission.user', 'submission.category', 'user', 'reviewerComments']);
        
        return view('reviewer.revisions.show', compact('revision', 'reviewerComment'));
    }

    /**
     * Show the form for commenting on a revision
     */
    public function comment(SubmissionRevision $revision)
    {
        // Check if the reviewer is assigned to review this revision
        $reviewerComment = RevisionReviewerComment::where('revision_id', $revision->id)
            ->where('reviewer_id', Auth::id())
            ->first();

        if (!$reviewerComment) {
            abort(403, 'You are not assigned to review this revision.');
        }

        $revision->load(['submission.user', 'submission.category']);
        
        return view('reviewer.revisions.comment', compact('revision', 'reviewerComment'));
    }

    /**
     * Store the reviewer's comment on a revision
     */
    public function storeComment(Request $request, SubmissionRevision $revision)
    {
        // Check if the reviewer is assigned to review this revision
        $reviewerComment = RevisionReviewerComment::where('revision_id', $revision->id)
            ->where('reviewer_id', Auth::id())
            ->first();

        if (!$reviewerComment) {
            abort(403, 'You are not assigned to review this revision.');
        }

        $request->validate([
            'reviewer_comments' => 'required|string',
            'recommendation' => 'required|in:accept,minor_revision,major_revision,reject',
        ]);

        // Update the reviewer comment
        $reviewerComment->update([
            'reviewer_comments' => $request->reviewer_comments,
            'recommendation' => $request->recommendation,
            'status' => 'completed',
            'reviewed_at' => now(),
        ]);

        // Send notification to author about the revision feedback
        /* $this->sendRevisionFeedbackEmail($revision, $reviewerComment); */

        return redirect()->route('reviewer.dashboard')
            ->with('success', 'Your review of the revision has been submitted successfully.');
    }

    /**
     * Send revision feedback email to author
     */
    private function sendRevisionFeedbackEmail($revision, $reviewerComment)
    {
        $submission = $revision->submission;
        $reviewer = $reviewerComment->reviewer;
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);

        $emailContent = "
# Revision Review Feedback - Manuscript {$referenceNumber}

Dear {$submission->user->name},

A reviewer has completed their evaluation of your revision (Version {$revision->version_number}) and provided feedback.

## Manuscript Details:
- **Manuscript ID:** {$referenceNumber}
- **Title:** {$submission->title}
- **Revision Version:** {$revision->version_number}
- **Review Date:** {$reviewerComment->reviewed_at->format('F d, Y')}

## Reviewer Recommendation:
**{$reviewerComment->recommendation}**

## Reviewer Comments:
{$reviewerComment->reviewer_comments}

You can view the complete feedback in your author dashboard.

**View Details:** " . route('author.submissions.show', $submission->id) . "

Best regards,
**Editorial Team**
International Journal of Intelligent Management and Data Systems
Email: editor@ijimds.org
Website: https://www.ijimds.org
        ";

        try {
            \App\Helpers\EmailHelper::sendWithAdminCopy($emailContent, function ($message) use ($submission, $referenceNumber) {
                $message->to($submission->user->email)
                        ->subject("Revision Review Feedback - Manuscript {$referenceNumber}")
                        ->from(config('mail.from.address'), config('mail.from.name'));
            }, "Revision Review Feedback - Manuscript {$referenceNumber}");
        } catch (\Exception $e) {
            \Log::error('Failed to send revision feedback email', [
                'revision_id' => $revision->id,
                'reviewer_comment_id' => $reviewerComment->id,
                'author_email' => $submission->user->email,
                'error' => $e->getMessage()
            ]);
        }
    }
}
