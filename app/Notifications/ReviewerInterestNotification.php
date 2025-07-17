<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Submission;
use App\Models\User;

class ReviewerInterestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $submission;
    public $reviewer;

    /**
     * Create a new notification instance.
     */
    public function __construct(Submission $submission, User $reviewer)
    {
        $this->submission = $submission;
        $this->reviewer = $reviewer;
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
        $submission = $this->submission;
        $reviewer = $this->reviewer;
        $author = $submission->user;
        
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        $appUrl = config('app.url');
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name');
        
        return (new MailMessage)
            ->from($fromAddress, $fromName)
            ->subject("Reviewer Interest in Submission - {$referenceNumber}")
            ->greeting("Dear {$notifiable->name},")
            ->line("A reviewer has expressed interest in reviewing a submission.")
            ->line("")
            ->line("**Submission Details:**")
            ->line("• **Title:** {$submission->title}")
            ->line("• **Reference:** {$referenceNumber}")
            ->line("• **Author:** {$author->name}")
            ->line("• **Category:** " . ($submission->category ? $submission->category->name : 'Uncategorized'))
            ->line("")
            ->line("**Reviewer Details:**")
            ->line("• **Name:** {$reviewer->name}")
            ->line("• **Email:** {$reviewer->email}")
            ->line("• **Specialization:** " . ($reviewer->specialization ?? 'Not specified'))
            ->line("")
            ->line("You can assign this reviewer to the submission through the admin dashboard.")
            ->action('View Submission', $appUrl . '/admin/submissions/' . $submission->id . '/edit')
            ->line("Thank you for managing the review process.")
            ->salutation("Best regards,\nThe IJIMDS System");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Reviewer Interest in Submission',
            'message' => "Reviewer {$this->reviewer->name} has expressed interest in reviewing '{$this->submission->title}'.",
            'submission_id' => $this->submission->id,
            'submission_title' => $this->submission->title,
            'reviewer_id' => $this->reviewer->id,
            'reviewer_name' => $this->reviewer->name,
            'type' => 'reviewer_interest',
            'action_url' => route('admin.submissions.edit', $this->submission->id),
        ];
    }
} 