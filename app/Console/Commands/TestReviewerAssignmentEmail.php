<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ReviewerSubmissionAssignment;
use App\Models\Submission;
use App\Models\User;
use App\Notifications\ReviewerAssignmentNotification;

class TestReviewerAssignmentEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:reviewer-assignment-email {assignment_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test reviewer assignment email notification';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $assignmentId = $this->argument('assignment_id');
        
        // Find the assignment
        $assignment = ReviewerSubmissionAssignment::with(['reviewer', 'submission', 'editor'])->find($assignmentId);
        
        if (!$assignment) {
            $this->error("Assignment with ID {$assignmentId} not found!");
            return 1;
        }
        
        $this->info("Testing reviewer assignment email for assignment ID: {$assignment->id}");
        $this->info("Submission: {$assignment->submission->title}");
        $this->info("Reviewer: {$assignment->reviewer->name} ({$assignment->reviewer->email})");
        $this->info("Editor: {$assignment->editor->name} ({$assignment->editor->email})");
        
        try {
            // Test the email notification
            $assignment->reviewer->notify(new ReviewerAssignmentNotification($assignment));
            $this->info("✅ Reviewer assignment email notification sent successfully!");
            
            $this->info("🎉 Email notification test completed!");
            $this->info("Check the log files for email content (since mailer is set to 'log')");
            
            // Show the URLs that would be in the email
            $acceptUrl = route('reviewer.assignment.accept', [
                'assignment' => $assignment->id,
                'token' => hash('sha256', $assignment->id . 'accept' . $assignment->reviewer_id . config('app.key'))
            ]);
            
            $declineUrl = route('reviewer.assignment.decline', [
                'assignment' => $assignment->id,
                'token' => hash('sha256', $assignment->id . 'decline' . $assignment->reviewer_id . config('app.key'))
            ]);
            
            $this->info("\nGenerated URLs:");
            $this->info("Accept URL: {$acceptUrl}");
            $this->info("Decline URL: {$declineUrl}");
            
        } catch (\Exception $e) {
            $this->error("❌ Error sending notification: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
} 