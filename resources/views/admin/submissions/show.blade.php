@extends('layouts.admin')

@section('title', 'Submission Details')

@section('header', 'Submission Details')

@section('content')
<div class="material-dashboard">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <div>
                <h1 class="page-header-title">Submission Details</h1>
                <p class="text-muted mb-0">{{ Str::limit($submission->title, 80) }}</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ route('admin.submissions.edit', $submission->id) }}" class="material-btn material-btn-primary material-btn-elevated">
                    <i class="material-icon">edit</i>
                    <span>Edit Submission</span>
                </a>
                <a href="{{ route('admin.submissions.index') }}" class="material-btn material-btn-secondary">
                    <i class="material-icon">arrow_back</i>
                    <span>Back to Submissions</span>
                </a>
            </div>
        </div>
    </div>

    <div class="submission-details-grid">
        <!-- Main Content -->
        <div class="submission-main-content">
            <!-- Submission Information -->
            <div class="material-card material-elevation-1 mb-4">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">article</i>
                        <span>Submission Information</span>
                    </div>
                </div>
                <div class="material-card-content">
                    <div class="submission-info-layout">
                        <div class="submission-info-main">
                            <h2 class="mb-3" style="font-size: 1.4rem; line-height: 1.3;">{{ $submission->title }}</h2>
                            <div class="mb-3">
                                <div class="mb-2">
                                    <strong style="font-size: 0.85rem;">Submitted by:</strong> 
                                    <span style="font-size: 0.85rem;">{{ $submission->user ? $submission->user->name : 'Unknown User' }}</span>
                                </div>
                                <div class="mb-2">
                                    <strong style="font-size: 0.85rem;">Submission Date:</strong>
                                    <span style="font-size: 0.85rem;">{{ $submission->submission_date->format('F d, Y') }}</span>
                                </div>
                                <div class="mb-2">
                                    <strong style="font-size: 0.85rem;">Status:</strong>
                                    <span class="material-chip material-chip-{{ $submission->status === 'accepted' ? 'success' : ($submission->status === 'rejected' ? 'error' : ($submission->status === 'under_review' ? 'warning' : 'secondary')) }}" style="font-size: 0.75rem; padding: 0.2rem 0.5rem;">
                                        {{ ucwords(str_replace('_', ' ', $submission->status)) }}
                                    </span>
                                </div>
                                @if($submission->category)
                                    <div class="mb-2">
                                        <strong style="font-size: 0.85rem;">Category:</strong>
                                        <span class="material-chip material-chip-outlined" style="font-size: 0.75rem; padding: 0.2rem 0.5rem;">{{ $submission->category->name }}</span>
                                    </div>
                                @endif
                                @if($submission->review_deadline)
                                    <div class="mb-2">
                                        <strong style="font-size: 0.85rem;">Review Deadline:</strong>
                                        <span style="font-size: 0.85rem;">{{ $submission->review_deadline->format('M d, Y') }}</span>
                                        @if($submission->review_deadline->isPast())
                                            <span class="material-chip material-chip-error" style="font-size: 0.65rem; padding: 0.1rem 0.3rem;">Overdue</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="submission-info-sidebar">
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 180px; height: 225px;">
                                <i class="material-icon text-muted" style="font-size: 2.5rem;">description</i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Abstract -->
            <div class="material-card material-elevation-1 mb-4">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">description</i>
                        <span>Abstract</span>
                    </div>
                </div>
                <div class="material-card-content">
                    <p class="mb-0" style="font-size: 0.9rem; line-height: 1.5;">{{ $submission->abstract }}</p>
                </div>
            </div>

            <!-- Keywords -->
            @if($submission->keywords)
                <div class="material-card material-elevation-1 mb-4">
                    <div class="material-card-header">
                        <div class="material-card-title">
                            <i class="material-icon">label</i>
                            <span>Keywords</span>
                        </div>
                    </div>
                    <div class="material-card-content">
                        <div class="keywords-container">
                            @foreach(explode(',', $submission->keywords) as $keyword)
                                <span class="material-chip material-chip-outlined" style="font-size: 0.75rem; padding: 0.2rem 0.5rem;">{{ trim($keyword) }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Cover Letter -->
            @if($submission->cover_letter)
                <div class="material-card material-elevation-1 mb-4">
                    <div class="material-card-header">
                        <div class="material-card-title">
                            <i class="material-icon">mail</i>
                            <span>Cover Letter</span>
                        </div>
                    </div>
                    <div class="material-card-content">
                        <div class="bg-light p-3 rounded" style="font-size: 0.9rem; line-height: 1.6;">
                            {{ $submission->cover_letter }}
                        </div>
                    </div>
                </div>
            @endif

            <!-- Files Section -->
            <div class="material-card material-elevation-1 mb-4">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">attach_file</i>
                        <span>Submission Files</span>
                    </div>
                </div>
                <div class="material-card-content">
                    <div class="files-grid">
                        @if($submission->manuscript_file)
                            <div class="file-item">
                                <div class="material-file-preview">
                                    <div class="material-file-preview-icon">
                                        <i class="material-icon">picture_as_pdf</i>
                                    </div>
                                    <div class="material-file-preview-content">
                                        <div class="material-file-preview-title">Manuscript File</div>
                                        <small class="text-muted">Main submission document</small>
                                        <div class="mt-2">
                                            <a href="{{ Storage::url($submission->manuscript_file) }}" 
                                               target="_blank" 
                                               class="material-btn material-btn-primary material-btn-elevated">
                                                <i class="material-icon">download</i>
                                                <span>Download</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        @if($submission->supplementary_files)
                            <div class="file-item">
                                <div class="material-file-preview">
                                    <div class="material-file-preview-icon">
                                        <i class="material-icon">folder</i>
                                    </div>
                                    <div class="material-file-preview-content">
                                        <div class="material-file-preview-title">Supplementary Files</div>
                                        <small class="text-muted">Additional supporting documents</small>
                                        <div class="mt-2">
                                            <a href="{{ Storage::url($submission->supplementary_files) }}" 
                                               target="_blank" 
                                               class="material-btn material-btn-secondary">
                                                <i class="material-icon">download</i>
                                                <span>Download</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        @if(!$submission->manuscript_file && !$submission->supplementary_files)
                            <div class="file-empty">
                                <div class="material-empty-state">
                                    <div class="material-empty-state-icon">
                                        <i class="material-icon">attach_file</i>
                                    </div>
                                    <h3 class="material-empty-state-title">No Files Uploaded</h3>
                                    <p class="material-empty-state-subtitle">No submission files have been uploaded yet</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Review Comments -->
            <div class="material-card material-elevation-1 mb-4">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">comment</i>
                        <span>Review Comments</span>
                    </div>
                </div>
                <div class="material-card-content">
                    @if($submission->reviewerAssignments && $submission->reviewerAssignments->count() > 0)
                        <div class="material-list">
                            @foreach($submission->reviewerAssignments as $assignment)
                                <div class="material-list-item material-elevation-1 mb-3">
                                    <div class="material-list-item-content">
                                        <div class="material-list-item-primary">
                                            <div class="reviewer-header">
                                                <div class="material-list-item-title" style="font-size: 0.9rem;">
                                                    <i class="material-icon">person</i>
                                                    {{ $assignment->reviewer->name ?? 'Unknown Reviewer' }}
                                                </div>
                                                <div class="reviewer-status">
                                                    <span class="material-chip material-chip-{{ $assignment->status === 'submitted' ? 'success' : ($assignment->status === 'agreed' ? 'info' : ($assignment->status === 'invited' ? 'info' : 'secondary')) }}" style="font-size: 0.65rem; padding:0.1rem 0.3rem;">
                                                        {{ ucfirst($assignment->status) }}
                                                    </span>
                                                    @if($assignment->recommendation)
                                                        <span class="material-chip material-chip-outlined" style="font-size: 0.65rem; padding:0.1rem 0.3rem;">
                                                            {{ ucfirst($assignment->recommendation) }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            <div class="material-list-item-subtitle" style="font-size: 0.8rem; color: var(--md-text-secondary);">
                                                <i class="material-icon">schedule</i>
                                                Assigned: {{ $assignment->invited_at ? $assignment->invited_at->format('M d, Y') : 'N/A' }}
                                                @if($assignment->agreed_at)
                                                    | Agreed: {{ $assignment->agreed_at->format('M d, Y') }}
                                                @endif
                                                @if($assignment->review_due_at)
                                                    | Due: {{ $assignment->review_due_at->format('M d, Y') }}
                                                @endif
                                            </div>
                                            
                                            @if($assignment->reviewer_comments)
                                                <div class="mt-3">
                                                    <h6 class="fw-semibold mb-2" style="font-size: 0.85rem;">Review Comments:</h6>
                                                    <div class="bg-light p-3 rounded" style="font-size: 0.85rem; line-height: 1.5;">
                                                        {{ $assignment->reviewer_comments }}
                                                    </div>
                                                </div>
                                            @endif
                                            
                                            @if($assignment->recommendation)
                                                <div class="mt-2">
                                                    <h6 class="fw-semibold mb-2" style="font-size: 0.85rem;">Recommendation:</h6>
                                                    <div class="bg-light p-2 rounded" style="font-size: 0.85rem;">
                                                        <strong>{{ ucfirst($assignment->recommendation) }}</strong>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="material-icon text-muted" style="font-size:3rem;">comment</i>
                            <h4 class="text-muted mt-3">No Review Assignments</h4>
                            <p class="text-muted mb-0">No reviewers have been assigned to this submission yet.</p>
                        </div>
                    @endif
                    
                    <!-- Legacy Comments Section -->
                    @if($submission->reviewer_comments || $submission->editor_comments)
                        <hr class="my-4">
                        <h6 class="fw-semibold mb-3">Additional Comments</h6>
                        <div class="comments-grid">
                            @if($submission->reviewer_comments)
                                <div class="comment-item">
                                    <h6 class="fw-semibold mb-2" style="font-size: 0.85rem;">
                                        <i class="material-icon">person</i> General Reviewer Comments
                                    </h6>
                                    <div class="bg-light p-3 rounded" style="font-size: 0.85rem; line-height: 1.5;">
                                        {{ $submission->reviewer_comments }}
                                    </div>
                                </div>
                            @endif
                            
                            @if($submission->editor_comments)
                                <div class="comment-item">
                                    <h6 class="fw-semibold mb-2" style="font-size: 0.85rem;">
                                        <i class="material-icon">edit</i> Editor Comments
                                    </h6>
                                    <div class="bg-light p-3 rounded" style="font-size: 0.85rem; line-height: 1.5;">
                                        {{ $submission->editor_comments }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- Corrections History -->
            @if($submission->corrections && $submission->corrections->count() > 0)
            <div class="material-card material-elevation-1 mb-4">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">history</i>
                        <span>Corrections History</span>
                    </div>
                </div>
                <div class="material-card-content">
                    <div class="corrections-timeline">
                        @foreach($submission->corrections->sortByDesc('version_number') as $correction)
                            @php
                                $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
                            @endphp
                            <div class="correction-item">
                                <div class="correction-header">
                                    <div class="correction-info">
                                        <h5 class="correction-title">
                                            <i class="material-icon">edit</i>
                                            Version {{ $correction->version_number }}
                                        </h5>
                                        <div class="correction-meta">
                                            <span class="meta-item">
                                                <i class="material-icon">person</i>
                                                {{ $correction->user->name }}
                                            </span>
                                            <span class="meta-item">
                                                <i class="material-icon">schedule</i>
                                                {{ $correction->created_at->format('M d, Y H:i') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="correction-content">
                                    <!-- Change Summary -->
                                    <div class="correction-section">
                                        <h6 class="section-title">
                                            <i class="material-icon">list_alt</i>
                                            Summary of Changes
                                        </h6>
                                        <div class="section-content">
                                            {!! nl2br(e($correction->change_summary)) !!}
                                        </div>
                                    </div>

                                    <!-- Response to Reviewers -->
                                    <div class="correction-section">
                                        <h6 class="section-title">
                                            <i class="material-icon">reply</i>
                                            Response to Reviewers
                                        </h6>
                                        <div class="section-content">
                                            {!! nl2br(e($correction->response_to_reviewers)) !!}
                                        </div>
                                    </div>

                                    <!-- Manuscript File -->
                                    @if($correction->corrected_manuscript_path)
                                    <div class="correction-section">
                                        <h6 class="section-title">
                                            <i class="material-icon">attach_file</i>
                                            Corrected Manuscript
                                        </h6>
                                        <div class="section-content">
                                            <div class="file-download">
                                                <div class="file-info">
                                                    <i class="material-icon">picture_as_pdf</i>
                                                    <span class="file-name">Corrected_Manuscript_V{{ $correction->version_number }}.pdf</span>
                                                </div>
                                                <a href="{{ Storage::url($correction->corrected_manuscript_path) }}" 
                                                   class="material-btn material-btn-outlined material-btn-sm" 
                                                   target="_blank">
                                                    <i class="material-icon">download</i>
                                                    <span>Download</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <!-- Reviewer Comments on this Correction -->
                                    @if($correction->reviewerComments && $correction->reviewerComments->count() > 0)
                                    <div class="correction-section">
                                        <h6 class="section-title">
                                            <i class="material-icon">rate_review</i>
                                            Reviewer Comments
                                        </h6>
                                        <div class="correction-reviews">
                                            @foreach($correction->reviewerComments as $reviewerComment)
                                                <div class="review-item">
                                                    <div class="review-header">
                                                        <div class="reviewer-info">
                                                            <span class="reviewer-name">{{ $reviewerComment->reviewer->name }}</span>
                                                            <span class="review-status status-{{ $reviewerComment->status }}">
                                                                {{ ucfirst($reviewerComment->status) }}
                                                            </span>
                                                        </div>
                                                        @if($reviewerComment->reviewed_at)
                                                        <div class="review-date">
                                                            {{ $reviewerComment->reviewed_at->format('M d, Y') }}
                                                        </div>
                                                        @endif
                                                    </div>

                                                    @if($reviewerComment->status === 'completed')
                                                    <div class="review-content">
                                                        @if($reviewerComment->recommendation)
                                                        <div class="review-recommendation">
                                                            <strong>Recommendation:</strong> 
                                                            <span class="recommendation-badge recommendation-{{ $reviewerComment->recommendation }}">
                                                                {{ ucwords(str_replace('_', ' ', $reviewerComment->recommendation)) }}
                                                            </span>
                                                        </div>
                                                        @endif

                                                        @if($reviewerComment->reviewer_comments)
                                                        <div class="review-comments">
                                                            <strong>Comments:</strong>
                                                            <div class="comments-content">
                                                                {!! nl2br(e($reviewerComment->reviewer_comments)) !!}
                                                            </div>
                                                        </div>
                                                        @endif
                                                    </div>
                                                    @else
                                                    <div class="review-pending">
                                                        <span class="text-muted">
                                                            <i class="material-icon">schedule</i>
                                                            Review pending
                                                        </span>
                                                    </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="submission-sidebar">
            <!-- Suggested Reviewers -->
            <div class="material-card material-elevation-1 mb-4">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">people</i>
                        <span>Suggested Reviewers</span>
                    </div>
                </div>
                <div class="material-card-content">
                    @if($submission->suggestedReviewers && $submission->suggestedReviewers->count() > 0)
                        <div class="material-list">
                            @foreach($submission->suggestedReviewers as $reviewer)
                                <div class="material-list-item material-elevation-1">
                                    <div class="material-list-item-content">
                                        <div class="material-list-item-primary">
                                            <div class="material-list-item-title" style="font-size: 0.85rem;">
                                                {{ $reviewer->firstname }} {{ $reviewer->lastname }}
                                            </div>
                                            <div class="material-list-item-subtitle" style="font-size: 0.8rem;">
                                                {{ $reviewer->email }}
                                            </div>
                                            @if($reviewer->affiliation)
                                                <div class="material-list-item-meta">
                                                    <span class="material-chip material-chip-outlined" style="font-size: 0.65rem; padding: 0.1rem 0.3rem;">
                                                        {{ Str::limit($reviewer->affiliation, 40) }}
                                                    </span>
                                                </div>
                                            @endif
                                            @if($reviewer->notes)
                                                <div class="mt-2">
                                                    <small class="text-muted" style="font-size: 0.75rem; line-height: 1.4;">
                                                        <strong>Notes:</strong> {{ Str::limit($reviewer->notes, 100) }}
                                                    </small>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="material-empty-state">
                            <div class="material-empty-state-icon">
                                <i class="material-icon">people</i>
                            </div>
                            <h3 class="material-empty-state-title">No Suggested Reviewers</h3>
                            <p class="material-empty-state-subtitle">No reviewers have been suggested for this submission</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Submission Metadata -->
            <div class="material-card material-elevation-1 mb-4">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">info</i>
                        <span>Submission Details</span>
                    </div>
                </div>
                <div class="material-card-content">
                    <div class="mb-3">
                        <strong style="font-size: 0.85rem;">Days Since Submission:</strong>
                        <div style="font-size: 0.85rem;">{{ $submission->getDaysSinceSubmission() }} days</div>
                    </div>
                    
                    @if($submission->getEstimatedReviewDate())
                        <div class="mb-3">
                            <strong style="font-size: 0.85rem;">Estimated Review Date:</strong>
                            <div style="font-size: 0.85rem;">{{ $submission->getEstimatedReviewDate()->format('M d, Y') }}</div>
                        </div>
                    @endif
                    
                    <div class="mb-3">
                        <strong style="font-size: 0.85rem;">Last Updated:</strong>
                        <div class="text-muted" style="font-size: 0.8rem;">{{ $submission->updated_at->format('M d, Y H:i') }}</div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="material-card material-elevation-1">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">settings</i>
                        <span>Actions</span>
                    </div>
                </div>
                <div class="material-card-content">
                    <div class="actions-container">
                        <a href="{{ route('admin.submissions.edit', $submission->id) }}" class="material-btn material-btn-primary">
                            <i class="material-icon">edit</i>
                            <span>Edit Submission</span>
                        </a>
                        <a href="{{ route('admin.submissions.index') }}" class="material-btn material-btn-secondary">
                            <i class="material-icon">arrow_back</i>
                            <span>Back to Submissions</span>
                        </a>
                        <form method="POST" action="{{ route('admin.submissions.destroy', $submission) }}" onsubmit="return confirm('Are you sure you want to delete this submission?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="material-btn material-btn-error w-100">
                                <i class="material-icon">delete</i>
                                <span>Delete Submission</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Material list adjustments for suggested reviewers */
.material-list-item {
    padding: 0.75rem;
    margin-bottom: 0.5rem;
}

.material-list-item-title {
    font-size: 0.85rem !important;
    font-weight: 600;
}

.material-list-item-subtitle {
    font-size: 0.8rem !important;
    color: var(--md-text-secondary);
}

.material-list-item-meta {
    margin-top: 0.5rem;
}

/* Material chip adjustments */
.material-chip {
    font-size: 0.75rem !important;
    padding: 0.2rem 0.5rem !important;
    border-radius: 12px !important;
}

/* Card header adjustments */
.material-card-header {
    padding: 0.75rem 1rem;
}

.material-card-title {
    font-size: 0.95rem;
}

/* Content padding adjustments */
.material-card-content {
    padding: 1rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .page-header-content {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .page-header-actions {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .material-card-content {
        padding: 0.75rem;
    }
}

/* Corrections Timeline Styles */
.corrections-timeline {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.correction-item {
    border: 1px solid var(--md-surface-container-high);
    border-radius: 12px;
    overflow: hidden;
    background: var(--md-surface);
}

.correction-header {
    background: var(--md-surface-container);
    padding: 1.5rem;
    border-bottom: 1px solid var(--md-surface-container-high);
}

.correction-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--md-text-primary);
    margin: 0 0 0.75rem 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.correction-meta {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    color: var(--md-text-secondary);
    font-size: 0.875rem;
}

.correction-content {
    padding: 1.5rem;
}

.correction-section {
    margin-bottom: 2rem;
}

.correction-section:last-child {
    margin-bottom: 0;
}

.section-title {
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--md-text-primary);
    margin: 0 0 0.75rem 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.section-content {
    color: var(--md-text-secondary);
    line-height: 1.6;
    font-size: 0.9rem;
}

.file-download {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    background: var(--md-surface-container);
    border-radius: 8px;
    border: 1px solid var(--md-surface-container-high);
}

.file-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    color: var(--md-text-primary);
}

.file-info .material-icon {
    color: var(--md-error);
    font-size: 1.5rem;
}

.correction-reviews {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.review-item {
    background: var(--md-surface-container);
    border-radius: 8px;
    padding: 1rem;
    border: 1px solid var(--md-surface-container-high);
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.reviewer-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.reviewer-name {
    font-weight: 600;
    color: var(--md-text-primary);
}

.review-status {
    padding: 0.25rem 0.5rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
}

.status-invited {
    background: var(--md-tertiary-container);
    color: var(--md-on-tertiary-container);
}

.status-agreed {
    background: var(--md-primary-container);
    color: var(--md-on-primary-container);
}

.status-completed {
    background: var(--md-secondary-container);
    color: var(--md-on-secondary-container);
}

.review-date {
    font-size: 0.8rem;
    color: var(--md-text-secondary);
}

.review-content {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.review-recommendation {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.recommendation-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 16px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.recommendation-accept {
    background: var(--md-secondary-container);
    color: var(--md-on-secondary-container);
}

.recommendation-minor_revision {
    background: var(--md-tertiary-container);
    color: var(--md-on-tertiary-container);
}

.recommendation-major_revision {
    background: var(--md-error-container);
    color: var(--md-on-error-container);
}

.recommendation-reject {
    background: var(--md-error-container);
    color: var(--md-on-error-container);
}

.review-comments {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.comments-content {
    background: var(--md-surface-container-high);
    padding: 1rem;
    border-radius: 8px;
    border-left: 4px solid var(--md-primary);
    font-style: italic;
    line-height: 1.6;
}

.review-pending {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    color: var(--md-text-secondary);
}

@media (max-width: 768px) {
    .correction-header, .correction-content {
        padding: 1rem;
    }
    
    .correction-meta {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .file-download {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .review-header {
        flex-direction: column;
        gap: 0.5rem;
        align-items: flex-start;
    }
}
</style>
@endsection 