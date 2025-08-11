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
        // Set auto increment value for submissions table to start from 2367
        if (config('database.default') === 'sqlite') {
            // For SQLite, we need to check if there are existing records
            $maxId = DB::table('submissions')->max('id');
            if ($maxId < 2367) {
                // Check if users exist, if not create a temporary one
                $userExists = DB::table('users')->exists();
                $userId = 1;
                
                if (!$userExists) {
                    // Create a temporary user for this operation
                    $userId = DB::table('users')->insertGetId([
                        'name' => 'Temp User',
                        'email' => 'temp@temp.com',
                        'password' => bcrypt('temp'),
                        'role' => 'author',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                
                // Insert a dummy record with ID 2366 and delete it to set the next ID
                // Use minimal required fields, making nullable fields NULL
                DB::statement('INSERT INTO submissions (id, title, abstract, keywords, manuscript_file, cover_letter, supplementary_files, authors_list, status, user_id, category_id, reviewer_comments, editor_comments, submission_date, review_deadline, created_at, updated_at) VALUES (2366, "dummy", NULL, NULL, NULL, NULL, NULL, NULL, "draft", ?, NULL, NULL, NULL, NULL, NULL, datetime("now"), datetime("now"))', [$userId]);
                DB::statement('DELETE FROM submissions WHERE id = 2366');
                
                // If we created a temporary user, delete it
                if (!$userExists) {
                    DB::table('users')->where('id', $userId)->delete();
                }
            }
        } else {
            // For MySQL/PostgreSQL
            DB::statement('ALTER TABLE submissions AUTO_INCREMENT = 2367');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reset to default auto increment behavior
        if (config('database.default') !== 'sqlite') {
            $maxId = DB::table('submissions')->max('id') ?? 0;
            DB::statement('ALTER TABLE submissions AUTO_INCREMENT = ' . ($maxId + 1));
        }
        // For SQLite, we can't easily reset this, so we'll leave it as is
    }
};
