<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactAnsweredNotification extends Notification
{
    use Queueable;

    protected $contact;
    protected $answer;

    /**
     * Create a new notification instance.
     */
    public function __construct($contact, $answer)
    {
        $this->contact = $contact;
        $this->answer = $answer;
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
        return (new MailMessage)
            ->greeting('Hello ' . $this->contact->name . ',')
            ->subject('Your Contact Message Has Been Answered')
            ->line('Thank you for reaching out to us. Here is our response to your message:')
            ->line('---')
            ->line('**Your Message:**')
            ->line($this->contact->message)
            ->line('---')
            ->line('**Our Answer:**')
            ->line($this->answer->answer)
            ->line('---')
            ->line('If you have further questions, feel free to reply to this email.')
            ->salutation('Best regards,\nThe Editorial Team');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'contact_id' => $this->contact->id,
            'contact_name' => $this->contact->name,
            'contact_email' => $this->contact->email,
            'subject' => $this->contact->subject,
            'answer' => $this->answer->answer,
            'answered_by' => $this->answer->admin->name ?? 'Admin',
            'answered_at' => $this->answer->created_at,
        ];
    }
}
