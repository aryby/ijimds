<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Submission;
use App\Models\User;
use App\Notifications\SubmissionConfirmationNotification;
use App\Notifications\NewSubmissionAdminNotification;

class TestSubmissionEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:submission-email {submission_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test submission confirmation emails';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $submissionId = $this->argument('submission_id');
        
        // Find the submission
        $submission = Submission::with('user')->find($submissionId);
        
        if (!$submission) {
            $this->error("Submission with ID {$submissionId} not found!");
            return 1;
        }
        
        $this->info("Testing submission confirmation emails for submission: {$submission->title}");
        $this->info("Author: {$submission->user->name} ({$submission->user->email})");
        
        try {
            // Test confirmation email to author
            $submission->user->notify(new SubmissionConfirmationNotification($submission));
            $this->info("✅ Submission confirmation email sent to author");
            
            // Test admin notification
            $adminUsers = User::where('role', 'admin')->get();
            foreach ($adminUsers as $admin) {
                $admin->notify(new NewSubmissionAdminNotification($submission));
                $this->info("✅ Admin notification sent to: {$admin->email}");
            }
            
            $this->info("🎉 All submission emails sent successfully!");
            $this->info("Check the log files for email content (since mailer is set to 'log')");
            
        } catch (\Exception $e) {
            $this->error("❌ Error sending notifications: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
} 