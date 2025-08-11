<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubmissionCorrection;
use App\Models\CorrectionReviewerComment;
use Illuminate\Http\Request;

class CorrectionController extends Controller
{
    /**
     * Send reminder email to a specific reviewer for a correction
     */
    public function sendReminder(Request $request, $commentId)
    {
        $reviewerComment = CorrectionReviewerComment::with(['correction.submission', 'reviewer'])
            ->findOrFail($commentId);

        if ($reviewerComment->status === 'completed') {
            return response()->json(['success' => false, 'message' => 'Review already completed']);
        }

        try {
            $this->sendCorrectionReminderEmail($reviewerComment);
            return response()->json(['success' => true, 'message' => 'Reminder sent successfully']);
        } catch (\Exception $e) {
            \Log::error('Failed to send correction reminder', [
                'comment_id' => $commentId,
                'error' => $e->getMessage()
            ]);
            return response()->json(['success' => false, 'message' => 'Failed to send reminder']);
        }
    }

    /**
     * Send reminder emails to all pending reviewers for a correction
     */
    public function sendAllReminders(Request $request, $correctionId)
    {
        $correction = SubmissionCorrection::with(['reviewerComments.reviewer'])
            ->findOrFail($correctionId);

        $pendingComments = $correction->reviewerComments->where('status', 'invited');
        $sentCount = 0;

        foreach ($pendingComments as $reviewerComment) {
            try {
                $this->sendCorrectionReminderEmail($reviewerComment);
                $sentCount++;
            } catch (\Exception $e) {
                \Log::error('Failed to send correction reminder', [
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
     * Mark a correction as complete and notify the author
     */
    public function markComplete(Request $request, $correctionId)
    {
        $correction = SubmissionCorrection::with(['submission.user', 'reviewerComments'])
            ->findOrFail($correctionId);

        $completedReviews = $correction->reviewerComments->where('status', 'completed');
        $totalReviews = $correction->reviewerComments->count();

        if ($completedReviews->count() !== $totalReviews || $totalReviews === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Not all reviews are completed yet'
            ]);
        }

        try {
            $this->sendCorrectionCompleteEmail($correction);
            return response()->json(['success' => true, 'message' => 'Correction marked as complete']);
        } catch (\Exception $e) {
            \Log::error('Failed to send correction completion email', [
                'correction_id' => $correctionId,
                'error' => $e->getMessage()
            ]);
            return response()->json(['success' => false, 'message' => 'Failed to notify author']);
        }
    }

    /**
     * View correction details (for admin)
     */
    public function show($correctionId)
    {
        $correction = SubmissionCorrection::with([
            'submission.user',
            'submission.category',
            'reviewerComments.reviewer',
            'reviewerComments.editor',
            'user'
        ])->findOrFail($correctionId);

        return view('admin.corrections.show', compact('correction'));
    }

    /**
     * Send correction reminder email
     */
    private function sendCorrectionReminderEmail($reviewerComment)
    {
        $correction = $reviewerComment->correction;
        $submission = $correction->submission;
        $reviewer = $reviewerComment->reviewer;
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);

        $emailContent = "
# Reminder: Correction Review Required - Manuscript {$referenceNumber}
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
- <b>Correction Version:</b> {$correction->version_number}<br>
- <b>Submitted:</b> {$correction->created_at->format('F d, Y')}<br>
<br>
<br><b>Author's Summary of Changes:</b><br>
{$correction->change_summary}
<br><br>
<b> Author's Response to Reviewers:</b><br>
{$correction->response_to_reviewers}
<br><br>
Please review the corrected manuscript and provide your feedback at your earliest convenience.
<br>
<b>Access the correction:</b> " . route('reviewer.corrections.show', $correction->id) . "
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
                    ->subject("Reminder: Correction Review Required - {$referenceNumber}")
                    ->from(config('mail.from.address'), config('mail.from.name'));
        }, "Reminder: Correction Review Required - {$referenceNumber}");
    }

    /**
     * Send correction completion email to author
     */
    private function sendCorrectionCompleteEmail($correction)
    {
        $submission = $correction->submission;
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);

        $acceptCount = $correction->reviewerComments->where('recommendation', 'accept')->count();
        $minorRevisionCount = $correction->reviewerComments->where('recommendation', 'minor_revision')->count();
        $majorRevisionCount = $correction->reviewerComments->where('recommendation', 'major_revision')->count();
        $rejectCount = $correction->reviewerComments->where('recommendation', 'reject')->count();

        $overallDecision = 'mixed';
        if ($acceptCount === $correction->reviewerComments->count()) {
            $overallDecision = 'accept';
        } elseif ($rejectCount > 0) {
            $overallDecision = 'reject';
        } elseif ($majorRevisionCount > 0) {
            $overallDecision = 'major_revision';
        } elseif ($minorRevisionCount > 0) {
            $overallDecision = 'minor_revision';
        }

        $emailContent = "
# Correction Review Complete - Manuscript {$referenceNumber}

Dear {$submission->user->name},

The review of your correction (Version {$correction->version_number}) has been completed.

## Manuscript Details:
- **Manuscript ID:** {$referenceNumber}
- **Title:** {$submission->title}
- **Correction Version:** {$correction->version_number}
- **Review Completed:** " . now()->format('F d, Y') . "

## Review Summary:
- **Accept:** {$acceptCount} reviewer(s)
- **Minor Revision:** {$minorRevisionCount} reviewer(s)
- **Major Revision:** {$majorRevisionCount} reviewer(s)
- **Reject:** {$rejectCount} reviewer(s)

## Overall Decision:
**" . ucwords(str_replace('_', ' ', $overallDecision)) . "**

You can view the detailed reviewer feedback in your author dashboard.

**View Details:** " . route('author.submissions.show', $submission->id) . "

Best regards,
**Editorial Team**
International Journal of Intelligent Management and Data Systems
Email: editor@ijimds.org
Website: https://www.ijimds.org
        ";

        \App\Helpers\EmailHelper::sendWithAdminCopy($emailContent, function ($message) use ($submission, $referenceNumber) {
            $message->to($submission->user->email)
                    ->subject("Correction Review Complete - Manuscript {$referenceNumber}")
                    ->from(config('mail.from.address'), config('mail.from.name'));
        }, "Correction Review Complete - Manuscript {$referenceNumber}");
    }
}
