<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubmissionRevision;
use App\Models\RevisionReviewerComment;
use Illuminate\Http\Request;

class RevisionController extends Controller
{
    /**
     * Send reminder email to a specific reviewer for a revision
     */
    public function sendReminder(Request $request, $commentId)
    {
        $reviewerComment = RevisionReviewerComment::with(['revision.submission', 'reviewer'])
            ->findOrFail($commentId);

        if ($reviewerComment->status === 'completed') {
            return response()->json(['success' => false, 'message' => 'Review already completed']);
        }

        try {
            $this->sendRevisionReminderEmail($reviewerComment);
            return response()->json(['success' => true, 'message' => 'Reminder sent successfully']);
        } catch (\Exception $e) {
            \Log::error('Failed to send revision reminder', [
                'comment_id' => $commentId,
                'error' => $e->getMessage()
            ]);
            return response()->json(['success' => false, 'message' => 'Failed to send reminder']);
        }
    }

    /**
     * Send reminder emails to all pending reviewers for a revision
     */
    public function sendAllReminders(Request $request, $revisionId)
    {
        $revision = SubmissionRevision::with(['reviewerComments.reviewer'])
            ->findOrFail($revisionId);

        $pendingComments = $revision->reviewerComments->where('status', 'invited');
        $sentCount = 0;

        foreach ($pendingComments as $reviewerComment) {
            try {
                $this->sendRevisionReminderEmail($reviewerComment);
                $sentCount++;
            } catch (\Exception $e) {
                \Log::error('Failed to send revision reminder', [
                    'comment_id' => $reviewerComment->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Reminders sent to {$sentCount} reviewers",
            'count' => $sentCount
        ]);
    }

    /**
     * Mark a revision as complete and notify the author
     */
    public function markComplete(Request $request, $revisionId)
    {
        $revision = SubmissionRevision::with(['submission.user', 'reviewerComments'])
            ->findOrFail($revisionId);

        $completedReviews = $revision->reviewerComments->where('status', 'completed');
        $totalReviews = $revision->reviewerComments->count();

        if ($completedReviews->count() !== $totalReviews || $totalReviews === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Not all reviews are completed yet'
            ]);
        }

        try {
            $this->sendRevisionCompleteEmail($revision);
            return response()->json(['success' => true, 'message' => 'Revision marked as complete']);
        } catch (\Exception $e) {
            \Log::error('Failed to send revision completion email', [
                'revision_id' => $revisionId,
                'error' => $e->getMessage()
            ]);
            return response()->json(['success' => false, 'message' => 'Failed to notify author']);
        }
    }

    /**
     * View revision details (for admin)
     */
    public function show($revisionId)
    {
        $revision = SubmissionRevision::with([
            'submission.user',
            'submission.category',
            'reviewerComments.reviewer',
            'reviewerComments.editor',
            'user'
        ])->findOrFail($revisionId);

        return view('admin.revisions.show', compact('revision'));
    }

    /**
     * Send revision reminder email
     */
    private function sendRevisionReminderEmail($reviewerComment)
    {
        $revision = $reviewerComment->revision;
        $submission = $revision->submission;
        $reviewer = $reviewerComment->reviewer;
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);

        $emailContent = "
# Reminder: Revision Review Required - Manuscript {$referenceNumber}
<b>
<br>
Dear <b> Dr. {$reviewer->name}</b>,
<br>
This is a friendly reminder that a corrected manuscript is awaiting your review.
<br>
<br>

<b>Manuscript Details:</b><br>
- <b>Manuscript ID:</b> {$referenceNumber}<br>
- <b>Title:</b> {$submission->title}<br>
- <b>Revision Version:</b> {$revision->version_number}<br>
- <b>Submitted:</b> {$revision->created_at->format('F d, Y')}<br>
<br>
<br><b>Author's Summary of Changes:</b><br>
{$revision->change_summary}
<br><br>
<b> Author's Response to Reviewers:</b><br>
{$revision->response_to_reviewers}
<br><br>
Please review the corrected manuscript and provide your feedback at your earliest convenience.
<br>
<b>Access the revision:</b> " . route('reviewer.revisions.show', $revision->id) . "
<br>
Thank you for your continued contribution to the peer review process.
<br><br>
Best regards,
<b>Editorial Team</b>
International Journal of Intelligent Management and Data Systems
Email: editor@ijimds.org
Website: https://www.ijimds.org
        ";

        \App\Helpers\EmailHelper::sendWithAdminCopy($emailContent, function ($message) use ($reviewer, $referenceNumber) {
            $message->to($reviewer->email)
                    ->subject("Reminder: Revision Review Required - {$referenceNumber}")
                    ->from(config('mail.from.address'), config('mail.from.name'));
        }, "Reminder: Revision Review Required - {$referenceNumber}");
    }

    /**
     * Send revision completion email to author
     */
    private function sendRevisionCompleteEmail($revision)
    {
        $submission = $revision->submission;
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);

        $acceptCount = $revision->reviewerComments->where('recommendation', 'accept')->count();
        $minorRevisionCount = $revision->reviewerComments->where('recommendation', 'minor_revision')->count();
        $majorRevisionCount = $revision->reviewerComments->where('recommendation', 'major_revision')->count();
        $rejectCount = $revision->reviewerComments->where('recommendation', 'reject')->count();

        $overallDecision = 'mixed';
        if ($acceptCount === $revision->reviewerComments->count()) {
            $overallDecision = 'accept';
        } elseif ($rejectCount > 0) {
            $overallDecision = 'reject';
        } elseif ($majorRevisionCount > 0) {
            $overallDecision = 'major_revision';
        } elseif ($minorRevisionCount > 0) {
            $overallDecision = 'minor_revision';
        }

        $emailContent = "
# Revision Review Complete - Manuscript {$referenceNumber}
<br>
Dear {$submission->user->name},
<br>
The review of your revision (Version {$revision->version_number}) has been completed.
<br>
## Manuscript Details:<br>
- **Manuscript ID:** {$referenceNumber} <br>
- **Title:** {$submission->title}<br>
- **Revision Version:** {$revision->version_number}<br>
- **Review Completed:** " . now()->format('F d, Y') . "<br>

## Review Summary:<br>
- **Accept:** {$acceptCount} reviewer(s) <br>
- **Minor Revision:** {$minorRevisionCount} reviewer(s) <br>
- **Major Revision:** {$majorRevisionCount} reviewer(s) <br>
- **Reject:** {$rejectCount} reviewer(s) <br>
<br>
## Overall Decision:<br>
**" . ucwords(str_replace('_', ' ', $overallDecision)) . "** <br>

You can view the detailed reviewer feedback in your author dashboard.<br>
<br>
**View Details:** " . route('author.submissions.show', $submission->id) . "
<br>
Best regards,<br>
**Editorial Team**<br>
International Journal of Intelligent Management and Data Systems<br>
Email: editor@ijimds.org<br>
Website: https://www.ijimds.org<br>
        ";

        \App\Helpers\EmailHelper::sendWithAdminCopy($emailContent, function ($message) use ($submission, $referenceNumber) {
            $message->to($submission->user->email)
                    ->subject("Revision Review Complete - Manuscript {$referenceNumber}")
                    ->from(config('mail.from.address'), config('mail.from.name'));
        }, "Revision Review Complete - Manuscript {$referenceNumber}");
    }
}
