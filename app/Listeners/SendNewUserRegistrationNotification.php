<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Auth\Events\Registered;
use App\Notifications\NewUserRegistrationNotification;
use App\Notifications\NewUserAdminNotification;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class SendNewUserRegistrationNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Registered $event): void
    {
        try {
            $user = $event->user;
            
            // Send welcome email to the new user
            $user->notify(new NewUserRegistrationNotification($user, $user->role));
            
            // Send notification to all admin users
            $adminUsers = User::where('role', 'admin')->get();
            foreach ($adminUsers as $admin) {
                $admin->notify(new NewUserAdminNotification($user, $user->role));
            }
            
            Log::info('Registration notifications sent', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'user_role' => $user->role,
                'admin_notifications_sent' => $adminUsers->count()
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to send registration notifications', [
                'user_id' => $event->user->id ?? 'unknown',
                'error' => $e->getMessage()
            ]);
        }
    }
} 