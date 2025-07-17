<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Submission;
use Illuminate\Support\Str;

class NewSubmissionReviewerNotification extends Notification implements ShouldQueue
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
        $submission = $this->submission;
        $author = $submission->user;
        $category = $submission->category;
        
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        $appUrl = config('app.url');
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name');
        
        return (new MailMessage)
            ->from($fromAddress, $fromName)
            ->subject("New Submission Available for Review - {$referenceNumber}")
            ->greeting("Dear {$notifiable->name},")
            ->line("A new submission has been received that may be of interest to you as a reviewer.")
            ->line("")
            ->line("**Submission Details:**")
            ->line("• **Title:** {$submission->title}")
            ->line("• **Reference:** {$referenceNumber}")
            ->line("• **Author:** {$author->name}")
            ->line("• **Category:** " . ($category ? $category->name : 'Uncategorized'))
            ->line("• **Submitted:** " . $submission->submission_date->format('F d, Y'))
            ->line("")
            ->line("**Abstract:**")
            ->line(Str::limit($submission->abstract, 200))
            ->line("")
            ->line("If you are interested in reviewing this submission, please contact the editorial team or check your reviewer dashboard for assignment opportunities.")
            ->action('View Submission Details', $appUrl . '/reviewer/dashboard')
            ->line("Thank you for your continued contribution to our journal.")
            ->salutation("Best regards,\nThe Editorial Team");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'New Submission Available',
            'message' => "A new submission '{$this->submission->title}' has been received and may be of interest to you.",
            'submission_id' => $this->submission->id,
            'submission_title' => $this->submission->title,
            'author_name' => $this->submission->user->name,
            'category' => $this->submission->category ? $this->submission->category->name : 'Uncategorized',
            'type' => 'new_submission',
            'action_url' => route('reviewer.dashboard'),
        ];
    }
} 