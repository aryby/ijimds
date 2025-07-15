<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\Submission;

class TestSimpleEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:simple-email {type} {--email=} {--user_id=} {--submission_id=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test simple email functionality for registration and submission notifications';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->argument('type');
        
        switch ($type) {
            case 'registration':
                $this->testRegistrationEmail();
                break;
            case 'submission':
                $this->testSubmissionEmail();
                break;
            case 'contact':
                $this->testContactEmail();
                break;
            default:
                $this->error("Invalid type. Use: registration, submission, or contact");
                return 1;
        }
        
        return 0;
    }

    /**
     * Test registration email
     */
    private function testRegistrationEmail(): void
    {
        $email = $this->option('email');
        $userId = $this->option('user_id');
        
        if (!$email && !$userId) {
            $this->error("Please provide either --email or --user_id option");
            return;
        }
        
        if ($userId) {
            $user = User::find($userId);
            if (!$user) {
                $this->error("User with ID {$userId} not found!");
                return;
            }
            $email = $user->email;
        } else {
            $user = User::where('email', $email)->first();
            if (!$user) {
                $this->error("User with email {$email} not found!");
                return;
            }
        }
        
        $this->info("Testing registration email for user: {$user->name} ({$user->email})");
        
        // Test welcome email
        $roleText = ucfirst($user->role);
        $dashboardUrl = $user->role === 'reviewer' 
            ? route('reviewer.dashboard') 
            : route('author.dashboard');

        $emailContent = "
# Welcome to International Journal of Intelligent Management and Data Systems - {$roleText} Registration Successful

Hello {$user->name}!

Thank you for registering as a {$roleText} with the International Journal of Intelligent Management and Data Systems  (IJIMDS).

Your account has been successfully created and you are now logged in.

## What you can do as a {$roleText}:

- Submit and manage your manuscripts
- Track the status of your submissions  
- Access your profile and update information
- View published articles and issues

**Access Your Dashboard:** {$dashboardUrl}

If you have any questions or need assistance, please don't hesitate to contact our support team.

Welcome to the International Journal of Intelligent Management and Data Systems community!

Best regards,  
The International Journal of Intelligent Management and Data Systems Team
        ";

        try {
            Mail::raw($emailContent, function ($message) use ($user, $roleText) {
                $message->to($user->email)
                        ->subject("Welcome to International Journal of Intelligent Management and Data Systems - {$roleText} Registration Successful")
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });
            $this->info("✅ Welcome email sent successfully!");
        } catch (\Exception $e) {
            $this->error("❌ Failed to send welcome email: " . $e->getMessage());
        }
    }

    /**
     * Test submission email
     */
    private function testSubmissionEmail(): void
    {
        $submissionId = $this->option('submission_id');
        
        if (!$submissionId) {
            $this->error("Please provide --submission_id option");
            return;
        }
        
        $submission = Submission::with('user', 'category')->find($submissionId);
        if (!$submission) {
            $this->error("Submission with ID {$submissionId} not found!");
            return;
        }
        
        $this->info("Testing submission email for: {$submission->title}");
        $this->info("Author: {$submission->user->name} ({$submission->user->email})");
        
        // Test submission confirmation email
        $referenceNumber = 'EMD_' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        $appUrl = config('app.url');
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name');

        $emailContent = "
# Submission Confirmation - International Journal of Intelligent Management and Data Systems 

Dear {$submission->user->name},

Thanks for your interest in International Journal of Intelligent Management and Data Systems .

**Paper Title:** {$submission->title}

We appreciate your submission to the International Journal of Intelligent Management and Data Systems  (EMD).

Your paper has been successfully received through our online submission system.

Our editorial team is diligently checking your work, and we will notify you promptly via email once the evaluation process is complete.

Should you have any inquiries or need further assistance, please don't hesitate to contact us. Feel free to refer to the reference number ({$referenceNumber}) in any correspondence for a quicker response.

Best regards,  
The Editorial Office  
International Journal of Intelligent Management and Data Systems   
Website: {$appUrl}  
Email: {$fromAddress}
        ";

        try {
            Mail::raw($emailContent, function ($message) use ($submission, $fromAddress, $fromName) {
                $message->to($submission->user->email)
                        ->subject('Submission Confirmation - International Journal of Intelligent Management and Data Systems ')
                        ->from($fromAddress, $fromName);
            });
            $this->info("✅ Submission confirmation email sent successfully!");
        } catch (\Exception $e) {
            $this->error("❌ Failed to send submission confirmation email: " . $e->getMessage());
        }
    }

    /**
     * Test contact email
     */
    private function testContactEmail(): void
    {
        $email = $this->option('email');
        
        if (!$email) {
            $this->error("Please provide --email option for contact test");
            return;
        }
        
        $this->info("Testing contact answer email to: {$email}");
        
        $emailContent = "
# Your Contact Message Has Been Answered

Hello Test User,

Thank you for reaching out to us. Here is our response to your message:

---

## Your Message:
This is a test message from the contact form.

---

## Our Answer:
This is a test response from the editorial team. Thank you for your inquiry.

---

If you have further questions, feel free to reply to this email.

Best regards,  
The Editorial Team
        ";

        try {
            Mail::raw($emailContent, function ($message) use ($email) {
                $message->to($email)
                        ->subject('Your Contact Message Has Been Answered')
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });
            $this->info("✅ Contact answer email sent successfully!");
        } catch (\Exception $e) {
            $this->error("❌ Failed to send contact answer email: " . $e->getMessage());
        }
    }
} 