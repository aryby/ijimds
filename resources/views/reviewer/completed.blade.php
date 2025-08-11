@extends('layouts.reviewer')

@section('title', 'Completed Reviews')
@section('header', 'Completed Reviews')
@section('breadcrumb', 'Completed')

@section('content')
@php
    $user = auth()->user();
    $submittedReviews = $assignments->where('status', 'submitted');
    $completedReviews = $assignments->where('status', 'completed');
    $acceptedRecommendations = $assignments->where('recommendation', 'accept');
    
    // Revisions statistics
    $acceptedRevisions = $completedRevisions->where('recommendation', 'accept');
    $revisionRevisions = $completedRevisions->whereIn('recommendation', ['minor_revision', 'major_revision']);
@endphp

<div class="profile-page">
    

    <!-- Profile Content -->
    <div class="profile-content">
        @if($assignments->count() > 0)
            <!-- Completed Reviews List -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-history"></i>
                        Review History ({{ $assignments->count() }})
                    </h2>
                    <span class="status-badge status-submitted">
                        Completed
                    </span>
                </div>
                <div class="card-body">
                    <div class="activity-timeline">
                        @foreach($assignments as $assignment)
                            <div class="activity-item">
                                
                                <div class="activity-content">
                                    <h6>{{ $assignment->submission->title ?? 'Untitled Submission' }}</h6>
                                    <div class="submission-meta">
                                        <div class="meta-item">
                                            <i class="fas fa-user"></i>
                                            <span>{{ $assignment->submission->user->name ?? 'Unknown Author' }}</span>
                                        </div>
                                        <div class="meta-item">
                                            <i class="fas fa-tag"></i>
                                            <span>{{ $assignment->submission->category->name ?? 'Uncategorized' }}</span>
                                        </div>
                                        <div class="meta-item">
                                            <i class="fas fa-calendar"></i>
                                            <span>Submitted: {{ $assignment->submission->submission_date ? $assignment->submission->submission_date->format('M d, Y') : 'N/A' }}</span>
                                        </div>
                                        @if($assignment->agreed_at)
                                            <div class="meta-item">
                                                <i class="fas fa-calendar-check"></i>
                                                <span>Completed: {{ $assignment->agreed_at->format('M d, Y') }}</span>
                                            </div>
                                        @endif
                                        @if($assignment->recommendation)
                                            <div class="meta-item">
                                                <i class="fas fa-thumbs-up"></i>
                                                <span>Recommendation: 
                                                    <strong>{{ ucfirst(str_replace('_', ' ', $assignment->recommendation)) }}</strong>
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    @if($assignment->reviewer_comments)
                                        <div class="review-preview">
                                            <h5><i class="fas fa-comment"></i> Review Comments</h5>
                                            <p>{{ Str::limit($assignment->reviewer_comments, 150) }}</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="activity-actions">
                                    <a href="{{ route('reviewer.assignment.show', $assignment->id) }}" class="btn btn-primary">
                                        <i class="fas fa-eye"></i>
                                        View Details
                                    </a>
                                    @if($assignment->reviewer_comments)
                                        <a href="{{ route('reviewer.assignment.comments', $assignment->id) }}" class="btn btn-outline">
                                            <i class="fas fa-comments"></i>
                                            View Comments
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Review Statistics -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-chart-pie"></i>
                        Review Statistics
                    </h2>
                </div>
                <div class="card-body">
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon success">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">{{ $assignments->where('recommendation', 'accept')->count() }}</div>
                                <div class="stat-label">Accept Recommendations</div>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon warning">
                                <i class="fas fa-edit"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">{{ $assignments->where('recommendation', 'minor_revision')->count() + $assignments->where('recommendation', 'major_revision')->count() }}</div>
                                <div class="stat-label">Revision Recommendations</div>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon primary">
                                <i class="fas fa-times"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">{{ $assignments->where('recommendation', 'reject')->count() }}</div>
                                <div class="stat-label">Reject Recommendations</div>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon info">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-number">14</div>
                                <div class="stat-label">Avg. Review Days</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="review-performance">
                        <h4>Review Performance Breakdown</h4>
                        <div class="performance-grid">
                            @php
                                $totalReviews = $assignments->count();
                                $acceptRate = $totalReviews > 0 ? round(($assignments->where('recommendation', 'accept')->count() / $totalReviews) * 100) : 0;
                                $revisionRate = $totalReviews > 0 ? round((($assignments->where('recommendation', 'minor_revision')->count() + $assignments->where('recommendation', 'major_revision')->count()) / $totalReviews) * 100) : 0;
                                $rejectRate = $totalReviews > 0 ? round(($assignments->where('recommendation', 'reject')->count() / $totalReviews) * 100) : 0;
                            @endphp
                            <div class="performance-item">
                                <span class="performance-label">Accept Rate</span>
                                <span class="performance-value">{{ $acceptRate }}%</span>
                            </div>
                            <div class="performance-item">
                                <span class="performance-label">Revision Rate</span>
                                <span class="performance-value">{{ $revisionRate }}%</span>
                            </div>
                            <div class="performance-item">
                                <span class="performance-label">Reject Rate</span>
                                <span class="performance-value">{{ $rejectRate }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="card">
                <div class="card-body">
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <h3>No Completed Reviews</h3>
                        <p>You haven't completed any reviews yet. Completed reviews will appear here once you submit your recommendations.</p>
                        <div class="empty-actions">
                            <a href="{{ route('reviewer.assignments') }}" class="btn btn-primary">
                                <i class="fas fa-tasks"></i>
                                View Active Assignments
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Completed Revisions -->
        @if($completedRevisions->count() > 0)
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-history"></i>
                    Completed Revisions Reviews
                </h2>
                <div class="card-subtitle">
                    {{ $completedRevisions->count() }} {{ Str::plural('revision', $completedRevisions->count()) }} reviewed
                </div>
            </div>
            <div class="card-body">
                <div class="assignments-list">
                    @foreach($completedRevisions as $revisionComment)
                        @php
                            $revision = $revisionComment->revision;
                            $submission = $revision->submission;
                            $submissionRef = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
                            $badgeClass = match($revisionComment->recommendation) {
                                'accept' => 'success',
                                'minor_revision' => 'warning',
                                'major_revision' => 'error',
                                'reject' => 'error',
                                default => 'info'
                            };
                        @endphp
                        <div class="assignment-item mb-2">
                            <div class="assignment-header">
                                <div class="assignment-title">
                                    <h6>{{ Str::limit($submission->title, 60) }}</h6>
                                    <div class="assignment-meta">
                                        <span class="meta-item">
                                            <i class="fas fa-file-alt"></i>
                                            {{ $submissionRef }} - Version {{ $revision->version_number }}
                                        </span>
                                        <span class="meta-item">
                                            <i class="fas fa-user"></i>
                                            {{ $revision->user->name }}
                                        </span>
                                        <span class="meta-item">
                                            <i class="fas fa-calendar"></i>
                                            Reviewed {{ $revisionComment->reviewed_at->format('M d, Y') }}
                                        </span>
                                    </div>
                                </div>
                                <div class="assignment-status">
                                    <span class="status-badge {{ $badgeClass }}">
                                        <i class="fas fa-check-circle"></i>
                                        {{ ucwords(str_replace('_', ' ', $revisionComment->recommendation)) }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="assignment-body">
                                @if($revisionComment->reviewer_comments)
                                <div class="assignment-comments">
                                    <h6><u>Your Review Comments:</u></h6>
                                    <div class="comments-content">
                                        {{ Str::limit($revisionComment->reviewer_comments, 200) }}
                                        @if(strlen($revisionComment->reviewer_comments) > 200)
                                            <span class="text-muted">... <a href="{{ route('reviewer.revisions.show', $revision->id) }}" class="text-primary">Read more</a></span>
                                        @endif
                                    </div>
                                </div>
                                @endif
                                
                                <div class="assignment-actions">
                                    <a href="{{ route('reviewer.revisions.show', $revision->id) }}" class="btn btn-outline btn-sm">
                                        <i class="fas fa-eye"></i>
                                        View Revision Details
                                    </a>
                                    <a href="{{ route('reviewer.submissions.show', $submission->id) }}" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-file-alt"></i>
                                        View Original Submission
                                    </a>
                                </div>
                                <hr>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Quick Actions -->
        <div class="card">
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
                                View Active Assignments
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
                                <i class="fas fa-tachometer-alt"></i>
                                Dashboard
                            </h4>
                            <p>Return to your reviewer dashboard overview</p>
                        </div>
                        <a href="{{ route('reviewer.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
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
                            Edit Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 