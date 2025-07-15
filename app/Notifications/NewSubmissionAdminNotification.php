<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Submission;

class NewSubmissionAdminNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $submission;

    /**
     * Create a new notification instance.
     */
    public function __construct(Submission $submission)
    {
        $this->submission = $submission;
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
        $referenceNumber = 'EMD_' . str_pad($this->submission->id, 4, '0', STR_PAD_LEFT);
        
        return (new MailMessage)
            ->subject('New Submission Received - EMD Journal')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('A new submission has been received through the online submission system.')
            ->line('')
            ->line('**Submission Details:**')
            ->line('Reference Number: ' . $referenceNumber)
            ->line('Title: ' . $this->submission->title)
            ->line('Author: ' . $this->submission->user->name)
            ->line('Email: ' . $this->submission->user->email)
            ->line('Category: ' . ($this->submission->category ? $this->submission->category->name : 'N/A'))
            ->line('Submission Date: ' . $this->submission->submission_date->format('M d, Y H:i'))
            ->line('')
            ->line('Please review this submission and take appropriate action.')
            ->action('View Submission', route('admin.submissions.show', $this->submission->id))
            ->line('')
            ->line('Best regards,')
            ->line('International Journal of Intelligent Management and Data Systems System');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'submission_id' => $this->submission->id,
            'title' => $this->submission->title,
            'author_name' => $this->submission->user->name,
            'reference_number' => 'EMD_' . str_pad($this->submission->id, 4, '0', STR_PAD_LEFT),
            'type' => 'new_submission',
        ];
    }
} 