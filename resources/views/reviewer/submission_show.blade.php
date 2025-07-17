@extends('layouts.reviewer')

@section('title', 'Submission Details')
@section('header', 'Submission Details')
@section('breadcrumb', 'Submission View')

@section('content')
@php
    $author = $submission->user;
    $statusBadge = match($submission->status) {
        'submitted' => 'bg-primary',
        'under_review' => 'bg-warning',
        'accepted' => 'bg-success',
        'rejected' => 'bg-danger',
        'revision_requested' => 'bg-info',
        default => 'bg-secondary'
    };
@endphp

<div class="profile-page">
    <!-- Submission Header -->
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
                    <span class="stat-number">{{ $submission->id }}</span>
                    <span class="stat-label">Submission ID</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $submission->submission_date ? $submission->submission_date->format('M d, Y') : 'N/A' }}</span>
                    <span class="stat-label">Submitted</span>
                </div>
                <div class="stat-item">
                    <span class="badge {{ $statusBadge }}">{{ ucfirst(str_replace('_', ' ', $submission->status)) }}</span>
                    <span class="stat-label">Status</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Left Column - Main Content -->
        <div class="col-lg-8">
            <!-- Submission Details -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-info-circle"></i>
                        Submission Information
                    </h2>
                </div>
                <div class="card-body">
                    <!-- Abstract -->
                    <div class="submission-section">
                        <h3 class="section-title">
                            <i class="fas fa-align-left"></i>
                            Abstract
                        </h3>
                        <div class="section-content">
                            <p>{{ $submission->abstract }}</p>
                        </div>
                    </div>

                    <!-- Keywords -->
                    @if($submission->keywords)
                    <div class="submission-section">
                        <h3 class="section-title">
                            <i class="fas fa-tags"></i>
                            Keywords
                        </h3>
                        <div class="section-content">
                            <div class="keywords-list">
                                @foreach(explode(',', $submission->keywords) as $keyword)
                                    <span class="keyword-tag">{{ trim($keyword) }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Cover Letter -->
                    @if($submission->cover_letter)
                    <div class="submission-section">
                        <h3 class="section-title">
                            <i class="fas fa-envelope"></i>
                            Cover Letter
                        </h3>
                        <div class="section-content">
                            <div class="bg-light p-3 rounded">
                                {!! nl2br(e($submission->cover_letter)) !!}
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Files -->
                    <div class="submission-section">
                        <h3 class="section-title">
                            <i class="fas fa-file-pdf"></i>
                            Submission Files
                        </h3>
                        <div class="section-content">
                            <div class="files-grid">
                                @if($submission->manuscript_file)
                                <div class="file-item">
                                    <div class="file-icon">
                                        <i class="fas fa-file-pdf"></i>
                                    </div>
                                    <div class="file-info">
                                        <h4>Manuscript</h4>
                                        <p class="text-muted">Main submission file</p>
                                    </div>
                                    <div class="file-actions">
                                        <a href="{{ Storage::url($submission->manuscript_file) }}" 
                                           target="_blank" class="btn btn-outline">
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
                                        <h4>Supplementary Files</h4>
                                        <p class="text-muted">Additional materials</p>
                                    </div>
                                    <div class="file-actions">
                                        <a href="{{ Storage::url($submission->supplementary_files) }}" 
                                           target="_blank" class="btn btn-outline">
                                            <i class="fas fa-download"></i>
                                            Download
                                        </a>
                                    </div>
                                </div>
                                @endif

                                @if($submission->revised_manuscript)
                                <div class="file-item">
                                    <div class="file-icon">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <div class="file-info">
                                        <h4>Revised Manuscript</h4>
                                        <p class="text-muted">Author's revision</p>
                                    </div>
                                    <div class="file-actions">
                                        <a href="{{ Storage::url($submission->revised_manuscript) }}" 
                                           target="_blank" class="btn btn-outline">
                                            <i class="fas fa-download"></i>
                                            Download
                                        </a>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Response to Reviewers (if available) -->
                    @if($submission->response_to_reviewers)
                    <div class="submission-section">
                        <h3 class="section-title">
                            <i class="fas fa-reply"></i>
                            Response to Reviewers
                        </h3>
                        <div class="section-content">
                            <div class="bg-light p-3 rounded">
                                {!! nl2br(e($submission->response_to_reviewers)) !!}
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Sidebar -->
        <div class="col-lg-4">
            <!-- Submission Meta -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info"></i>
                        Submission Details
                    </h3>
                </div>
                <div class="card-body">
                    <div class="meta-list">
                        <div class="meta-item">
                            <strong>Author:</strong>
                            <span>{{ $author->name }}</span>
                        </div>
                        <div class="meta-item">
                            <strong>Category:</strong>
                            <span>{{ $submission->category->name ?? 'Uncategorized' }}</span>
                        </div>
                        <div class="meta-item">
                            <strong>Submitted:</strong>
                            <span>{{ $submission->submission_date ? $submission->submission_date->format('F d, Y') : 'N/A' }}</span>
                        </div>
                        <div class="meta-item">
                            <strong>Status:</strong>
                            <span class="badge {{ $statusBadge }}">{{ ucfirst(str_replace('_', ' ', $submission->status)) }}</span>
                        </div>
                        @if($submission->review_deadline)
                        <div class="meta-item">
                            <strong>Review Deadline:</strong>
                            <span>{{ $submission->review_deadline->format('F d, Y') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Your Assignment Info -->
            @if($assignment)
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tasks"></i>
                        Your Assignment
                    </h3>
                </div>
                <div class="card-body">
                    <div class="meta-list">
                        <div class="meta-item">
                            <strong>Status:</strong>
                            <span class="badge bg-{{ $assignment->status === 'completed' ? 'success' : 'primary' }}">
                                {{ ucfirst(str_replace('_', ' ', $assignment->status)) }}
                            </span>
                        </div>
                        @if($assignment->invited_at)
                        <div class="meta-item">
                            <strong>Invited:</strong>
                            <span>{{ $assignment->invited_at->format('M d, Y') }}</span>
                        </div>
                        @endif
                        @if($assignment->agreed_at)
                        <div class="meta-item">
                            <strong>Agreed:</strong>
                            <span>{{ $assignment->agreed_at->format('M d, Y') }}</span>
                        </div>
                        @endif
                        @if($assignment->review_due_at)
                        <div class="meta-item">
                            <strong>Due:</strong>
                            <span>{{ $assignment->review_due_at->format('M d, Y') }}</span>
                        </div>
                        @endif
                        @if($assignment->recommendation)
                        <div class="meta-item">
                            <strong>Your Recommendation:</strong>
                            <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $assignment->recommendation)) }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="action-buttons">
                        @if($assignment)
                            <a href="{{ route('reviewer.assignment.show', $assignment->id) }}" class="btn btn-primary">
                                <i class="fas fa-eye"></i>
                                View Assignment Details
                            </a>
                            @if($assignment->status === 'agreed' && !$assignment->recommendation)
                                <a href="{{ route('reviewer.assignment.recommend.form', $assignment->id) }}" class="btn btn-success">
                                    <i class="fas fa-edit"></i>
                                    Submit Review
                                </a>
                            @endif
                        @endif
                        
                        <a href="{{ route('reviewer.dashboard') }}" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i>
                            Back to Dashboard
                        </a>
                        
                        <a href="{{ route('reviewer.completed') }}" class="btn btn-outline">
                            <i class="fas fa-list"></i>
                            View All Completed
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.submission-section {
    margin-bottom: 2rem;
}

.section-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #e9ecef;
}

.section-title i {
    margin-right: 0.5rem;
    color: #3498db;
}

.section-content {
    color: #555;
    line-height: 1.6;
}

.keywords-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.keyword-tag {
    background: #e9ecef;
    color: #495057;
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
    font-size: 0.875rem;
    font-weight: 500;
}

.files-grid {
    display: grid;
    gap: 1rem;
}

.file-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    border: 1px solid #e9ecef;
    border-radius: 0.5rem;
    background: #f8f9fa;
}

.file-icon {
    font-size: 2rem;
    color: #dc3545;
    min-width: 3rem;
    text-align: center;
}

.file-info {
    flex: 1;
}

.file-info h4 {
    margin: 0 0 0.25rem;
    font-size: 1rem;
    font-weight: 600;
    color: #2c3e50;
}

.file-info p {
    margin: 0;
    font-size: 0.875rem;
}

.meta-list {
    display: grid;
    gap: 0.75rem;
}

.meta-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid #e9ecef;
}

.meta-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.action-buttons {
    display: grid;
    gap: 0.75rem;
}

.action-buttons .btn {
    justify-content: flex-start;
}

.action-buttons .btn i {
    margin-right: 0.5rem;
}
</style>
@endsection 