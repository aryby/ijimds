<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RevisionReviewerComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'revision_id',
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
     * Get the revision this comment belongs to
     */
    public function revision()
    {
        return $this->belongsTo(SubmissionRevision::class, 'revision_id');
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
