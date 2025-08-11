<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MailCampaign;
use App\Models\Doctor;

class TestScheduledCampaign extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:scheduled-campaign';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a test scheduled campaign';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating a test scheduled campaign...');

        // Create a scheduled campaign
        $campaign = MailCampaign::create([
            'name' => 'Scheduled Test Campaign ' . now()->format('Y-m-d H:i'),
            'subject' => 'Scheduled Test Email Campaign',
            'content' => 'Dear {name}, This is a scheduled test email campaign.',
            'type' => 'news',
            'recipient_type' => 'doctors',
            'status' => 'scheduled',
            'scheduled_at' => now()->addMinutes(5), // Schedule for 5 minutes from now
            'created_by' => 1 // Assuming admin user ID is 1
        ]);

        $this->info("✅ Scheduled campaign created: {$campaign->name}");
        $this->info("📅 Scheduled for: {$campaign->scheduled_at->format('Y-m-d H:i:s')}");
        $this->info("🔗 View at: http://localhost:8000/admin/mail-campaigns/{$campaign->id}");

        // Prepare recipients
        $this->info('Preparing recipients...');
        $doctors = Doctor::active()->get();
        
        foreach ($doctors as $doctor) {
            $campaign->recipients()->create([
                'email' => $doctor->email,
                'name' => $doctor->full_name,
                'recipient_type' => 'doctor',
                'recipient_id' => $doctor->id,
                'status' => 'pending',
                'tracking_token' => \Illuminate\Support\Str::random(32)
            ]);
        }

        $campaign->update(['total_recipients' => $doctors->count()]);
        $this->info("✅ Prepared {$doctors->count()} recipients");

        $this->info('🎉 Scheduled campaign test completed!');
        $this->info('You can now test the "Send Now" button for scheduled campaigns.');
        
        return 0;
    }
} 