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
                // Insert a dummy record with ID 2366 and delete it to set the next ID
                DB::statement('INSERT INTO submissions (id, title, user_id, status, created_at, updated_at) VALUES (2366, "dummy", 1, "draft", datetime("now"), datetime("now"))');
                DB::statement('DELETE FROM submissions WHERE id = 2366');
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
