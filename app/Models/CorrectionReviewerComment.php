<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorrectionReviewerComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'correction_id',
        'reviewer_id',
        'editor_id',
        'reviewer_comments',
        'recommendation',
        'status',
        'invited_at',
        'reviewed_at',
    ];

    protected $casts = [
        'invited_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    /**
     * Get the correction this comment belongs to
     */
    public function correction()
    {
        return $this->belongsTo(SubmissionCorrection::class, 'correction_id');
    }

    /**
     * Get the reviewer who made this comment
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    /**
     * Get the editor who assigned this reviewer
     */
    public function editor()
    {
        return $this->belongsTo(User::class, 'editor_id');
    }
}
