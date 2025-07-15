<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class TestDropdown extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:dropdown';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test dropdown functionality and provide debugging information';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Testing Dropdown Functionality...');
        
        // Check if guest layout exists
        $guestLayoutPath = resource_path('views/layouts/guest.blade.php');
        if (!File::exists($guestLayoutPath)) {
            $this->error('❌ Guest layout file not found!');
            return 1;
        }
        
        $this->info('✅ Guest layout file exists');
        
        // Check for Bootstrap CSS
        $this->info('📋 Checking Bootstrap CSS inclusion...');
        $guestLayout = File::get($guestLayoutPath);
        
        if (strpos($guestLayout, 'bootstrap.min.css') !== false) {
            $this->info('✅ Bootstrap CSS is included');
        } else {
            $this->warn('⚠️  Bootstrap CSS not found in guest layout');
        }
        
        // Check for Bootstrap JS
        if (strpos($guestLayout, 'bootstrap.bundle.min.js') !== false) {
            $this->info('✅ Bootstrap JS bundle is included');
        } else {
            $this->warn('⚠️  Bootstrap JS bundle not found in guest layout');
        }
        
        // Check for dropdown initialization
        if (strpos($guestLayout, 'bootstrap.Dropdown') !== false) {
            $this->info('✅ Bootstrap Dropdown initialization found');
        } else {
            $this->warn('⚠️  Bootstrap Dropdown initialization not found');
        }
        
        // Check for conflicting CSS overrides
        if (strpos($guestLayout, 'dropdown-menu.show') !== false) {
            $this->info('✅ CSS overrides for dropdown display found');
        } else {
            $this->warn('⚠️  CSS overrides for dropdown display not found');
        }
        
        // Check for auth dropdown styles
        if (strpos($guestLayout, 'auth-dropdown') !== false) {
            $this->info('✅ Auth dropdown styles found');
        } else {
            $this->warn('⚠️  Auth dropdown styles not found');
        }
        
        $this->newLine();
        $this->info('🔧 Troubleshooting Steps:');
        $this->line('1. Open browser developer tools (F12)');
        $this->line('2. Go to Console tab');
        $this->line('3. Refresh the page');
        $this->line('4. Look for dropdown initialization messages');
        $this->line('5. Click the user dropdown button');
        $this->line('6. Check if dropdown opens/closes properly');
        
        $this->newLine();
        $this->info('🎯 Expected Console Output:');
        $this->line('• "DOM loaded, initializing dropdowns..."');
        $this->line('• "Dropdowns initialized: 1"');
        $this->line('• "User dropdown button found: [element]"');
        $this->line('• "Bootstrap is loaded"');
        $this->line('• "Bootstrap version: 5.3.0"');
        $this->line('• "User dropdown clicked" (when clicked)');
        
        $this->newLine();
        $this->info('🚨 If dropdown still doesn\'t work:');
        $this->line('1. Check if bon.css is overriding Bootstrap styles');
        $this->line('2. Verify Bootstrap 5.3.0 is loaded correctly');
        $this->line('3. Ensure no JavaScript errors in console');
        $this->line('4. Try clearing browser cache');
        
        $this->newLine();
        $this->info('✅ Dropdown test completed! Check the browser console for detailed information.');
        
        return 0;
    }
} 