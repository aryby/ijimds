<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (config('database.default') === 'sqlite') {
            // For SQLite, we need to recreate the table with the new schema
            $this->recreateSubmissionsTableForSQLite();
        } else {
            // For other databases (MySQL, PostgreSQL)
            Schema::table('submissions', function (Blueprint $table) {
                // Make manuscript_file nullable for drafts
                $table->string('manuscript_file')->nullable()->change();
                
                // Make submission_date nullable for drafts
                $table->date('submission_date')->nullable()->change();
                
                // Make abstract nullable for drafts
                $table->text('abstract')->nullable()->change();
                
                // Update status enum to include 'draft'
                $table->enum('status', ['draft', 'submitted', 'under_review', 'revision_requested', 'accepted', 'rejected'])
                      ->default('draft')
                      ->change();
            });
        }
    }

    private function recreateSubmissionsTableForSQLite(): void
    {
        // Create new table with updated schema
        Schema::create('submissions_new', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('abstract')->nullable();
            $table->string('keywords')->nullable();
            $table->string('manuscript_file')->nullable();
            $table->string('cover_letter')->nullable();
            $table->string('supplementary_files')->nullable();
            $table->text('authors_list')->nullable();
            $table->string('status')->default('draft'); // Use string instead of enum for SQLite
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
            $table->text('reviewer_comments')->nullable();
            $table->text('editor_comments')->nullable();
            $table->date('submission_date')->nullable();
            $table->date('review_deadline')->nullable();
            $table->timestamps();
        });

        // Copy existing data if any
        if (Schema::hasTable('submissions')) {
            DB::statement('
                INSERT INTO submissions_new (
                    id, title, abstract, keywords, manuscript_file, cover_letter, 
                    supplementary_files, authors_list, status, user_id, category_id, 
                    reviewer_comments, editor_comments, submission_date, review_deadline, 
                    created_at, updated_at
                ) 
                SELECT 
                    id, title, abstract, keywords, manuscript_file, cover_letter, 
                    supplementary_files, authors_list, status, user_id, category_id, 
                    reviewer_comments, editor_comments, submission_date, review_deadline, 
                    created_at, updated_at
                FROM submissions
            ');
        }

        // Drop old table and rename new one
        Schema::dropIfExists('submissions');
        Schema::rename('submissions_new', 'submissions');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            // Revert manuscript_file to NOT NULL
            $table->string('manuscript_file')->nullable(false)->change();
            
            // Revert submission_date to NOT NULL
            $table->date('submission_date')->nullable(false)->change();
            
            // Revert abstract to NOT NULL
            $table->text('abstract')->nullable(false)->change();
        });

        if (config('database.default') !== 'sqlite') {
            Schema::table('submissions', function (Blueprint $table) {
                $table->enum('status', ['submitted', 'under_review', 'revision_requested', 'accepted', 'rejected'])
                      ->default('submitted')
                      ->change();
            });
        }
    }
};
