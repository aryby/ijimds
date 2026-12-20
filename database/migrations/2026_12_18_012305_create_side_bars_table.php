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
        Schema::create('side_bars', function (Blueprint $table) {
            $table->id();
            $table->string('editor_in_chief');
            $table->string('university')->nullable();
            $table->string('country')->nullable();
            $table->string('frequency')->nullable();
            $table->string('submission_to_first_decision')->nullable();
            $table->string('submission_to_acceptance')->nullable();
            $table->string('accept_to_publish')->nullable();
            $table->string('acceptance_rate')->nullable();
            $table->string('issn')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('side_bars');
    }
};
