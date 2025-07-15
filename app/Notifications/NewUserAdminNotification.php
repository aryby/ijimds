<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;

class NewUserAdminNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $newUser;
    public $role;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $newUser, string $role)
    {
        $this->newUser = $newUser;
        $this->role = $role;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $roleText = ucfirst($this->role);
        
        return (new MailMessage)
            ->subject("New {$roleText} Registration - IJIMDS")
            ->greeting("Hello Admin!")
            ->line("A new {$roleText} has registered with IJIMDS.")
            ->line("User Details:")
            ->line("• Name: {$this->newUser->name}")
            ->line("• Email: {$this->newUser->email}")
            ->line("• Username: {$this->newUser->username}")
            ->line("• Role: {$roleText}")
            ->line("• Registration Date: " . $this->newUser->created_at->format('M d, Y H:i:s'))
            ->action('View User in Admin Panel', route('admin.users.show', $this->newUser->id))
            ->line("Please review the new user's information and take any necessary actions.")
            ->salutation("Best regards,\nInternational Journal of Intelligent Management and Data Systems System");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_user_registration',
            'user_id' => $this->newUser->id,
            'user_name' => $this->newUser->name,
            'user_email' => $this->newUser->email,
            'role' => $this->role,
            'message' => "New {$this->role} registration: {$this->newUser->name}",
        ];
    }
} 