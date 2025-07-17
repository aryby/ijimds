<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\SubmissionCorrection;

class CorrectionSubmittedNotification extends Notification
{
    use Queueable;

    protected $correction;

    /**
     * Create a new notification instance.
     */
    public function __construct(SubmissionCorrection $correction)
    {
        $this->correction = $correction;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $referenceNumber = 'EMD-' . str_pad($this->correction->submission->id, 4, '0', STR_PAD_LEFT);
        
        return (new MailMessage)
                    ->subject("Manuscript Correction Submitted - Review Required - {$referenceNumber}")
                    ->line("A corrected version of manuscript {$referenceNumber} has been submitted.")
                    ->line("**Title:** {$this->correction->submission->title}")
                    ->line("**Correction Version:** {$this->correction->version_number}")
                    ->action('Review Correction', route('reviewer.corrections.show', $this->correction->id))
                    ->line('Thank you for your contribution to the peer review process.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $referenceNumber = 'EMD-' . str_pad($this->correction->submission->id, 4, '0', STR_PAD_LEFT);
        
        return [
            'title' => 'Correction Review Required',
            'message' => "Manuscript {$referenceNumber} - Version {$this->correction->version_number} is ready for your review.",
            'action_url' => route('reviewer.corrections.show', $this->correction->id),
            'correction_id' => $this->correction->id,
            'submission_id' => $this->correction->submission_id,
            'version_number' => $this->correction->version_number,
            'type' => 'correction_review'
        ];
    }
}
