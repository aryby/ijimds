<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\ReviewerSubmissionAssignment;

class ReviewCompletionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $assignment;

    /**
     * Create a new notification instance.
     */
    public function __construct(ReviewerSubmissionAssignment $assignment)
    {
        $this->assignment = $assignment;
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
        $submission = $this->assignment->submission;
        $reviewer = $this->assignment->reviewer;
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        
        return (new MailMessage)
            ->subject("Confirmation of Completed Review – International Journal of Intelligent Management and Data Systems")
            ->greeting("Dear {$reviewer->name},")
            ->line("We would like to extend our sincere appreciation for your valuable contribution to the peer review process of the International Journal of Intelligent Management and Data Systems. This is to confirm that your review for the manuscript titled:")
            ->line("")
            ->line("**Manuscript Title:** \"{$submission->title}\"")
            ->line("**Manuscript ID:** {$referenceNumber}")
            ->line("")
            ->line("has been successfully received and marked as complete in our editorial system.")
            ->line("")
            ->line("Your expert insights and constructive feedback are instrumental in maintaining the quality and integrity of our publication. We truly appreciate the time and effort you devoted to this task.")
            ->line("")
            ->line("If you have any questions or would like to access your completed review, you may log in to your account at: https://www.ijimds.org/login")
            ->line("")
            ->action('Access Your Account', route('reviewer.dashboard'))
            ->line("")
            ->line("Once again, thank you for your valuable service to the academic community.")
            ->line("")
            ->salutation("With kind regards\n\nEditorial Office\nInternational Journal of Intelligent Management and Data Systems\nEmail: editor@ijimds.org\nWebsite: https://www.ijimds.org");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'assignment_id' => $this->assignment->id,
            'submission_id' => $this->assignment->submission_id,
            'submission_title' => $this->assignment->submission->title,
            'reviewer_name' => $this->assignment->reviewer->name,
            'completed_at' => $this->assignment->updated_at,
            'type' => 'review_completion',
        ];
    }
} 