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

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Submission Information -->
            <div class="material-card material-elevation-1 mb-4">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">article</i>
                        <span>Submission Information</span>
                    </div>
                </div>
                <div class="material-card-content">
                    <div class="row">
                        <div class="col-md-8">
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
                        <div class="col-md-4">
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
                        <div class="d-flex flex-wrap gap-2">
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
                    <div class="row">
                        @if($submission->manuscript_file)
                            <div class="col-md-6 mb-3">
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
                            <div class="col-md-6 mb-3">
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
                            <div class="col-12">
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
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <h6 class="fw-semibold mb-3">
                                <i class="material-icon">person</i> Reviewer Comments
                            </h6>
                            @if($submission->reviewer_comments)
                                <div class="bg-light p-3 rounded" style="font-size: 0.9rem; line-height: 1.6;">
                                    {{ $submission->reviewer_comments }}
                                </div>
                            @else
                                <div class="text-center py-3">
                                    <i class="material-icon text-muted" style="font-size: 2rem;">comment</i>
                                    <p class="text-muted mb-0 mt-2">No reviewer comments yet</p>
                                </div>
                            @endif
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <h6 class="fw-semibold mb-3">
                                <i class="material-icon">edit</i> Editor Comments
                            </h6>
                            @if($submission->editor_comments)
                                <div class="bg-light p-3 rounded" style="font-size: 0.9rem; line-height: 1.6;">
                                    {{ $submission->editor_comments }}
                                </div>
                            @else
                                <div class="text-center py-3">
                                    <i class="material-icon text-muted" style="font-size: 2rem;">comment</i>
                                    <p class="text-muted mb-0 mt-2">No editor comments yet</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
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
                    <div class="d-grid gap-2">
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
</style>
@endsection 