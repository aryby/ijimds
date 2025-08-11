<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailHelper
{
    /**
     * Send email with admin copy
     */
    public static function sendWithAdminCopy($content, $callback, $subject = null, $adminEmail = null)
    {
        $adminEmail = $adminEmail ?: config('mail.admin_copy_email', 'nhicham191@gmail.com');
        
        try {
            // Send original email
            Mail::send([], [], function ($message) use ($content, $callback, $subject) {
                $message->html($content);
                if ($subject) {
                    $message->subject($subject);
                }
                $callback($message);
            });

            // Send copy to admin
            Mail::send([], [], function ($message) use ($content, $subject, $adminEmail) {
                $message->to($adminEmail)
                        ->subject('[ADMIN COPY] ' . ($subject ?: 'Email Notification'))
                        ->html($content)
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });

            return true;
        } catch (\Exception $e) {
            Log::error('EmailHelper::sendWithAdminCopy failed', [
                'error' => $e->getMessage(),
                'subject' => $subject,
                'admin_email' => $adminEmail
            ]);
            return false;
        }
    }

    /**
     * Send HTML email with admin copy
     */
    public static function sendHtmlWithAdminCopy($htmlContent, $to, $subject, $adminEmail = null)
    {
        $adminEmail = $adminEmail ?: config('mail.admin_copy_email', 'nhicham191@gmail.com');
        
        try {
            // Send original email
            Mail::send([], [], function ($message) use ($htmlContent, $to, $subject) {
                $message->to($to)
                        ->subject($subject)
                        ->html($htmlContent)
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });

            // Send copy to admin
            Mail::send([], [], function ($message) use ($htmlContent, $subject, $adminEmail, $to) {
                $adminSubject = '[ADMIN COPY] ' . $subject;
                $adminContent = "
                    <div style='background: #f8f9fa; padding: 20px; border-left: 4px solid #007bff; margin-bottom: 20px;'>
                        <h4 style='color: #007bff; margin: 0 0 10px 0;'>Admin Copy - Email Sent</h4>
                        <p style='margin: 0;'><strong>Original Recipient:</strong> {$to}</p>
                        <p style='margin: 0;'><strong>Subject:</strong> {$subject}</p>
                        <p style='margin: 0;'><strong>Sent:</strong> " . now()->format('Y-m-d H:i:s') . "</p>
                    </div>
                    <div style='border-top: 1px solid #dee2e6; padding-top: 20px;'>
                        <h5 style='color: #6c757d;'>Original Message Content:</h5>
                        {$htmlContent}
                    </div>
                ";
                
                $message->to($adminEmail)
                        ->subject($adminSubject)
                        ->html($adminContent)
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });

            return true;
        } catch (\Exception $e) {
            Log::error('EmailHelper::sendHtmlWithAdminCopy failed', [
                'error' => $e->getMessage(),
                'to' => $to,
                'subject' => $subject,
                'admin_email' => $adminEmail
            ]);
            return false;
        }
    }

    /**
     * Send HTML email without admin copy
     */
    public static function sendHtmlWithoutAdminCopy($htmlContent, $to, $subject, $adminEmail = null)
    {
        $adminEmail = $adminEmail ?: config('mail.admin_copy_email', 'nhicham191@gmail.com');
        
        try {
            // Send original email
            Mail::send([], [], function ($message) use ($htmlContent, $to, $subject) {
                $message->to($to)
                        ->subject($subject)
                        ->html($htmlContent)
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });

            // Send copy to admin
            /* Mail::send([], [], function ($message) use ($htmlContent, $subject, $adminEmail, $to) {
                $adminSubject = '[ADMIN COPY] ' . $subject;
                $adminContent = "
                    <div style='background: #f8f9fa; padding: 20px; border-left: 4px solid #007bff; margin-bottom: 20px;'>
                        <h4 style='color: #007bff; margin: 0 0 10px 0;'>Admin Copy - Email Sent</h4>
                        <p style='margin: 0;'><strong>Original Recipient:</strong> {$to}</p>
                        <p style='margin: 0;'><strong>Subject:</strong> {$subject}</p>
                        <p style='margin: 0;'><strong>Sent:</strong> " . now()->format('Y-m-d H:i:s') . "</p>
                    </div>
                    <div style='border-top: 1px solid #dee2e6; padding-top: 20px;'>
                        <h5 style='color: #6c757d;'>Original Message Content:</h5>
                        {$htmlContent}
                    </div>
                ";
                
                $message->to($adminEmail)
                        ->subject($adminSubject)
                        ->html($adminContent)
                        ->from(config('mail.from.address'), config('mail.from.name'));
            }); */

            return true;
        } catch (\Exception $e) {
            Log::error('EmailHelper::sendHtmlWithAdminCopy failed', [
                'error' => $e->getMessage(),
                'to' => $to,
                'subject' => $subject,
                'admin_email' => $adminEmail
            ]);
            return false;
        }
    }
    /**
     * Send simple text email
     */
    public static function sendSimpleEmail($to, $subject, $content)
    {
        try {
            Mail::send([], [], function ($message) use ($to, $subject, $content) {
                $message->to($to)
                        ->subject($subject)
                        ->html($content)
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });

            return true;
        } catch (\Exception $e) {
            Log::error('EmailHelper::sendSimpleEmail failed', [
                'error' => $e->getMessage(),
                'to' => $to,
                'subject' => $subject
            ]);
            return false;
        }
    }

    /**
     * Convert plain text to HTML
     */
    public static function textToHtml($text)
    {
        // Convert markdown-style formatting to HTML
        $html = htmlspecialchars($text);
        $html = preg_replace('/^# (.+)$/m', '<h1>$1</h1>', $html);
        $html = preg_replace('/^## (.+)$/m', '<h2>$1</h2>', $html);
        $html = preg_replace('/^### (.+)$/m', '<h3>$1</h3>', $html);
        $html = preg_replace('/^\- (.+)$/m', '<li>$1</li>', $html);
        $html = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $html);
        $html = preg_replace('/\*(.+?)\*/s', '<em>$1</em>', $html);
        $html = nl2br($html);
        
        // Wrap list items in ul tags
        $html = preg_replace('/(<li>.*<\/li>)/s', '<ul>$1</ul>', $html);
        
        return "<div style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>{$html}</div>";
    }

    /**
     * Send template-based emails using EmailTemplate
     */
    public static function sendTemplateEmail($template, $to, $subject, $adminEmail = null)
    {
        return self::sendHtmlWithAdminCopy($template, $to, $subject, $adminEmail);
    }

    /**
     * Send user registration email using template
     */
    public static function sendUserRegistrationEmail($user, $password = null, $adminEmail = null)
    {
        if ($user->role === 'reviewer') {
            return self::sendReviewerRegistrationEmail($user, $password, $adminEmail);
        }
        return self::sendAuthorRegistrationEmail($user, $adminEmail);
    }

    /**
     * Send submission confirmation email using template
     */
    public static function sendSubmissionConfirmationEmail($submission, $adminEmail = null)
    {
        return self::sendSubmissionAcknowledgmentEmail($submission, $adminEmail);
    }

    /**
     * Send reviewer assignment email using template
     */
    public static function sendReviewerAssignmentEmail($assignment, $adminEmail = null)
    {
        return self::sendReviewerInvitationEmail($assignment, $adminEmail);
    }

    /**
     * Send reviewer feedback email using template
     */
    public static function sendReviewerFeedbackEmail($submission, $assignment, $adminEmail = null)
    {
        return self::sendReviewCompletionEmail($assignment, $adminEmail);
    }

    /**
     * Send admin new submission notification using template
     */
    public static function sendAdminNewSubmissionEmail($submission, $adminEmail = null)
    {
        $template = EmailTemplate::adminNewSubmission($submission);
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        $subject = "New Submission - Manuscript ID {$referenceNumber}";
        
        $adminEmails = $adminEmail ? [$adminEmail] : \App\Models\User::where('role', 'admin')->pluck('email')->toArray();
        
        $success = true;
        foreach ($adminEmails as $email) {
            if (!self::sendTemplateEmail($template, $email, $subject)) {
                $success = false;
            }
        }
        
        return $success;
    }

    /**
     * Send password reset email using template
     */
    public static function sendPasswordResetEmail($user, $token, $adminEmail = null)
    {
        $template = EmailTemplate::passwordReset($user, $token);
        $subject = 'Password Reset Request - IJEMD';
        
        return self::sendTemplateEmail($template, $user->email, $subject, $adminEmail);
    }

    /**
     * Send author registration email using template
     */
    public static function sendAuthorRegistrationEmail($user, $adminEmail = null)
    {
        $template = EmailTemplate::authorRegistration($user);
        $subject = 'Author Registration Successful – International Journal of Intelligent Management and Data Systems';
        
        return self::sendTemplateEmail($template, $user->email, $subject, $adminEmail);
    }

    /**
     * Send reviewer registration email using template
     */
    public static function sendReviewerRegistrationEmail($user, $password, $adminEmail = null)
    {
        $template = EmailTemplate::reviewerRegistration($user, $password);
        $subject = 'Reviewer Registration Successful – International Journal of Intelligent Management and Data Systems';
        
        return self::sendTemplateEmail($template, $user->email, $subject, $adminEmail);
    }

    /**
     * Send reviewer invitation email using template
     */
    public static function sendReviewerInvitationEmail($assignment, $adminEmail = null)
    {
        // Check if this is a new reviewer (has password)
        if (isset($assignment->password) && $assignment->password) {
            // Use new reviewer assignment template for new users
            $template = EmailTemplate::newReviewerAssignment($assignment, $assignment->password);
            $submission = $assignment->submission;
            $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
            $subject = "Reviewer Account Created & Manuscript Assigned - {$referenceNumber}";
        } else {
            // Use regular invitation template for existing users
            $template = EmailTemplate::reviewerInvitation($assignment);
            $submission = $assignment->submission;
            $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
            $subject = "Invitation to Review Manuscript for the International Journal of Intelligent Management and Data Systems - {$referenceNumber}";
        }
        
        return self::sendTemplateEmail($template, $assignment->reviewer->email, $subject, $adminEmail);
    }

    /**
     * Send review completion confirmation email using template
     */
    public static function sendReviewCompletionEmail($assignment, $adminEmail = null)
    {
        $template = EmailTemplate::reviewCompletion($assignment);
        $submission = $assignment->submission;
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        $subject = "Confirmation of Completed Review – International Journal of Intelligent Management and Data Systems - {$referenceNumber}";
        
        return self::sendTemplateEmail($template, $assignment->reviewer->email, $subject, $adminEmail);
    }

    /**
     * Send review reminder email using template
     */
    public static function sendReviewReminderEmail($assignment, $adminEmail = null)
    {
        $template = EmailTemplate::reviewReminder($assignment);
        $submission = $assignment->submission;
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        $subject = "Friendly Reminder: Reviewer Invitation for the International Journal of Intelligent Management and Data Systems - {$referenceNumber}";
        
        return self::sendTemplateEmail($template, $assignment->reviewer->email, $subject, $adminEmail);
    }

    /**
     * Send submission acknowledgment email using template
     */
    public static function sendSubmissionAcknowledgmentEmail($submission, $adminEmail = null)
    {
        $template = EmailTemplate::submissionAcknowledgment($submission);
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        $subject = "Acknowledgment of Submission – Manuscript ID {$referenceNumber}";
        
        return self::sendTemplateEmail($template, $submission->user->email, $subject, $adminEmail);
    }

    /**
     * Send revision notification email using template
     */
    public static function sendRevisionNotificationEmail($revision, $reviewer, $adminEmail = null)
    {
        $template = EmailTemplate::revisionNotification($revision, $reviewer);
        $submission = $revision->submission;
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        $subject = "Manuscript Revision Submitted - Review Required - {$referenceNumber}";
        
        return self::sendHtmlWithAdminCopy($template, $reviewer->email, $subject, $adminEmail);
    }
} 