<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ConfigureDirectMail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:direct {driver=smtp}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Configure mail for direct sending without queues';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $driver = $this->argument('driver');
        
        $this->info("Configuring direct mail sending (no queues) with driver: {$driver}");
        
        // First, ensure queue is set to sync
        $this->configureSyncQueue();
        
        // Then configure the mail driver
        switch ($driver) {
            case 'log':
                $this->configureLogDriver();
                break;
            case 'smtp':
                $this->configureSmtpDriver();
                break;
            case 'mailtrap':
                $this->configureMailtrapDriver();
                break;
            default:
                $this->error("Unsupported driver: {$driver}");
                return 1;
        }
        
        $this->info("✅ Direct mail configuration completed!");
        $this->info("Emails will be sent immediately without queuing.");
        return 0;
    }
    
    private function configureSyncQueue()
    {
        $this->info("Setting queue connection to 'sync' (no queuing)...");
        
        $envContent = File::get(base_path('.env'));
        
        // Update queue configuration
        $envContent = preg_replace('/QUEUE_CONNECTION=.*/', 'QUEUE_CONNECTION=sync', $envContent);
        
        File::put(base_path('.env'), $envContent);
        
        $this->info("✅ Queue set to 'sync' - emails will be sent immediately");
    }
    
    private function configureLogDriver()
    {
        $this->info("Setting up log driver (emails will be logged to storage/logs/laravel.log)");
        
        $envContent = File::get(base_path('.env'));
        
        // Update mail configuration
        $envContent = preg_replace('/MAIL_MAILER=.*/', 'MAIL_MAILER=log', $envContent);
        $envContent = preg_replace('/MAIL_FROM_ADDRESS=.*/', 'MAIL_FROM_ADDRESS=noreply@ijimds.org', $envContent);
        $envContent = preg_replace('/MAIL_FROM_NAME=.*/', 'MAIL_FROM_NAME="International Journal of Intelligent Management and Data Systems System"', $envContent);
        
        File::put(base_path('.env'), $envContent);
        
        $this->info("✅ Log driver configured. Emails will be written to log files immediately.");
    }
    
    private function configureSmtpDriver()
    {
        $this->info("Setting up SMTP driver for direct sending");
        
        $host = $this->ask('SMTP Host (e.g., smtp.gmail.com):', 'smtp.gmail.com');
        $port = $this->ask('SMTP Port (e.g., 587):', '587');
        $username = $this->ask('SMTP Username (email):');
        $password = $this->secret('SMTP Password:');
        $encryption = $this->choice('Encryption:', ['tls', 'ssl'], 'tls');
        
        $envContent = File::get(base_path('.env'));
        
        // Update mail configuration
        $envContent = preg_replace('/MAIL_MAILER=.*/', 'MAIL_MAILER=smtp', $envContent);
        $envContent = preg_replace('/MAIL_HOST=.*/', "MAIL_HOST={$host}", $envContent);
        $envContent = preg_replace('/MAIL_PORT=.*/', "MAIL_PORT={$port}", $envContent);
        $envContent = preg_replace('/MAIL_USERNAME=.*/', "MAIL_USERNAME={$username}", $envContent);
        $envContent = preg_replace('/MAIL_PASSWORD=.*/', "MAIL_PASSWORD={$password}", $envContent);
        $envContent = preg_replace('/MAIL_ENCRYPTION=.*/', "MAIL_ENCRYPTION={$encryption}", $envContent);
        $envContent = preg_replace('/MAIL_FROM_ADDRESS=.*/', "MAIL_FROM_ADDRESS={$username}", $envContent);
        $envContent = preg_replace('/MAIL_FROM_NAME=.*/', 'MAIL_FROM_NAME="International Journal of Intelligent Management and Data Systems System"', $envContent);
        
        File::put(base_path('.env'), $envContent);
        
        $this->info("✅ SMTP driver configured for direct sending.");
    }
    
    private function configureMailtrapDriver()
    {
        $this->info("Setting up Mailtrap driver for testing (direct sending)");
        
        $envContent = File::get(base_path('.env'));
        
        // Update mail configuration for Mailtrap
        $envContent = preg_replace('/MAIL_MAILER=.*/', 'MAIL_MAILER=smtp', $envContent);
        $envContent = preg_replace('/MAIL_HOST=.*/', 'MAIL_HOST=smtp.mailtrap.io', $envContent);
        $envContent = preg_replace('/MAIL_PORT=.*/', 'MAIL_PORT=2525', $envContent);
        $envContent = preg_replace('/MAIL_USERNAME=.*/', 'MAIL_USERNAME=your_mailtrap_username', $envContent);
        $envContent = preg_replace('/MAIL_PASSWORD=.*/', 'MAIL_PASSWORD=your_mailtrap_password', $envContent);
        $envContent = preg_replace('/MAIL_ENCRYPTION=.*/', 'MAIL_ENCRYPTION=tls', $envContent);
        $envContent = preg_replace('/MAIL_FROM_ADDRESS=.*/', 'MAIL_FROM_ADDRESS=noreply@ijimds.org', $envContent);
        $envContent = preg_replace('/MAIL_FROM_NAME=.*/', 'MAIL_FROM_NAME="International Journal of Intelligent Management and Data Systems System"', $envContent);
        
        File::put(base_path('.env'), $envContent);
        
        $this->info("✅ Mailtrap driver configured for direct sending. Please update MAIL_USERNAME and MAIL_PASSWORD with your Mailtrap credentials.");
    }
} 