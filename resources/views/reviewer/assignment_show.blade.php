@extends('layouts.reviewer')

@section('title', 'Submission Details')
@section('header', 'Submission Details')
@section('breadcrumb', 'Assignment Review')

@section('content')
@php
    $submission = $assignment->submission;
    $author = $submission->user;
    $isOverdue = $assignment->review_due_at && $assignment->review_due_at < now() && $assignment->status !== 'submitted';
    $daysUntilDue = $assignment->review_due_at ? round(\Carbon\Carbon::now()->diffInDays($assignment->review_due_at, false)) : null;
@endphp

<div class="profile-page">
    <!-- Assignment Header -->
    <div class="profile-header">
        <div class="profile-avatar">
            <div class="stat-icon primary" style="width: 120px; height: 120px; font-size: 3rem;">
                <i class="fas fa-file-alt"></i>
            </div>
        </div>
        <div class="profile-info">
            <h1 class="profile-name">{{ $submission->title ?? 'Untitled Submission' }}</h1>
            <p class="profile-role">
                <i class="fas fa-user"></i>
                by {{ $author->name ?? 'Unknown Author' }}
            </p>
            <div class="profile-stats">
                <div class="stat-item">
                    <span class="stat-number">{{ $assignment->id }}</span>
                    <span class="stat-label">Assignment ID</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $submission->id }}</span>
                    <span class="stat-label">Submission ID</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $daysUntilDue !== null ? abs($daysUntilDue) : '∞' }}</span>
                    <span class="stat-label">{{ $daysUntilDue !== null ? ($daysUntilDue >= 0 ? 'Days Left' : 'Days Overdue') : 'No Deadline' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Content -->
    <div class="profile-content">
        <!-- Status Alerts -->
        @if($isOverdue)
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle alert-icon"></i>
                <div>
                    <strong>Review Overdue!</strong> This review was due on {{ $assignment->review_due_at->format('M d, Y') }} 
                    ({{ abs($daysUntilDue) }} days ago). Please submit your review as soon as possible.
                </div>
            </div>
        @elseif($daysUntilDue !== null && $daysUntilDue <= 7)
            <div class="alert alert-warning">
                <i class="fas fa-clock alert-icon"></i>
                <div>
                    <strong>Review Due Soon!</strong> This review is due on {{ $assignment->review_due_at->format('M d, Y') }} 
                    ({{ $daysUntilDue }} days remaining).
                </div>
            </div>
        @endif

        <!-- Manuscript Information -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-file-alt"></i>
                    Manuscript Information
                </h2>
                <span class="status-badge status-{{ $assignment->status }}">
                    @switch($assignment->status)
                        @case('invited')
                            <i class="fas fa-clock"></i>
                            Invited
                            @break
                        @case('agreed')
                            <i class="fas fa-check"></i>
                            Agreed
                            @break
                        @case('submitted')
                            <i class="fas fa-check-circle"></i>
                            Submitted
                            @break
                        @case('completed')
                            <i class="fas fa-star"></i>
                            Completed
                            @break
                        @default
                            {{ ucfirst($assignment->status) }}
                    @endswitch
                </span>
            </div>
            <div class="card-body">
                <!-- Abstract -->
                <div class="review-preview">
                    <h5><i class="fas fa-align-left"></i> Abstract</h5>
                    <p>{{ $submission->abstract ?? 'No abstract provided.' }}</p>
                </div>
                
                <!-- Keywords and Authors -->
                <div class="profile-grid" style="margin-top: var(--spacing-lg);">
                    <div>
                        <h4>Keywords</h4>
                        <div class="submission-meta">
                            @if($submission->keywords)
                                @foreach(explode(',', $submission->keywords) as $keyword)
                                    <span class="status-badge status-submitted">{{ trim($keyword) }}</span>
                                @endforeach
                            @else
                                <span class="meta-item">No keywords provided</span>
                            @endif
                        </div>
                    </div>
                    
                    <div>
                        <h4>Authors</h4>
                        <p class="meta-item">{{ $submission->authors_list ?? 'No authors listed' }}</p>
                    </div>
                </div>
                
                <!-- Files -->
                <div style="margin-top: var(--spacing-lg);">
                    <h4>Files</h4>
                    <div class="account-actions">
                        @if($submission->manuscript_file)
                            <div class="action-item">
                                <div class="action-info">
                                    <h4>
                                        <i class="fas fa-file-pdf"></i>
                                        Manuscript File
                                    </h4>
                                    <p>Main submission document for review</p>
                                </div>
                                <a href="{{ Storage::url($submission->manuscript_file) }}" target="_blank" class="btn btn-primary">
                                    <i class="fas fa-download"></i>
                                    Download
                                </a>
                            </div>
                        @endif
                        @if($submission->supplementary_files)
                            <div class="action-item">
                                <div class="action-info">
                                    <h4>
                                        <i class="fas fa-file-archive"></i>
                                        Supplementary Files
                                    </h4>
                                    <p>Additional materials and data</p>
                                </div>
                                <a href="{{ Storage::url($submission->supplementary_files) }}" target="_blank" class="btn btn-outline">
                                    <i class="fas fa-download"></i>
                                    Download
                                </a>
                            </div>
                        @endif
                        @if($submission->cover_letter)
                            <div class="action-item">
                                <div class="action-info">
                                    <h4>
                                        <i class="fas fa-file-text"></i>
                                        Cover Letter
                                    </h4>
                                    <p>Author's cover letter and notes</p>
                                </div>
                                <a href="{{ Storage::url($submission->cover_letter) }}" target="_blank" class="btn btn-outline">
                                    <i class="fas fa-download"></i>
                                    Download
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Assignment Details -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-info-circle"></i>
                    Assignment Details
                </h2>
            </div>
            <div class="card-body">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon info">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number">{{ $assignment->invited_at ? $assignment->invited_at->format('M d') : 'N/A' }}</div>
                            <div class="stat-label">Invited</div>
                        </div>
                    </div>
                    
                    @if($assignment->agreed_at)
                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number">{{ $assignment->agreed_at->format('M d') }}</div>
                            <div class="stat-label">Agreed</div>
                        </div>
                    </div>
                    @endif
                    
                    @if($assignment->review_due_at)
                    <div class="stat-card">
                        <div class="stat-icon {{ $isOverdue ? 'primary' : 'warning' }}">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number">{{ $assignment->review_due_at->format('M d') }}</div>
                            <div class="stat-label">Due Date</div>
                        </div>
                    </div>
                    @endif
                    
                    <div class="stat-card">
                        <div class="stat-icon primary">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number">{{ substr($assignment->editor->name ?? 'Editor', 0, 3) }}</div>
                            <div class="stat-label">Editor</div>
                        </div>
                    </div>
                </div>
                
                <div class="review-performance">
                    <h4>Editor Information</h4>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="activity-content">
                            <h4>{{ $assignment->editor->name ?? 'Not assigned' }}</h4>
                            <p class="activity-meta">
                                <span class="activity-status">{{ $assignment->editor->email ?? '' }}</span>
                            </p>
                        </div>
                        <div class="activity-actions">
                            <a href="mailto:{{ $assignment->editor->email ?? '' }}" class="btn btn-outline">
                                <i class="fas fa-envelope"></i>
                                Email
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submission Metadata -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-database"></i>
                    Submission Details
                </h2>
            </div>
            <div class="card-body">
                <div class="profile-grid">
                    <div>
                        <h4>Submission Information</h4>
                        <div class="submission-meta">
                            <div class="meta-item">
                                <i class="fas fa-hashtag"></i>
                                <span><strong>ID:</strong> {{ $submission->id }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-calendar"></i>
                                <span><strong>Submitted:</strong> {{ $submission->submission_date ? $submission->submission_date->format('M d, Y') : 'N/A' }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-tag"></i>
                                <span><strong>Category:</strong> {{ $submission->category->name ?? 'N/A' }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-info-circle"></i>
                                <span><strong>Status:</strong> 
                                    <span class="status-badge status-{{ $submission->status === 'submitted' ? 'invited' : ($submission->status === 'under_review' ? 'agreed' : 'submitted') }}">
                                        {{ ucfirst(str_replace('_', ' ', $submission->status)) }}
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <h4>Author Information</h4>
                        <div class="submission-meta">
                            <div class="meta-item">
                                <i class="fas fa-user"></i>
                                <span><strong>Name:</strong> {{ $author->name ?? 'N/A' }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-envelope"></i>
                                <span><strong>Email:</strong> {{ $author->email ?? 'N/A' }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-building"></i>
                                <span><strong>Affiliation:</strong> {{ $author->author->affiliation ?? 'N/A' }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-globe"></i>
                                <span><strong>Country:</strong> {{ $author->author->country ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-bolt"></i>
                    Review Actions
                </h2>
            </div>
            <div class="card-body">
                <div class="account-actions">
                    @if($assignment->status === 'agreed' && !$assignment->recommendation)
                        <div class="action-item">
                            <div class="action-info">
                                <h4>
                                    <i class="fas fa-check"></i>
                                    Submit Recommendation
                                </h4>
                                <p>Provide your review and recommendation for this manuscript</p>
                            </div>
                            <a href="{{ route('reviewer.assignment.recommend.form', $assignment->id) }}" class="btn btn-success">
                                <i class="fas fa-edit"></i>
                                Submit Review
                            </a>
                        </div>
                    @endif
                    
                    @if($assignment->reviewer_comments)
                        <div class="action-item">
                            <div class="action-info">
                                <h4>
                                    <i class="fas fa-comments"></i>
                                    View My Comments
                                </h4>
                                <p>Review the comments and recommendation you submitted</p>
                            </div>
                            <a href="{{ route('reviewer.assignment.comments', $assignment->id) }}" class="btn btn-outline">
                                <i class="fas fa-comments"></i>
                                View Comments
                            </a>
                        </div>
                    @endif
                    
                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-envelope"></i>
                                Contact Editor
                            </h4>
                            <p>Send an email to the handling editor</p>
                        </div>
                        <a href="mailto:{{ $assignment->editor->email ?? '' }}" class="btn btn-outline">
                            <i class="fas fa-envelope"></i>
                            Email Editor
                        </a>
                    </div>
                    
                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-arrow-left"></i>
                                Back to Dashboard
                            </h4>
                            <p>Return to your reviewer dashboard</p>
                        </div>
                        <a href="{{ route('reviewer.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



@media (max-width: 768px) {
    .profile-grid {
        grid-template-columns: 1fr;
    }
    
    .activity-item {
        flex-direction: column;
        align-items: flex-start;
        gap: var(--spacing-md);
    }
    
    .activity-actions {
        align-self: stretch;
        flex-direction: row;
    }
    
    .activity-actions .btn {
        flex: 1;
    }
}
</style>
@endpush

@push('scripts')
<script>
// Initialize page functionality
document.addEventListener('DOMContentLoaded', function() {
    // Add click handlers for file downloads
    const downloadLinks = document.querySelectorAll('a[href*="Storage::url"]');
    downloadLinks.forEach(link => {
        link.addEventListener('click', function() {
            showLoading();
            setTimeout(() => hideLoading(), 2000);
        });
    });
    
    // Add click handlers for action buttons
    const actionButtons = document.querySelectorAll('.btn');
    actionButtons.forEach(button => {
        if (button.href && !button.href.includes('mailto:')) {
            button.addEventListener('click', function() {
                showLoading();
            });
        }
    });
});
</script>
@endpush

@endsection 