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
        Schema::create('mail_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('mail_campaigns')->onDelete('cascade');
            $table->string('email');
            $table->string('name')->nullable();
            $table->enum('recipient_type', ['doctor', 'user'])->default('doctor');
            $table->unsignedBigInteger('recipient_id')->nullable(); // doctor_id or user_id
            $table->enum('status', ['pending', 'sent', 'delivered', 'opened', 'clicked', 'bounced', 'failed'])->default('pending');
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('clicked_at')->nullable();
            $table->text('error_message')->nullable();
            $table->string('tracking_token')->unique();
            $table->timestamps();
            
            $table->index(['campaign_id', 'status']);
            $table->index(['email', 'status']);
            $table->index(['tracking_token']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mail_recipients');
    }
};
