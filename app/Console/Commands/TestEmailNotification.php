<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Notifications\NewUserRegistrationNotification;
use App\Notifications\NewUserAdminNotification;

class TestEmailNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:email-notification {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test email notifications for new user registration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        // Find or create a test user
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("User with email {$email} not found!");
            return 1;
        }
        
        $this->info("Testing email notifications for user: {$user->name} ({$user->email})");
        
        try {
            // Test welcome email to user
            $user->notify(new NewUserRegistrationNotification($user, $user->role));
            $this->info("✅ Welcome email notification sent to user");
            
            // Test admin notification
            $adminUsers = User::where('role', 'admin')->get();
            foreach ($adminUsers as $admin) {
                $admin->notify(new NewUserAdminNotification($user, $user->role));
                $this->info("✅ Admin notification sent to: {$admin->email}");
            }
            
            $this->info("🎉 All email notifications sent successfully!");
            $this->info("Check the log files for email content (since mailer is set to 'log')");
            
        } catch (\Exception $e) {
            $this->error("❌ Error sending notifications: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
} 