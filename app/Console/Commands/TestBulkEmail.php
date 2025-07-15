<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class TestBulkEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:bulk-email {email} {--html : Test with HTML content}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test bulk email functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $testEmail = $this->argument('email');
        $useHtml = $this->option('html');
        
        $this->info("Testing bulk email functionality...");
        $this->info("Target email: {$testEmail}");
        $this->info("Mail driver: " . config('mail.default'));
        $this->info("From address: " . config('mail.from.address'));
        
        // Find or create a test user
        $user = User::where('email', $testEmail)->first();
        
        if (!$user) {
            $this->warn("User with email {$testEmail} not found. Creating test user...");
            $user = User::create([
                'name' => 'Test User',
                'email' => $testEmail,
                'password' => bcrypt('password123'),
                'role' => 'author',
                'username' => 'test_user_' . time()
            ]);
            $this->info("✅ Test user created: {$user->name} ({$user->email})");
        }
        
        // Test content
        if ($useHtml) {
            $content = "<h2>Test HTML Email</h2><p>This is a <strong>test email</strong> with <em>HTML formatting</em>.</p><ul><li>Bullet point 1</li><li>Bullet point 2</li></ul>";
        } else {
            $content = "This is a test plain text email from the International Journal of Intelligent Management and Data Systems bulk email system.";
        }
        
        $subject = "Test Bulk Email - " . ($useHtml ? 'HTML' : 'Plain Text');
        
        $this->info("Sending test email...");
        
        try {
            // Test the bulk email method
            $this->sendTestBulkEmail($user, $subject, $content, $useHtml);
            $this->info("✅ Test email sent successfully!");
            $this->info("Check your email inbox and spam folder.");
            
        } catch (\Exception $e) {
            $this->error("❌ Error sending email: " . $e->getMessage());
            $this->error("Stack trace: " . $e->getTraceAsString());
            return 1;
        }
        
        return 0;
    }
    
    /**
     * Send test bulk email
     */
    private function sendTestBulkEmail(User $user, string $subject, string $content, bool $isHtml)
    {
        // Replace placeholders in content
        $personalizedContent = str_replace(
            ['{name}', '{email}', '{role}'],
            [$user->name, $user->email, ucfirst($user->role)],
            $content
        );

        // Replace placeholders in subject
        $personalizedSubject = str_replace(
            ['{name}', '{email}', '{role}'],
            [$user->name, $user->email, ucfirst($user->role)],
            $subject
        );

        if ($isHtml) {
            // Send as HTML email
            $emailContent = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .header { background: #1976d2; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .footer { background: #f5f5f5; padding: 15px; text-align: center; font-size: 12px; color: #666; }
        .footer a { color: #1976d2; text-decoration: none; }
    </style>
</head>
<body>
    <div class='header'>
        <h1>{$personalizedSubject}</h1>
    </div>
    <div class='content'>
        {$personalizedContent}
    </div>
    <div class='footer'>
        <p><em>This is a TEST email from the International Journal of Intelligent Management and Data Systems Admin Panel.</em><br>
        <em>If you have any questions, please contact the editorial team.</em></p>
    </div>
</body>
</html>";

            Mail::html($emailContent, function ($message) use ($user, $personalizedSubject) {
                $message->to($user->email)
                        ->subject($personalizedSubject)
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });
        } else {
            // Send as plain text email
            $emailContent = "
# {$personalizedSubject}

{$personalizedContent}

---

*This is a TEST email from the International Journal of Intelligent Management and Data Systems Admin Panel.*
*If you have any questions, please contact the editorial team.*
        ";

            Mail::raw($emailContent, function ($message) use ($user, $personalizedSubject) {
                $message->to($user->email)
                        ->subject($personalizedSubject)
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });
        }
    }
} 