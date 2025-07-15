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
        Schema::create('issues', function (Blueprint $table) {
            $table->id();
            $table->integer('volume');
            $table->integer('issue_number');
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('publication_date');
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->string('cover_image')->nullable();
            $table->string('pdf_file')->nullable();
            $table->boolean('is_special_issue')->default(false);
            $table->string('special_issue_title')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};
