<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Submission;

class SubmissionConfirmationNotification extends Notification implements ShouldQueue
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
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $referenceNumber = 'EMD_' . str_pad($this->submission->id, 4, '0', STR_PAD_LEFT);
        $appUrl = config('app.url');
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name');

        return (new MailMessage)
            ->from($fromAddress, $fromName)
            ->subject('Submission Confirmation - International Journal of Intelligent Management and Data Systems ')
            ->greeting('Dear ' . $this->submission->user->name . ',')
            ->line('Thanks for your interest in International Journal of Intelligent Management and Data Systems .')
            ->line('Paper Title: ' . $this->submission->title)
            ->line('We appreciate your submission to the International Journal of Intelligent Management and Data Systems  (EMD).')
            ->line('Your paper has been successfully received through our online submission system.')
            ->line('Our editorial team is diligently checking your work, and we will notify you promptly via email once the evaluation process is complete.')
            ->line('Should you have any inquiries or need further assistance, please don\'t hesitate to contact us. Feel free to refer to the reference number (' . $referenceNumber . ') in any correspondence for a quicker response.')
            ->line('')
            ->line('Best regards,')
            ->line('The Editorial Office')
            ->line('International Journal of Intelligent Management and Data Systems ')
            ->line('Website: ' . $appUrl)
            ->line('Email: ' . $fromAddress);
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
            'reference_number' => 'EMD_' . str_pad($this->submission->id, 4, '0', STR_PAD_LEFT),
        ];
    }
} 