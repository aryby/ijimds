<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MailRecipient extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'email',
        'name',
        'recipient_type',
        'recipient_id',
        'status',
        'sent_at',
        'delivered_at',
        'opened_at',
        'clicked_at',
        'error_message',
        'tracking_token',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
        'opened_at' => 'datetime',
        'clicked_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($recipient) {
            if (empty($recipient->tracking_token)) {
                $recipient->tracking_token = Str::random(32);
            }
        });
    }

    /**
     * Get the campaign this recipient belongs to
     */
    public function campaign()
    {
        return $this->belongsTo(MailCampaign::class, 'campaign_id');
    }

    /**
     * Get the doctor recipient (if applicable)
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'recipient_id')->where('recipient_type', 'doctor');
    }

    /**
     * Get the user recipient (if applicable)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'recipient_id')->where('recipient_type', 'user');
    }

    /**
     * Get tracking events for this recipient
     */
    public function trackingEvents()
    {
        return $this->hasMany(MailTrackingEvent::class, 'recipient_id');
    }

    /**
     * Get the actual recipient model (doctor or user)
     */
    public function getRecipientAttribute()
    {
        if ($this->recipient_type === 'doctor') {
            return $this->doctor;
        }
        return $this->user;
    }

    /**
     * Scope for pending recipients
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for sent recipients
     */
    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    /**
     * Scope for delivered recipients
     */
    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    /**
     * Scope for opened recipients
     */
    public function scopeOpened($query)
    {
        return $query->where('status', 'opened');
    }

    /**
     * Scope for failed recipients
     */
    public function scopeFailed($query)
    {
        return $query->whereIn('status', ['bounced', 'failed']);
    }
}
