@extends('layouts.reviewer')

@section('title', 'Reviewer Dashboard')
@section('header', 'Dashboard')
@section('breadcrumb', 'Overview')

@section('content')
@php
    $user = auth()->user();
    $totalAssignments = $user->reviewerAssignments->count();
    $completedReviews = $user->reviewerAssignments->where('status', 'submitted')->count();
    $pendingReviews = $user->reviewerAssignments->where('status', 'invited')->count();
    $activeReviews = $user->reviewerAssignments->where('status', 'agreed')->count();
    $overdueReviews = $user->reviewerAssignments->where('status', 'agreed')->where('review_due_at', '<', now())->count();
    
    // Revisions statistics
    $totalRevisions = $revisionAssignments->count();
    $pendingRevisions = $revisionAssignments->where('status', 'invited')->count();
    $activeRevisions = $revisionAssignments->where('status', 'agreed')->count();
    $completedRevisions = \App\Models\RevisionReviewerComment::where('reviewer_id', $user->id)
        ->where('status', 'completed')->count();
@endphp

<div class="profile-page">
    

    <!-- Profile Content -->
    <div class="profile-content">
        <!-- Review Statistics -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-chart-bar"></i>
                    Review Statistics
                </h2>
            </div>
            <div class="card-body">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number">{{ $pendingReviews }}</div>
                            <div class="stat-label">Pending Invitations</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon info">
                            <i class="fas fa-play"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number">{{ $activeReviews }}</div>
                            <div class="stat-label">Active Reviews</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number">{{ $completedReviews }}</div>
                            <div class="stat-label">Reviews Completed</div>
                        </div>
                    </div>
                    
                    @if($overdueReviews > 0)
                    <div class="stat-card">
                        <div class="stat-icon error">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number">{{ $overdueReviews }}</div>
                            <div class="stat-label">Overdue Reviews</div>
                        </div>
                    </div>
                    @endif
                </div>

                @if($totalAssignments > 0)
                <div class="review-performance">
                    <h3>Performance Overview</h3>
                    <div class="performance-grid">
                        <div class="performance-item">
                            <div class="performance-label">Completion Rate</div>
                            <div class="performance-value">{{ $totalAssignments > 0 ? round(($completedReviews / $totalAssignments) * 100) : 0 }}%</div>
                        </div>
                        <div class="performance-item">
                            <div class="performance-label">On-Time Reviews</div>
                            <div class="performance-value">{{ $completedReviews > 0 ? $completedReviews - $overdueReviews : 0 }}</div>
                        </div>
                        <div class="performance-item">
                            <div class="performance-label">Average Response</div>
                            <div class="performance-value">3-5 days</div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Revisions Statistics -->
        @if($totalRevisions > 0 || $completedRevisions > 0)
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-history"></i>
                    Revisions Statistics
                </h2>
            </div>
            <div class="card-body">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number">{{ $pendingRevisions }}</div>
                            <div class="stat-label">Pending Revisions</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon info">
                            <i class="fas fa-edit"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number">{{ $activeRevisions }}</div>
                            <div class="stat-label">Active Revisions</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-check-double"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number">{{ $completedRevisions }}</div>
                            <div class="stat-label">Revisions Completed</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon primary">
                            <i class="fas fa-history"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number">{{ $totalRevisions + $completedRevisions }}</div>
                            <div class="stat-label">Total Revisions</div>
                        </div>
                    </div>
                </div>

                @if($totalRevisions + $completedRevisions > 0)
                <div class="review-performance">
                    <h3>Revisions Performance</h3>
                    <div class="performance-grid">
                        <div class="performance-item">
                            <div class="performance-label">Completion Rate</div>
                            <div class="performance-value">{{ ($totalRevisions + $completedRevisions) > 0 ? round(($completedRevisions / ($totalRevisions + $completedRevisions)) * 100) : 0 }}%</div>
                        </div>
                        <div class="performance-item">
                            <div class="performance-label">In Progress</div>
                            <div class="performance-value">{{ $activeRevisions }}</div>
                        </div>
                        <div class="performance-item">
                            <div class="performance-label">Awaiting Response</div>
                            <div class="performance-value">{{ $pendingRevisions }}</div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Pending Revisions -->
        @if(isset($revisionAssignments) && $revisionAssignments->count() > 0)
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-edit"></i>
                    Pending Revisions Review
                </h2>
            </div>
            <div class="card-body">
                <div class="activity-timeline">
                    @foreach($revisionAssignments as $revisionAssignment)
                        @php
                            $revision = $revisionAssignment->revision;
                            $submission = $revision->submission;
                            $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
                        @endphp
                        <div class="activity-item">
                            <div class="activity-icon">
                                @if($revisionAssignment->status === 'completed')
                                    <i class="fas fa-check-circle text-success"></i>
                                @elseif($revisionAssignment->status === 'agreed')
                                    <i class="fas fa-edit text-info"></i>
                                @else
                                    <i class="fas fa-clock text-warning"></i>
                                @endif
                            </div>
                            <div class="activity-content">
                                <div class="activity-meta">
                                    <h4>{{ Str::limit($submission->title, 60) }} - Version {{ $revision->version_number }}</h4>
                                    <div class="activity-status">
                                        <span class="status-badge status-{{ $revisionAssignment->status }}">
                                            {{ ucfirst($revisionAssignment->status) }}
                                        </span>
                                        <span class="revision-badge">
                                            Revision Review
                                        </span>
                                    </div>
                                </div>

                                <div class="submission-meta">
                                    <div class="meta-item">
                                        <i class="fas fa-hashtag"></i>
                                        <span>ID: {{ $referenceNumber }}</span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-user"></i>
                                        <span>Author: {{ $submission->user->name }}</span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-calendar"></i>
                                        <span>Revision Submitted: {{ $revision->created_at->format('M d, Y') }}</span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-clock"></i>
                                        <span>Invited: {{ $revisionAssignment->invited_at->format('M d, Y') }}</span>
                                    </div>
                                </div>

                                <div class="activity-actions">
                                    @if($revisionAssignment->status === 'invited')
                                        <a href="{{ route('reviewer.revisions.show', $revision->id) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                            View Revision
                                        </a>
                                    @elseif($revisionAssignment->status === 'agreed')
                                        <a href="{{ route('reviewer.revisions.comment', $revision->id) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-comment"></i>
                                            Review & Comment
                                        </a>
                                    @elseif($revisionAssignment->status === 'completed')
                                        <a href="{{ route('reviewer.revisions.show', $revision->id) }}" class="btn btn-outline btn-sm">
                                            <i class="fas fa-eye"></i>
                                            View Review
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Recent Assignments -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-tasks"></i>
                    Recent Assignments
                </h2>
                <a href="{{ route('reviewer.assignments') }}" class="btn btn-outline">
                    <i class="fas fa-arrow-right"></i>
                    View All
                </a>
            </div>
            <div class="card-body">
                @if($assignments->count() > 0)
                    <div class="activity-timeline">
                        @foreach($assignments->take(5) as $assignment)
                            <div class="activity-item">
                                <div class="activity-icon">
                                    @if($assignment->status === 'submitted')
                                        <i class="fas fa-check-circle text-success"></i>
                                    @elseif($assignment->status === 'agreed')
                                        <i class="fas fa-play text-info"></i>
                                    @elseif($assignment->status === 'invited')
                                        <i class="fas fa-clock text-warning"></i>
                                    @else
                                        <i class="fas fa-file-alt text-secondary"></i>
                                    @endif
                                </div>
                                <div class="activity-content">
                                    <div class="activity-meta">
                                        <h4>{{ Str::limit($assignment->submission->title ?? 'Untitled Submission', 60) }}</h4>
                                        <div class="activity-status">
                                            <span class="status-badge status-{{ $assignment->status }}">
                                                {{ ucfirst($assignment->status) }}
                                            </span>
                                            @if($assignment->review_due_at)
                                                @php
                                                    $daysLeft = \Carbon\Carbon::now()->diffInDays($assignment->review_due_at, false);
                                                    $isOverdue = $daysLeft < 0;
                                                    $isUrgent = $daysLeft <= 3 && $daysLeft >= 0;
                                                @endphp
                                                <span class="days-left {{ $isOverdue ? 'days-overdue' : ($isUrgent ? 'days-urgent' : 'days-ok') }}">
                                                    @if($isOverdue)
                                                        {{ abs($daysLeft) }} days overdue
                                                    @elseif($daysLeft == 0)
                                                        Due today
                                                    @else
                                                        {{ (int) $daysLeft }} days left
                                                    @endif
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="submission-meta">
                                        <div class="meta-item">
                                            <i class="fas fa-user"></i>
                                            <span>Author: {{ $assignment->submission->user->name ?? 'Unknown' }}</span>
                                        </div>
                                        <div class="meta-item">
                                            <i class="fas fa-calendar"></i>
                                            <span>Submitted: {{ $assignment->submission->submission_date ? \Carbon\Carbon::parse($assignment->submission->submission_date)->format('M d, Y') : 'N/A' }}</span>
                                        </div>
                                        <div class="meta-item">
                                            <i class="fas fa-clock"></i>
                                            <span>Invited: {{ $assignment->invited_at ? $assignment->invited_at->format('M d, Y') : 'N/A' }}</span>
                                        </div>
                                        @if($assignment->review_due_at)
                                            <div class="meta-item">
                                                <i class="fas fa-flag"></i>
                                                <span>Due: {{ $assignment->review_due_at->format('M d, Y') }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="activity-actions">
                                        @if($assignment->status === 'invited')
                                            <a href="{{ route('reviewer.assignment.accept', ['assignment' => $assignment->id, 'token' => hash('sha256', $assignment->id . 'accept' . $assignment->reviewer_id . config('app.key'))]) }}" 
                                               class="btn btn-success btn-sm">
                                                <i class="fas fa-check"></i>
                                                Accept Assignment
                                            </a>
                                            <a href="{{ route('reviewer.assignment.decline', ['assignment' => $assignment->id, 'token' => hash('sha256', $assignment->id . 'decline' . $assignment->reviewer_id . config('app.key'))]) }}" 
                                               class="btn btn-danger btn-sm">
                                                <i class="fas fa-times"></i>
                                                Decline
                                            </a>
                                        @elseif($assignment->status === 'agreed')
                                            <a href="{{ route('reviewer.assignment.show', $assignment->id) }}" class="btn btn-primary btn-sm">
                                                <i class="fas fa-eye"></i>
                                                Review Submission
                                            </a>
                                        @elseif($assignment->status === 'submitted')
                                            <a href="{{ route('reviewer.assignment.show', $assignment->id) }}" class="btn btn-outline btn-sm">
                                                <i class="fas fa-eye"></i>
                                                View Submission
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fas fa-inbox"></i>
                        </div>
                        <div class="empty-state-title">No Assignments Yet</div>
                        <div class="empty-state-text">
                            You haven't been assigned any review tasks yet. Check back later or contact the editorial team if you're expecting assignments.
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        {{-- <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-bolt"></i>
                    Quick Actions
                </h2>
            </div>
            <div class="card-body">
                <div class="account-actions">
                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-tasks"></i>
                                View Assignments
                            </h4>
                            <p>Check your current review assignments and their status</p>
                        </div>
                        <a href="{{ route('reviewer.assignments') }}" class="btn btn-primary">
                            <i class="fas fa-tasks"></i>
                            View
                        </a>
                    </div>

                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-check-circle"></i>
                                Completed Reviews
                            </h4>
                            <p>View your submitted reviews and their outcomes</p>
                        </div>
                        <a href="{{ route('reviewer.completed') }}" class="btn btn-success">
                            <i class="fas fa-check-circle"></i>
                            View
                        </a>
                    </div>

                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-user-edit"></i>
                                Update Profile
                            </h4>
                            <p>Keep your reviewer profile and preferences current</p>
                        </div>
                        <a href="{{ route('reviewer.profile') }}" class="btn btn-outline">
                            <i class="fas fa-user-edit"></i>
                            Edit
                        </a>
                    </div>

                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-globe"></i>
                                Journal Website
                            </h4>
                            <p>Visit the main journal website for more information</p>
                        </div>
                        <a href="{{ route('home') }}" class="btn btn-outline">
                            <i class="fas fa-globe"></i>
                            Visit
                        </a>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>
</div>

<style>
.revision-badge {
    background-color: #e3f2fd;
    color: #1565c0;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
</style>

@endsection 