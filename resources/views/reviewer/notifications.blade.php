@extends('layouts.reviewer')

@section('title', 'Notifications')
@section('header', 'Notifications')
@section('breadcrumb', 'Notification Center')

@section('content')
@php
    $user = auth()->user();
    $totalNotifications = $notifications->total();
    $readNotifications = $notifications->where('read_at', '!=', null);
    $todayNotifications = $notifications->where('created_at', '>=', now()->startOfDay());
@endphp

<div class="profile-page">
    <!-- Notifications Header -->
    <div class="profile-header">
        <div class="profile-avatar">
            <div class="stat-icon info" style="width: 120px; height: 120px; font-size: 3rem;">
                <i class="fas fa-bell"></i>
            </div>
        </div>
        <div class="profile-info">
            <h1 class="profile-name">Notification Center</h1>
            <p class="profile-role">
                <i class="fas fa-inbox"></i>
                Stay updated with your review assignments and system notifications
            </p>
            <div class="profile-stats">
                <div class="stat-item">
                    <span class="stat-number">{{ $unreadCount }}</span>
                    <span class="stat-label">Unread</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $todayNotifications->count() }}</span>
                    <span class="stat-label">Today</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $totalNotifications }}</span>
                    <span class="stat-label">Total</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifications Content -->
    <div class="profile-content">
        <!-- Notifications List -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-bell"></i>
                    Recent Notifications
                </h2>
                @if($unreadCount > 0)
                    <form action="{{ route('reviewer.notifications.mark-all-read') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">
                            <i class="fas fa-check-double"></i>
                            Mark All Read
                        </button>
                    </form>
                @endif
            </div>
            <div class="card-body">
                @if($notifications->count() > 0)
                    <div class="activity-timeline">
                        @foreach($notifications as $notification)
                            <div class="activity-item {{ $notification->read_at ? '' : 'notification-unread' }}" data-notification-id="{{ $notification->id }}">
                                <div class="activity-icon">
                                    @if($notification->type === 'App\Notifications\ReviewerAssignmentNotification')
                                        <i class="fas fa-tasks text-primary"></i>
                                    @elseif($notification->type === 'App\Notifications\SubmissionConfirmationNotification')
                                        <i class="fas fa-file-alt text-info"></i>
                                    @else
                                        <i class="fas fa-bell text-secondary"></i>
                                    @endif
                                </div>
                                <div class="activity-content">
                                    <div class="activity-meta">
                                        <h4>{{ $notification->data['title'] ?? 'Notification' }}</h4>
                                        <div class="activity-status">
                                            @if(!$notification->read_at)
                                                <span class="status-badge status-invited">New</span>
                                            @endif
                                            <span class="activity-date">{{ $notification->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                    
                                    <p>{{ $notification->data['message'] ?? 'No message content available.' }}</p>
                                    
                                    @if(isset($notification->data['action_url']))
                                        <div class="activity-actions">
                                            <a href="{{ $notification->data['action_url'] }}" class="btn btn-primary btn-sm">
                                                <i class="fas fa-eye"></i>
                                                View Details
                                            </a>
                                            @if(!$notification->read_at)
                                                <button onclick="markAsRead({{ $notification->id }})" class="btn btn-outline btn-sm">
                                                    <i class="fas fa-check"></i>
                                                    Mark Read
                                                </button>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    <div class="pagination-wrapper">
                        {{ $notifications->links() }}
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fas fa-bell-slash"></i>
                        </div>
                        <div class="empty-state-title">No Notifications</div>
                        <div class="empty-state-text">
                            You don't have any notifications yet. New notifications will appear here when you receive review assignments or important updates.
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Notification Settings -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-cog"></i>
                    Notification Settings
                </h2>
            </div>
            <div class="card-body">
                <div class="account-actions">
                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-envelope"></i>
                                Email Notifications
                            </h4>
                            <p>Manage your email notification preferences</p>
                        </div>
                        <button class="btn btn-outline" onclick="showNotificationSettings()">
                            <i class="fas fa-envelope"></i>
                            Settings
                        </button>
                    </div>

                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-mobile-alt"></i>
                                Push Notifications
                            </h4>
                            <p>Enable browser push notifications for instant updates</p>
                        </div>
                        <button class="btn btn-outline" onclick="enablePushNotifications()">
                            <i class="fas fa-mobile-alt"></i>
                            Enable
                        </button>
                    </div>

                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-filter"></i>
                                Notification Filters
                            </h4>
                            <p>Customize which types of notifications you want to receive</p>
                        </div>
                        <button class="btn btn-outline" onclick="showNotificationFilters()">
                            <i class="fas fa-filter"></i>
                            Manage
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Navigation -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-compass"></i>
                    Quick Navigation
                </h2>
            </div>
            <div class="card-body">
                <div class="account-actions">
                    <div class="action-item">
                        <div class="action-info">
                            <h4>
                                <i class="fas fa-tasks"></i>
                                My Assignments
                            </h4>
                            <p>View your current review assignments</p>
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
                            <p>Return to your reviewer dashboard</p>
                        </div>
                        <a href="{{ route('reviewer.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function markAsRead(notificationId) {
    fetch(`/reviewer/notifications/mark-read/${notificationId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const notificationElement = document.querySelector(`[data-notification-id="${notificationId}"]`);
            if (notificationElement) {
                notificationElement.classList.remove('notification-unread');
                const newBadge = notificationElement.querySelector('.status-badge');
                if (newBadge) {
                    newBadge.remove();
                }
                const markReadBtn = notificationElement.querySelector('.activity-actions .btn-outline');
                if (markReadBtn) {
                    markReadBtn.remove();
                }
            }
            
            // Update unread count in header
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error marking notification as read:', error);
        alert('Failed to mark notification as read. Please try again.');
    });
}

function showNotificationSettings() {
    alert('Email notification settings will be available soon!');
}

function enablePushNotifications() {
    if ('Notification' in window) {
        Notification.requestPermission().then(function (permission) {
            if (permission === 'granted') {
                alert('Push notifications enabled! You will receive notifications for important updates.');
            } else {
                alert('Push notifications permission denied. You can enable them in your browser settings.');
            }
        });
    } else {
        alert('Your browser does not support push notifications.');
    }
}

function showNotificationFilters() {
    alert('Notification filters will be available soon!');
}
</script>
@endpush

@endsection 