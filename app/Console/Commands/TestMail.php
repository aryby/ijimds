<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class TestMail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:test {email? : Email address to send test to}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test email functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email') ?: $this->ask('Enter email address to send test to');
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Invalid email address');
            return 1;
        }

        $this->info("Testing email to: {$email}");
        $this->info("Mail driver: " . config('mail.default'));
        $this->info("Mail host: " . config('mail.mailers.smtp.host'));

        try {
            $testContent = "
# Test Email from IJIMDS

Hello!

This is a test email from the International Journal of Intelligent Management and Data Systems  (IJIMDS) system.

## Test Details:
- **Time:** " . now()->format('Y-m-d H:i:s') . "
- **Mail Driver:** " . config('mail.default') . "
- **From:** " . config('mail.from.address') . "
- **To:** {$email}

If you received this email, the mail configuration is working correctly!

Best regards,
International Journal of Intelligent Management and Data Systems System
            ";

            Mail::raw($testContent, function ($message) use ($email) {
                $message->to($email)
                        ->subject('Test Email - International Journal of Intelligent Management and Data Systems System')
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });

            $this->info('✅ Test email sent successfully!');
            $this->info('Check your email inbox (and spam folder)');
            
            // Log the test
            Log::info('Test email sent successfully', [
                'to' => $email,
                'driver' => config('mail.default'),
                'from' => config('mail.from.address')
            ]);

        } catch (\Exception $e) {
            $this->error('❌ Failed to send test email');
            $this->error('Error: ' . $e->getMessage());
            
            // Log the error
            Log::error('Test email failed', [
                'to' => $email,
                'error' => $e->getMessage(),
                'driver' => config('mail.default')
            ]);

            $this->warn('Troubleshooting tips:');
            $this->warn('1. Check your .env file mail settings');
            $this->warn('2. Run: php artisan config:cache');
            $this->warn('3. Try: php artisan mail:configure-hosting');
            $this->warn('4. Check server logs for more details');
            
            return 1;
        }

        return 0;
    }
} 