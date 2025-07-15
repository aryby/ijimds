<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Message;

class TestDirectMail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:test-direct {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test direct mail sending without queues';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info("Testing direct mail sending (no queues)...");
        $this->info("Sending test email to: {$email}");
        $this->info("Queue connection: " . config('queue.default'));
        
        try {
            // Send email directly without queuing
            Mail::raw('This is a test email from International Journal of Intelligent Management and Data Systems system sent directly without queues. If you receive this, direct mail is working correctly!', function (Message $message) use ($email) {
                $message->to($email)
                        ->subject('International Journal of Intelligent Management and Data Systems Direct Mail Test')
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });
            
            $this->info("✅ Direct test email sent successfully!");
            $this->info("Check your email inbox and spam folder.");
            
            // Show current configuration
            $this->info("\nCurrent Configuration:");
            $this->info("Queue Driver: " . config('queue.default'));
            $this->info("Mail Driver: " . config('mail.default'));
            $this->info("From Address: " . config('mail.from.address'));
            $this->info("From Name: " . config('mail.from.name'));
            
        } catch (\Exception $e) {
            $this->error("❌ Failed to send direct email: " . $e->getMessage());
            $this->error("Please check your mail configuration in .env file.");
            return 1;
        }
        
        return 0;
    }
} 