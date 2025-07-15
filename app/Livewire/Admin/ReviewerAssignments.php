<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Submission;
use App\Models\User;
use App\Models\ReviewerSubmissionAssignment;
use App\Notifications\ReviewerAssignmentNotification;

class ReviewerAssignments extends Component
{
    public $submissionId;
    public $reviewer_id = '';
    public $review_due_at = '';
    public $message = '';
    public $error = '';
    public $selectedAssignment = null;

    protected $rules = [
        'reviewer_id' => 'required|exists:users,id',
        'review_due_at' => 'nullable|date|after_or_equal:today',
    ];

    public function mount($submissionId)
    {
        $this->submissionId = $submissionId;
    }

    public function showComments($assignmentId)
    {
        try {
            $this->selectedAssignment = ReviewerSubmissionAssignment::with(['reviewer', 'submission'])
                ->findOrFail($assignmentId);
        } catch (\Exception $e) {
            $this->selectedAssignment = null;
        }
    }

    public function closeComments()
    {
        $this->selectedAssignment = null;
    }

    public function assignReviewer()
    {
        $this->validate();
        
        $submission = Submission::findOrFail($this->submissionId);
        
        // Check if reviewer is already assigned
        $exists = $submission->reviewerAssignments()
            ->where('reviewer_id', $this->reviewer_id)
            ->exists();
            
        if ($exists) {
            $this->error = 'Reviewer is already assigned to this submission.';
            $this->message = '';
            return;
        }
        
        // Create the assignment
        $assignment = $submission->reviewerAssignments()->create([
            'reviewer_id' => $this->reviewer_id,
            'editor_id' => auth()->id(),
            'invited_at' => now(),
            'review_due_at' => $this->review_due_at ? now()->parse($this->review_due_at) : null,
            'status' => 'invited',
        ]);
        
        // Send email notification to the reviewer
        $reviewer = User::find($this->reviewer_id);
        $reviewer->notify(new ReviewerAssignmentNotification($assignment));
        
        $this->message = 'Reviewer assigned successfully and notification email sent.';
        $this->error = '';
        $this->reviewer_id = '';
        $this->review_due_at = '';
    }

    public function render()
    {
        $currentAssignments = ReviewerSubmissionAssignment::with(['reviewer', 'submission'])
            ->where('submission_id', $this->submissionId)
            ->latest('invited_at')
            ->get();
            
        $reviewers = User::where('role', 'reviewer')->get();
        
        return view('livewire.admin.reviewer-assignments', compact('currentAssignments', 'reviewers'));
    }
}
