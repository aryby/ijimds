@extends('layouts.reviewer')

@section('title', 'Notifications')
@section('header', 'Notifications')
@section('breadcrumb', 'Notifications Center')

@section('content')
<div class="notifications-page">
    <!-- Page Header -->
    <div class="notifications-header">
        <div class="header-content">
            <div class="header-info">
                <h1>Notifications Center</h1>
                <p>Stay updated with your review assignments and system notifications</p>
            </div>
            <div class="header-stats">
                <div class="stat-card">
                    <div class="stat-number">{{ $unreadCount }}</div>
                    <div class="stat-label">Unread</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $pendingInvitations->count() }}</div>
                    <div class="stat-label">Pending</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $newSubmissions->count() }}</div>
                    <div class="stat-label">New</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $recentAssignments->count() }}</div>
                    <div class="stat-label">Recent</div>
                </div>
            </div>
        </div>
        
        @if($unreadCount > 0)
        <div class="header-actions">
            <form method="POST" action="{{ route('reviewer.notifications.mark-all-read') }}">
                @csrf
                <button type="submit" class="btn btn-outline-primary">
                    <i class="fas fa-check-double"></i>
                    Mark All as Read
                </button>
            </form>
        </div>
        @endif
    </div>

    <!-- Quick Action Alerts -->
    @if($pendingInvitations->count() > 0)
    <div class="alert alert-warning alert-dismissible">
        <div class="alert-content">
            <i class="fas fa-exclamation-triangle alert-icon"></i>
            <div>
                <strong>Action Required!</strong>
                You have {{ $pendingInvitations->count() }} pending review {{ $pendingInvitations->count() == 1 ? 'invitation' : 'invitations' }} waiting for your response.
            </div>
        </div>
        <a href="{{ route('reviewer.assignments') }}" class="btn btn-warning btn-sm">
            <i class="fas fa-tasks"></i>
            View Assignments
        </a>
    </div>
    @endif

    <!-- Main Content -->
    <div class="row">
        <!-- Left Column - Active Items -->
        <div class="col-lg-8">
            <!-- Pending Review Invitations -->
            @if($pendingInvitations->count() > 0)
            <div class="card notification-section mb-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-hourglass-half text-warning"></i>
                        Pending Review Invitations
                    </h3>
                    <span class="badge bg-warning">{{ $pendingInvitations->count() }}</span>
                </div>
                <div class="card-body">
                    @foreach($pendingInvitations as $assignment)
                    <div class="notification-item priority-item">
                        <div class="notification-icon">
                            <i class="fas fa-file-alt text-primary"></i>
                        </div>
                        <div class="notification-content">
                            <h5>{{ Str::limit($assignment->submission->title, 80) }}</h5>
                            <div class="notification-meta">
                                <span class="meta-item">
                                    <i class="fas fa-user"></i>
                                    {{ $assignment->submission->user->name }}
                                </span>
                                <span class="meta-item">
                                    <i class="fas fa-tag"></i>
                                    {{ $assignment->submission->category->name ?? 'Uncategorized' }}
                                </span>
                                <span class="meta-item">
                                    <i class="fas fa-clock"></i>
                                    Invited {{ $assignment->invited_at->diffForHumans() }}
                                </span>
                                @if($assignment->review_due_at)
                                <span class="meta-item">
                                    <i class="fas fa-calendar"></i>
                                    Due {{ $assignment->review_due_at->format('M d, Y') }}
                                </span>
                                @endif
                            </div>
                        </div>
                        <div class="notification-actions">
                            <a href="{{ route('reviewer.assignment.show', $assignment->id) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye"></i>
                                Review
                            </a>
                            <a href="{{ route('reviewer.assignment.accept', ['assignment' => $assignment->id, 'token' => hash('sha256', $assignment->id . 'accept' . $assignment->reviewer_id . config('app.key'))]) }}" 
                               class="btn btn-success btn-sm" onclick="return confirm('Accept this review assignment?')">
                                <i class="fas fa-check"></i>
                                Accept
                            </a>
                            <a href="{{ route('reviewer.assignment.decline', ['assignment' => $assignment->id, 'token' => hash('sha256', $assignment->id . 'decline' . $assignment->reviewer_id . config('app.key'))]) }}" 
                               class="btn btn-danger btn-sm" onclick="return confirm('Decline this review assignment?')">
                                <i class="fas fa-times"></i>
                                Decline
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Pending Correction Reviews -->
            @if($pendingCorrections->count() > 0)
            <div class="card notification-section mb-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit text-info"></i>
                        Pending Correction Reviews
                    </h3>
                    <span class="badge bg-info">{{ $pendingCorrections->count() }}</span>
                </div>
                <div class="card-body">
                    @foreach($pendingCorrections as $correctionComment)
                    @php $correction = $correctionComment->correction; @endphp
                    <div class="notification-item">
                        <div class="notification-icon">
                            <i class="fas fa-edit text-info"></i>
                        </div>
                        <div class="notification-content">
                            <h5>{{ Str::limit($correction->submission->title, 80) }} - Version {{ $correction->version_number }}</h5>
                            <div class="notification-meta">
                                <span class="meta-item">
                                    <i class="fas fa-user"></i>
                                    Correction by {{ $correction->user->name }}
                                </span>
                                <span class="meta-item">
                                    <i class="fas fa-clock"></i>
                                    {{ $correctionComment->invited_at ? $correctionComment->invited_at->diffForHumans() : 'Recently invited' }}
                                </span>
                                <span class="meta-item">
                                    <i class="fas fa-flag"></i>
                                    Status: {{ ucfirst($correctionComment->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="notification-actions">
                            <a href="{{ route('reviewer.corrections.show', $correction->id) }}" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-eye"></i>
                                Review Correction
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- New Submissions Available -->
            @if($newSubmissions->count() > 0)
            <div class="card notification-section mb-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-plus-circle text-success"></i>
                        New Submissions Available
                    </h3>
                    <span class="badge bg-success">{{ $newSubmissions->count() }}</span>
                </div>
                <div class="card-body">
                    @foreach($newSubmissions as $submission)
                    <div class="notification-item">
                        <div class="notification-icon">
                            <i class="fas fa-file-alt text-success"></i>
                        </div>
                        <div class="notification-content">
                            <h5>{{ Str::limit($submission->title, 80) }}</h5>
                            <div class="notification-meta">
                                <span class="meta-item">
                                    <i class="fas fa-user"></i>
                                    {{ $submission->user->name }}
                                </span>
                                <span class="meta-item">
                                    <i class="fas fa-tag"></i>
                                    {{ $submission->category->name ?? 'Uncategorized' }}
                                </span>
                                <span class="meta-item">
                                    <i class="fas fa-clock"></i>
                                    Submitted {{ $submission->submission_date->diffForHumans() }}
                                </span>
                                <span class="meta-item">
                                    <i class="fas fa-hashtag"></i>
                                    EMD-{{ str_pad($submission->id, 4, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>
                            @if($submission->abstract)
                            <div class="notification-abstract">
                                <small class="text-muted">
                                    <strong>Abstract:</strong> {{ Str::limit($submission->abstract, 150) }}
                                </small>
                            </div>
                            @endif
                        </div>
                        <div class="notification-actions">
                            <a href="{{ route('reviewer.dashboard') }}" class="btn btn-outline-success btn-sm">
                                <i class="fas fa-eye"></i>
                                View Details
                            </a>
                            <button class="btn btn-success btn-sm" onclick="expressInterest({{ $submission->id }})">
                                <i class="fas fa-hand-paper"></i>
                                Express Interest
                            </button>
                        </div>
                    </div>
                    @endforeach
                    
                    @if($newSubmissions->count() > 5)
                    <div class="text-center mt-3">
                        <a href="{{ route('reviewer.dashboard') }}" class="btn btn-outline-success btn-sm">
                            View All New Submissions
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- System Notifications -->
            @if($notifications->count() > 0)
            <div class="card notification-section">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bell"></i>
                        System Notifications
                    </h3>
                    @if($unreadCount > 0)
                    <span class="badge bg-danger">{{ $unreadCount }} unread</span>
                    @endif
                </div>
                <div class="card-body">
                    @foreach($notifications as $notification)
                    <div class="notification-item {{ $notification->read_at ? 'read' : 'unread' }}">
                        <div class="notification-icon">
                            <i class="fas fa-{{ $notification->read_at ? 'envelope-open' : 'envelope' }} {{ $notification->read_at ? 'text-muted' : 'text-primary' }}"></i>
                        </div>
                        <div class="notification-content">
                            <h5>{{ $notification->data['title'] ?? 'Notification' }}</h5>
                            <p>{{ $notification->data['message'] ?? 'You have a new notification' }}</p>
                            <div class="notification-meta">
                                <span class="meta-item">
                                    <i class="fas fa-clock"></i>
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>
                                @if(!$notification->read_at)
                                <span class="badge bg-primary">New</span>
                                @endif
                            </div>
                        </div>
                        <div class="notification-actions">
                            @if(!$notification->read_at)
                            <button onclick="markAsRead('{{ $notification->id }}')" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-check"></i>
                                Mark Read
                            </button>
                            @endif
                        </div>
                    </div>
                    @endforeach

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $notifications->links() }}
                    </div>
                </div>
            </div>
            @else
            <div class="card notification-section">
                <div class="card-body text-center py-5">
                    <i class="fas fa-bell fa-3x text-muted mb-3"></i>
                    <h4>No system notifications</h4>
                    <p class="text-muted">You're all caught up! Check back later for new notifications.</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column - Summary & Quick Actions -->
        <div class="col-lg-4">
            <!-- Summary Stats -->
            <div class="card summary-card mb-4">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fas fa-chart-bar"></i>
                        Activity Summary
                    </h4>
                </div>
                <div class="card-body">
                    <div class="summary-stats">
                        <div class="summary-item">
                            <div class="summary-icon bg-warning">
                                <i class="fas fa-hourglass-half"></i>
                            </div>
                            <div class="summary-content">
                                <h4>{{ $pendingInvitations->count() }}</h4>
                                <span>Pending Invitations</span>
                            </div>
                        </div>
                        
                        <div class="summary-item">
                            <div class="summary-icon bg-info">
                                <i class="fas fa-edit"></i>
                            </div>
                            <div class="summary-content">
                                <h4>{{ $pendingCorrections->count() }}</h4>
                                <span>Pending Corrections</span>
                            </div>
                        </div>
                        
                        <div class="summary-item">
                            <div class="summary-icon bg-primary">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div class="summary-content">
                                <h4>{{ $unreadCount }}</h4>
                                <span>Unread Notifications</span>
                            </div>
                        </div>
                        
                        <div class="summary-item">
                            <div class="summary-icon bg-success">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="summary-content">
                                <h4>{{ $recentAssignments->count() }}</h4>
                                <span>Recent Assignments</span>
                            </div>
                        </div>
                        
                        <div class="summary-item">
                            <div class="summary-icon bg-success">
                                <i class="fas fa-plus-circle"></i>
                            </div>
                            <div class="summary-content">
                                <h4>{{ $newSubmissions->count() }}</h4>
                                <span>New Submissions</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Assignments -->
            @if($recentAssignments->count() > 0)
            <div class="card summary-card mb-4">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fas fa-history"></i>
                        Recent Assignments
                    </h4>
                </div>
                <div class="card-body">
                    @foreach($recentAssignments->take(5) as $assignment)
                    <div class="recent-item">
                        <div class="recent-content">
                            <h6>{{ Str::limit($assignment->submission->title, 40) }}</h6>
                            <small class="text-muted">{{ $assignment->invited_at->diffForHumans() }}</small>
                        </div>
                        <div class="recent-status">
                            <span class="badge bg-{{ $assignment->status === 'completed' ? 'success' : ($assignment->status === 'agreed' ? 'primary' : 'warning') }}">
                                {{ ucfirst($assignment->status) }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                    
                    @if($recentAssignments->count() > 5)
                    <div class="text-center mt-3">
                        <a href="{{ route('reviewer.assignments') }}" class="btn btn-outline-primary btn-sm">
                            View All Assignments
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="card summary-card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fas fa-bolt"></i>
                        Quick Actions
                    </h4>
                </div>
                <div class="card-body">
                    <div class="quick-actions">
                        <a href="{{ route('reviewer.assignments') }}" class="quick-action-btn">
                            <i class="fas fa-tasks"></i>
                            <span>View All Assignments</span>
                        </a>
                        <a href="{{ route('reviewer.completed') }}" class="quick-action-btn">
                            <i class="fas fa-check-circle"></i>
                            <span>Completed Reviews</span>
                        </a>
                        <a href="{{ route('reviewer.dashboard') }}" class="quick-action-btn">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                        @if($unreadCount > 0)
                        <form method="POST" action="{{ route('reviewer.notifications.mark-all-read') }}">
                            @csrf
                            <button type="submit" class="quick-action-btn btn-style">
                                <i class="fas fa-check-double"></i>
                                <span>Mark All Read</span>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.notifications-page {
    max-width: 1400px;
    margin: 0 auto;
    padding: 1.5rem;
}

.notifications-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem;
    border-radius: 12px;
    margin-bottom: 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
}

.header-info h1 {
    margin: 0 0 0.5rem;
    font-size: 2rem;
    font-weight: 600;
}

.header-info p {
    margin: 0;
    opacity: 0.9;
}

.header-stats {
    display: flex;
    gap: 1rem;
}

.stat-card {
    text-align: center;
    background: rgba(255, 255, 255, 0.1);
    padding: 1rem;
    border-radius: 8px;
    min-width: 80px;
}

.stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    display: block;
}

.stat-label {
    font-size: 0.875rem;
    opacity: 0.9;
}

.notification-section {
    border: none;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border-radius: 12px;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1.5rem;
    border-bottom: 1px solid #f0f0f0;
    transition: background-color 0.2s ease;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-item:hover {
    background-color: #f8f9fa;
}

.notification-item.unread {
    background-color: #f8f9ff;
    border-left: 4px solid #3498db;
}

.notification-item.priority-item {
    background-color: #fff9c4;
    border-left: 4px solid #ffc107;
}

.notification-icon {
    width: 3rem;
    height: 3rem;
    border-radius: 50%;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.notification-content {
    flex: 1;
}

.notification-content h5 {
    margin: 0 0 0.5rem;
    font-size: 1.1rem;
    font-weight: 600;
    color: #2c3e50;
}

.notification-content p {
    margin: 0 0 0.5rem;
    color: #555;
    line-height: 1.5;
}

.notification-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    align-items: center;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.875rem;
    color: #6c757d;
}

.meta-item i {
    font-size: 0.75rem;
}

.notification-actions {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    flex-shrink: 0;
}

.summary-card {
    border: none;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border-radius: 12px;
}

.summary-stats {
    display: grid;
    gap: 1rem;
}

.summary-item {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.summary-icon {
    width: 3rem;
    height: 3rem;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
}

.summary-content h4 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 700;
    color: #2c3e50;
}

.summary-content span {
    font-size: 0.875rem;
    color: #6c757d;
}

.recent-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #f0f0f0;
}

.recent-item:last-child {
    border-bottom: none;
}

.recent-content h6 {
    margin: 0;
    font-size: 0.9rem;
    color: #2c3e50;
}

.quick-actions {
    display: grid;
    gap: 0.75rem;
}

.quick-action-btn {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    text-decoration: none;
    color: #495057;
    transition: all 0.2s ease;
    background: white;
    cursor: pointer;
    width: 100%;
    text-align: left;
}

.quick-action-btn:hover {
    background: #f8f9fa;
    border-color: #3498db;
    color: #3498db;
    text-decoration: none;
}

.quick-action-btn i {
    width: 1.25rem;
    text-align: center;
}

.btn-style {
    border: none;
    font-family: inherit;
    font-size: inherit;
}

@media (max-width: 768px) {
    .notifications-header {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .header-content {
        flex-direction: column;
        gap: 1rem;
    }
    
    .header-stats {
        justify-content: center;
    }
    
    .notification-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .notification-actions {
        flex-direction: row;
        align-self: stretch;
    }
    
    .notification-actions .btn {
        flex: 1;
    }
}
</style>

<script>
function markAsRead(notificationId) {
    fetch(`/reviewer/notifications/mark-read/${notificationId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the notification item to show as read
            const notificationItem = document.querySelector(`[data-notification="${notificationId}"]`);
            if (notificationItem) {
                notificationItem.classList.remove('unread');
                notificationItem.classList.add('read');
                
                // Hide the mark read button
                const markReadBtn = notificationItem.querySelector('.btn');
                if (markReadBtn) {
                    markReadBtn.remove();
                }
            }
            
            // Update header stats
            location.reload();
        } else {
            alert('Failed to mark notification as read');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error marking notification as read');
    });
}

function expressInterest(submissionId) {
    if (confirm('Would you like to express interest in reviewing this submission? This will notify the editorial team.')) {
        fetch(`/reviewer/express-interest/${submissionId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Interest expressed successfully! The editorial team will be notified.');
                // Disable the button
                const button = event.target;
                button.disabled = true;
                button.innerHTML = '<i class="fas fa-check"></i> Interest Expressed';
                button.classList.remove('btn-success');
                button.classList.add('btn-secondary');
            } else {
                alert(data.message || 'Failed to express interest');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error expressing interest');
        });
    }
}

// Auto-refresh every 5 minutes to check for new notifications
setInterval(function() {
    location.reload();
}, 300000);
</script>
@endsection 