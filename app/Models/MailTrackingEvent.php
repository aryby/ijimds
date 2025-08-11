<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MailTrackingEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'recipient_id',
        'event_type',
        'event_data',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'event_data' => 'array',
    ];

    /**
     * Get the recipient this event belongs to
     */
    public function recipient()
    {
        return $this->belongsTo(MailRecipient::class, 'recipient_id');
    }

    /**
     * Get the campaign through the recipient
     */
    public function campaign()
    {
        return $this->hasOneThrough(MailCampaign::class, MailRecipient::class, 'id', 'id', 'recipient_id', 'campaign_id');
    }

    /**
     * Scope for specific event types
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('event_type', $type);
    }

    /**
     * Scope for events in date range
     */
    public function scopeInDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }
}
