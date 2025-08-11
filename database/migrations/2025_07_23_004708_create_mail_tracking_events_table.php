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
        Schema::create('mail_tracking_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipient_id')->constrained('mail_recipients')->onDelete('cascade');
            $table->enum('event_type', ['sent', 'delivered', 'opened', 'clicked', 'bounced', 'failed']);
            $table->text('event_data')->nullable(); // JSON data for additional tracking info
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
            
            $table->index(['recipient_id', 'event_type']);
            $table->index(['event_type', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mail_tracking_events');
    }
};
