@extends('layouts.author')

@section('title', 'Notifications')
@section('content')

@php
    $user = auth()->user();
    $totalNotifications = $notifications->total();
    $readNotifications = $notifications->where('read_at', '!=', null);
    $todayNotifications = $notifications->where('created_at', '>=', now()->startOfDay());
@endphp

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">
                        <i class="fas fa-bell text-primary me-2"></i>
                        Notification Center
                    </h1>
                    <p class="text-muted mb-0">Stay updated with your submissions and system notifications</p>
                </div>
                <div class="d-flex gap-3">
                    <div class="text-center">
                        <div class="h4 mb-0 text-primary">{{ $unreadCount }}</div>
                        <small class="text-muted">Unread</small>
                    </div>
                    <div class="text-center">
                        <div class="h4 mb-0 text-info">{{ $todayNotifications->count() }}</div>
                        <small class="text-muted">Today</small>
                    </div>
                    <div class="text-center">
                        <div class="h4 mb-0 text-secondary">{{ $totalNotifications }}</div>
                        <small class="text-muted">Total</small>
                    </div>
                </div>
            </div>

            @if($unreadCount > 0)
                <!-- Quick Actions -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-bolt text-warning me-2"></i>
                            Quick Actions
                        </h5>
                        <span class="badge bg-warning">{{ $unreadCount }} Unread</span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h6 class="mb-1">Mark All as Read</h6>
                                <p class="text-muted mb-0">Mark all {{ $unreadCount }} unread notifications as read</p>
                            </div>
                            <div class="col-md-4 text-end">
                                <form method="POST" action="{{ route('author.notifications.mark-all-read') }}">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-check-double me-2"></i>
                                        Mark All Read
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Notifications List -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list text-primary me-2"></i>
                        Recent Notifications
                    </h5>
                    @if($notifications->total() > 0)
                        <span class="badge bg-secondary">{{ $notifications->total() }} notifications</span>
                    @endif
                </div>
                <div class="card-body">
                    @if($notifications->total() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($notifications as $notification)
                                <div class="list-group-item {{ $notification->read_at ? '' : 'bg-light border-start border-primary border-3' }}" 
                                     data-notification-id="{{ $notification->id }}">
                                    <div class="d-flex w-100 justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="me-3">
                                                    @switch($notification->type)
                                                        @case('App\Notifications\SubmissionConfirmationNotification')
                                                            <i class="fas fa-check-circle text-success fa-lg"></i>
                                                            @break
                                                        @case('App\Notifications\ReviewerAssignmentNotification')
                                                            <i class="fas fa-user-check text-info fa-lg"></i>
                                                            @break
                                                        @case('App\Notifications\NewSubmissionAdminNotification')
                                                            <i class="fas fa-file-upload text-primary fa-lg"></i>
                                                            @break
                                                        @default
                                                            <i class="fas fa-bell text-secondary fa-lg"></i>
                                                    @endswitch
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 {{ $notification->read_at ? '' : 'fw-bold' }}">
                                                        {{ is_array($notification->data) ? ($notification->data['title'] ?? 'Notification') : 'Notification' }}
                                                        @if(!$notification->read_at)
                                                            <span class="badge bg-primary ms-2">New</span>
                                                        @endif
                                                    </h6>
                                                    <p class="mb-1 text-muted">
                                                        {{ is_array($notification->data) ? ($notification->data['message'] ?? 'You have a new notification.') : 'You have a new notification.' }}
                                                    </p>
                                                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                                </div>
                                            </div>
                                            
                                            @if(is_array($notification->data) && isset($notification->data['submission_id']))
                                                <div class="mt-2">
                                                    <div class="row g-2">
                                                        <div class="col-auto">
                                                            <span class="badge bg-light text-dark">
                                                                <i class="fas fa-file me-1"></i>
                                                                Submission #{{ $notification->data['submission_id'] }}
                                                            </span>
                                                        </div>
                                                        @if(isset($notification->data['status']))
                                                            <div class="col-auto">
                                                                <span class="badge bg-info">
                                                                    {{ ucfirst(str_replace('_', ' ', $notification->data['status'])) }}
                                                                </span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <div class="ms-3">
                                            <div class="btn-group-vertical" role="group">
                                                @if(!$notification->read_at)
                                                    <button onclick="markAsRead('{{ $notification->id }}')" 
                                                            class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-check"></i>
                                                        Mark Read
                                                    </button>
                                                @endif
                                                @if(is_array($notification->data) && isset($notification->data['submission_id']))
                                                    <a href="{{ route('author.submissions.show', $notification->data['submission_id']) }}" 
                                                       class="btn btn-sm btn-primary">
                                                        <i class="fas fa-eye"></i>
                                                        View Submission
                                                    </a>
                                                @elseif(is_array($notification->data) && isset($notification->data['url']))
                                                    <a href="{{ $notification->data['url'] }}" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-external-link-alt"></i>
                                                        View
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($notifications->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $notifications->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Notifications</h5>
                            <p class="text-muted mb-4">
                                You don't have any notifications yet. When you submit manuscripts or receive updates, they will appear here.
                            </p>
                            <a href="{{ route('author.dashboard') }}" class="btn btn-primary">
                                <i class="fas fa-tachometer-alt me-2"></i>
                                Back to Dashboard
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function markAsRead(notificationId) {
    fetch(`/author/notifications/mark-read/${notificationId}`, {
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
                notificationElement.classList.remove('bg-light', 'border-start', 'border-primary', 'border-3');
                const newBadge = notificationElement.querySelector('.badge.bg-primary');
                if (newBadge) {
                    newBadge.remove();
                }
                const markReadBtn = notificationElement.querySelector('.btn-outline-primary');
                if (markReadBtn) {
                    markReadBtn.remove();
                }
                const title = notificationElement.querySelector('h6');
                if (title) {
                    title.classList.remove('fw-bold');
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


</script>
@endpush
@endsection 