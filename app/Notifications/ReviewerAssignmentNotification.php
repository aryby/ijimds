<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\ReviewerSubmissionAssignment;

class ReviewerAssignmentNotification extends Notification implements ShouldQueue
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
        $editor = $this->assignment->editor;
        
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        $appUrl = config('app.url');
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name');
        
        $acceptUrl = route('reviewer.assignment.accept', [
            'assignment' => $this->assignment->id,
            'token' => $this->generateAcceptToken()
        ]);
        
        $declineUrl = route('reviewer.assignment.decline', [
            'assignment' => $this->assignment->id,
            'token' => $this->generateDeclineToken()
        ]);

        return (new MailMessage)
            ->from($fromAddress, $fromName)
            ->subject("Invitation to Review Manuscript for the International Journal of Intelligent Management and Data Systems")
            ->greeting("Dear " . ($reviewer->name ? 'Dr./Prof. ' . $reviewer->name : 'Reviewer') . ",")
            ->line("I hope this message finds you well.")
            ->line("")
            ->line("On behalf of the Editorial Board of the International Journal of Intelligent Management and Data Systems, I am pleased to invite you to review a manuscript that has been submitted for possible publication in our journal.")
            ->line("")
            ->line("**Manuscript Title:** \"{$submission->title}\"")
            ->line("**Manuscript ID:** {$referenceNumber}")
            ->line("")
            ->line("**Abstract:**")
            ->line($submission->abstract)
            ->line("")
            ->line("Given your expertise, we believe you would provide valuable insights and constructive feedback to ensure the quality and relevance of the research.")
            ->line("")
            ->line("Should you accept this invitation, we kindly ask that you complete your review within **14 days** from the date of acceptance.")
            ->line("")
            ->line("To respond to this invitation and access the manuscript, please log into our submission system:")
            ->line("")
            ->line("**Reviewer Login Details:**")
            ->line("• **Username:** {$reviewer->email}")
            ->line("• **Password:** Use your existing password")
            ->line("")
            ->line("## Next Steps:")
            ->line("1. Login to your reviewer dashboard at: " . route('reviewer.dashboard'))
            ->line("2. Navigate to your assigned submissions")
            ->line("3. Download and review the manuscript")
            ->line("4. Submit your review comments and recommendation")
            ->line("")
            ->action('Login to Review Dashboard', route('reviewer.dashboard'))
            ->line("")
            ->line("We appreciate your time and dedication to supporting scholarly publishing, and we hope you will be able to assist us in this important process.")
            ->line("")
            ->line("Please don't hesitate to contact us if you have any questions or require further information.")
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
            'editor_name' => $this->assignment->editor->name,
            'invited_at' => $this->assignment->invited_at,
            'review_due_at' => $this->assignment->review_due_at,
            'type' => 'reviewer_assignment',
        ];
    }

    /**
     * Generate a secure token for accepting the assignment
     */
    private function generateAcceptToken(): string
    {
        return hash('sha256', $this->assignment->id . 'accept' . $this->assignment->reviewer_id . config('app.key'));
    }

    /**
     * Generate a secure token for declining the assignment
     */
    private function generateDeclineToken(): string
    {
        return hash('sha256', $this->assignment->id . 'decline' . $this->assignment->reviewer_id . config('app.key'));
    }
} 