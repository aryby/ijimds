@extends('layouts.reviewer')

@section('title', 'My Assignments')
@section('header', 'My Assignments')
@section('breadcrumb', 'Active Assignments')

@section('content')
@php
    $user = auth()->user();
    $pendingAssignments = $assignments->where('status', 'invited');
    $activeAssignments = $assignments->where('status', 'agreed');
    $overdueAssignments = $assignments->where('status', 'agreed')->where('review_due_at', '<', now());
@endphp

<div class="profile-page">
    <!-- Page Header -->
    <div class="profile-header">
        <div class="profile-avatar">
            <div class="stat-icon primary" style="width: 120px; height: 120px; font-size: 3rem;">
                <i class="fas fa-tasks"></i>
            </div>
        </div>
        <div class="profile-info">
            <h1 class="profile-name">My Review Assignments</h1>
            <p class="profile-role">
                <i class="fas fa-clipboard-list"></i>
                Manage your current review assignments and track their progress
            </p>
            <div class="profile-stats">
                <div class="stat-item">
                    <span class="stat-number">{{ $pendingAssignments->count() }}</span>
                    <span class="stat-label">Pending</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $activeAssignments->count() }}</span>
                    <span class="stat-label">In Progress</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $overdueAssignments->count() }}</span>
                    <span class="stat-label">Overdue</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Content -->
    <div class="profile-content">
        @if($pendingAssignments->count() > 0)
            <!-- Pending Assignments -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-clock"></i>
                        Pending Invitations ({{ $pendingAssignments->count() }})
                    </h2>
                    <span class="status-badge status-invited">
                        Action Required
                    </span>
                </div>
                <div class="card-body">
                    <div class="activity-timeline">
                        @foreach($pendingAssignments as $assignment)
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-clock text-warning"></i>
                                </div>
                                <div class="activity-content">
                                    <h4>{{ $assignment->submission->title ?? 'Untitled Submission' }}</h4>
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
                                            <span>Invited: {{ $assignment->invited_at ? $assignment->invited_at->format('M d, Y') : 'Recently' }}</span>
                                        </div>
                                        @if($assignment->review_due_at)
                                            <div class="meta-item">
                                                <i class="fas fa-hourglass-half"></i>
                                                <span>Due: {{ $assignment->review_due_at->format('M d, Y') }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="activity-actions">
                                    <a href="{{ route('reviewer.assignment.show', $assignment->id) }}" class="btn btn-primary">
                                        <i class="fas fa-eye"></i>
                                        View Details
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        @if($activeAssignments->count() > 0)
            <!-- Active Assignments -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-play"></i>
                        Active Reviews ({{ $activeAssignments->count() }})
                    </h2>
                    <span class="status-badge status-agreed">
                        In Progress
                    </span>
                </div>
                <div class="card-body">
                    <div class="activity-timeline">
                        @foreach($activeAssignments as $assignment)
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-play text-info"></i>
                                </div>
                                <div class="activity-content">
                                    <h4>{{ $assignment->submission->title ?? 'Untitled Submission' }}</h4>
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
                                            <span>Accepted: {{ $assignment->agreed_at ? $assignment->agreed_at->format('M d, Y') : 'Recently' }}</span>
                                        </div>
                                        @if($assignment->review_due_at)
                                            <div class="meta-item">
                                                <i class="fas fa-hourglass-half"></i>
                                                <span>Due: {{ $assignment->review_due_at->format('M d, Y') }}</span>
                                                @php
                                                    $daysLeft = now()->diffInDays($assignment->review_due_at, false);
                                                @endphp
                                                @if($daysLeft > 0)
                                                    <span class="days-left days-ok">{{ $daysLeft }} days left</span>
                                                @elseif($daysLeft == 0)
                                                    <span class="days-left days-urgent">Due today</span>
                                                @else
                                                    <span class="days-left days-overdue">{{ abs($daysLeft) }} days overdue</span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="activity-actions">
                                    <a href="{{ route('reviewer.assignment.show', $assignment->id) }}" class="btn btn-primary">
                                        <i class="fas fa-eye"></i>
                                        View Details
                                    </a>
                                    <a href="{{ route('reviewer.assignment.recommend.form', $assignment->id) }}" class="btn btn-success">
                                        <i class="fas fa-edit"></i>
                                        Submit Review
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        @if($assignments->count() === 0)
            <!-- Empty State -->
            <div class="card">
                <div class="card-body">
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-inbox"></i>
                        </div>
                        <h3>No Active Assignments</h3>
                        <p>You don't have any active review assignments at the moment. New assignments will appear here when editors invite you to review manuscripts.</p>
                        <div class="empty-actions">
                            <a href="{{ route('reviewer.dashboard') }}" class="btn btn-primary">
                                <i class="fas fa-tachometer-alt"></i>
                                Back to Dashboard
                            </a>
                        </div>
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
                                <i class="fas fa-check-circle"></i>
                                View Completed Reviews
                            </h4>
                            <p>See your submitted reviews and their outcomes</p>
                        </div>
                        <a href="{{ route('reviewer.completed') }}" class="btn btn-success">
                            <i class="fas fa-check-circle"></i>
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

@push('styles')
<style>
.submission-meta {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-sm);
    margin-top: var(--spacing-sm);
}

.meta-item {
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
    color: var(--text-secondary);
    font-size: var(--font-size-sm);
}

.days-left {
    margin-left: auto;
    padding: var(--spacing-xs) var(--spacing-sm);
    border-radius: var(--radius-sm);
    font-size: var(--font-size-xs);
    font-weight: 600;
}

.days-ok {
    background: var(--success-surface);
    color: var(--success-color);
}

.days-urgent {
    background: var(--warning-surface);
    color: var(--warning-color);
}

.days-overdue {
    background: var(--error-surface);
    color: var(--error-color);
}

.activity-actions {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-sm);
}

.empty-actions {
    display: flex;
    justify-content: center;
    gap: var(--spacing-md);
    margin-top: var(--spacing-lg);
}

@media (max-width: 768px) {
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
    
    .empty-actions {
        flex-direction: column;
        align-items: center;
    }
}
</style>
@endpush
@endsection 