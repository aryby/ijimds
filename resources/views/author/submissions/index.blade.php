@extends('layouts.author')

@section('title', 'My Submissions')
@section('header', 'My Submissions')
@section('breadcrumb', 'Submissions Management')

@section('content')
@php
    $user = auth()->user();
    $submissions = $user->submissions;
    $statusFilter = request('status', 'all');
@endphp

<!-- Display validation errors -->
@if($errors->any())
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle alert-icon"></i>
        <div>
            <strong>Please fix the following errors:</strong>
            <ul class="mt-2 mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="alert-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    </div>
@endif

<!-- Display success/error messages -->
@if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle alert-icon"></i>
        <span>{{ session('success') }}</span>
        <button type="button" class="alert-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle alert-icon"></i>
        <span>{{ session('error') }}</span>
        <button type="button" class="alert-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    </div>
@endif

<!-- Submissions Statistics -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Total Submissions</span>
            <i class="fas fa-file-alt stat-icon"></i>
        </div>
        <div class="stat-value">{{ $submissions->count() }}</div>
        <div class="stat-change">
            <i class="fas fa-calendar stat-change-icon"></i>
            All time
        </div>
    </div>

    <div class="stat-card warning">
        <div class="stat-header">
            <span class="stat-title">Under Review</span>
            <i class="fas fa-clock stat-icon"></i>
        </div>
        <div class="stat-value">{{ $submissions->where('status', 'under_review')->count() }}</div>
        <div class="stat-change">
            <i class="fas fa-hourglass-half stat-change-icon"></i>
            In progress
        </div>
    </div>

    <div class="stat-card success">
        <div class="stat-header">
            <span class="stat-title">Accepted</span>
            <i class="fas fa-check-circle stat-icon"></i>
        </div>
        <div class="stat-value">{{ $submissions->where('status', 'accepted')->count() }}</div>
        <div class="stat-change positive">
            <i class="fas fa-arrow-up stat-change-icon"></i>
            {{ $submissions->count() > 0 ? number_format(($submissions->where('status', 'accepted')->count() / $submissions->count()) * 100, 1) : 0 }}%
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Drafts</span>
            <i class="fas fa-save stat-icon"></i>
        </div>
        <div class="stat-value">{{ $submissions->where('status', 'draft')->count() }}</div>
        <div class="stat-change">
            <i class="fas fa-edit stat-change-icon"></i>
            In progress
        </div>
    </div>

    <div class="stat-card danger">
        <div class="stat-header">
            <span class="stat-title">Need Revision</span>
            <i class="fas fa-edit stat-icon"></i>
        </div>
        <div class="stat-value">{{ $submissions->where('status', 'revision_requested')->count() }}</div>
        <div class="stat-change negative">
            <i class="fas fa-exclamation-triangle stat-change-icon"></i>
            Urgent
        </div>
    </div>
</div>

<!-- Filters and Actions -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Submissions</h2>
        <div class="card-actions">
            <a href="{{ route('author.submissions.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                New Submission
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Status Filter -->
        <div class="filters mb-4">
            <div class="filter-group">
                <label class="filter-label">Filter by Status:</label>
                <div class="filter-buttons">
                    <a href="{{ route('author.submissions.index') }}" 
                       class="btn btn-outline btn-sm {{ $statusFilter === 'all' ? 'active' : '' }}">
                        All
                    </a>
                    <a href="{{ route('author.submissions.index', ['status' => 'draft']) }}" 
                       class="btn btn-outline btn-sm {{ $statusFilter === 'draft' ? 'active' : '' }}">
                        Drafts
                    </a>
                    <a href="{{ route('author.submissions.index', ['status' => 'submitted']) }}" 
                       class="btn btn-outline btn-sm {{ $statusFilter === 'submitted' ? 'active' : '' }}">
                        Submitted
                    </a>
                    <a href="{{ route('author.submissions.index', ['status' => 'under_review']) }}" 
                       class="btn btn-outline btn-sm {{ $statusFilter === 'under_review' ? 'active' : '' }}">
                        Under Review
                    </a>
                    <a href="{{ route('author.submissions.index', ['status' => 'revision_requested']) }}" 
                       class="btn btn-outline btn-sm {{ $statusFilter === 'revision_requested' ? 'active' : '' }}">
                        Revision Requested
                    </a>
                    <a href="{{ route('author.submissions.index', ['status' => 'accepted']) }}" 
                       class="btn btn-outline btn-sm {{ $statusFilter === 'accepted' ? 'active' : '' }}">
                        Accepted
                    </a>
                    <a href="{{ route('author.submissions.index', ['status' => 'rejected']) }}" 
                       class="btn btn-outline btn-sm {{ $statusFilter === 'rejected' ? 'active' : '' }}">
                        Rejected
                    </a>
                </div>
            </div>
        </div>

        <!-- Submissions List -->
        @if($submissions->count() > 0)
            @php
                $filteredSubmissions = $statusFilter === 'all' 
                    ? $submissions 
                    : $submissions->where('status', $statusFilter);
            @endphp
            
            @if($filteredSubmissions->count() > 0)
                <div class="submissions-grid">
                    @foreach($filteredSubmissions as $submission)
                        <div class="submission-card {{ $submission->isDraft() ? 'draft' : '' }}">
                            <div class="submission-header">
                                <div class="submission-title">
                                    <h3>{{ $submission->title }}</h3>
                                    <div class="submission-meta">
                                        <span class="meta-item">
                                            <i class="fas fa-folder"></i>
                                            {{ $submission->category?->name ?? 'No Category' }}
                                        </span>
                                        <span class="meta-item">
                                            <i class="fas fa-calendar"></i>
                                            {{ $submission->created_at->format('M d, Y') }}
                                        </span>
                                        <span class="meta-item">
                                            <i class="fas fa-clock"></i>
                                            {{ $submission->getDaysSinceSubmission() }} days ago
                                        </span>
                                    </div>
                                </div>
                                
                                @php $statusInfo = $submission->getStatusBadge(); @endphp
                                <div class="submission-status">
                                    <span class="status-badge {{ str_replace('_', '-', $submission->status) }}">
                                        <i class="fas fa-circle status-icon"></i>
                                        {{ $statusInfo['text'] }}
                                    </span>
                                    @if($submission->canBeEdited())
                                            <a href="{{ route('author.submissions.edit', $submission->id) }}" 
                                               class="btn btn-outline-success btn-sm rounded-pill" >
                                                <i class="fas fa-edit"></i>
                                                Edit
                                            </a>
                                        @endif
                                </div>
                                
                            </div>
                            
                            <div class="submission-body">
                                <p class="submission-abstract">
                                    {{ Str::limit($submission->abstract, 200) }}
                                </p>
                                
                                @if($submission->keywords)
                                    <div class="submission-keywords">
                                        <strong>Keywords:</strong> {{ $submission->keywords }}
                                    </div>
                                @endif
                                
                                <!-- Progress Timeline -->
                                <div class="submission-timeline">
                                    @php $events = $submission->getTimelineEvents(); @endphp
                                    @foreach($events as $event)
                                        <div class="timeline-step {{ $event['status'] }}">
                                            <div class="timeline-dot"></div>
                                            <div class="timeline-content">
                                                <span class="timeline-title">{{ $event['title'] }}</span>
                                                <span class="timeline-date">{{ $event['date']->format('M d') }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            
                            <div class="submission-footer">
                                <div class="submission-actions">
                                    @if($submission->isDraft())
                                        <!-- Draft-specific actions -->
                                        @if($submission->canBeSubmitted())
                                            <form method="POST" action="{{ route('author.submissions.submit-draft', $submission->id) }}" 
                                                  style="display: inline-block;" onsubmit="return confirm('Are you sure you want to submit this draft? Once submitted, it cannot be edited.')">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fas fa-paper-plane"></i>
                                                    Submit Draft
                                                </button>
                                            </form>
                                        @else
                                            <span class="btn btn-outline-secondary btn-sm" 
                                                  title="Missing required fields. Click 'Continue Editing' to complete your submission.">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                Incomplete Draft
                                            </span>
                                        @endif
                                        
                                        <a href="{{ route('author.submissions.edit', $submission->id) }}" 
                                           class="btn btn-primary btn-sm">
                                            <i class="fas fa-edit"></i>
                                            Continue Editing
                                        </a>
                                        
                                        <form method="POST" action="{{ route('author.submissions.delete-draft', $submission->id) }}" 
                                              style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this draft? This action cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                                Delete
                                            </button>
                                        </form>
                                    @else
                                        <!-- Regular submission actions -->
                                        @if($submission->canBeRevised())
                                            <a href="{{ route('author.submissions.edit', $submission->id) }}" 
                                               class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                                Submit Revision
                                            </a>
                                        @endif
                                        
                                        @if($submission->canBeEdited())
                                            <a href="{{ route('author.submissions.edit', $submission->id) }}" 
                                               class="btn btn-outline btn-sm" style="background-color: #007bff; color: white;">
                                                <i class="fas fa-edit"></i>
                                                Edit
                                            </a>
                                        @endif
                                        
                                        <a href="{{ route('author.submissions.show', $submission->id) }}" 
                                           class="btn btn-outline btn-sm">
                                            <i class="fas fa-eye"></i>
                                            View Details
                                        </a>
                                    @endif
                                    
                                    @if($submission->manuscript_file)
                                        <a href="/pro/public/{{ $submission->manuscript_file }}" 
                                           class="btn btn-outline btn-sm" 
                                           target="_blank">
                                            <i class="fas fa-download"></i>
                                            Download
                                        </a>
                                    @endif
                                </div>
                                
                                <div class="submission-info">
                                    <span class="info-item">
                                        <i class="fas fa-file-pdf"></i>
                                        {{ $submission->manuscript_file ? 'PDF Available' : 'No PDF' }}
                                    </span>
                                    @if($submission->supplementary_files)
                                        <span class="info-item">
                                            <i class="fas fa-paperclip"></i>
                                            Supplementary Files
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-filter text-muted"></i>
                    <h3>No submissions found</h3>
                    <p>No submissions match the selected filter criteria.</p>
                    <a href="{{ route('author.submissions.index') }}" class="btn btn-outline">
                        <i class="fas fa-times"></i>
                        Clear Filters
                    </a>
                </div>
            @endif
        @else
            <div class="empty-state">
                <i class="fas fa-file-alt text-muted"></i>
                <h3>No submissions yet</h3>
                <p>You haven't submitted any articles yet. Start your publication journey today!</p>
                <a href="{{ route('author.submissions.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Submit Your First Article
                </a>
            </div>
        @endif
    </div>
</div>

@endsection

@push('styles')
<style>
    .filters {
        padding: 1rem;
        background: var(--light-gray);
        border-radius: var(--border-radius);
    }

    .filter-group {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .filter-label {
        font-weight: 600;
        color: var(--primary-color);
        white-space: nowrap;
    }

    .filter-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .filter-buttons .btn.active {
        background: var(--secondary-color);
        color: white;
        border-color: var(--secondary-color);
    }

    .submissions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 1.5rem;
    }

    .submission-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
        overflow: hidden;
        transition: var(--transition);
    }

    .submission-card:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-2px);
    }

    .submission-header {
        padding: 1.5rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
    }

    .submission-title h3 {
        margin: 0 0 0.5rem 0;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--primary-color);
        line-height: 1.4;
    }

    .submission-meta {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.8rem;
        color: var(--medium-gray);
    }

    .meta-item i {
        width: 12px;
        text-align: center;
    }

    .submission-status {
        flex-shrink: 0;
    }

    .submission-body {
        padding: 1.5rem;
    }

    .submission-abstract {
        font-size: 0.875rem;
        color: var(--dark-gray);
        line-height: 1.6;
        margin-bottom: 1rem;
    }

    .submission-keywords {
        font-size: 0.8rem;
        color: var(--medium-gray);
        margin-bottom: 1rem;
    }

    .submission-timeline {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
    }

    .timeline-step {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.75rem;
        color: var(--medium-gray);
    }

    .timeline-step.completed {
        color: var(--success-color);
    }

    .timeline-step.active {
        color: var(--warning-color);
    }

    .timeline-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .timeline-content {
        display: flex;
        flex-direction: column;
        gap: 0.125rem;
    }

    .timeline-title {
        font-weight: 500;
    }

    .timeline-date {
        opacity: 0.8;
    }

    .submission-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--border-color);
        background: var(--light-gray);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
    }

    .submission-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .submission-info {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.75rem;
        color: var(--medium-gray);
    }

    .info-item i {
        width: 12px;
        text-align: center;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: var(--light-gray);
        border-radius: var(--border-radius);
    }

    .empty-state i {
        font-size: 4rem;
        opacity: 0.3;
        margin-bottom: 1rem;
    }

    .empty-state h3 {
        color: var(--primary-color);
        margin-bottom: 1rem;
    }

    .empty-state p {
        color: var(--medium-gray);
        margin-bottom: 2rem;
    }

    @media (max-width: 768px) {
        .submissions-grid {
            grid-template-columns: 1fr;
        }
        
        .submission-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .submission-footer {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .filter-group {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Auto-refresh submissions every 2 minutes
    setInterval(function() {
        // Add auto-refresh logic here
        console.log('Checking for submission updates...');
    }, 120000);
    
    // Filter persistence
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.filter-buttons .btn');
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                showLoading();
            });
        });
    });
</script>
@endpush 