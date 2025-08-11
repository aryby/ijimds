<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Doctor;
use App\Models\MailCampaign;
use App\Models\MailRecipient;

class TestMailManagement extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:mail-management';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the mail management system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing Mail Management System...');
        
        // Test 1: Create a test doctor (or use existing)
        $this->info('1. Creating test doctor...');
        $doctor = Doctor::where('email', 'john.doe@example.com')->first();
        
        if (!$doctor) {
            $doctor = Doctor::create([
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john.doe@example.com',
                'info1' => 'Cardiology',
                'info2' => 'Senior Specialist',
                'notes' => 'Test doctor for mail management',
                'status' => 'active'
            ]);
            $this->info("✅ Doctor created: {$doctor->full_name} ({$doctor->email})");
        } else {
            $this->info("✅ Using existing doctor: {$doctor->full_name} ({$doctor->email})");
        }
        
        // Test 2: Create a test campaign
        $this->info('2. Creating test campaign...');
        $campaign = MailCampaign::create([
            'name' => 'Test Campaign ' . now()->format('Y-m-d H:i'),
            'subject' => 'Test Email Campaign',
            'content' => 'Dear {name}, This is a test email campaign.',
            'type' => 'news',
            'recipient_type' => 'doctors',
            'status' => 'draft',
            'created_by' => 1 // Assuming admin user ID is 1
        ]);
        $this->info("✅ Campaign created: {$campaign->name}");
        
        // Test 3: Prepare recipients
        $this->info('3. Preparing recipients...');
        $recipients = Doctor::active()->get();
        $recipientData = [];
        
        foreach ($recipients as $recipient) {
            $recipientData[] = [
                'campaign_id' => $campaign->id,
                'email' => $recipient->email,
                'name' => $recipient->full_name,
                'recipient_type' => 'doctor',
                'recipient_id' => $recipient->id,
                'status' => 'pending',
                'tracking_token' => \Illuminate\Support\Str::random(32),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        MailRecipient::insert($recipientData);
        $campaign->update(['total_recipients' => count($recipients)]);
        $this->info("✅ Prepared {$campaign->total_recipients} recipients");
        
        // Test 4: Show statistics
        $this->info('4. System Statistics:');
        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Doctors', Doctor::count()],
                ['Active Doctors', Doctor::active()->count()],
                ['Total Campaigns', MailCampaign::count()],
                ['Draft Campaigns', MailCampaign::where('status', 'draft')->count()],
                ['Sent Campaigns', MailCampaign::where('status', 'sent')->count()],
                ['Total Recipients', MailRecipient::count()],
                ['Pending Recipients', MailRecipient::where('status', 'pending')->count()],
            ]
        );
        
        $this->info('🎉 Mail Management System Test Completed Successfully!');
        $this->info('You can now access:');
        $this->info('- Doctors: http://localhost:8000/admin/doctors');
        $this->info('- Mail Campaigns: http://localhost:8000/admin/mail-campaigns');
        $this->info("- Test Campaign: http://localhost:8000/admin/mail-campaigns/{$campaign->id}");
        
        return 0;
    }
}
