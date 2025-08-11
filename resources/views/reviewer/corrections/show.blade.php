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

<!-- Breadcrumb Navigation -->
<div class="breadcrumb-navigation">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('reviewer.dashboard') }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('reviewer.assignments') }}">
                    <i class="fas fa-tasks"></i> My Assignments
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                <i class="fas fa-file-alt"></i> Correction Review - {{ $referenceNumber }}
            </li>
        </ol>
    </nav>
</div>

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
                    
                    <!-- Manage/Edit Buttons -->
                    <div class="mt-3">
                        @if($reviewerComment->status === 'agreed' || $reviewerComment->status === 'completed')
                            <a href="{{ route('reviewer.corrections.comment', $correction->id) }}" class="btn btn-outline-secondary me-2">
                                <i class="fas fa-edit"></i> {{ $reviewerComment->status === 'completed' ? 'View/Edit Review' : 'Submit Review' }}
                            </a>
                        @endif
                        <a href="{{ route('reviewer.assignments') }}" class="btn btn-outline-dark me-2">
                            <i class="fas fa-tasks"></i> My Assignments
                        </a>
                        <a href="{{ route('reviewer.dashboard') }}" class="btn btn-outline-primary">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </div>
                    
                    <!-- Status Indicator -->
                    <div class="mt-3">
                        <div class="status-indicator">
                            <span class="status-label">Status:</span>
                            <span class="status-badge badge bg-{{ $statusClass }}">
                                {{ ucfirst($reviewerComment->status) }}
                            </span>
                        </div>
                    </div>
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
                            @if($correction->manuscript_file)
                            <div class="file-item">
                                <div class="file-icon">
                                    <i class="fas fa-file-pdf text-danger"></i>
                                </div>
                                <div class="file-info">
                                    <h4>Corrected Manuscript</h4>
                                    <p class="text-muted">Updated version with changes</p>
                                </div>
                                <div class="file-actions">
                                    <a href="/pro/public/{{ $correction->manuscript_file }}" 
                                       target="_blank" class="btn btn-outline-primary">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                    <a href="/pro/public/{{ $correction->manuscript_file }}" 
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
                                    <a href="/pro/public/{{ $submission->manuscript_file }}" 
                                       target="_blank" class="btn btn-outline-primary">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                    <a href="/pro/public/{{ $submission->manuscript_file }}" 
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
                            @if($reviewerComment->status === 'invited')
                                <button class="btn btn-success w-100 mb-2" onclick="acceptCorrectionReview()">
                                    <i class="fas fa-check"></i> Accept Review Assignment
                                </button>
                            @elseif($reviewerComment->status === 'agreed')
                                <button class="btn btn-primary w-100 mb-2" onclick="showCommentModal()">
                                    <i class="fas fa-comment"></i> Submit Review
                                </button>
                            @elseif($reviewerComment->status === 'completed')
                                <button class="btn btn-outline-primary w-100 mb-2" onclick="showCommentModal(true)">
                                    <i class="fas fa-eye"></i> View My Review
                                </button>
                            @endif
                            
                            <a href="{{ route('reviewer.corrections.comment', $correction->id) }}" class="btn btn-outline-secondary w-100 mb-2">
                                <i class="fas fa-edit"></i> {{ $reviewerComment->status === 'completed' ? 'Edit Review' : 'Review Form' }}
                            </a>
                            
                            <a href="{{ route('reviewer.assignments') }}" class="btn btn-outline-dark w-100 mb-2">
                                <i class="fas fa-tasks"></i> All Assignments
                            </a>
                            
                            <a href="{{ route('reviewer.dashboard') }}" class="btn btn-outline-info w-100">
                                <i class="fas fa-home"></i> Dashboard
                            </a>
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
                                        Accept 
                                    </option>
                                    <option value="minor_revision" {{ old('recommendation', $reviewerComment->recommendation) === 'minor_revision' ? 'selected' : '' }}>
                                        Minor Revision 
                                    </option>
                                    <option value="major_revision" {{ old('recommendation', $reviewerComment->recommendation) === 'major_revision' ? 'selected' : '' }}>
                                        Major Revision 
                                    </option>
                                    <option value="reject" {{ old('recommendation', $reviewerComment->recommendation) === 'reject' ? 'selected' : '' }}>
                                        Reject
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
/* Breadcrumb Navigation - Dashboard Style */
.breadcrumb-navigation {
    background: var(--reviewer-surface);
    padding: var(--reviewer-spacing-lg);
    border-radius: var(--reviewer-radius-md);
    border: 1px solid var(--reviewer-surface-container-high);
    box-shadow: var(--reviewer-elevation-1);
    margin-bottom: var(--reviewer-spacing-lg);
}

.breadcrumb-navigation .breadcrumb {
    margin: 0;
    background: none;
    padding: 0;
}

.breadcrumb-navigation .breadcrumb-item a {
    color: var(--reviewer-primary);
    text-decoration: none;
    font-weight: 500;
    font-size: var(--reviewer-font-size-sm);
}

.breadcrumb-navigation .breadcrumb-item a:hover {
    color: var(--reviewer-primary-dark);
    text-decoration: underline;
}

.breadcrumb-navigation .breadcrumb-item.active {
    color: var(--reviewer-text-secondary);
    font-weight: 600;
}

/* Main Container */
.correction-review-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: var(--reviewer-spacing-lg);
}

/* Header Card - Dashboard Style */
.correction-header-card {
    background: var(--reviewer-surface);
    color: var(--reviewer-text-primary);
    padding: var(--reviewer-spacing-xl);
    border-radius: var(--reviewer-radius-md);
    margin-bottom: var(--reviewer-spacing-lg);
    box-shadow: var(--reviewer-elevation-1);
    border: 1px solid var(--reviewer-surface-container-high);
    transition: all var(--reviewer-transition-medium);
}

.correction-header-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--reviewer-elevation-2);
}

.correction-title-section {
    margin-bottom: var(--reviewer-spacing-lg);
}

.correction-meta-badges {
    margin-bottom: var(--reviewer-spacing-md);
}

.correction-meta-badges .badge {
    margin-right: var(--reviewer-spacing-sm);
    padding: var(--reviewer-spacing-sm) var(--reviewer-spacing-md);
    font-size: var(--reviewer-font-size-sm);
    border-radius: var(--reviewer-radius-md);
    font-weight: 500;
}

.correction-title {
    font-size: var(--reviewer-font-size-h2);
    font-weight: 600;
    margin-bottom: var(--reviewer-spacing-md);
    line-height: 1.3;
    color: var(--reviewer-text-primary);
}

.correction-meta-info {
    display: grid;
    gap: var(--reviewer-spacing-sm);
}

.meta-row {
    display: flex;
    align-items: center;
    gap: var(--reviewer-spacing-sm);
}

.meta-label {
    font-weight: 500;
    color: var(--reviewer-text-secondary);
    font-size: var(--reviewer-font-size-sm);
}

.meta-value {
    font-weight: 400;
    color: var(--reviewer-text-primary);
}

.correction-actions .btn {
    padding: var(--reviewer-spacing-md) var(--reviewer-spacing-lg);
    font-weight: 500;
    border-radius: var(--reviewer-radius-md);
    box-shadow: var(--reviewer-elevation-1);
    font-size: var(--reviewer-font-size-sm);
    transition: all var(--reviewer-transition-medium);
}

.correction-actions .btn:hover {
    transform: translateY(-1px);
    box-shadow: var(--reviewer-elevation-2);
}

.status-indicator {
    display: flex;
    align-items: center;
    gap: var(--reviewer-spacing-sm);
    padding: var(--reviewer-spacing-md);
    background: var(--reviewer-surface-variant);
    border-radius: var(--reviewer-radius-md);
    border: 1px solid var(--reviewer-surface-container-high);
    margin-top: var(--reviewer-spacing-md);
}

.status-label {
    font-weight: 500;
    color: var(--reviewer-text-secondary);
    font-size: var(--reviewer-font-size-sm);
}

.status-badge {
    font-size: var(--reviewer-font-size-sm);
    padding: var(--reviewer-spacing-sm) var(--reviewer-spacing-md);
    border-radius: var(--reviewer-radius-md);
}

/* Content Grid */
.correction-content-grid {
    margin-top: var(--reviewer-spacing-lg);
}

/* Cards - Dashboard Style */
.correction-card, .correction-sidebar-card {
    background: var(--reviewer-surface);
    border-radius: var(--reviewer-radius-md);
    box-shadow: var(--reviewer-elevation-1);
    margin-bottom: var(--reviewer-spacing-lg);
    transition: all var(--reviewer-transition-medium);
    border: 1px solid var(--reviewer-surface-container-high);
    overflow: hidden;
}

.correction-card:hover, .correction-sidebar-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--reviewer-elevation-2);
}

.correction-card .card-header, .correction-sidebar-card .card-header {
    background: var(--reviewer-surface-variant);
    border-bottom: 1px solid var(--reviewer-surface-container-high);
    padding: var(--reviewer-spacing-lg);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.correction-card .card-title, .correction-sidebar-card .card-title {
    margin: 0;
    font-size: var(--reviewer-font-size-h6);
    font-weight: 600;
    color: var(--reviewer-text-primary);
    display: flex;
    align-items: center;
    gap: var(--reviewer-spacing-sm);
}

.correction-card .card-title i, .correction-sidebar-card .card-title i {
    color: var(--reviewer-primary);
    font-size: var(--reviewer-font-size-lg);
}

.correction-card .card-body, .correction-sidebar-card .card-body {
    padding: var(--reviewer-spacing-lg);
}

.changes-content, .response-content, .review-content {
    font-size: var(--reviewer-font-size-body);
    line-height: 1.6;
    color: var(--reviewer-text-primary);
}

.files-grid {
    display: grid;
    gap: var(--reviewer-spacing-md);
}

.file-item {
    display: flex;
    align-items: center;
    gap: var(--reviewer-spacing-md);
    padding: var(--reviewer-spacing-lg);
    background: var(--reviewer-surface-variant);
    border-radius: var(--reviewer-radius-md);
    border: 1px solid var(--reviewer-surface-container-high);
    transition: all var(--reviewer-transition-medium);
}

.file-item:hover {
    background: var(--reviewer-surface-container);
    transform: translateY(-1px);
    box-shadow: var(--reviewer-elevation-1);
}

.file-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--reviewer-surface-container-high);
    border-radius: var(--reviewer-radius-md);
    font-size: var(--reviewer-font-size-xl);
    color: var(--reviewer-primary);
    flex-shrink: 0;
}

.file-info {
    flex: 1;
}

.file-info h4 {
    margin: 0 0 var(--reviewer-spacing-xs);
    font-size: var(--reviewer-font-size-lg);
    font-weight: 600;
    color: var(--reviewer-text-primary);
}

.file-info p {
    margin: 0;
    font-size: var(--reviewer-font-size-sm);
    color: var(--reviewer-text-secondary);
}

.file-actions {
    display: flex;
    gap: var(--reviewer-spacing-sm);
}

.progress-steps {
    display: flex;
    flex-direction: column;
    gap: var(--reviewer-spacing-md);
}

.step {
    display: flex;
    align-items: center;
    gap: var(--reviewer-spacing-md);
    padding: var(--reviewer-spacing-lg);
    background: var(--reviewer-surface-variant);
    border-radius: var(--reviewer-radius-md);
    border: 1px solid var(--reviewer-surface-container-high);
    transition: all var(--reviewer-transition-medium);
    position: relative;
}

.step:not(:last-child)::after {
    content: '';
    position: absolute;
    left: 1.5rem;
    top: 3rem;
    width: 2px;
    height: 1.5rem;
    background: var(--reviewer-surface-container-high);
}

.step.completed {
    background: var(--reviewer-success-surface);
    border-color: var(--reviewer-success);
}

.step.completed::after {
    background: var(--reviewer-success);
}

.step.active {
    background: var(--reviewer-warning-surface);
    border-color: var(--reviewer-warning);
}

.step.active::after {
    background: var(--reviewer-warning);
}

.step-icon {
    width: 3rem;
    height: 3rem;
    border-radius: var(--reviewer-radius-full);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: var(--reviewer-font-size-lg);
    color: var(--reviewer-text-on-primary);
    background: var(--reviewer-text-secondary);
    flex-shrink: 0;
}

.step.completed .step-icon {
    background: var(--reviewer-success);
}

.step.active .step-icon {
    background: var(--reviewer-warning);
}

.step-content h5 {
    margin: 0 0 var(--reviewer-spacing-xs);
    font-size: var(--reviewer-font-size-lg);
    font-weight: 600;
    color: var(--reviewer-text-primary);
}

.step-content small {
    color: var(--reviewer-text-secondary);
    font-size: var(--reviewer-font-size-sm);
}

.stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: var(--reviewer-spacing-md);
}

.stat-item {
    text-align: center;
    padding: var(--reviewer-spacing-lg);
    border-radius: var(--reviewer-radius-md);
    background: var(--reviewer-surface-variant);
    border: 1px solid var(--reviewer-surface-container-high);
    transition: all var(--reviewer-transition-medium);
}

.stat-item:hover {
    background: var(--reviewer-surface-container);
    transform: translateY(-1px);
    box-shadow: var(--reviewer-elevation-1);
}

.stat-value {
    font-size: var(--reviewer-font-size-2xl);
    font-weight: 700;
    color: var(--reviewer-primary);
    margin-bottom: var(--reviewer-spacing-xs);
}

.stat-label {
    font-size: var(--reviewer-font-size-sm);
    color: var(--reviewer-text-secondary);
    font-weight: 500;
}

.action-buttons {
    display: flex;
    flex-direction: column;
    gap: var(--reviewer-spacing-md);
}

.action-buttons .btn {
    justify-content: flex-start;
    text-align: left;
    padding: var(--reviewer-spacing-md) var(--reviewer-spacing-lg);
    border-radius: var(--reviewer-radius-md);
    font-weight: 500;
    transition: all var(--reviewer-transition-medium);
    font-size: var(--reviewer-font-size-sm);
    border: 1px solid var(--reviewer-surface-container-high);
}

.action-buttons .btn:hover {
    transform: translateY(-1px);
    box-shadow: var(--reviewer-elevation-1);
}

.action-buttons .btn i {
    margin-right: var(--reviewer-spacing-sm);
    width: 16px;
    text-align: center;
    color: var(--reviewer-primary);
}

.review-guidelines {
    background: var(--reviewer-info-surface);
    border: 1px solid var(--reviewer-info);
    border-radius: var(--reviewer-radius-md);
    padding: var(--reviewer-spacing-lg);
    margin-top: var(--reviewer-spacing-md);
}

.review-guidelines h6 {
    color: var(--reviewer-info);
    margin-bottom: var(--reviewer-spacing-md);
    font-size: var(--reviewer-font-size-sm);
    font-weight: 600;
}

.review-guidelines ul {
    margin: 0;
    padding-left: var(--reviewer-spacing-lg);
}

.review-guidelines li {
    margin-bottom: var(--reviewer-spacing-sm);
    color: var(--reviewer-text-primary);
    font-size: var(--reviewer-font-size-sm);
}

.review-meta {
    padding: var(--reviewer-spacing-md);
    background: var(--reviewer-surface-variant);
    border-radius: var(--reviewer-radius-md);
    margin-bottom: var(--reviewer-spacing-md);
    border: 1px solid var(--reviewer-surface-container-high);
}

.review-meta small {
    color: var(--reviewer-text-secondary);
    font-size: var(--reviewer-font-size-sm);
}

/* Modal Styling - Dashboard Style */
.modal-content {
    border-radius: var(--reviewer-radius-md);
    border: 1px solid var(--reviewer-surface-container-high);
    box-shadow: var(--reviewer-elevation-3);
}

.modal-header {
    background: var(--reviewer-surface-variant);
    border-bottom: 1px solid var(--reviewer-surface-container-high);
    padding: var(--reviewer-spacing-lg);
}

.modal-title {
    color: var(--reviewer-text-primary);
    font-size: var(--reviewer-font-size-h6);
    font-weight: 600;
}

.modal-body {
    padding: var(--reviewer-spacing-lg);
}

.modal-footer {
    background: var(--reviewer-surface-variant);
    border-top: 1px solid var(--reviewer-surface-container-high);
    padding: var(--reviewer-spacing-lg);
}

/* Form Controls - Dashboard Style */
.form-label {
    color: var(--reviewer-text-primary);
    font-weight: 500;
    font-size: var(--reviewer-font-size-sm);
    margin-bottom: var(--reviewer-spacing-sm);
}

.form-control, .form-select {
    border: 1px solid var(--reviewer-surface-container-high);
    border-radius: var(--reviewer-radius-md);
    padding: var(--reviewer-spacing-md);
    font-size: var(--reviewer-font-size-sm);
    transition: all var(--reviewer-transition-medium);
}

.form-control:focus, .form-select:focus {
    border-color: var(--reviewer-primary);
    box-shadow: 0 0 0 0.2rem var(--reviewer-primary-surface);
}

.form-text {
    color: var(--reviewer-text-secondary);
    font-size: var(--reviewer-font-size-xs);
}

/* Responsive Design */
@media (max-width: 768px) {
    .correction-header-card {
        padding: var(--reviewer-spacing-lg);
        text-align: center;
    }
    
    .correction-title {
        font-size: var(--reviewer-font-size-h3);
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
    
    .correction-actions {
        margin-top: var(--reviewer-spacing-lg);
    }
    
    .action-buttons .btn {
        text-align: center;
    }
}
</style>

<script>
function acceptCorrectionReview() {
    if (!confirm('Accept this correction review assignment?')) return;
    
    // Show loading state
    const button = event.target;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Accepting...';
    button.disabled = true;
    
    fetch(`{{ route('reviewer.corrections.show', $correction->id) }}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ action: 'accept' })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showNotification('Review assignment accepted successfully!', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showNotification(data.message || 'Failed to accept assignment', 'error');
            // Reset button state
            button.innerHTML = originalText;
            button.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error processing request. Please try again.', 'error');
        // Reset button state
        button.innerHTML = originalText;
        button.disabled = false;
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
    toast.style.cssText = `
        top: 20px; 
        right: 20px; 
        z-index: 9999; 
        min-width: 300px; 
        max-width: 400px; 
        box-shadow: var(--reviewer-elevation-2); 
        border: none; 
        border-radius: var(--reviewer-radius-md);
        font-family: var(--reviewer-font-family);
        font-size: var(--reviewer-font-size-sm);
    `;
    toast.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2" style="font-size: 1.2rem; color: ${type === 'success' ? 'var(--reviewer-success)' : 'var(--reviewer-error)'};"></i>
            <span style="flex: 1; color: var(--reviewer-text-primary);">${message}</span>
            <button type="button" class="btn-close ms-2" onclick="this.parentElement.parentElement.remove()" style="background: none; border: none; font-size: 1.2rem; opacity: 0.7; color: var(--reviewer-text-secondary);"></button>
        </div>
    `;
    document.body.appendChild(toast);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (toast.parentElement) {
            toast.remove();
        }
    }, 5000);
    
    // Add click to dismiss
    toast.addEventListener('click', function(e) {
        if (e.target !== this.querySelector('.btn-close')) {
            this.remove();
        }
    });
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