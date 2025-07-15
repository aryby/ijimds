<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;

class NewUserRegistrationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $user;
    public $role;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $user, string $role)
    {
        $this->user = $user;
        $this->role = $role;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $roleText = ucfirst($this->role);
        $dashboardUrl = $this->role === 'reviewer' 
            ? route('reviewer.dashboard') 
            : route('author.dashboard');

        if ($this->role === 'author') {
            return (new MailMessage)
                ->subject("Author Registration Successful – International Journal of Intelligent Management and Data Systems")
                ->greeting("Dear {$this->user->name},")
                ->line("Thank you for registering with the International Journal of Intelligent Management and Data Systems.")
                ->line("We are pleased to confirm that your author account has been successfully created on our journal's submission platform. You may now log in to submit new manuscripts, track the status of your submissions, and communicate with our editorial team.")
                ->line("")
                ->line("**Your Registration Details:**")
                ->line("• **Registered Name:** {$this->user->name}")
                ->line("• **Username:** {$this->user->username}")
                ->line("• **Registration Date:** " . $this->user->created_at->format('F d, Y'))
                ->line("• **Website:** https://www.ijimds.org")
                ->line("")
                ->line("To submit your manuscript, please log in to your account and follow the submission steps provided in the author guidelines.")
                ->line("")
                ->action('🔗 Login here', $dashboardUrl)
                ->line("")
                ->line("📄 **Submission Guidelines:** https://ijimds.org/guide-for-authors")
                ->line("")
                ->line("If you have any questions or require assistance, feel free to contact us at editor@ijimds.org.")
                ->line("")
                ->line("We look forward to receiving your valuable contributions and thank you for choosing IJIMDS as a platform for your research.")
                ->line("")
                ->salutation("Best regards,\n\nEditorial Office\nInternational Journal of Intelligent Management and Data Systems\nEmail: editor@ijimds.org\nWebsite: https://www.ijimds.org");
        } else {
            // Reviewer registration
            return (new MailMessage)
                ->subject("Reviewer Registration Successful – International Journal of Intelligent Management and Data Systems")
                ->greeting("Dear {$this->user->name},")
                ->line("We are pleased to inform you that your registration as a reviewer for the International Journal of Intelligent Management and Data Systems has been successfully completed.")
                ->line("")
                ->line("Your expertise is highly valued, and we appreciate your willingness to contribute to the peer review process. As a reviewer, your insights will play a critical role in maintaining the academic rigor and quality of the journal.")
                ->line("")
                ->line("You can now access your reviewer account through our submission and review system at: https://ijimds.org/login")
                ->line("")
                ->line("**Reviewer Login Details:**")
                ->line("• **Username:** {$this->user->email}")
                ->line("• **Password:** Use the password you set during registration")
                ->line("")
                ->action('Login to Reviewer Dashboard', $dashboardUrl)
                ->line("")
                ->line("If you have any questions or encounter any issues, please feel free to contact us at editor@ijimds.org.")
                ->line("")
                ->line("Thank you once again for joining our reviewer community. We look forward to your valuable contributions.")
                ->line("")
                ->salutation("Best regards,\n\nEditorial Office\nInternational Journal of Intelligent Management and Data Systems\nEmail: editor@ijimds.org\nWebsite: https://www.ijimds.org");
        }
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'user_id' => $this->user->id,
            'role' => $this->role,
            'message' => "New {$this->role} registration: {$this->user->name}",
        ];
    }
} 