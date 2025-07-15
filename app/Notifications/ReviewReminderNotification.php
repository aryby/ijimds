<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\ReviewerSubmissionAssignment;

class ReviewReminderNotification extends Notification implements ShouldQueue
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
        
        // Calculate response deadline (you can customize this logic)
        $responseDeadline = $this->assignment->invited_at->addDays(7)->format('F d, Y');
        
        return (new MailMessage)
            ->subject("Friendly Reminder: Reviewer Invitation for the International Journal of Intelligent Management and Data Systems")
            ->greeting("Dear {$reviewer->name},")
            ->line("I hope this message finds you well.")
            ->line("")
            ->line("I am writing to kindly remind you of our recent invitation to review the manuscript titled:")
            ->line("")
            ->line("**Manuscript Title:** \"{$submission->title}\"")
            ->line("**Manuscript ID:** {$referenceNumber}")
            ->line("")
            ->line("submitted to the International Journal of Intelligent Management and Data Systems.")
            ->line("")
            ->line("We greatly value your expertise in the field and believe your review would provide valuable insights to support the editorial decision. If you are available to review the manuscript, we would be grateful if you could confirm your acceptance by **{$responseDeadline}**. The review itself would ideally be submitted within **14 days** after your confirmation.")
            ->line("")
            ->line("To respond or access the manuscript, please log into the journal's submission system:")
            ->line("")
            ->line("**Reviewer Login Details:**")
            ->line("• **Username:** {$reviewer->email}")
            ->line("• **Password:** Use your existing password")
            ->line("")
            ->line("## Next Steps:")
            ->line("1. Login to your reviewer dashboard at: https://ijimds.org/login")
            ->line("2. Navigate to your assigned submissions")
            ->line("3. Download and review the manuscript")
            ->line("4. Submit your review comments and recommendation")
            ->line("")
            ->action('Login to Review Dashboard', route('reviewer.dashboard'))
            ->line("")
            ->line("We thank you in advance for considering this invitation and for your contribution to the academic community.")
            ->line("")
            ->salutation("Warm regards,\n\nEditorial Office\nInternational Journal of Intelligent Management and Data Systems\nEmail: editor@ijimds.org\nWebsite: https://www.ijimds.org");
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
            'reminder_sent_at' => now(),
            'type' => 'review_reminder',
        ];
    }
} 