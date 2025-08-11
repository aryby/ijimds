<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MailCampaign;

class TestScheduledCampaignNoRecipients extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:scheduled-campaign-no-recipients';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a test scheduled campaign without recipients';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating a test scheduled campaign without recipients...');

        // Create a scheduled campaign without recipients
        $campaign = MailCampaign::create([
            'name' => 'Scheduled Test Campaign (No Recipients) ' . now()->format('Y-m-d H:i'),
            'subject' => 'Scheduled Test Email Campaign',
            'content' => 'Dear {name}, This is a scheduled test email campaign.',
            'type' => 'news',
            'recipient_type' => 'doctors',
            'status' => 'scheduled',
            'scheduled_at' => now()->addMinutes(10), // Schedule for 10 minutes from now
            'created_by' => 1, // Assuming admin user ID is 1
            'total_recipients' => 0 // No recipients prepared
        ]);

        $this->info("✅ Scheduled campaign created: {$campaign->name}");
        $this->info("📅 Scheduled for: {$campaign->scheduled_at->format('Y-m-d H:i:s')}");
        $this->info("🔗 View at: http://localhost:8000/admin/mail-campaigns/{$campaign->id}");
        $this->info("📧 Recipients: 0 (not prepared)");

        $this->info('🎉 Scheduled campaign test completed!');
        $this->info('You can now test the "Prepare Recipients" button for scheduled campaigns.');
        
        return 0;
    }
} 