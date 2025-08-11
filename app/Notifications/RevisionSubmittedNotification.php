<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\SubmissionRevision;

class RevisionSubmittedNotification extends Notification
{
    use Queueable;

    protected $revision;

    /**
     * Create a new notification instance.
     */
    public function __construct(SubmissionRevision $revision)
    {
        $this->revision = $revision;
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
        $referenceNumber = 'EMD-' . str_pad($this->revision->submission->id, 4, '0', STR_PAD_LEFT);
        
        return (new MailMessage)
                    ->subject("Manuscript Revision Submitted - Review Required - {$referenceNumber} <br>")
                    ->line("A corrected version of manuscript {$referenceNumber} has been submitted. <br>")
                    ->line("**Title:** {$this->revision->submission->title} <br>")
                    ->line("**Revision Version:** {$this->revision->version_number} <br>")
                    ->action('Review Revision', route('reviewer.revisions.show', $this->revision->id))
                    ->line(' <br>Thank you for your contribution to the peer review process. <br>');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $referenceNumber = 'EMD-' . str_pad($this->revision->submission->id, 4, '0', STR_PAD_LEFT);
        
        return [
            'title' => 'Revision Review Required',
            'message' => "Manuscript {$referenceNumber} - Version {$this->revision->version_number} is ready for your review.",
            'action_url' => route('reviewer.revisions.show', $this->revision->id),
            'revision_id' => $this->revision->id,
            'submission_id' => $this->revision->submission_id,
            'version_number' => $this->revision->version_number,
            'type' => 'revision_review'
        ];
    }
}
