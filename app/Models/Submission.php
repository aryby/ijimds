<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'abstract',
        'keywords',
        'manuscript_file',
        'cover_letter',
        'supplementary_files',
        'revised_manuscript',
        'response_to_reviewers',
        'status',
        'user_id',
        'category_id',
        'reviewer_comments',
        'editor_comments',
        'submission_date',
        'review_deadline',
        'authors_list',
    ];

    protected $casts = [
        'submission_date' => 'date',
        'review_deadline' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviewers()
    {
        return $this->belongsToMany(User::class, 'reviewer_submission_assignments', 'submission_id', 'reviewer_id')
            ->withPivot(['editor_id', 'invited_at', 'agreed_at', 'review_due_at', 'recommendation', 'reviewer_comments', 'status'])
            ->withTimestamps();
    }

    public function reviewerAssignments()
    {
        return $this->hasMany(ReviewerSubmissionAssignment::class, 'submission_id');
    }

    public function suggestedReviewers()
    {
        return $this->hasMany(\App\Models\SuggestedReviewer::class);
    }

    /**
     * Get submission corrections (historic versions)
     */
    public function corrections()
    {
        return $this->hasMany(SubmissionCorrection::class)->orderBy('version_number');
    }

    /**
     * Get the latest correction for this submission
     */
    public function latestCorrection()
    {
        return $this->hasOne(SubmissionCorrection::class)->latestOfMany('version_number');
    }

    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }

    public function scopeUnderReview($query)
    {
        return $query->where('status', 'under_review');
    }

    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function isDraft()
    {
        return $this->status === 'draft';
    }

    public function canBeSubmitted()
    {
        return $this->status === 'draft' && 
               $this->title && 
               $this->abstract && 
               $this->category_id && 
               $this->manuscript_file;
    }

    public function canBeDeleted()
    {
        return $this->status === 'draft';
    }

    public function canBeSent()
    {
        return in_array($this->status, ['draft', 'submitted']) && 
               $this->title && 
               $this->abstract && 
               $this->category_id && 
               $this->manuscript_file;
    }

    /**
     * Get the timeline events for this submission
     */
    public function getTimelineEvents()
    {
        $events = [];

        // Draft event (for draft submissions)
        if ($this->isDraft()) {
            $events[] = [
                'title' => 'Draft Saved',
                'date' => $this->created_at,
                'status' => 'active',
                'icon' => 'fas fa-save',
                'description' => 'Draft saved and ready for completion'
            ];
            return $events; // Return early for drafts
        }

        // Submitted event (for submitted papers)
        $events[] = [
            'title' => 'Submitted',
            'date' => $this->submission_date,
            'status' => 'completed',
            'icon' => 'fas fa-paper-plane',
            'description' => 'Submission received and under initial review'
        ];

        // Under Review event
        if (in_array($this->status, ['under_review', 'revision_requested', 'accepted', 'rejected'])) {
            $events[] = [
                'title' => 'Under Review',
                'date' => $this->updated_at,
                'status' => $this->status === 'under_review' ? 'active' : 'completed',
                'icon' => 'fas fa-search',
                'description' => 'Manuscript under peer review process'
            ];
        }

        // Revision Requested event
        if (in_array($this->status, ['revision_requested', 'accepted', 'rejected'])) {
            $events[] = [
                'title' => 'Revision Requested',
                'date' => $this->updated_at,
                'status' => $this->status === 'revision_requested' ? 'active' : 'completed',
                'icon' => 'fas fa-edit',
                'description' => 'Authors requested to submit revisions'
            ];
        }

        // Final Decision event
        if (in_array($this->status, ['accepted', 'rejected'])) {
            $events[] = [
                'title' => 'Decision Made',
                'date' => $this->updated_at,
                'status' => 'active',
                'icon' => 'fas fa-check-circle',
                'description' => 'Final editorial decision: ' . ucfirst($this->status)
            ];
        }

        return $events;
    }

    /**
     * Get available actions for this submission
     */
    public function getAvailableActions()
    {
        $actions = [];

        // Edit submission (only if status is submitted)
        if ($this->status === 'submitted') {
            $actions[] = [
                'title' => 'Edit Submission',
                'url' => route('author.submissions.edit', $this->id),
                'icon' => 'fas fa-edit',
                'class' => 'btn-outline-secondary',
                'description' => 'Modify submission details before review begins'
            ];
        }

        // Submit revision (if revision requested)
        if ($this->status === 'revision_requested') {
            $actions[] = [
                'title' => 'Submit Revision',
                'url' => route('author.submissions.revise', $this->id),
                'icon' => 'fas fa-upload',
                'class' => 'btn-primary',
                'description' => 'Upload revised manuscript and response to reviewers'
            ];
        }

        // Download all files
        if ($this->manuscript_file || $this->supplementary_files) {
            $actions[] = [
                'title' => 'Download All Files',
                'url' => route('author.submissions.download', $this->id),
                'icon' => 'fas fa-download',
                'class' => 'btn-outline-info',
                'description' => 'Download manuscript and supplementary files'
            ];
        }

        // Send submission (if can be sent and not already on show page)
        if ($this->canBeSent()) {
            $actions[] = [
                'title' => 'Send Submission',
                'url' => route('author.submissions.send-submission', $this->id),
                'icon' => 'fas fa-paper-plane',
                'class' => 'btn-success',
                'description' => 'Send this submission to the editorial team',
                'method' => 'POST'
            ];
        } else {
            // View submission details (only if not on show page)
            $actions[] = [
                'title' => 'View Details',
                'url' => route('author.submissions.show', $this->id),
                'icon' => 'fas fa-eye',
                'class' => 'btn-outline-primary',
                'description' => 'View complete submission information'
            ];
        }

        return $actions;
    }

    /**
     * Get status badge information
     */
    public function getStatusBadge()
    {
        $statusConfig = [
            'draft' => [
                'class' => 'bg-secondary',
                'text' => 'Draft',
                'description' => 'Saved as draft, not yet submitted'
            ],
            'submitted' => [
                'class' => 'bg-warning',
                'text' => 'Submitted',
                'description' => 'Awaiting review assignment'
            ],
            'under_review' => [
                'class' => 'bg-info',
                'text' => 'Under Review',
                'description' => 'Currently being reviewed by peers'
            ],
            'revision_requested' => [
                'class' => 'bg-warning',
                'text' => 'Revision Requested',
                'description' => 'Authors need to submit revisions'
            ],
            'accepted' => [
                'class' => 'bg-success',
                'text' => 'Accepted',
                'description' => 'Manuscript accepted for publication'
            ],
            'rejected' => [
                'class' => 'bg-danger',
                'text' => 'Rejected',
                'description' => 'Manuscript not accepted'
            ]
        ];

        return $statusConfig[$this->status] ?? [
            'class' => 'bg-secondary',
            'text' => ucfirst($this->status),
            'description' => 'Unknown status'
        ];
    }

    /**
     * Check if submission can be edited
     */
    public function canBeEdited()
    {
        return $this->status === 'submitted' || $this->status === 'draft';
    }

    /**
     * Check if revision can be submitted
     */
    public function canBeRevised()
    {
        return $this->status === 'revision_requested';
    }

    /**
     * Get days since submission
     */
    public function getDaysSinceSubmission()
    {
        if (!$this->submission_date) {
            return 0;
        }
        
        try {
            // Ensure we're working with date-only values
            $now = Carbon::now()->startOfDay();
            $submissionDate = Carbon::parse($this->submission_date)->startOfDay();
            
            // If submission date is in the future, return 0
            if ($submissionDate->isAfter($now)) {
                return 0;
            }
            
            // Calculate the difference in days
            $diffInDays = $now->diffInDays($submissionDate, false);
            
            // Ensure we return a positive integer
            return max(0, (int) $diffInDays);
            
        } catch (\Exception $e) {
            // If there's any error in date calculation, return 0
            return 0;
        }
    }

    /**
     * Get estimated review completion date
     */
    public function getEstimatedReviewDate()
    {
        if ($this->status === 'submitted') {
            return $this->submission_date ? $this->submission_date->addDays(30) : null;
        }
        return null;
    }
}
