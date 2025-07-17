@extends('layouts.author')

@section('title', 'Submission Details')
@section('header', 'Submission Details')
@section('breadcrumb', 'Submission #' . $submission->id)

@section('content')
@php
    $statusBadge = $submission->getStatusBadge();
    $timelineEvents = $submission->getTimelineEvents();
    $availableActions = $submission->getAvailableActions();
@endphp

<!-- Back Navigation -->
<div class="mb-3">
    <a href="{{ route('author.submissions.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i>
        Back to Submissions
    </a>
</div>

<!-- Submission Header -->
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="card-title">
                    <i class="fas fa-file-alt"></i>
                    {{ $submission->title }}
                </h2>
                <p class="text-muted mb-0">Submission #{{ $submission->id }}</p>
            </div>
            <div class="submission-status">
                <span class="status-badge {{ str_replace('_', '-', $submission->status) }}">
                    <i class="fas fa-circle status-icon"></i>
                    {{ $statusBadge['text'] }}
                </span>
            </div>
        </div>
    </div>
</div>

<div class="content-grid">
    <!-- Left Column - Main Content -->
    <div class="content-left">
        <!-- Submission Overview -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-info-circle"></i>
                    Submission Overview
                </h3>
            </div>
            <div class="card-body">
                <div class="overview-grid">
                    <div class="overview-item">
                        <div class="overview-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="overview-content">
                            <div class="overview-label">Submitted</div>
                            <div class="overview-value">{{ $submission->created_at->format('M d, Y') }}</div>
                            <div class="overview-hint">{{ $submission->getDaysSinceSubmission() }} days ago</div>
                        </div>
                    </div>
                    
                    <div class="overview-item">
                        <div class="overview-icon">
                            <i class="fas fa-folder"></i>
                        </div>
                        <div class="overview-content">
                            <div class="overview-label">Category</div>
                            <div class="overview-value">{{ $submission->category?->name ?? 'N/A' }}</div>
                        </div>
                    </div>
                    
                    <div class="overview-item">
                        <div class="overview-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="overview-content">
                            <div class="overview-label">Status</div>
                            <div class="overview-value">
                                <span class="status-badge {{ str_replace('_', '-', $submission->status) }}">
                                    <i class="fas fa-circle status-icon"></i>
                                    {{ $statusBadge['text'] }}
                                </span>
                            </div>
                            <div class="overview-hint">{{ $statusBadge['description'] }}</div>
                        </div>
                    </div>
                    
                    <div class="overview-item">
                        <div class="overview-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div class="overview-content">
                            <div class="overview-label">Review Progress</div>
                            <div class="overview-value">{{ ucfirst(str_replace('_', ' ', $submission->status)) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submission Readiness -->
        @if($submission->status === 'draft')
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-check-circle"></i>
                        Submission Readiness
                    </h3>
                </div>
                <div class="card-body">
                    @if($submission->canBeSent())
                        <div class="readiness-status ready">
                            <div class="readiness-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="readiness-content">
                                <div class="readiness-title">Ready to Send</div>
                                <div class="readiness-description">All required fields are completed. You can now send this submission to the editorial team.</div>
                            </div>
                        </div>
                    @else
                        <div class="readiness-status incomplete">
                            <div class="readiness-icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="readiness-content">
                                <div class="readiness-title">Incomplete Submission</div>
                                <div class="readiness-description">Please complete the following required fields before sending:</div>
                                <ul class="readiness-checklist">
                                    @if(empty($submission->title))<li>Article title</li>@endif
                                    @if(empty($submission->abstract))<li>Abstract</li>@endif
                                    @if(empty($submission->category_id))<li>Category selection</li>@endif
                                    @if(empty($submission->manuscript_file))<li>Manuscript file</li>@endif
                                </ul>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Article Details -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-file-alt"></i>
                    Article Details
                </h3>
            </div>
            <div class="card-body">
                <div class="article-details">
                    <div class="detail-section">
                        <h4 class="detail-title">Title</h4>
                        <p class="detail-content">{{ $submission->title }}</p>
                    </div>
                    
                    <div class="detail-section">
                        <h4 class="detail-title">Abstract</h4>
                        <p class="detail-content">{{ $submission->abstract }}</p>
                    </div>
                    
                    @if($submission->keywords)
                        <div class="detail-section">
                            <h4 class="detail-title">Keywords</h4>
                            <div class="keywords-list">
                                @foreach(explode(',', $submission->keywords) as $keyword)
                                    <span class="keyword-badge">{{ trim($keyword) }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    @if($submission->cover_letter)
                        <div class="detail-section">
                            <h4 class="detail-title">Cover Letter</h4>
                            <p class="detail-content">{{ $submission->cover_letter }}</p>
                        </div>
                    @endif
                    
                    @if($submission->authors_list)
                        <div class="detail-section">
                            <h4 class="detail-title">Authors</h4>
                            <p class="detail-content">{{ $submission->authors_list }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Files Section -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-cloud-upload-alt"></i>
                    Submitted Files
                </h3>
            </div>
            <div class="card-body">
                <div class="files-grid">
                    <div class="file-card">
                        <div class="file-icon">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <div class="file-content">
                            <div class="file-info">
                                <div class="file-name">Manuscript File</div>
                                <div class="file-status">
                                    @if($submission->manuscript_file)
                                        <span class="text-success">
                                            <i class="fas fa-check-circle"></i>
                                            Available
                                        </span>
                                    @else
                                        <span class="text-danger">
                                            <i class="fas fa-times-circle"></i>
                                            Not uploaded
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="file-actions">
                                @if($submission->manuscript_file)
                                    <a href="{{ asset('uploads/submissions/' . $submission->manuscript_file) }}" 
                                       target="_blank" 
                                       class="btn btn-primary btn-sm">
                                        <i class="fas fa-download"></i>
                                        Download
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="file-card">
                        <div class="file-icon">
                            <i class="fas fa-file-archive"></i>
                        </div>
                        <div class="file-content">
                            <div class="file-info">
                                <div class="file-name">Supplementary Files</div>
                                <div class="file-status">
                                    @if($submission->supplementary_files)
                                        <span class="text-success">
                                            <i class="fas fa-check-circle"></i>
                                            Available
                                        </span>
                                    @else
                                        <span class="text-muted">
                                            <i class="fas fa-minus-circle"></i>
                                            None
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="file-actions">
                                @if($submission->supplementary_files)
                                    <a href="{{ asset('uploads/submissions/' . $submission->supplementary_files) }}" 
                                       target="_blank" 
                                       class="btn btn-outline btn-sm">
                                        <i class="fas fa-download"></i>
                                        Download
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    @if($submission->revised_manuscript)
                        <div class="file-card">
                            <div class="file-icon">
                                <i class="fas fa-file-pdf text-success"></i>
                            </div>
                            <div class="file-content">
                                <div class="file-info">
                                    <div class="file-name">Revised Manuscript</div>
                                    <div class="file-status">
                                        <span class="text-success">
                                            <i class="fas fa-check-circle"></i>
                                            Available
                                        </span>
                                    </div>
                                </div>
                                <div class="file-actions">
                                    <a href="{{ asset('uploads/submissions/' . $submission->revised_manuscript) }}" 
                                       target="_blank" 
                                       class="btn btn-success btn-sm">
                                        <i class="fas fa-download"></i>
                                        Download
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Comments Section -->
        @if($submission->reviewerAssignments && $submission->reviewerAssignments->count() > 0 || $submission->reviewer_comments || $submission->editor_comments)
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-comments"></i>
                        Comments & Feedback
                    </h3>
                </div>
                <div class="card-body">
                    @if($submission->reviewerAssignments && $submission->reviewerAssignments->count() > 0)
                        <div class="reviewer-comments-section">
                            <h4 class="section-title">
                                <i class="fas fa-user-graduate"></i>
                                Reviewer Feedback
                            </h4>
                            <div class="reviewer-comments-list">
                                @foreach($submission->reviewerAssignments as $assignment)
                                    <div class="reviewer-comment-item">
                                        <div class="reviewer-comment-header">
                                            <div class="reviewer-info">
                                                <h5 class="reviewer-name">
                                                    <i class="fas fa-user"></i>
                                                    {{ $assignment->reviewer->name ?? 'Unknown Reviewer' }}
                                                </h5>
                                                <div class="reviewer-meta">
                                                    <span class="review-date">
                                                        <i class="fas fa-calendar"></i>
                                                        {{ $assignment->agreed_at ? $assignment->agreed_at->format('M d, Y') : 'N/A' }}
                                                    </span>
                                                    @if($assignment->recommendation)
                                                        <span class="recommendation-badge {{ strtolower($assignment->recommendation) }}">
                                                            {{ ucfirst($assignment->recommendation) }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        
                                        @if($assignment->reviewer_comments)
                                            <div class="reviewer-comment-content">
                                                <h6 class="comment-subtitle">Review Comments:</h6>
                                                <div class="comment-text">
                                                    {{ $assignment->reviewer_comments }}
                                                </div>
                                            </div>
                                        @endif
                                        
                                        @if($assignment->recommendation)
                                            <div class="recommendation-section">
                                                <h6 class="comment-subtitle">Recommendation:</h6>
                                                <div class="recommendation-text">
                                                    <strong>{{ ucfirst($assignment->recommendation) }}</strong>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    <!-- Legacy Comments Section -->
                    @if($submission->reviewer_comments || $submission->editor_comments)
                        @if($submission->reviewerAssignments && $submission->reviewerAssignments->count() > 0)
                            <hr class="my-4">
                        @endif
                        <div class="legacy-comments-section">
                            <h4 class="section-title">Additional Comments</h4>
                            @if($submission->reviewer_comments)
                                <div class="comment-section">
                                    <h5 class="comment-title">
                                        <i class="fas fa-user-graduate"></i>
                                        General Reviewer Comments
                                    </h5>
                                    <div class="comment-content">
                                        {{ $submission->reviewer_comments }}
                                    </div>
                                </div>
                            @endif
                            
                            @if($submission->editor_comments)
                                <div class="comment-section">
                                    <h5 class="comment-title">
                                        <i class="fas fa-user-edit"></i>
                                        Editor Comments
                                    </h5>
                                    <div class="comment-content">
                                        {{ $submission->editor_comments }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Historic Corrections Section -->
        @if($submission->corrections && $submission->corrections->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history"></i>
                        Historic Corrections
                    </h3>
                    <p class="card-subtitle text-muted">
                        Version history and reviewer feedback on corrections
                    </p>
                </div>
                <div class="card-body">
                    <div class="corrections-timeline">
                        @foreach($submission->corrections->reverse() as $correction)
                            <div class="correction-item">
                                <div class="correction-header">
                                    <div class="correction-meta">
                                        <h4 class="correction-title">
                                            <i class="fas fa-code-branch"></i>
                                            Version {{ $correction->version_number }}
                                        </h4>
                                        <div class="correction-info">
                                            <span class="correction-date">
                                                <i class="fas fa-calendar"></i>
                                                {{ $correction->created_at->format('M d, Y H:i') }}
                                            </span>
                                            <span class="correction-status-badge {{ str_replace('_', '-', $correction->status) }}">
                                                <i class="fas fa-circle status-icon"></i>
                                                {{ ucfirst(str_replace('_', ' ', $correction->status)) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="correction-content">
                                    <div class="correction-details">
                                        <h5 class="correction-subtitle">{{ $correction->title }}</h5>
                                        
                                        @if($correction->change_summary)
                                            <div class="change-summary-section">
                                                <h6 class="detail-label">
                                                    <i class="fas fa-edit"></i>
                                                    Summary of Changes:
                                                </h6>
                                                <div class="change-summary-content">
                                                    {{ $correction->change_summary }}
                                                </div>
                                            </div>
                                        @endif
                                        
                                        @if($correction->response_to_reviewers)
                                            <div class="response-section">
                                                <h6 class="detail-label">
                                                    <i class="fas fa-reply"></i>
                                                    Response to Reviewers:
                                                </h6>
                                                <div class="response-content">
                                                    {{ $correction->response_to_reviewers }}
                                                </div>
                                            </div>
                                        @endif
                                        
                                        <!-- Correction Files -->
                                        @if($correction->manuscript_file || $correction->supplementary_files)
                                            <div class="correction-files">
                                                <h6 class="detail-label">
                                                    <i class="fas fa-paperclip"></i>
                                                    Files:
                                                </h6>
                                                <div class="files-list">
                                                    @if($correction->manuscript_file)
                                                        <a href="{{ Storage::url($correction->manuscript_file) }}" target="_blank" class="file-link">
                                                            <i class="fas fa-file-pdf"></i>
                                                            Manuscript (v{{ $correction->version_number }})
                                                        </a>
                                                    @endif
                                                    @if($correction->supplementary_files)
                                                        <a href="{{ Storage::url($correction->supplementary_files) }}" target="_blank" class="file-link">
                                                            <i class="fas fa-file-archive"></i>
                                                            Supplementary Files (v{{ $correction->version_number }})
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Reviewer Comments on This Correction -->
                                    @if($correction->reviewerComments && $correction->reviewerComments->count() > 0)
                                        <div class="correction-reviewer-comments">
                                            <h6 class="detail-label">
                                                <i class="fas fa-comments"></i>
                                                Reviewer Feedback on Version {{ $correction->version_number }}:
                                            </h6>
                                            <div class="correction-comments-list">
                                                @foreach($correction->reviewerComments as $comment)
                                                    <div class="correction-comment-item">
                                                        <div class="comment-header">
                                                            <span class="reviewer-name">
                                                                <i class="fas fa-user"></i>
                                                                {{ $comment->reviewer->name ?? 'Unknown Reviewer' }}
                                                            </span>
                                                            @if($comment->reviewed_at)
                                                                <span class="comment-date">
                                                                    <i class="fas fa-calendar"></i>
                                                                    {{ $comment->reviewed_at->format('M d, Y') }}
                                                                </span>
                                                            @endif
                                                            @if($comment->recommendation)
                                                                <span class="recommendation-badge {{ strtolower($comment->recommendation) }}">
                                                                    {{ ucfirst($comment->recommendation) }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                        @if($comment->reviewer_comments)
                                                            <div class="comment-content">
                                                                {{ $comment->reviewer_comments }}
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
                    
                    <!-- Create New Correction Button -->
                    @if(in_array($submission->status, ['under_review', 'revision_requested']) && 
                        (($submission->reviewerAssignments && $submission->reviewerAssignments->count() > 0) || 
                         $submission->reviewer_comments || 
                         $submission->editor_comments))
                        <div class="correction-actions">
                            <a href="{{ route('author.submissions.corrections.create', $submission) }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i>
                                Create New Correction
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @else
            <!-- No Corrections Yet -->
            @if(in_array($submission->status, ['under_review', 'revision_requested']) && 
                (($submission->reviewerAssignments && $submission->reviewerAssignments->count() > 0) || 
                 $submission->reviewer_comments || 
                 $submission->editor_comments))
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-history"></i>
                            Corrections
                        </h3>
                    </div>
                    <div class="card-body text-center">
                        <div class="empty-state">
                            <i class="fas fa-code-branch empty-icon"></i>
                            <h4>No Corrections Yet</h4>
                            <p class="text-muted">Based on reviewer feedback, you can create correction versions here.</p>
                            <a href="{{ route('author.submissions.corrections.create', $submission) }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i>
                                Create First Correction
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </div>

    <!-- Right Column - Sidebar -->
    <div class="content-right">
        <!-- Timeline -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history"></i>
                    Submission Timeline
                </h3>
            </div>
            <div class="card-body">
                <div class="timeline">
                    @foreach($timelineEvents as $event)
                        <div class="timeline-item {{ $event['status'] }}">
                            <div class="timeline-date">
                                {{ $event['date'] ? $event['date']->format('M d, Y') : 'Pending' }}
                            </div>
                            <div class="timeline-title">
                                {{ $event['title'] }}
                            </div>
                            <div class="timeline-description">
                                {{ $event['description'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Available Actions -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-tools"></i>
                    Available Actions
                </h3>
            </div>
            <div class="card-body">
                <div class="action-list">
                    @forelse($availableActions as $action)
                        @if(isset($action['method']) && $action['method'] === 'POST')
                            <form method="POST" action="{{ $action['url'] }}" style="display: inline;">
                                @csrf
                                <button type="submit" 
                                        class="action-item {{ $action['class'] }}"
                                        title="{{ $action['description'] }}"
                                        onclick="return confirm('Are you sure you want to send this submission? This action will change the status to \"Submitted\" and notify the editorial team.')">
                                    <i class="fas fa-{{ str_replace('fas fa-', '', $action['icon']) }}"></i>
                                    {{ $action['title'] }}
                                </button>
                            </form>
                        @else
                            <a href="{{ $action['url'] }}" 
                               class="action-item {{ $action['class'] }}"
                               title="{{ $action['description'] }}">
                                <i class="fas fa-{{ str_replace('fas fa-', '', $action['icon']) }}"></i>
                                {{ $action['title'] }}
                            </a>
                        @endif
                    @empty
                        <p class="text-muted">No actions available at this time.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Submission Statistics -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-line"></i>
                    Submission Statistics
                </h3>
            </div>
            <div class="card-body">
                <div class="stats-list">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Days Since Submission</div>
                            <div class="stat-value">{{ $submission->getDaysSinceSubmission() }}</div>
                        </div>
                    </div>
                    
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Estimated Review Time</div>
                            <div class="stat-value">
                                @if($submission->getEstimatedReviewDate())
                                    {{ $submission->getEstimatedReviewDate()->format('M d, Y') }}
                                @else
                                    N/A
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-label">Files Uploaded</div>
                            <div class="stat-value">
                                {{ ($submission->manuscript_file ? 1 : 0) + ($submission->supplementary_files ? 1 : 0) + ($submission->revised_manuscript ? 1 : 0) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .overview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .overview-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: var(--light-gray);
        border-radius: var(--border-radius);
        border: 1px solid var(--border-color);
    }

    .overview-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--secondary-color);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.125rem;
        flex-shrink: 0;
    }

    .overview-content {
        flex: 1;
    }

    .overview-label {
        font-size: 0.875rem;
        color: var(--medium-gray);
        margin-bottom: 0.25rem;
    }

    .overview-value {
        font-size: 1rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 0.25rem;
    }

    .overview-hint {
        font-size: 0.75rem;
        color: var(--medium-gray);
    }

    .article-details {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .detail-section {
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 1rem;
    }

    .detail-section:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .detail-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }

    .detail-content {
        font-size: 0.875rem;
        line-height: 1.6;
        color: var(--dark-gray);
        margin: 0;
    }

    .keywords-list {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .keyword-badge {
        background: var(--secondary-color);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .files-grid {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .file-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: var(--light-gray);
        border-radius: var(--border-radius);
        border: 1px solid var(--border-color);
    }

    .file-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--info-color);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.125rem;
        flex-shrink: 0;
    }

    .file-content {
        flex: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .file-name {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 0.25rem;
    }

    .file-status {
        font-size: 0.75rem;
    }

    .comment-section {
        margin-bottom: 1.5rem;
    }

    .comment-section:last-child {
        margin-bottom: 0;
    }

    .comment-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .comment-content {
        background: var(--light-gray);
        padding: 1rem;
        border-radius: var(--border-radius);
        border: 1px solid var(--border-color);
        font-size: 0.875rem;
        line-height: 1.6;
        color: var(--dark-gray);
    }

    .action-list {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .action-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem;
        border-radius: var(--border-radius);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
        transition: var(--transition);
        border: none;
        cursor: pointer;
        background: none;
        width: 100%;
        text-align: left;
    }
    
    /* Button styling for action items */
    .action-item.btn-success {
        background-color: #28a745;
        color: white;
    }
    
    .action-item.btn-success:hover {
        background-color: #218838;
        color: white;
    }
    
    .action-item.btn-outline-primary {
        background-color: transparent;
        color: var(--primary-color);
        border: 1px solid var(--primary-color);
    }
    
    .action-item.btn-outline-primary:hover {
        background-color: var(--primary-color);
        color: white;
    }
    
    .action-item.btn-outline-secondary {
        background-color: transparent;
        color: var(--secondary-color);
        border: 1px solid var(--secondary-color);
    }
    
    .action-item.btn-outline-secondary:hover {
        background-color: var(--secondary-color);
        color: white;
    }
    
    .action-item.btn-outline-info {
        background-color: transparent;
        color: var(--info-color);
        border: 1px solid var(--info-color);
    }
    
    .action-item.btn-outline-info:hover {
        background-color: var(--info-color);
        color: white;
    }
    
    .action-item.btn-primary {
        background-color: var(--primary-color);
        color: white;
    }
    
    .action-item.btn-primary:hover {
        background-color: var(--primary-dark);
        color: white;
    }
    
    /* Submission readiness styling */
    .readiness-status {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem;
        border-radius: var(--border-radius);
        border: 1px solid var(--border-color);
    }
    
    .readiness-status.ready {
        background-color: #d4edda;
        border-color: #c3e6cb;
    }
    
    .readiness-status.incomplete {
        background-color: #fff3cd;
        border-color: #ffeaa7;
    }
    
    .readiness-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    
    .readiness-status.ready .readiness-icon {
        background-color: #28a745;
        color: white;
    }
    
    .readiness-status.incomplete .readiness-icon {
        background-color: #ffc107;
        color: white;
    }
    
    .readiness-content {
        flex: 1;
    }
    
    .readiness-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }
    
    .readiness-description {
        font-size: 0.875rem;
        color: var(--dark-gray);
        margin-bottom: 0.5rem;
    }
    
    .readiness-checklist {
        margin: 0;
        padding-left: 1.5rem;
        font-size: 0.875rem;
        color: var(--dark-gray);
    }
    
    .readiness-checklist li {
        margin-bottom: 0.25rem;
    }

    .stats-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem;
        background: var(--light-gray);
        border-radius: var(--border-radius);
        border: 1px solid var(--border-color);
    }

    .stat-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--success-color);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .stat-content {
        flex: 1;
    }

    .stat-label {
        font-size: 0.75rem;
        color: var(--medium-gray);
        margin-bottom: 0.25rem;
    }

    .stat-value {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--primary-color);
    }

    /* New styles for reviewer comments */
    .reviewer-comments-section {
        margin-bottom: 1.5rem;
    }

    .reviewer-comments-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .reviewer-comment-item {
        background: var(--light-gray);
        border-radius: var(--border-radius);
        border: 1px solid var(--border-color);
        padding: 1rem;
    }

    .reviewer-comment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
    }

    .reviewer-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .reviewer-name {
        font-size: 1rem;
        font-weight: 600;
        color: var(--primary-color);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .reviewer-meta {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.75rem;
        color: var(--medium-gray);
    }

    .review-date {
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .recommendation-badge {
        background: var(--info-color);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .reviewer-comment-content {
        margin-top: 0.75rem;
        margin-bottom: 0.75rem;
    }

    .comment-subtitle {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .comment-text {
        font-size: 0.875rem;
        line-height: 1.6;
        color: var(--dark-gray);
        background: var(--light-gray);
        padding: 1rem;
        border-radius: var(--border-radius);
        border: 1px solid var(--border-color);
    }

    .recommendation-section {
        margin-top: 0.75rem;
        margin-bottom: 0.75rem;
    }

    .recommendation-text {
        font-size: 0.875rem;
        color: var(--dark-gray);
        font-style: italic;
    }

    .legacy-comments-section {
        margin-top: 1.5rem;
    }

    .section-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-title i {
        color: var(--secondary-color);
    }

    /* New styles for corrections timeline */
    .corrections-timeline {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .correction-item {
        background: var(--light-gray);
        border-radius: var(--border-radius);
        border: 1px solid var(--border-color);
        padding: 1rem;
    }

    .correction-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
    }

    .correction-meta {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .correction-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--primary-color);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .correction-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.75rem;
        color: var(--medium-gray);
    }

    .correction-date {
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .correction-status-badge {
        background: var(--info-color);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .correction-content {
        margin-top: 0.75rem;
    }

    .correction-details {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .correction-subtitle {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--primary-color);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .change-summary-section, .response-section {
        background: var(--light-gray);
        padding: 1rem;
        border-radius: var(--border-radius);
        border: 1px solid var(--border-color);
    }

    .detail-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .change-summary-content, .response-content {
        font-size: 0.875rem;
        line-height: 1.6;
        color: var(--dark-gray);
    }

    .correction-files {
        margin-top: 0.75rem;
    }

    .files-list {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .file-link {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: var(--info-color);
        color: white;
        border-radius: var(--border-radius);
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
    }

    .correction-reviewer-comments {
        margin-top: 1.5rem;
    }

    .correction-comments-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .correction-comment-item {
        background: var(--light-gray);
        border-radius: var(--border-radius);
        border: 1px solid var(--border-color);
        padding: 0.75rem;
    }

    .comment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .correction-comment-item .reviewer-name {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--primary-color);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .correction-comment-item .comment-date {
        font-size: 0.75rem;
        color: var(--medium-gray);
    }

    .correction-comment-item .recommendation-badge {
        background: var(--info-color);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .correction-comment-item .comment-content {
        font-size: 0.875rem;
        line-height: 1.6;
        color: var(--dark-gray);
        background: var(--light-gray);
        padding: 0.75rem;
        border-radius: var(--border-radius);
        border: 1px solid var(--border-color);
    }

    .correction-actions {
        margin-top: 1.5rem;
        text-align: center;
    }

    .correction-actions .btn {
        padding: 0.75rem 1.5rem;
    }

    .empty-state {
        text-align: center;
        padding: 2rem 1rem;
    }

    .empty-icon {
        font-size: 3rem;
        color: var(--medium-gray);
        margin-bottom: 1rem;
    }

    .empty-state h4 {
        font-size: 1.25rem;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        font-size: 0.9rem;
        color: var(--medium-gray);
        margin-bottom: 1.5rem;
    }

    @media (max-width: 768px) {
        .overview-grid {
            grid-template-columns: 1fr;
        }
        
        .file-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle send submission button loading state
        const sendSubmissionForms = document.querySelectorAll('form[action*="send-submission"]');
        sendSubmissionForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const button = this.querySelector('button[type="submit"]');
                if (button) {
                    button.disabled = true;
                    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
                }
            });
        });
    });
</script>
@endpush 