<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MailCampaign;
use App\Models\MailRecipient;
use App\Models\Doctor;
use App\Models\User;
use App\Helpers\EmailHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MailCampaignController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = MailCampaign::with('creator');
        
        // Search by name or subject
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        $campaigns = $query->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.mail-campaigns.index', compact('campaigns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.mail-campaigns.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Debug: Log the incoming request data
        \Log::info('Mail Campaign Create Request', [
            'all_data' => $request->all(),
            'content_length' => strlen($request->input('content', '')),
            'content_preview' => substr($request->input('content', ''), 0, 100)
        ]);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'content' => 'required|string|min:1',
            'type' => 'required|in:news,offer,announcement,custom',
            'recipient_type' => 'required|in:doctors,users,all',
            'scheduled_at' => 'nullable|date|after:now',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['status'] = $request->scheduled_at ? 'scheduled' : 'draft';

        $campaign = MailCampaign::create($validated);

        return redirect()->route('admin.mail-campaigns.show', $campaign)
            ->with('success', 'Campaign created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $campaign = MailCampaign::with(['creator', 'recipients'])->findOrFail($id);
        
        // Get statistics
        $stats = [
            'total' => $campaign->recipients()->count(),
            'pending' => $campaign->recipients()->where('status', 'pending')->count(),
            'sent' => $campaign->recipients()->where('status', 'sent')->count(),
            'delivered' => $campaign->recipients()->where('status', 'delivered')->count(),
            'opened' => $campaign->recipients()->where('status', 'opened')->count(),
            'clicked' => $campaign->recipients()->where('status', 'clicked')->count(),
            'bounced' => $campaign->recipients()->where('status', 'bounced')->count(),
            'failed' => $campaign->recipients()->where('status', 'failed')->count(),
        ];
        
        return view('admin.mail-campaigns.show', compact('campaign', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $campaign = MailCampaign::findOrFail($id);
        
        // Only allow editing if campaign hasn't been sent
        if ($campaign->status === 'sent') {
            return redirect()->route('admin.mail-campaigns.show', $campaign)
                ->with('error', 'Cannot edit a sent campaign.');
        }
        
        return view('admin.mail-campaigns.edit', compact('campaign'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $campaign = MailCampaign::findOrFail($id);
        
        // Only allow updating if campaign hasn't been sent
        if ($campaign->status === 'sent') {
            return redirect()->route('admin.mail-campaigns.show', $campaign)
                ->with('error', 'Cannot update a sent campaign.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'content' => 'required|string|min:1',
            'type' => 'required|in:news,offer,announcement,custom',
            'recipient_type' => 'required|in:doctors,users,all',
            'scheduled_at' => 'nullable|date|after:now',
        ]);

        $validated['status'] = $request->scheduled_at ? 'scheduled' : 'draft';
        
        $campaign->update($validated);

        return redirect()->route('admin.mail-campaigns.show', $campaign)
            ->with('success', 'Campaign updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $campaign = MailCampaign::findOrFail($id);
        
        // Only allow deletion if campaign hasn't been sent
        if ($campaign->status === 'sent') {
            return redirect()->route('admin.mail-campaigns.index')
                ->with('error', 'Cannot delete a sent campaign.');
        }
        
        $campaign->delete();

        return redirect()->route('admin.mail-campaigns.index')
            ->with('success', 'Campaign deleted successfully!');
    }

    /**
     * Prepare campaign recipients
     */
    public function prepareRecipients(Request $request, string $id)
    {
        $campaign = MailCampaign::findOrFail($id);
        
        // Allow preparing if campaign is in draft or scheduled status
        if (!in_array($campaign->status, ['draft', 'scheduled'])) {
            return response()->json([
                'success' => false,
                'message' => 'Can only prepare recipients for draft or scheduled campaigns.'
            ]);
        }

        try {
            DB::beginTransaction();

            // Clear existing recipients
            $campaign->recipients()->delete();

            // Get recipients based on type
            $recipients = $this->getRecipientsByType($campaign->recipient_type);
            
            // Create recipient records
            $recipientData = [];
            foreach ($recipients as $recipient) {
                $recipientData[] = [
                    'campaign_id' => $campaign->id,
                    'email' => $recipient->email,
                    'name' => $recipient->name ?? $recipient->full_name ?? '',
                    'recipient_type' => $campaign->recipient_type === 'doctors' ? 'doctor' : 'user',
                    'recipient_id' => $recipient->id,
                    'status' => 'pending',
                    'tracking_token' => Str::random(32),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // Insert in chunks to avoid memory issues
            foreach (array_chunk($recipientData, 1000) as $chunk) {
                MailRecipient::insert($chunk);
            }

            // Update campaign with recipient count and status
            $updateData = ['total_recipients' => count($recipients)];
            
            // If campaign was scheduled, change status to draft since it's no longer scheduled
            if ($campaign->status === 'scheduled') {
                $updateData['status'] = 'draft';
                $updateData['scheduled_at'] = null; // Clear the scheduled time
            }
            
            $campaign->update($updateData);

            DB::commit();

            $statusMessage = '';
            if (isset($updateData['status']) && $updateData['status'] === 'draft') {
                $statusMessage = ' Campaign status changed from scheduled to draft.';
            }
            
            return response()->json([
                'success' => true,
                'message' => "Prepared {$campaign->total_recipients} recipients for the campaign." . $statusMessage,
                'recipient_count' => $campaign->total_recipients,
                'status_changed' => isset($updateData['status'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to prepare campaign recipients', [
                'campaign_id' => $campaign->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to prepare recipients: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Send campaign
     */
    public function send(Request $request, string $id)
    {
        $campaign = MailCampaign::findOrFail($id);
        
        // Validate campaign can be sent
        if ($campaign->status === 'sent') {
            return response()->json([
                'success' => false,
                'message' => 'Campaign has already been sent.'
            ]);
        }

        if ($campaign->total_recipients === 0) {
            return response()->json([
                'success' => false,
                'message' => 'No recipients prepared for this campaign.'
            ]);
        }

        try {
            // Update campaign status to sending
            $campaign->update(['status' => 'sending']);

            // Get pending recipients
            $recipients = $campaign->recipients()->pending()->get();
            
            $sentCount = 0;
            $failedCount = 0;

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

                    Log::error('Failed to send campaign email', [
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

            return response()->json([
                'success' => true,
                'message' => "Campaign sent successfully! Sent: {$sentCount}, Failed: {$failedCount}",
                'sent_count' => $sentCount,
                'failed_count' => $failedCount
            ]);

        } catch (\Exception $e) {
            // Reset campaign status on error
            $campaign->update(['status' => 'draft']);
            
            Log::error('Failed to send campaign', [
                'campaign_id' => $campaign->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to send campaign: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Send test email
     */
    public function sendTest(Request $request, string $id)
    {
        $campaign = MailCampaign::findOrFail($id);
        $testEmail = $request->input('test_email', auth()->user()->email);

        try {
            // Create a temporary recipient for testing
            $testRecipient = new MailRecipient([
                'campaign_id' => $campaign->id,
                'email' => $testEmail,
                'name' => 'Test Recipient',
                'recipient_type' => 'user',
                'status' => 'pending',
                'tracking_token' => Str::random(32),
            ]);

            $this->sendEmailToRecipient($campaign, $testRecipient);

            return response()->json([
                'success' => true,
                'message' => "Test email sent to {$testEmail}"
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send test email', [
                'campaign_id' => $campaign->id,
                'test_email' => $testEmail,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to send test email: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get recipients based on campaign type
     */
    private function getRecipientsByType($recipientType)
    {
        switch ($recipientType) {
            case 'doctors':
                return Doctor::active()->get();
            case 'users':
                return User::where('role', '!=', 'admin')->get();
            case 'all':
                $doctors = Doctor::active()->get();
                $users = User::where('role', '!=', 'admin')->get();
                return $doctors->concat($users);
            default:
                return collect();
        }
    }

    /**
     * Send email to a specific recipient
     */
    private function sendEmailToRecipient($campaign, $recipient)
    {
        // Personalize content
        $personalizedContent = $this->personalizeContent($campaign->content, $recipient);
        $personalizedSubject = $this->personalizeContent($campaign->subject, $recipient);

        // Check if content contains HTML
        $isHtml = strip_tags($personalizedContent) !== $personalizedContent;

        if ($isHtml) {
            // Send as HTML email with tracking
            $trackedContent = $this->addTrackingToHtml($personalizedContent, $recipient->tracking_token);
            EmailHelper::sendHtmlWithoutAdminCopy($trackedContent, $recipient->email, $personalizedSubject);
        } else {
            // Send as plain text email
            EmailHelper::sendSimpleEmail($recipient->email, $personalizedSubject, $personalizedContent);
        }
    }

    /**
     * Personalize content with recipient data
     */
    private function personalizeContent($content, $recipient)
    {
        $replacements = [
            '{name}' => $recipient->name,
            '{email}' => $recipient->email,
            '{first_name}' => $recipient->recipient && method_exists($recipient->recipient, 'first_name') ? $recipient->recipient->first_name : '',
            '{last_name}' => $recipient->recipient && method_exists($recipient->recipient, 'last_name') ? $recipient->recipient->last_name : '',
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $content);
    }

    /**
     * Add tracking pixel to HTML content
     */
    private function addTrackingToHtml($content, $trackingToken)
    {
        $trackingPixel = "<img src='" . route('mail.tracking.pixel', $trackingToken) . "' width='1' height='1' style='display:none;' />";
        
        // Add tracking pixel before closing body tag
        if (strpos($content, '</body>') !== false) {
            return str_replace('</body>', $trackingPixel . '</body>', $content);
        }
        
        // If no body tag, add at the end
        return $content . $trackingPixel;
    }

    /**
     * Send a scheduled campaign immediately
     */
    public function sendScheduled(Request $request, string $id)
    {
        $campaign = MailCampaign::findOrFail($id);
        
        // Validate campaign can be sent
        if ($campaign->status !== 'scheduled') {
            return response()->json([
                'success' => false,
                'message' => 'Only scheduled campaigns can be sent immediately.'
            ]);
        }

        if ($campaign->total_recipients === 0) {
            return response()->json([
                'success' => false,
                'message' => 'No recipients prepared for this campaign.'
            ]);
        }

        try {
            // Update campaign status to sending
            $campaign->update(['status' => 'sending']);

            // Get pending recipients
            $recipients = $campaign->recipients()->pending()->get();
            
            $sentCount = 0;
            $failedCount = 0;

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

            return response()->json([
                'success' => true,
                'message' => "Scheduled campaign sent successfully! Sent: {$sentCount}, Failed: {$failedCount}",
                'sent_count' => $sentCount,
                'failed_count' => $failedCount
            ]);

        } catch (\Exception $e) {
            // Reset campaign status on error
            $campaign->update(['status' => 'scheduled']);
            
            Log::error('Failed to send scheduled campaign', [
                'campaign_id' => $campaign->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to send scheduled campaign: ' . $e->getMessage()
            ]);
        }
    }
}
