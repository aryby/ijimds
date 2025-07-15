<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\Issue;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('issues', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
        });

        // Generate slugs for existing issues
        Issue::whereNull('slug')->each(function ($issue) {
            $baseSlug = Str::slug("volume-{$issue->volume}-issue-{$issue->issue_number}");
            $slug = $baseSlug;
            
            // Check if slug already exists and make it unique
            $count = 1;
            $originalSlug = $slug;
            
            while (Issue::where('slug', $slug)->where('id', '!=', $issue->id)->exists()) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }
            
            $issue->update(['slug' => $slug]);
        });

        // Make slug unique and not nullable
        Schema::table('issues', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('issues', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
