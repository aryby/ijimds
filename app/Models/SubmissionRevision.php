<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubmissionRevision extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_id',
        'user_id',
        'version_number',
        'title',
        'abstract',
        'keywords',
        'manuscript_file',
        'supplementary_files',
        'response_to_reviewers',
        'cover_letter',
        'change_summary',
        'status',
        'submission_date',
    ];

    protected $casts = [
        'submission_date' => 'datetime',
    ];

    /**
     * Get the submission this revision belongs to
     */
    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    /**
     * Get the user (author) who created this revision
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get reviewer comments for this revision
     */
    public function reviewerComments()
    {
        return $this->hasMany(RevisionReviewerComment::class, 'revision_id');
    }

    /**
     * Get reviewers assigned to this revision
     */
    public function reviewers()
    {
        return $this->belongsToMany(User::class, 'revision_reviewer_comments', 'revision_id', 'reviewer_id')
            ->withPivot(['editor_id', 'reviewer_comments', 'recommendation', 'status', 'invited_at', 'reviewed_at'])
            ->withTimestamps();
    }

    /**
     * Check if this revision is a draft
     */
    public function isDraft()
    {
        return $this->status === 'draft';
    }

    /**
     * Check if this revision can be submitted
     */
    public function canBeSubmitted()
    {
        return $this->status === 'draft' && 
               $this->title && 
               $this->abstract && 
               $this->manuscript_file;
    }

    /**
     * Get the next version number for a submission
     */
    public static function getNextVersionNumber($submissionId)
    {
        return static::where('submission_id', $submissionId)->max('version_number') + 1;
    }
}
