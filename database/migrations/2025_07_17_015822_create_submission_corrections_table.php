<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('submission_corrections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained('submissions')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Author who made the correction
            $table->integer('version_number'); // 1, 2, 3, etc.
            $table->string('title');
            $table->text('abstract')->nullable();
            $table->string('keywords')->nullable();
            $table->string('manuscript_file')->nullable();
            $table->string('supplementary_files')->nullable();
            $table->text('response_to_reviewers')->nullable(); // Author's response to reviewer comments
            $table->text('cover_letter')->nullable();
            $table->text('change_summary')->nullable(); // Summary of changes made
            $table->enum('status', ['draft', 'submitted', 'under_review', 'accepted', 'rejected'])->default('draft');
            $table->timestamp('submission_date')->nullable();
            $table->timestamps();
            
            // Unique constraint to ensure one correction per version per submission
            $table->unique(['submission_id', 'version_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submission_corrections');
    }
};
