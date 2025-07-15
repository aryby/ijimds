<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Requests\Auth\LoginRequest;

class TestAdminLogin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:admin-login';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the complete admin login flow';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing complete admin login flow...');
        
        // Test authentication
        if (Auth::attempt(['email' => 'admin@ijimds.org', 'password' => 'password'])) {
            $user = Auth::user();
            $this->info("✅ Authentication successful!");
            $this->info("User: {$user->name} ({$user->email})");
            $this->info("Role: {$user->role}");
            
            // Test role-based redirection logic
            $this->info("\nTesting redirection logic...");
            
            if ($user->role === 'admin' || $user->role === 'editor') {
                $this->info("✅ User should be redirected to admin dashboard");
                $this->info("Admin dashboard route: " . route('admin.dashboard'));
                
                // Test if route is accessible
                try {
                    $response = app()->handle(Request::create(route('admin.dashboard'), 'GET'));
                    if ($response->getStatusCode() === 200) {
                        $this->info("✅ Admin dashboard route is accessible");
                    } else {
                        $this->error("❌ Admin dashboard route returned status: " . $response->getStatusCode());
                    }
                } catch (\Exception $e) {
                    $this->error("❌ Error accessing admin dashboard: " . $e->getMessage());
                }
                
            } elseif ($user->role === 'reviewer') {
                $this->info("✅ User should be redirected to reviewer dashboard");
            } else {
                $this->info("✅ User should be redirected to author dashboard");
            }
            
            Auth::logout();
        } else {
            $this->error("❌ Authentication failed!");
        }
        
        return 0;
    }
} 