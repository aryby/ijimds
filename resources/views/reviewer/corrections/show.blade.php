@extends('layouts.reviewer')

@section('title', 'Review Correction')
@section('header', 'Review Correction')
@section('breadcrumb', 'Correction Review')

@section('content')
@php
    $submission = $correction->submission;
    $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
    $statusClass = match($reviewerComment->status) {
        'invited' => 'warning',
        'agreed' => 'info',
        'completed' => 'success',
        default => 'secondary'
    };
@endphp

<div class="correction-review-container">
    <!-- Header Section -->
    <div class="correction-header-card">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="correction-title-section">
                    <div class="correction-meta-badges">
                        <span class="badge bg-primary">Version {{ $correction->version_number }}</span>
                        <span class="badge bg-{{ $statusClass }}">{{ ucfirst($reviewerComment->status) }}</span>
                        <span class="badge bg-secondary">{{ $referenceNumber }}</span>
                    </div>
                    <h1 class="correction-title">{{ $submission->title }}</h1>
                    <div class="correction-meta-info">
                        <div class="meta-row">
                            <span class="meta-label"><i class="fas fa-user"></i> Author:</span>
                            <span class="meta-value">{{ $submission->user->name }}</span>
                        </div>
                        <div class="meta-row">
                            <span class="meta-label"><i class="fas fa-calendar"></i> Submitted:</span>
                            <span class="meta-value">{{ $correction->created_at->format('F d, Y') }}</span>
                        </div>
                        <div class="meta-row">
                            <span class="meta-label"><i class="fas fa-tag"></i> Category:</span>
                            <span class="meta-value">{{ $submission->category->name ?? 'Uncategorized' }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-end">
                <div class="correction-actions">
                    @if($reviewerComment->status === 'invited')
                        <button class="btn btn-success btn-lg" onclick="acceptCorrectionReview()">
                            <i class="fas fa-check"></i> Accept Review
                        </button>
                    @elseif($reviewerComment->status === 'agreed')
                        <button class="btn btn-primary btn-lg" onclick="showCommentModal()">
                            <i class="fas fa-comment"></i> Submit Review
                        </button>
                    @else
                        <button class="btn btn-outline-primary" onclick="showCommentModal(true)">
                            <i class="fas fa-eye"></i> View My Review
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="correction-content-grid">
        <div class="row">
            <!-- Left Column - Correction Details -->
            <div class="col-lg-8">
                <!-- Changes Summary -->
                <div class="card correction-card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-list-alt"></i>
                            Summary of Changes
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="changes-content">
                            {!! nl2br(e($correction->change_summary)) !!}
                        </div>
                    </div>
                </div>

                <!-- Response to Reviewers -->
                <div class="card correction-card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-reply"></i>
                            Response to Reviewers
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="response-content">
                            {!! nl2br(e($correction->response_to_reviewers)) !!}
                        </div>
                    </div>
                </div>

                <!-- Files Section -->
                <div class="card correction-card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-file-pdf"></i>
                            Correction Files
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="files-grid">
                            @if($correction->corrected_manuscript_path)
                            <div class="file-item">
                                <div class="file-icon">
                                    <i class="fas fa-file-pdf text-danger"></i>
                                </div>
                                <div class="file-info">
                                    <h4>Corrected Manuscript</h4>
                                    <p class="text-muted">Updated version with changes</p>
                                </div>
                                <div class="file-actions">
                                    <a href="{{ Storage::url($correction->corrected_manuscript_path) }}" 
                                       target="_blank" class="btn btn-outline-primary">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                    <a href="{{ Storage::url($correction->corrected_manuscript_path) }}" 
                                       target="_blank" class="btn btn-outline-secondary">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </div>
                            </div>
                            @endif

                            <!-- Original Files for Comparison -->
                            @if($submission->manuscript_file)
                            <div class="file-item">
                                <div class="file-icon">
                                    <i class="fas fa-file-alt text-primary"></i>
                                </div>
                                <div class="file-info">
                                    <h4>Original Manuscript</h4>
                                    <p class="text-muted">For comparison purposes</p>
                                </div>
                                <div class="file-actions">
                                    <a href="{{ Storage::url($submission->manuscript_file) }}" 
                                       target="_blank" class="btn btn-outline-primary">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                    <a href="{{ Storage::url($submission->manuscript_file) }}" 
                                       target="_blank" class="btn btn-outline-secondary">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- My Review Section -->
                @if($reviewerComment->status === 'completed')
                <div class="card correction-card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-star"></i>
                            My Review
                        </h3>
                        <div class="card-actions">
                            <span class="badge bg-{{ $reviewerComment->recommendation === 'accept' ? 'success' : 'warning' }}">
                                {{ ucwords(str_replace('_', ' ', $reviewerComment->recommendation)) }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="review-content">
                            <div class="review-meta">
                                <small class="text-muted">
                                    <i class="fas fa-clock"></i> 
                                    Reviewed on {{ $reviewerComment->reviewed_at->format('F d, Y \a\t g:i A') }}
                                </small>
                            </div>
                            <div class="review-comments mt-3">
                                {!! nl2br(e($reviewerComment->reviewer_comments)) !!}
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Column - Sidebar -->
            <div class="col-lg-4">
                <!-- Review Progress -->
                <div class="card correction-sidebar-card">
                    <div class="card-header">
                        <h4 class="card-title">
                            <i class="fas fa-tasks"></i>
                            Review Progress
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="progress-steps">
                            <div class="step {{ $reviewerComment->status !== 'invited' ? 'completed' : 'active' }}">
                                <div class="step-icon">
                                    <i class="fas fa-{{ $reviewerComment->status !== 'invited' ? 'check' : 'clock' }}"></i>
                                </div>
                                <div class="step-content">
                                    <h5>Review Invitation</h5>
                                    <small>{{ $reviewerComment->invited_at ? $reviewerComment->invited_at->format('M d, Y') : 'Pending' }}</small>
                                </div>
                            </div>
                            
                            <div class="step {{ $reviewerComment->status === 'completed' ? 'completed' : ($reviewerComment->status === 'agreed' ? 'active' : '') }}">
                                <div class="step-icon">
                                    <i class="fas fa-{{ $reviewerComment->status === 'completed' ? 'check' : ($reviewerComment->status === 'agreed' ? 'edit' : 'circle') }}"></i>
                                </div>
                                <div class="step-content">
                                    <h5>Review in Progress</h5>
                                    <small>{{ $reviewerComment->agreed_at ? $reviewerComment->agreed_at->format('M d, Y') : 'Not started' }}</small>
                                </div>
                            </div>
                            
                            <div class="step {{ $reviewerComment->status === 'completed' ? 'completed' : '' }}">
                                <div class="step-icon">
                                    <i class="fas fa-{{ $reviewerComment->status === 'completed' ? 'check' : 'circle' }}"></i>
                                </div>
                                <div class="step-content">
                                    <h5>Review Completed</h5>
                                    <small>{{ $reviewerComment->reviewed_at ? $reviewerComment->reviewed_at->format('M d, Y') : 'Pending' }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Correction Statistics -->
                <div class="card correction-sidebar-card">
                    <div class="card-header">
                        <h4 class="card-title">
                            <i class="fas fa-chart-bar"></i>
                            Correction Info
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="stats-grid">
                            <div class="stat-item">
                                <div class="stat-value">{{ $correction->version_number }}</div>
                                <div class="stat-label">Version Number</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">{{ $correction->reviewerComments->count() }}</div>
                                <div class="stat-label">Total Reviewers</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">{{ $correction->reviewerComments->where('status', 'completed')->count() }}</div>
                                <div class="stat-label">Completed Reviews</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">{{ $correction->created_at->diffForHumans() }}</div>
                                <div class="stat-label">Submitted</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card correction-sidebar-card">
                    <div class="card-header">
                        <h4 class="card-title">
                            <i class="fas fa-bolt"></i>
                            Quick Actions
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="action-buttons">
                            <a href="{{ route('reviewer.submissions.show', $submission->id) }}" class="btn btn-outline-primary">
                                <i class="fas fa-file-alt"></i>
                                View Original Submission
                            </a>
                            
                            <a href="{{ route('reviewer.dashboard') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i>
                                Back to Dashboard
                            </a>
                            
                            <a href="{{ route('reviewer.completed') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-list"></i>
                                All Completed Reviews
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Comment Modal -->
<div class="modal fade" id="commentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-comment"></i>
                    <span id="modalTitle">Submit Review</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="reviewForm" action="{{ route('reviewer.corrections.comment.store', $correction->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="recommendation" class="form-label">
                                    <i class="fas fa-star"></i> Recommendation <span class="text-danger">*</span>
                                </label>
                                <select name="recommendation" id="recommendation" class="form-select" required 
                                        {{ $reviewerComment->status === 'completed' ? 'disabled' : '' }}>
                                    <option value="">Select your recommendation</option>
                                    <option value="accept" {{ old('recommendation', $reviewerComment->recommendation) === 'accept' ? 'selected' : '' }}>
                                        Accept - Correction is satisfactory
                                    </option>
                                    <option value="minor_revision" {{ old('recommendation', $reviewerComment->recommendation) === 'minor_revision' ? 'selected' : '' }}>
                                        Minor Revision - Small changes needed
                                    </option>
                                    <option value="major_revision" {{ old('recommendation', $reviewerComment->recommendation) === 'major_revision' ? 'selected' : '' }}>
                                        Major Revision - Significant changes required
                                    </option>
                                    <option value="reject" {{ old('recommendation', $reviewerComment->recommendation) === 'reject' ? 'selected' : '' }}>
                                        Reject - Correction is not satisfactory
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reviewer_comments" class="form-label">
                            <i class="fas fa-comments"></i> Detailed Comments <span class="text-danger">*</span>
                        </label>
                        <textarea name="reviewer_comments" id="reviewer_comments" class="form-control" rows="8" 
                                  placeholder="Please provide detailed feedback on the author's corrections..." required
                                  {{ $reviewerComment->status === 'completed' ? 'readonly' : '' }}>{{ old('reviewer_comments', $reviewerComment->reviewer_comments) }}</textarea>
                        <div class="form-text">
                            <i class="fas fa-info-circle"></i> 
                            Please provide constructive feedback on whether the author has adequately addressed the previous review comments.
                        </div>
                    </div>
                    
                    <div class="review-guidelines">
                        <h6><i class="fas fa-lightbulb"></i> Review Guidelines:</h6>
                        <ul>
                            <li>Check if the author has addressed all previous reviewer comments</li>
                            <li>Evaluate the quality and adequacy of the changes made</li>
                            <li>Consider whether the response to reviewers is clear and comprehensive</li>
                            <li>Assess if any additional changes are needed</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    @if($reviewerComment->status !== 'completed')
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Submit Review
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.correction-review-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 1.5rem;
}

.correction-header-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem;
    border-radius: 12px;
    margin-bottom: 2rem;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.correction-title-section {
    margin-bottom: 1rem;
}

.correction-meta-badges {
    margin-bottom: 1rem;
}

.correction-meta-badges .badge {
    margin-right: 0.5rem;
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
}

.correction-title {
    font-size: 1.75rem;
    font-weight: 600;
    margin-bottom: 1rem;
    line-height: 1.3;
}

.correction-meta-info {
    display: grid;
    gap: 0.5rem;
}

.meta-row {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.meta-label {
    font-weight: 500;
    opacity: 0.9;
}

.meta-value {
    font-weight: 400;
}

.correction-actions .btn {
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.correction-content-grid {
    margin-top: 2rem;
}

.correction-card, .correction-sidebar-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    margin-bottom: 1.5rem;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.correction-card:hover, .correction-sidebar-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

.correction-card .card-header, .correction-sidebar-card .card-header {
    background: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
    border-radius: 12px 12px 0 0;
    padding: 1.25rem;
}

.correction-card .card-title, .correction-sidebar-card .card-title {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
    color: #2c3e50;
}

.correction-card .card-title i, .correction-sidebar-card .card-title i {
    margin-right: 0.5rem;
    color: #3498db;
}

.correction-card .card-body, .correction-sidebar-card .card-body {
    padding: 1.5rem;
}

.changes-content, .response-content, .review-content {
    font-size: 1rem;
    line-height: 1.6;
    color: #555;
}

.files-grid {
    display: grid;
    gap: 1rem;
}

.file-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.25rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    background: #f8f9fa;
    transition: all 0.2s ease;
}

.file-item:hover {
    border-color: #3498db;
    background: #fff;
}

.file-icon {
    font-size: 2.5rem;
    min-width: 4rem;
    text-align: center;
}

.file-info {
    flex: 1;
}

.file-info h4 {
    margin: 0 0 0.25rem;
    font-size: 1.1rem;
    font-weight: 600;
    color: #2c3e50;
}

.file-info p {
    margin: 0;
    font-size: 0.9rem;
}

.file-actions {
    display: flex;
    gap: 0.5rem;
}

.progress-steps {
    display: grid;
    gap: 1.5rem;
}

.step {
    display: flex;
    align-items: center;
    gap: 1rem;
    position: relative;
}

.step:not(:last-child)::after {
    content: '';
    position: absolute;
    left: 1.5rem;
    top: 3rem;
    width: 2px;
    height: 1.5rem;
    background: #e9ecef;
}

.step.completed::after {
    background: #28a745;
}

.step.active::after {
    background: #ffc107;
}

.step-icon {
    width: 3rem;
    height: 3rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: white;
    background: #6c757d;
}

.step.completed .step-icon {
    background: #28a745;
}

.step.active .step-icon {
    background: #ffc107;
}

.step-content h5 {
    margin: 0 0 0.25rem;
    font-size: 1rem;
    font-weight: 600;
    color: #2c3e50;
}

.step-content small {
    color: #6c757d;
}

.stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.stat-item {
    text-align: center;
    padding: 1rem;
    border-radius: 8px;
    background: #f8f9fa;
}

.stat-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #3498db;
    margin-bottom: 0.25rem;
}

.stat-label {
    font-size: 0.85rem;
    color: #6c757d;
    font-weight: 500;
}

.action-buttons {
    display: grid;
    gap: 0.75rem;
}

.action-buttons .btn {
    justify-content: flex-start;
    text-align: left;
}

.action-buttons .btn i {
    margin-right: 0.5rem;
}

.review-guidelines {
    background: #e3f2fd;
    border: 1px solid #bbdefb;
    border-radius: 8px;
    padding: 1rem;
    margin-top: 1rem;
}

.review-guidelines h6 {
    color: #1976d2;
    margin-bottom: 0.75rem;
}

.review-guidelines ul {
    margin: 0;
    padding-left: 1.5rem;
}

.review-guidelines li {
    margin-bottom: 0.5rem;
    color: #555;
}

.review-meta {
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 6px;
    margin-bottom: 1rem;
}

@media (max-width: 768px) {
    .correction-header-card {
        padding: 1.5rem;
        text-align: center;
    }
    
    .correction-title {
        font-size: 1.5rem;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .file-item {
        flex-direction: column;
        text-align: center;
    }
    
    .file-actions {
        width: 100%;
        justify-content: center;
    }
}
</style>

<script>
function acceptCorrectionReview() {
    if (!confirm('Accept this correction review assignment?')) return;
    
    fetch(`{{ route('reviewer.corrections.show', $correction->id) }}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ action: 'accept' })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Review assignment accepted!', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showNotification('Failed to accept assignment', 'error');
        }
    })
    .catch(error => {
        showNotification('Error processing request', 'error');
    });
}

function showCommentModal(readonly = false) {
    const modal = new bootstrap.Modal(document.getElementById('commentModal'));
    const modalTitle = document.getElementById('modalTitle');
    const form = document.getElementById('reviewForm');
    
    if (readonly) {
        modalTitle.textContent = 'My Review';
        form.querySelectorAll('input, textarea, select').forEach(el => el.disabled = true);
        form.querySelector('button[type="submit"]').style.display = 'none';
    } else {
        modalTitle.textContent = 'Submit Review';
        form.querySelectorAll('input, textarea, select').forEach(el => el.disabled = false);
        form.querySelector('button[type="submit"]').style.display = 'inline-block';
    }
    
    modal.show();
}

function showNotification(message, type) {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close ms-auto" onclick="this.parentElement.parentElement.remove()"></button>
        </div>
    `;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 5000);
}

// Auto-resize textarea
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('reviewer_comments');
    if (textarea) {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
    }
});
</script>
@endsection 