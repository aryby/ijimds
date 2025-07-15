<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class TestLogin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:login';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the login process';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing login process...');
        
        // Test with email
        $this->info('Testing with email: admin@ijimds.org');
        if (Auth::attempt(['email' => 'admin@ijimds.org', 'password' => 'password'])) {
            $user = Auth::user();
            $this->info("✅ Login successful!");
            $this->info("User ID: {$user->id}");
            $this->info("User Name: {$user->name}");
            $this->info("User Email: {$user->email}");
            $this->info("User Role: {$user->role}");
            
            // Test role checking
            $this->info("Is Admin: " . ($user->isAdmin() ? 'Yes' : 'No'));
            $this->info("Is Editor: " . ($user->isEditor() ? 'Yes' : 'No'));
            $this->info("Has Role 'admin': " . ($user->hasRole('admin') ? 'Yes' : 'No'));
            
            Auth::logout();
        } else {
            $this->error("❌ Login failed with email!");
        }
        
        // Test with username (if exists)
        $this->info('Testing with username: admin');
        if (Auth::attempt(['username' => 'admin', 'password' => 'password'])) {
            $user = Auth::user();
            $this->info("✅ Login successful with username!");
            $this->info("User ID: {$user->id}");
            $this->info("User Role: {$user->role}");
            Auth::logout();
        } else {
            $this->info("ℹ️ Login with username failed (expected if no username field)");
        }
        
        return 0;
    }
} 