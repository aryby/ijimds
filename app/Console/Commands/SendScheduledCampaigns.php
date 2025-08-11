<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MailCampaign;
use App\Helpers\EmailHelper;
use Illuminate\Support\Facades\Log;

class SendScheduledCampaigns extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'campaigns:send-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send scheduled mail campaigns that are due';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for scheduled campaigns...');

        // Find campaigns that are scheduled and due to be sent
        $scheduledCampaigns = MailCampaign::where('status', 'scheduled')
            ->where('scheduled_at', '<=', now())
            ->where('total_recipients', '>', 0)
            ->get();

        if ($scheduledCampaigns->isEmpty()) {
            $this->info('No scheduled campaigns are due to be sent.');
            return 0;
        }

        $this->info("Found {$scheduledCampaigns->count()} scheduled campaign(s) to send.");

        foreach ($scheduledCampaigns as $campaign) {
            $this->info("Processing campaign: {$campaign->name} (ID: {$campaign->id})");
            
            try {
                // Update campaign status to sending
                $campaign->update(['status' => 'sending']);

                // Get pending recipients
                $recipients = $campaign->recipients()->pending()->get();
                
                $sentCount = 0;
                $failedCount = 0;

                $this->info("Sending to {$recipients->count()} recipients...");

                foreach ($recipients as $recipient) {
                    try {
                        $this->sendEmailToRecipient($campaign, $recipient);
                        $sentCount++;
                        
                        // Update recipient status
                        $recipient->update([
                            'status' => 'sent',
                            'sent_at' => now()
                        ]);

                        // Create tracking event
                        $recipient->trackingEvents()->create([
                            'event_type' => 'sent',
                            'event_data' => ['campaign_id' => $campaign->id]
                        ]);

                    } catch (\Exception $e) {
                        $failedCount++;
                        
                        // Update recipient status
                        $recipient->update([
                            'status' => 'failed',
                            'error_message' => $e->getMessage()
                        ]);

                        // Create tracking event
                        $recipient->trackingEvents()->create([
                            'event_type' => 'failed',
                            'event_data' => [
                                'campaign_id' => $campaign->id,
                                'error' => $e->getMessage()
                            ]
                        ]);

                        Log::error('Failed to send scheduled campaign email', [
                            'campaign_id' => $campaign->id,
                            'recipient_id' => $recipient->id,
                            'error' => $e->getMessage()
                        ]);
                    }

                    // Add small delay to avoid overwhelming the mail server
                    usleep(100000); // 0.1 second delay
                }

                // Update campaign statistics
                $campaign->update([
                    'status' => 'sent',
                    'sent_count' => $sentCount,
                    'failed_count' => $failedCount,
                    'sent_at' => now()
                ]);

                $this->info("✅ Campaign sent successfully! Sent: {$sentCount}, Failed: {$failedCount}");

            } catch (\Exception $e) {
                // Reset campaign status on error
                $campaign->update(['status' => 'scheduled']);
                
                Log::error('Failed to send scheduled campaign', [
                    'campaign_id' => $campaign->id,
                    'error' => $e->getMessage()
                ]);

                $this->error("❌ Failed to send campaign: {$e->getMessage()}");
            }
        }

        $this->info('Scheduled campaign processing completed.');
        return 0;
    }

    /**
     * Send email to a specific recipient
     */
    private function sendEmailToRecipient($campaign, $recipient)
    {
        // Personalize content
        $personalizedContent = $this->personalizeContent($campaign->content, $recipient);
        
        // Add tracking pixel
        $trackedContent = $this->addTrackingToHtml($personalizedContent, $recipient->tracking_token);
        
        // Send email
        $success = EmailHelper::sendSimpleEmail(
            $recipient->email,
            $campaign->subject,
            $trackedContent
        );

        if (!$success) {
            throw new \Exception('Failed to send email via EmailHelper');
        }
    }

    /**
     * Personalize content with recipient data
     */
    private function personalizeContent($content, $recipient)
    {
        $replacements = [
            '{name}' => $recipient->name ?: $recipient->email,
            '{email}' => $recipient->email,
            '{first_name}' => $recipient->name ? explode(' ', $recipient->name)[0] : '',
            '{last_name}' => $recipient->name ? (count(explode(' ', $recipient->name)) > 1 ? end(explode(' ', $recipient->name)) : '') : '',
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $content);
    }

    /**
     * Add tracking pixel to HTML content
     */
    private function addTrackingToHtml($content, $trackingToken)
    {
        $trackingPixel = "<img src='" . route('mail.tracking.pixel', $trackingToken) . "' width='1' height='1' style='display:none;' />";
        
        // Add tracking pixel before closing body tag, or at the end if no body tag
        if (strpos($content, '</body>') !== false) {
            return str_replace('</body>', $trackingPixel . '</body>', $content);
        } else {
            return $content . $trackingPixel;
        }
    }
} 