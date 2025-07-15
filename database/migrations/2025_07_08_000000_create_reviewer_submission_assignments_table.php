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
        Schema::create('reviewer_submission_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained('submissions')->onDelete('cascade');
            $table->foreignId('reviewer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('editor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('invited_at')->nullable();
            $table->timestamp('agreed_at')->nullable();
            $table->timestamp('review_due_at')->nullable();
            $table->string('recommendation')->nullable(); // e.g., Accept, Minor Revision, Major Revision, Reject
            $table->text('reviewer_comments')->nullable();
            $table->enum('status', ['invited', 'agreed', 'declined', 'submitted', 'completed'])->default('invited');
            $table->timestamps();
            $table->unique(['submission_id', 'reviewer_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviewer_submission_assignments');
    }
}; 