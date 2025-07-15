<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ConfigureHostingMail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:configure-hosting {--driver= : Mail driver (smtp, sendmail, log)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Configure mail settings for hosting environments';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $driver = $this->option('driver') ?: $this->choice(
            'Select mail driver:',
            ['smtp' => 'SMTP', 'sendmail' => 'Sendmail', 'log' => 'Log (for testing)'],
            'log'
        );

        $this->info("Configuring mail driver: {$driver}");

        switch ($driver) {
            case 'smtp':
                $this->configureSmtp();
                break;
            case 'sendmail':
                $this->configureSendmail();
                break;
            case 'log':
                $this->configureLog();
                break;
            default:
                $this->error("Unknown driver: {$driver}");
                return 1;
        }

        $this->info('Mail configuration completed!');
        $this->info('Run: php artisan config:cache');
        $this->info('Test with: php artisan mail:test');

        return 0;
    }

    private function configureSmtp()
    {
        $this->info('Configuring SMTP settings...');

        $host = $this->ask('SMTP Host (e.g., smtp.gmail.com, smtp.mailtrap.io)');
        $port = $this->ask('SMTP Port (587, 465, 2525)', '587');
        $username = $this->ask('SMTP Username');
        $password = $this->secret('SMTP Password');
        $encryption = $this->choice('Encryption', ['tls' => 'TLS', 'ssl' => 'SSL', 'none' => 'None'], 'tls');
        $fromAddress = $this->ask('From Email Address', 'noreply@yourdomain.com');
        $fromName = $this->ask('From Name', 'Your Application');

        $envContent = $this->getEnvContent();
        
        $envContent = $this->updateEnvValue($envContent, 'MAIL_MAILER', 'smtp');
        $envContent = $this->updateEnvValue($envContent, 'MAIL_HOST', $host);
        $envContent = $this->updateEnvValue($envContent, 'MAIL_PORT', $port);
        $envContent = $this->updateEnvValue($envContent, 'MAIL_USERNAME', $username);
        $envContent = $this->updateEnvValue($envContent, 'MAIL_PASSWORD', $password);
        $envContent = $this->updateEnvValue($envContent, 'MAIL_ENCRYPTION', $encryption);
        $envContent = $this->updateEnvValue($envContent, 'MAIL_FROM_ADDRESS', $fromAddress);
        $envContent = $this->updateEnvValue($envContent, 'MAIL_FROM_NAME', $fromName);

        $this->writeEnvFile($envContent);
        
        $this->info('SMTP configuration saved to .env file');
    }

    private function configureSendmail()
    {
        $this->info('Configuring Sendmail settings...');

        $fromAddress = $this->ask('From Email Address', 'noreply@yourdomain.com');
        $fromName = $this->ask('From Name', 'Your Application');

        $envContent = $this->getEnvContent();
        
        $envContent = $this->updateEnvValue($envContent, 'MAIL_MAILER', 'sendmail');
        $envContent = $this->updateEnvValue($envContent, 'MAIL_FROM_ADDRESS', $fromAddress);
        $envContent = $this->updateEnvValue($envContent, 'MAIL_FROM_NAME', $fromName);

        $this->writeEnvFile($envContent);
        
        $this->info('Sendmail configuration saved to .env file');
        $this->warn('Make sure sendmail is installed and configured on your server');
    }

    private function configureLog()
    {
        $this->info('Configuring Log driver (for testing)...');

        $fromAddress = $this->ask('From Email Address', 'noreply@yourdomain.com');
        $fromName = $this->ask('From Name', 'Your Application');

        $envContent = $this->getEnvContent();
        
        $envContent = $this->updateEnvValue($envContent, 'MAIL_MAILER', 'log');
        $envContent = $this->updateEnvValue($envContent, 'MAIL_FROM_ADDRESS', $fromAddress);
        $envContent = $this->updateEnvValue($envContent, 'MAIL_FROM_NAME', $fromName);

        $this->writeEnvFile($envContent);
        
        $this->info('Log configuration saved to .env file');
        $this->info('Emails will be logged to storage/logs/laravel.log');
    }

    private function getEnvContent()
    {
        $envPath = base_path('.env');
        
        if (!File::exists($envPath)) {
            $this->error('.env file not found!');
            exit(1);
        }

        return File::get($envPath);
    }

    private function updateEnvValue($content, $key, $value)
    {
        $pattern = "/^{$key}=.*/m";
        $replacement = "{$key}={$value}";

        if (preg_match($pattern, $content)) {
            return preg_replace($pattern, $replacement, $content);
        } else {
            return $content . "\n{$key}={$value}";
        }
    }

    private function writeEnvFile($content)
    {
        $envPath = base_path('.env');
        File::put($envPath, $content);
    }
} 