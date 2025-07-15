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
        Schema::table('reviewer_submission_assignments', function (Blueprint $table) {
            $table->timestamp('invited_at')->nullable()->change();
            $table->timestamp('agreed_at')->nullable()->change();
            $table->timestamp('review_due_at')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviewer_submission_assignments', function (Blueprint $table) {
            $table->date('invited_at')->nullable()->change();
            $table->date('agreed_at')->nullable()->change();
            $table->date('review_due_at')->nullable()->change();
        });
    }
};
