<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MailRecipient;
use App\Models\MailTrackingEvent;
use Illuminate\Support\Facades\Log;

class MailTrackingController extends Controller
{
    /**
     * Track email open via pixel
     */
    public function trackPixel(Request $request, $token)
    {
        try {
            $recipient = MailRecipient::where('tracking_token', $token)->first();
            
            if (!$recipient) {
                Log::warning('Invalid tracking token', ['token' => $token]);
                return $this->createTrackingPixel();
            }

            // Check if already opened
            if ($recipient->status !== 'opened') {
                $recipient->update([
                    'status' => 'opened',
                    'opened_at' => now()
                ]);

                // Create tracking event
                $recipient->trackingEvents()->create([
                    'event_type' => 'opened',
                    'event_data' => [
                        'campaign_id' => $recipient->campaign_id,
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent()
                    ],
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);

                // Update campaign statistics
                $recipient->campaign()->increment('opened_count');
            }

            return $this->createTrackingPixel();

        } catch (\Exception $e) {
            Log::error('Error tracking email open', [
                'token' => $token,
                'error' => $e->getMessage()
            ]);
            return $this->createTrackingPixel();
        }
    }

    /**
     * Track email click
     */
    public function trackClick(Request $request, $token)
    {
        try {
            $recipient = MailRecipient::where('tracking_token', $token)->first();
            
            if (!$recipient) {
                Log::warning('Invalid tracking token for click', ['token' => $token]);
                return redirect()->away($request->get('url', '/'));
            }

            // Update recipient status if not already clicked
            if ($recipient->status !== 'clicked') {
                $recipient->update([
                    'status' => 'clicked',
                    'clicked_at' => now()
                ]);

                // Create tracking event
                $recipient->trackingEvents()->create([
                    'event_type' => 'clicked',
                    'event_data' => [
                        'campaign_id' => $recipient->campaign_id,
                        'clicked_url' => $request->get('url'),
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent()
                    ],
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);

                // Update campaign statistics
                $recipient->campaign()->increment('clicked_count');
            }

            // Redirect to the original URL
            return redirect()->away($request->get('url', '/'));

        } catch (\Exception $e) {
            Log::error('Error tracking email click', [
                'token' => $token,
                'error' => $e->getMessage()
            ]);
            return redirect()->away($request->get('url', '/'));
        }
    }

    /**
     * Track email delivery (webhook from mail service)
     */
    public function trackDelivery(Request $request)
    {
        try {
            $token = $request->input('token');
            $recipient = MailRecipient::where('tracking_token', $token)->first();
            
            if (!$recipient) {
                Log::warning('Invalid tracking token for delivery', ['token' => $token]);
                return response()->json(['success' => false]);
            }

            // Update recipient status
            if ($recipient->status === 'sent') {
                $recipient->update([
                    'status' => 'delivered',
                    'delivered_at' => now()
                ]);

                // Create tracking event
                $recipient->trackingEvents()->create([
                    'event_type' => 'delivered',
                    'event_data' => [
                        'campaign_id' => $recipient->campaign_id,
                        'delivery_data' => $request->all()
                    ]
                ]);

                // Update campaign statistics
                $recipient->campaign()->increment('delivered_count');
            }

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            Log::error('Error tracking email delivery', [
                'request_data' => $request->all(),
                'error' => $e->getMessage()
            ]);
            return response()->json(['success' => false]);
        }
    }

    /**
     * Track email bounce (webhook from mail service)
     */
    public function trackBounce(Request $request)
    {
        try {
            $token = $request->input('token');
            $recipient = MailRecipient::where('tracking_token', $token)->first();
            
            if (!$recipient) {
                Log::warning('Invalid tracking token for bounce', ['token' => $token]);
                return response()->json(['success' => false]);
            }

            // Update recipient status
            $recipient->update([
                'status' => 'bounced',
                'error_message' => $request->input('reason', 'Email bounced')
            ]);

            // Create tracking event
            $recipient->trackingEvents()->create([
                'event_type' => 'bounced',
                'event_data' => [
                    'campaign_id' => $recipient->campaign_id,
                    'bounce_reason' => $request->input('reason'),
                    'bounce_data' => $request->all()
                ]
            ]);

            // Update campaign statistics
            $recipient->campaign()->increment('bounced_count');

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            Log::error('Error tracking email bounce', [
                'request_data' => $request->all(),
                'error' => $e->getMessage()
            ]);
            return response()->json(['success' => false]);
        }
    }

    /**
     * Get tracking statistics for a campaign
     */
    public function getCampaignStats(Request $request, $campaignId)
    {
        try {
            $campaign = \App\Models\MailCampaign::findOrFail($campaignId);
            
            $stats = [
                'total_recipients' => $campaign->total_recipients,
                'sent_count' => $campaign->sent_count,
                'delivered_count' => $campaign->delivered_count,
                'opened_count' => $campaign->opened_count,
                'clicked_count' => $campaign->clicked_count,
                'bounced_count' => $campaign->bounced_count,
                'failed_count' => $campaign->failed_count,
                'delivery_rate' => $campaign->delivery_rate,
                'open_rate' => $campaign->open_rate,
                'click_rate' => $campaign->click_rate,
            ];

            return response()->json([
                'success' => true,
                'stats' => $stats
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting campaign stats', [
                'campaign_id' => $campaignId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to get campaign statistics'
            ]);
        }
    }

    /**
     * Get detailed tracking events for a campaign
     */
    public function getCampaignEvents(Request $request, $campaignId)
    {
        try {
            $campaign = \App\Models\MailCampaign::findOrFail($campaignId);
            
            $events = MailTrackingEvent::whereHas('recipient', function($query) use ($campaignId) {
                $query->where('campaign_id', $campaignId);
            })
            ->with(['recipient'])
            ->orderBy('created_at', 'desc')
            ->paginate(50);

            return response()->json([
                'success' => true,
                'events' => $events
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting campaign events', [
                'campaign_id' => $campaignId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to get campaign events'
            ]);
        }
    }

    /**
     * Create a 1x1 transparent GIF pixel
     */
    private function createTrackingPixel()
    {
        $pixel = base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
        
        return response($pixel)
            ->header('Content-Type', 'image/gif')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}
