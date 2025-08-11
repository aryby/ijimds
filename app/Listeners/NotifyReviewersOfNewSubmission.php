<?php

namespace App\Listeners;

use App\Events\NewSubmissionCreated;
use App\Models\User;
use App\Notifications\NewSubmissionReviewerNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifyReviewersOfNewSubmission implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(NewSubmissionCreated $event): void
    {
        /* $submission = $event->submission;
        
        // Get all reviewers
        $reviewers = User::where('role', 'reviewer')->get();
        
        // Notify each reviewer about the new submission
        foreach ($reviewers as $reviewer) {
            // Check if reviewer has specialization that matches submission category
            $shouldNotify = $this->shouldNotifyReviewer($reviewer, $submission);
            
            if ($shouldNotify) {
                $reviewer->notify(new NewSubmissionReviewerNotification($submission));
            }
        } */
    }
    
    /**
     * Determine if a reviewer should be notified based on their specialization
     */
    private function shouldNotifyReviewer($reviewer, $submission): bool
    {
        // If reviewer has no specialization, notify them
        if (empty($reviewer->specialization)) {
            return true;
        }
        
        // If submission has no category, notify all reviewers
        if (!$submission->category) {
            return true;
        }
        
        // Check if reviewer's specialization matches submission category
        $reviewerSpecialization = strtolower($reviewer->specialization);
        $submissionCategory = strtolower($submission->category->name);
        
        // Simple keyword matching - can be enhanced with more sophisticated logic
        $keywords = explode(',', $reviewerSpecialization);
        foreach ($keywords as $keyword) {
            $keyword = trim($keyword);
            if (str_contains($submissionCategory, $keyword) || str_contains($keyword, $submissionCategory)) {
                return true;
            }
        }
        
        return false;
    }
} 