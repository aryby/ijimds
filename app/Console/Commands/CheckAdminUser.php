<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class CheckAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:admin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check admin users in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $adminUsers = User::where('role', 'admin')->get(['id', 'name', 'email', 'role']);
        
        if ($adminUsers->isEmpty()) {
            $this->error('No admin users found!');
            return 1;
        }
        
        $this->info('Admin users found:');
        foreach ($adminUsers as $user) {
            $this->line("ID: {$user->id} - Name: {$user->name} - Email: {$user->email} - Role: {$user->role}");
        }
        
        return 0;
    }
} 