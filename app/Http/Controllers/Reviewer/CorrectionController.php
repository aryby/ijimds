<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use App\Models\SubmissionCorrection;
use App\Models\CorrectionReviewerComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CorrectionController extends Controller
{
    /**
     * Display the specified correction for review
     */
    public function show(SubmissionCorrection $correction, Request $request)
    {
        // Check if the reviewer is assigned to review this correction
        $reviewerComment = CorrectionReviewerComment::where('correction_id', $correction->id)
            ->where('reviewer_id', Auth::id())
            ->first();

        if (!$reviewerComment) {
            abort(403, 'You are not assigned to review this correction.');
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

        $correction->load(['submission.user', 'submission.category', 'user', 'reviewerComments']);
        
        return view('reviewer.corrections.show', compact('correction', 'reviewerComment'));
    }

    /**
     * Show the form for commenting on a correction
     */
    public function comment(SubmissionCorrection $correction)
    {
        // Check if the reviewer is assigned to review this correction
        $reviewerComment = CorrectionReviewerComment::where('correction_id', $correction->id)
            ->where('reviewer_id', Auth::id())
            ->first();

        if (!$reviewerComment) {
            abort(403, 'You are not assigned to review this correction.');
        }

        $correction->load(['submission.user', 'submission.category']);
        
        return view('reviewer.corrections.comment', compact('correction', 'reviewerComment'));
    }

    /**
     * Store the reviewer's comment on a correction
     */
    public function storeComment(Request $request, SubmissionCorrection $correction)
    {
        // Check if the reviewer is assigned to review this correction
        $reviewerComment = CorrectionReviewerComment::where('correction_id', $correction->id)
            ->where('reviewer_id', Auth::id())
            ->first();

        if (!$reviewerComment) {
            abort(403, 'You are not assigned to review this correction.');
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

        // Send notification to author about the correction feedback
        $this->sendCorrectionFeedbackEmail($correction, $reviewerComment);

        return redirect()->route('reviewer.dashboard')
            ->with('success', 'Your review of the correction has been submitted successfully.');
    }

    /**
     * Send correction feedback email to author
     */
    private function sendCorrectionFeedbackEmail($correction, $reviewerComment)
    {
        $submission = $correction->submission;
        $reviewer = $reviewerComment->reviewer;
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);

        $emailContent = "
# Correction Review Feedback - Manuscript {$referenceNumber}

Dear {$submission->user->name},

A reviewer has completed their evaluation of your correction (Version {$correction->version_number}) and provided feedback.

## Manuscript Details:
- **Manuscript ID:** {$referenceNumber}
- **Title:** {$submission->title}
- **Correction Version:** {$correction->version_number}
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
                        ->subject("Correction Review Feedback - Manuscript {$referenceNumber}")
                        ->from(config('mail.from.address'), config('mail.from.name'));
            }, "Correction Review Feedback - Manuscript {$referenceNumber}");
        } catch (\Exception $e) {
            \Log::error('Failed to send correction feedback email', [
                'correction_id' => $correction->id,
                'reviewer_comment_id' => $reviewerComment->id,
                'author_email' => $submission->user->email,
                'error' => $e->getMessage()
            ]);
        }
    }
}
