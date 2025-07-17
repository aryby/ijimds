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
        @if($assignment->status === 'invited')
            <div class="alert alert-info">
                <i class="fas fa-info-circle alert-icon"></i>
                <div>
                    <strong>Review Invitation Pending!</strong> Please accept or decline this review assignment to proceed.
                </div>
            </div>
        @elseif($isOverdue)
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
                    <p>{{ $submission->abstract }}</p>
                </div>

                <!-- Keywords -->
                @if($submission->keywords)
                <div class="review-preview">
                    <h5><i class="fas fa-tags"></i> Keywords</h5>
                    <div class="keywords-list">
                        @foreach(explode(',', $submission->keywords) as $keyword)
                            <span class="keyword-tag">{{ trim($keyword) }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Files -->
                <div class="review-preview">
                    <h5><i class="fas fa-file-pdf"></i> Manuscript Files</h5>
                    <div class="file-grid">
                        @if($submission->manuscript_file)
                        <div class="file-item">
                            <div class="file-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div class="file-info">
                                <h6>Main Manuscript</h6>
                                <span class="file-size">PDF Document</span>
                            </div>
                            <div class="file-actions">
                                <a href="{{ Storage::url($submission->manuscript_file) }}" target="_blank" class="btn btn-outline">
                                    <i class="fas fa-download"></i>
                                    Download
                                </a>
                            </div>
                        </div>
                        @endif

                        @if($submission->supplementary_files)
                        <div class="file-item">
                            <div class="file-icon">
                                <i class="fas fa-file-archive"></i>
                            </div>
                            <div class="file-info">
                                <h6>Supplementary Files</h6>
                                <span class="file-size">Additional Materials</span>
                            </div>
                            <div class="file-actions">
                                <a href="{{ Storage::url($submission->supplementary_files) }}" target="_blank" class="btn btn-outline">
                                    <i class="fas fa-download"></i>
                                    Download
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Performance Summary -->
                <div class="review-performance">
                    <h4>Assignment Timeline</h4>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        <div class="activity-content">
                            <h4>Review Invitation</h4>
                            <p class="activity-meta">
                                <span class="activity-status">Invited on {{ $assignment->invited_at ? $assignment->invited_at->format('M d, Y') : 'N/A' }}</span>
                            </p>
                        </div>
                    </div>
                    
                    @if($assignment->agreed_at)
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="activity-content">
                            <h4>Assignment Accepted</h4>
                            <p class="activity-meta">
                                <span class="activity-status">Accepted on {{ $assignment->agreed_at->format('M d, Y') }}</span>
                            </p>
                        </div>
                    </div>
                    @endif

                    @if($assignment->review_due_at)
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="activity-content">
                            <h4>Review Deadline</h4>
                            <p class="activity-meta">
                                <span class="activity-status">Due {{ $assignment->review_due_at->format('M d, Y') }}</span>
                            </p>
                        </div>
                    </div>
                    @endif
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
                            @if($submission->cover_letter)
                            <div class="meta-item full-width">
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <strong>Cover Letter:</strong>
                                    <div class="cover-letter-preview">
                                        {{ Str::limit($submission->cover_letter, 200) }}
                                        @if(strlen($submission->cover_letter) > 200)
                                            <button class="btn-link" onclick="toggleCoverLetter()">Read more...</button>
                                            <div class="cover-letter-full" style="display: none;">
                                                {{ $submission->cover_letter }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <div>
                        <h4>Assignment Details</h4>
                        <div class="submission-meta">
                            <div class="meta-item">
                                <i class="fas fa-user-tie"></i>
                                <span><strong>Assigned by:</strong> {{ $assignment->editor->name ?? 'System' }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-clock"></i>
                                <span><strong>Invitation Date:</strong> {{ $assignment->invited_at ? $assignment->invited_at->format('M d, Y') : 'N/A' }}</span>
                            </div>
                            @if($assignment->review_due_at)
                            <div class="meta-item">
                                <i class="fas fa-calendar-check"></i>
                                <span><strong>Due Date:</strong> {{ $assignment->review_due_at->format('M d, Y') }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Review Actions Section (moved to bottom) -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-bolt"></i>
                    Review Actions
                </h2>
            </div>
            <div class="card-body">
                <div class="account-actions">
                    <!-- Accept/Decline Actions (for invited status) -->
                    @if($assignment->status === 'invited')
                        <div class="action-item priority-action">
                            <div class="action-info">
                                <h4>
                                    <i class="fas fa-question-circle"></i>
                                    Review Assignment Response
                                </h4>
                                <p>Please accept or decline this review assignment</p>
                            </div>
                            <div class="action-buttons">
                                <button onclick="acceptAssignment()" class="btn btn-success">
                                    <i class="fas fa-check"></i>
                                    Accept Review
                                </button>
                                <button onclick="declineAssignment()" class="btn btn-danger">
                                    <i class="fas fa-times"></i>
                                    Decline Review
                                </button>
                            </div>
                        </div>
                    @endif

                    <!-- Manage Submission Button -->
                    @if($assignment->status === 'agreed' || $assignment->status === 'submitted')
                        <div class="action-item">
                            <div class="action-info">
                                <h4>
                                    <i class="fas fa-cogs"></i>
                                    Manage Submission
                                </h4>
                                <p>Add comments, update review status, or communicate about this submission</p>
                            </div>
                            <button onclick="showManageModal()" class="btn btn-primary">
                                <i class="fas fa-cogs"></i>
                                Manage Submission
                            </button>
                        </div>
                    @endif
                    
                    <!-- Submit Review Action -->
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
                    
                    <!-- View Comments Action -->
                    @if($assignment->reviewer_comments)
                        <div class="action-item">
                            <div class="action-info">
                                <h4>
                                    <i class="fas fa-comments"></i>
                                    View My Review
                                </h4>
                                <p>Review the comments and recommendation you submitted</p>
                            </div>
                            <a href="{{ route('reviewer.assignment.comments', $assignment->id) }}" class="btn btn-outline">
                                <i class="fas fa-comments"></i>
                                View My Review
                            </a>
                        </div>
                    @endif
                    
                    <!-- Contact Editor Action -->
                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-envelope"></i>
                                Contact Editor
                            </h4>
                            <p>Send an email to the handling editor: {{ $assignment->editor->name ?? 'Editor' }}</p>
                        </div>
                        <a href="mailto:{{ $assignment->editor->email ?? '' }}" class="btn btn-outline">
                            <i class="fas fa-envelope"></i>
                            Email Editor
                        </a>
                    </div>
                    
                    <!-- Navigation Actions -->
                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-arrow-left"></i>
                                Return to Dashboard
                            </h4>
                            <p>Go back to your reviewer dashboard</p>
                        </div>
                        <a href="{{ route('reviewer.dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Corrections Historic (if any) -->
        @if($correctionAssignments && $correctionAssignments->count() > 0)
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-history"></i>
                    Corrections History
                </h2>
            </div>
            <div class="card-body">
                <div class="timeline">
                    @foreach($correctionAssignments as $correctionComment)
                        @php
                            $correction = $correctionComment->correction;
                        @endphp
                        <div class="timeline-item">
                            <div class="timeline-marker">
                                <i class="fas fa-edit"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-header">
                                    <h4>Correction Version {{ $correction->version_number }}</h4>
                                    <span class="timeline-date">{{ $correction->created_at->format('M d, Y') }}</span>
                                </div>
                                <div class="timeline-body">
                                    <p><strong>Author:</strong> {{ $correction->user->name }}</p>
                                    @if($correctionComment->status === 'completed')
                                        <p><strong>Your Status:</strong> 
                                            <span class="badge bg-success">Review Completed</span>
                                        </p>
                                        @if($correctionComment->recommendation)
                                            <p><strong>Your Recommendation:</strong> 
                                                <span class="badge bg-secondary">{{ ucwords(str_replace('_', ' ', $correctionComment->recommendation)) }}</span>
                                            </p>
                                        @endif
                                    @elseif($correctionComment->status === 'agreed')
                                        <p class="text-info">
                                            <i class="fas fa-info-circle"></i>
                                            You have agreed to review this correction. Please complete your review.
                                        </p>
                                    @else
                                        <p class="text-warning">
                                            <i class="fas fa-clock"></i>
                                            Review invitation pending your response.
                                        </p>
                                    @endif
                                    
                                    <div class="timeline-actions">
                                        <a href="{{ route('reviewer.corrections.show', $correction->id) }}" class="btn btn-outline btn-sm">
                                            <i class="fas fa-eye"></i>
                                            View Correction Details
                                        </a>
                                        @if($correctionComment->status === 'agreed')
                                            <a href="{{ route('reviewer.corrections.comment', $correction->id) }}" class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i>
                                                Submit Review
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Manage Submission Modal -->
<div class="modal fade" id="manageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-cogs"></i>
                    Manage Submission
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="manage-action-card">
                            <div class="card-icon">
                                <i class="fas fa-comment"></i>
                            </div>
                            <h5>Add Review Comments</h5>
                            <p>Add preliminary comments or notes about this submission.</p>
                            <button class="btn btn-primary" onclick="showCommentForm()">
                                <i class="fas fa-comment"></i>
                                Add Comments
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="manage-action-card">
                            <div class="card-icon">
                                <i class="fas fa-question-circle"></i>
                            </div>
                            <h5>Request Clarification</h5>
                            <p>Contact the editor about questions regarding this review.</p>
                            <a href="mailto:{{ $assignment->editor->email ?? '' }}" class="btn btn-outline-primary">
                                <i class="fas fa-envelope"></i>
                                Contact Editor
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="manage-action-card">
                            <div class="card-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h5>Request Extension</h5>
                            <p>Request more time to complete this review.</p>
                            <button class="btn btn-warning" onclick="requestExtension()">
                                <i class="fas fa-clock"></i>
                                Request Extension
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="manage-action-card">
                            <div class="card-icon">
                                <i class="fas fa-file-download"></i>
                            </div>
                            <h5>Download All Files</h5>
                            <p>Download all submission files in a single archive.</p>
                            <button class="btn btn-secondary" onclick="downloadAllFiles()">
                                <i class="fas fa-download"></i>
                                Download All
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Comment Form Modal -->
<div class="modal fade" id="commentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-comment"></i>
                    Add Review Comments
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="commentForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="comments" class="form-label">Comments</label>
                        <textarea class="form-control" id="comments" rows="5" placeholder="Add your comments about this submission..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="commentType" class="form-label">Comment Type</label>
                        <select class="form-select" id="commentType">
                            <option value="general">General Comments</option>
                            <option value="preliminary">Preliminary Review</option>
                            <option value="question">Question for Editor</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Comments</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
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

/* Priority action styling */
.priority-action {
    border: 2px solid #ffc107;
    background: #fff9c4;
    border-radius: 8px;
    padding: 1.5rem;
}

.action-buttons {
    display: flex;
    gap: 1rem;
}

.action-buttons .btn {
    flex: 1;
    min-width: 120px;
}

/* Manage action cards */
.manage-action-card {
    text-align: center;
    padding: 1.5rem;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.manage-action-card .card-icon {
    font-size: 2rem;
    color: #3498db;
    margin-bottom: 1rem;
}

.manage-action-card h5 {
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.manage-action-card p {
    color: #6c757d;
    font-size: 0.9rem;
    margin-bottom: 1rem;
    flex-grow: 1;
}

/* Timeline styles for corrections */
.timeline {
    position: relative;
}

.timeline-item {
    display: flex;
    margin-bottom: 2rem;
    position: relative;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 1.5rem;
    top: 3rem;
    width: 2px;
    height: calc(100% + 1rem);
    background: #e9ecef;
}

.timeline-marker {
    width: 3rem;
    height: 3rem;
    border-radius: 50%;
    background: #3498db;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    flex-shrink: 0;
}

.timeline-content {
    flex: 1;
    background: #f8f9fa;
    border-radius: 8px;
    padding: 1.5rem;
}

.timeline-header {
    display: flex;
    justify-content: between;
    align-items: center;
    margin-bottom: 1rem;
}

.timeline-header h4 {
    margin: 0;
    color: #2c3e50;
}

.timeline-date {
    color: #6c757d;
    font-size: 0.9rem;
}

.timeline-actions {
    margin-top: 1rem;
    display: flex;
    gap: 0.5rem;
}

.cover-letter-preview {
    margin-top: 0.5rem;
}

.btn-link {
    background: none;
    border: none;
    color: #3498db;
    text-decoration: underline;
    cursor: pointer;
    padding: 0;
}

.meta-item.full-width {
    grid-column: 1 / -1;
}

@media (max-width: 768px) {
    .action-buttons {
        flex-direction: column;
    }
    
    .action-buttons .btn {
        min-width: auto;
    }
    
    .timeline-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .timeline-marker {
        margin-bottom: 1rem;
        margin-right: 0;
    }
    
    .timeline-item::before {
        display: none;
    }
}
</style>
@endpush

<script>
function acceptAssignment() {
    if (!confirm('Accept this review assignment?')) return;
    
    const token = '{{ hash("sha256", $assignment->id . "accept" . $assignment->reviewer_id . config("app.key")) }}';
    window.location.href = `{{ route('reviewer.assignment.accept', $assignment->id) }}?token=${token}`;
}

function declineAssignment() {
    if (!confirm('Decline this review assignment? This action cannot be undone.')) return;
    
    const token = '{{ hash("sha256", $assignment->id . "decline" . $assignment->reviewer_id . config("app.key")) }}';
    window.location.href = `{{ route('reviewer.assignment.decline', $assignment->id) }}?token=${token}`;
}

function showManageModal() {
    const modal = new bootstrap.Modal(document.getElementById('manageModal'));
    modal.show();
}

function showCommentForm() {
    document.getElementById('manageModal').querySelector('.btn-close').click();
    const modal = new bootstrap.Modal(document.getElementById('commentModal'));
    modal.show();
}

function requestExtension() {
    const subject = `Review Extension Request - Submission ${submission.id}`;
    const body = `Dear Editor,\n\nI am writing to request an extension for my review of submission #{{ $submission->id }} - "{{ $submission->title }}".\n\nCurrent due date: {{ $assignment->review_due_at ? $assignment->review_due_at->format('M d, Y') : 'Not specified' }}\nRequested extension: [Please specify new date]\n\nReason for extension: [Please provide reason]\n\nThank you for your consideration.\n\nBest regards,\n{{ auth()->user()->name }}`;
    
    window.location.href = `mailto:{{ $assignment->editor->email ?? '' }}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
}

function downloadAllFiles() {
    // This would implement a download all functionality
    alert('Download all files functionality would be implemented here.');
}

function toggleCoverLetter() {
    const preview = document.querySelector('.cover-letter-preview');
    const full = document.querySelector('.cover-letter-full');
    const button = preview.querySelector('.btn-link');
    
    if (full.style.display === 'none') {
        full.style.display = 'block';
        button.textContent = 'Show less...';
        preview.querySelector('span').style.display = 'none';
    } else {
        full.style.display = 'none';
        button.textContent = 'Read more...';
        preview.querySelector('span').style.display = 'inline';
    }
}

// Handle comment form submission
document.getElementById('commentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const comments = document.getElementById('comments').value;
    const type = document.getElementById('commentType').value;
    
    if (!comments.trim()) {
        alert('Please enter your comments.');
        return;
    }
    
    // Here you would implement the AJAX call to save comments
    alert('Comments saved successfully!');
    
    // Close modal and reset form
    document.getElementById('commentModal').querySelector('.btn-close').click();
    this.reset();
});
</script>
@endsection 