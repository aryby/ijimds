<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReviewerSubmissionAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_id',
        'reviewer_id',
        'editor_id',
        'invited_at',
        'agreed_at',
        'review_due_at',
        'recommendation',
        'reviewer_comments',
        'status',
    ];

    protected $casts = [
        'invited_at' => 'datetime',
        'agreed_at' => 'datetime',
        'review_due_at' => 'datetime',
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'editor_id');
    }
} 