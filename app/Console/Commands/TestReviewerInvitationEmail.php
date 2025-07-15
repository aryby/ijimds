<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class TestReviewerInvitationEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:reviewer-invitation-email {submission_id} {reviewer_email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test reviewer invitation email functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $submissionId = $this->argument('submission_id');
        $reviewerEmail = $this->argument('reviewer_email');
        
        // Find the submission
        $submission = Submission::with(['category', 'user'])->find($submissionId);
        
        if (!$submission) {
            $this->error("Submission with ID {$submissionId} not found!");
            return 1;
        }
        
        // Find or create a test reviewer
        $reviewer = User::where('email', $reviewerEmail)->first();
        
        if (!$reviewer) {
            $this->error("Reviewer with email {$reviewerEmail} not found!");
            $this->info("Creating a test reviewer account...");
            
            $reviewer = User::create([
                'name' => 'Test Reviewer',
                'email' => $reviewerEmail,
                'password' => bcrypt('password123'),
                'role' => 'reviewer',
                'username' => 'test_reviewer_' . time()
            ]);
            
            $this->info("✅ Test reviewer account created: {$reviewer->name} ({$reviewer->email})");
        }
        
        $this->info("Testing reviewer invitation email...");
        $this->info("Submission: {$submission->title}");
        $this->info("Reviewer: {$reviewer->name} ({$reviewer->email})");
        
        try {
            // Test the email sending functionality
            $this->sendTestReviewerInvitationEmail($reviewer, $submission);
            $this->info("✅ Reviewer invitation email sent successfully!");
            
            $this->info("🎉 Email test completed!");
            $this->info("Check your email inbox or the log files for the email content.");
            
        } catch (\Exception $e) {
            $this->error("❌ Error sending email: " . $e->getMessage());
            $this->error("Stack trace: " . $e->getTraceAsString());
            return 1;
        }
        
        return 0;
    }
    
    /**
     * Send test reviewer invitation email
     */
    private function sendTestReviewerInvitationEmail(User $reviewer, Submission $submission)
    {
        $emailContent = "
# Reviewer Invitation - International Journal of Intelligent Management and Data Systems (TEST)

Hello {$reviewer->name},

You have been invited to review a submission for the International Journal of Engineering and Management Development (IJIMDS).

## Submission Details:
- **Title:** {$submission->title}
- **Category:** " . ($submission->category ? $submission->category->name : 'Not specified') . "
- **Submitted by:** " . ($submission->user ? $submission->user->name : 'Unknown') . "
- **Submission Date:** {$submission->submission_date->format('F d, Y')}

## Your Login Credentials:
- **Email:** {$reviewer->email}
- **Password:** Use your existing password

## Next Steps:
1. Login to your reviewer dashboard at: " . route('login') . "
2. Navigate to your assigned submissions
3. Download and review the manuscript
4. Submit your review comments and recommendation

## Review Deadline:
" . ($submission->review_deadline ? $submission->review_deadline->format('F d, Y') : 'To be determined') . "

If you have any questions, please contact the editorial team.

Best regards,  
International Journal of Intelligent Management and Data Systems Editorial Team

---
This is a TEST email. Please ignore if you received this by mistake.
        ";

        Mail::raw($emailContent, function ($message) use ($reviewer, $submission) {
            $message->to($reviewer->email)
                    ->subject('TEST - Reviewer Invitation - International Journal of Intelligent Management and Data Systems Submission: ' . \Illuminate\Support\Str::limit($submission->title, 50))
                    ->from(config('mail.from.address'), config('mail.from.name'));
        });
    }
} 