<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MailCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'subject',
        'content',
        'type',
        'status',
        'recipient_type',
        'total_recipients',
        'sent_count',
        'delivered_count',
        'opened_count',
        'clicked_count',
        'bounced_count',
        'failed_count',
        'scheduled_at',
        'sent_at',
        'created_by',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    /**
     * Get the user who created this campaign
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all recipients for this campaign
     */
    public function recipients()
    {
        return $this->hasMany(MailRecipient::class, 'campaign_id');
    }

    /**
     * Get tracking events for this campaign
     */
    public function trackingEvents()
    {
        return $this->hasManyThrough(MailTrackingEvent::class, MailRecipient::class);
    }

    /**
     * Calculate delivery rate
     */
    public function getDeliveryRateAttribute()
    {
        if ($this->sent_count === 0) return 0;
        return round(($this->delivered_count / $this->sent_count) * 100, 2);
    }

    /**
     * Calculate open rate
     */
    public function getOpenRateAttribute()
    {
        if ($this->delivered_count === 0) return 0;
        return round(($this->opened_count / $this->delivered_count) * 100, 2);
    }

    /**
     * Calculate click rate
     */
    public function getClickRateAttribute()
    {
        if ($this->delivered_count === 0) return 0;
        return round(($this->clicked_count / $this->delivered_count) * 100, 2);
    }

    /**
     * Scope for active campaigns
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['draft', 'scheduled', 'sending']);
    }

    /**
     * Scope for completed campaigns
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'sent');
    }
}
