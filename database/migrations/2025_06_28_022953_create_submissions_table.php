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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('abstract');
            $table->string('keywords')->nullable();
            $table->string('manuscript_file');
            $table->string('cover_letter')->nullable();
            $table->string('supplementary_files')->nullable();
            $table->text('authors_list')->nullable();
            $table->enum('status', ['submitted', 'under_review', 'revision_requested', 'accepted', 'rejected'])->default('submitted');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
            $table->text('reviewer_comments')->nullable();
            $table->text('editor_comments')->nullable();
            $table->date('submission_date');
            $table->date('review_deadline')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
