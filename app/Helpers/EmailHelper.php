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
} 