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
        Schema::create('correction_reviewer_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('correction_id')->constrained('submission_corrections')->onDelete('cascade');
            $table->foreignId('reviewer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('editor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('reviewer_comments')->nullable();
            $table->string('recommendation')->nullable(); // Accept, Minor Revision, Major Revision, Reject
            $table->enum('status', ['invited', 'agreed', 'declined', 'submitted', 'completed'])->default('invited');
            $table->timestamp('invited_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            
            // Unique constraint to ensure one comment per reviewer per correction
            $table->unique(['correction_id', 'reviewer_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('correction_reviewer_comments');
    }
};
