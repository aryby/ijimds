@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('header', 'Dashboard Overview')

@section('header-extras')
    <div class="dropdown d-inline-block">
        <button class="btn btn-link position-relative" type="button" id="notificationsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-bell fa-lg"></i>
            @if(auth()->user()->unreadNotifications->count() > 0)
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    {{ auth()->user()->unreadNotifications->count() }}
                </span>
            @endif
        </button>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown" style="min-width: 350px;">
            <li class="dropdown-header">Notifications</li>
            @forelse(auth()->user()->notifications->take(10) as $notification)
                <li class="dropdown-item {{ $notification->unread() ? 'fw-bold' : '' }}">
                    <div>
                        <span>{{ $notification->data['contact_name'] ?? 'Contact' }}: {{ $notification->data['subject'] ?? '' }}</span>
                        <div class="small text-muted">Answered by {{ $notification->data['answered_by'] ?? '' }} at {{ $notification->created_at->format('Y-m-d H:i') }}</div>
                        <div class="small">{{ Str::limit($notification->data['answer'] ?? '', 60) }}</div>
                    </div>
                </li>
            @empty
                <li class="dropdown-item text-muted">No notifications</li>
            @endforelse
            <li><hr class="dropdown-divider"></li>
            <li><a href="{{ route('admin.notifications.readall') }}" class="dropdown-item text-center">Mark all as read</a></li>
        </ul>
    </div>
@endsection

@section('content')
<div class="material-dashboard">
    <!-- Welcome Section -->
    <div class="material-welcome-section">
        <div class="material-welcome-content">
            <div class="material-welcome-text">
                <h1 class="material-welcome-title">Welcome back, {{ Auth::user()->name }}!</h1>
                <p class="material-welcome-subtitle">Manage your journal content, submissions, and editorial workflow</p>
            </div>
            <div class="material-welcome-actions">
                <a href="{{ route('admin.articles.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                    <i class="material-icon">add</i>
                    <span>Create Article</span>
                </a>
                <a href="{{ route('admin.issues.create') }}" class="material-btn material-btn-secondary material-btn-elevated">
                    <i class="material-icon">book</i>
                    <span>Create Issue</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="material-stats-grid">
        <div class="material-stat-card material-elevation-2">
            <div class="material-stat-icon material-stat-primary">
                <i class="material-icon">description</i>
            </div>
            <div class="material-stat-content">
                <div class="material-stat-number">{{ $stats['total_articles'] }}</div>
                <div class="material-stat-label">Total Articles</div>
            </div>
        </div>

        <div class="material-stat-card material-elevation-2">
            <div class="material-stat-icon material-stat-success">
                <i class="material-icon">check_circle</i>
            </div>
            <div class="material-stat-content">
                <div class="material-stat-number">{{ $stats['published_articles'] }}</div>
                <div class="material-stat-label">Published Articles</div>
            </div>
        </div>

        <div class="material-stat-card material-elevation-2">
            <div class="material-stat-icon material-stat-warning">
                <i class="material-icon">book</i>
            </div>
            <div class="material-stat-content">
                <div class="material-stat-number">{{ $stats['total_issues'] }}</div>
                <div class="material-stat-label">Total Issues</div>
            </div>
        </div>

        <div class="material-stat-card material-elevation-2">
            <div class="material-stat-icon material-stat-info">
                <i class="material-icon">upload</i>
            </div>
            <div class="material-stat-content">
                <div class="material-stat-number">{{ $stats['total_submissions'] }}</div>
                <div class="material-stat-label">Total Submissions</div>
            </div>
        </div>

        <div class="material-stat-card material-elevation-2">
            <div class="material-stat-icon material-stat-error">
                <i class="material-icon">schedule</i>
            </div>
            <div class="material-stat-content">
                <div class="material-stat-number">{{ $stats['pending_submissions'] }}</div>
                <div class="material-stat-label">Pending Review</div>
            </div>
        </div>

        <div class="material-stat-card material-elevation-2">
            <div class="material-stat-icon material-stat-secondary">
                <i class="material-icon">people</i>
            </div>
            <div class="material-stat-content">
                <div class="material-stat-number">{{ $stats['total_authors'] }}</div>
                <div class="material-stat-label">Total Authors</div>
            </div>
        </div>
    </div>

    <!-- Analytics Charts Section -->
    <div class="material-charts-section">
        <div class="material-charts-grid">
            <!-- Articles Published Per Month -->
            <div class="material-chart-card material-elevation-2">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">trending_up</i>
                        <span>Articles Published Per Month</span>
                    </div>
                    <div class="material-card-subtitle">Last 12 months</div>
                </div>
                <div class="material-card-content">
                    <div class="chart-container">
                        <canvas id="articlesChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Submissions by Status -->
            <div class="material-chart-card material-elevation-2">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">pie_chart</i>
                        <span>Submissions by Status</span>
                    </div>
                    <div class="material-card-subtitle">Current distribution</div>
                </div>
                <div class="material-card-content">
                    <div class="chart-container">
                        <canvas id="submissionsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Section -->
    <div class="material-activity-section">
        <div class="material-activity-grid">
            <!-- Latest Articles -->
            <div class="material-activity-card material-elevation-2">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">article</i>
                        <span>Latest Articles</span>
                    </div>
                    <a href="{{ route('admin.articles.index') }}" class="material-btn material-btn-text">
                        View All
                        <i class="material-icon">arrow_forward</i>
                    </a>
                </div>
                
                <div class="material-card-content">
                    @if($latest_articles->count() > 0)
                        <div class="material-list">
                            @foreach($latest_articles as $article)
                                <div class="material-list-item material-elevation-1">
                                    <div class="material-list-item-content">
                                        <div class="material-list-item-primary">
                                            <div class="material-list-item-title">{{ Str::limit($article->title, 30) }}</div>
                                            <div class="material-list-item-subtitle">{{ Str::limit($article->abstract ?? '', 60) }}</div>
                                            <div class="material-list-item-meta">
                                                @if($article->category)
                                                    <span class="material-chip material-chip-outlined" 
                                                    style="font-size: 10px;">
                                                        {{ $article->category->name }}
                                                    </span>
                                                @endif
                                                @if($article->issue)
                                                    <span class="material-chip material-chip-secondary " style="font-size: 10px;">
                                                        {{ $article->issue->full_title }}
                                                    </span>
                                                @endif
                                                <span class="material-chip material-chip-{{ $article->status === 'published' ? 'success' : 'warning' }}" style="font-size: 10px;">
                                                    {{ ucfirst($article->status) }}
                                                </span>
                                                <span class="material-text-caption" style="font-size: 10px;">
                                                    {{ $article->published_date ? $article->published_date->format('M d, Y') : 'N/A' }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="material-list-item-actions">
                                            <a href="{{ route('admin.articles.show', $article->id) }}" class="material-btn material-btn-icon" title="View Details">
                                                <i class="material-icon">visibility</i>
                                            </a>
                                            <a href="{{ route('admin.articles.edit', $article->id) }}" class="material-btn material-btn-icon" title="Edit">
                                                <i class="material-icon">edit</i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="material-empty-state">
                            <div class="material-empty-state-icon">
                                <i class="material-icon">article</i>
                            </div>
                            <h3 class="material-empty-state-title">No Articles Yet</h3>
                            <p class="material-empty-state-subtitle">Start by creating your first article</p>
                            <a href="{{ route('admin.articles.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                                <i class="material-icon">add</i>
                                <span>Create Article</span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Latest Submissions -->
            <div class="material-activity-card material-elevation-2">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">upload</i>
                        <span>Latest Submissions</span>
                    </div>
                    <a href="{{ route('admin.submissions.index') }}" class="material-btn material-btn-text">
                        View All
                        <i class="material-icon">arrow_forward</i>
                    </a>
                </div>
                
                <div class="material-card-content">
                    @if($latest_submissions->count() > 0)
                        <div class="material-list">
                            @foreach($latest_submissions as $submission)
                                <div class="material-list-item material-elevation-1">
                                    <div class="material-list-item-content">
                                        <div class="material-list-item-primary">
                                            <div class="material-list-item-title">{{ Str::limit($submission->title, 30) }}</div>
                                            <div class="material-list-item-subtitle">{{ Str::limit($submission->abstract ?? '', 60) }}</div>
                                            <div class="material-list-item-meta">
                                                @if($submission->category)
                                                    <span class="material-chip material-chip-outlined" style="font-size: 10px;">
                                                        {{ $submission->category->name }}
                                                    </span>
                                                @endif
                                                @if($submission->user)
                                                    <span class="material-chip material-chip-info" style="font-size: 10px;">
                                                        <i class="material-icon">person</i>
                                                        {{ $submission->user->name }}
                                                    </span>
                                                @endif
                                                @php
                                                    $statusColors = [
                                                        'submitted' => 'info',
                                                        'under_review' => 'warning',
                                                        'accepted' => 'success',
                                                        'rejected' => 'error'
                                                    ];
                                                @endphp
                                                <span class="material-chip material-chip-{{ $statusColors[$submission->status] ?? 'secondary' }}" style="font-size: 10px;">
                                                    {{ ucwords(str_replace('_', ' ', $submission->status)) }}
                                                </span>
                                                <span class="material-text-caption" style="font-size: 10px;">
                                                    {{ $submission->submission_date ? $submission->submission_date->format('M d, Y') : 'N/A' }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="material-list-item-actions">
                                            <a href="{{ route('admin.submissions.show', $submission) }}" class="material-btn material-btn-icon" title="View Details">
                                                <i class="material-icon">visibility</i>
                                            </a>
                                            <a href="{{ route('admin.submissions.edit', $submission) }}" class="material-btn material-btn-icon" title="Edit">
                                                <i class="material-icon">edit</i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="material-empty-state">
                            <div class="material-empty-state-icon">
                                <i class="material-icon">upload</i>
                            </div>
                            <h3 class="material-empty-state-title">No Submissions Yet</h3>
                            <p class="material-empty-state-subtitle">Submissions will appear here when authors submit articles</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Issues and Quick Actions Section -->
    <div class="material-bottom-section">
        <div class="material-bottom-grid">
            <!-- Recent Issues -->
            <div class="material-issues-section">
                <div class="material-card material-elevation-2">
                    <div class="material-card-header">
                        <div class="material-card-title">
                            <i class="material-icon">book</i>
                            <span>Recent Issues</span>
                        </div>
                        <a href="{{ route('admin.issues.index') }}" class="material-btn material-btn-text">
                            View All
                            <i class="material-icon">arrow_forward</i>
                        </a>
                    </div>
                    
                    <div class="material-card-content">
                        @if($recent_issues->count() > 0)
                            <div class="material-table">
                                <div class="material-table-header">
                                    <div class="material-table-row">
                                        <div class="material-table-cell">Issue</div>
                                        <div class="material-table-cell">Title</div>
                                        <div class="material-table-cell">Status</div>
                                        <div class="material-table-cell">Articles</div>
                                        <div class="material-table-cell">Actions</div>
                                    </div>
                                </div>
                                <div class="material-table-body">
                                    @foreach($recent_issues as $issue)
                                        <div class="material-table-row">
                                            <div class="material-table-cell">
                                                <div class="material-table-cell-content">
                                                    <div class="material-table-cell-title">Vol. {{ $issue->volume }} No. {{ $issue->issue_number }}</div>
                                                </div>
                                            </div>
                                            <div class="material-table-cell">
                                                <div class="material-table-cell-content">
                                                    <div class="material-table-cell-title text-truncate" title="{{ $issue->title }}">{{ $issue->title }}</div>
                                                </div>
                                            </div>
                                            <div class="material-table-cell">
                                                <div class="material-table-cell-content">
                                                    <span class="material-chip material-chip-{{ $issue->status === 'published' ? 'success' : 'warning' }}">
                                                        {{ ucfirst($issue->status) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="material-table-cell">
                                                <div class="material-table-cell-content">
                                                    <span class="material-chip material-chip-info">
                                                        {{ $issue->articles->count() }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="material-table-cell">
                                                <div class="material-table-cell-content">
                                                    <div class="material-table-actions">
                                                        <a href="{{ route('admin.issues.show', $issue) }}" class="material-btn material-btn-icon" title="View">
                                                            <i class="material-icon">visibility</i>
                                                        </a>
                                                        <a href="{{ route('admin.issues.edit', $issue) }}" class="material-btn material-btn-icon" title="Edit">
                                                            <i class="material-icon">edit</i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="material-empty-state">
                                <div class="material-empty-state-icon">
                                    <i class="material-icon">book</i>
                                </div>
                                <h3 class="material-empty-state-title">No Issues Yet</h3>
                                <p class="material-empty-state-subtitle">Start by creating your first journal issue</p>
                                <a href="{{ route('admin.issues.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                                    <i class="material-icon">add</i>
                                    <span>Create Issue</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="material-quick-actions-section">
                <div class="material-card material-elevation-2">
                    <div class="material-card-header">
                        <div class="material-card-title">
                            <i class="material-icon">flash_on</i>
                            <span>Quick Actions</span>
                        </div>
                    </div>
                    
                    <div class="material-card-content">
                        <div class="material-quick-actions-grid">
                            <a href="{{ route('admin.articles.create') }}" class="material-quick-action material-elevation-1">
                                <div class="material-quick-action-icon material-quick-action-primary">
                                    <i class="material-icon">add</i>
                                </div>
                                <div class="material-quick-action-content">
                                    <div class="material-quick-action-title">Create Article</div>
                                    <div class="material-quick-action-subtitle">Add a new article to the journal</div>
                                </div>
                            </a>
                            
                            <a href="{{ route('admin.issues.create') }}" class="material-quick-action material-elevation-1">
                                <div class="material-quick-action-icon material-quick-action-secondary">
                                    <i class="material-icon">book</i>
                                </div>
                                <div class="material-quick-action-content">
                                    <div class="material-quick-action-title">Create Issue</div>
                                    <div class="material-quick-action-subtitle">Publish a new journal issue</div>
                                </div>
                            </a>
                            
                            <a href="{{ route('admin.submissions.index') }}" class="material-quick-action material-elevation-1">
                                <div class="material-quick-action-icon material-quick-action-warning">
                                    <i class="material-icon">upload</i>
                                </div>
                                <div class="material-quick-action-content">
                                    <div class="material-quick-action-title">Review Submissions</div>
                                    <div class="material-quick-action-subtitle">Manage article submissions</div>
                                </div>
                            </a>
                            
                            <a href="{{ route('admin.categories.create') }}" class="material-quick-action material-elevation-1">
                                <div class="material-quick-action-icon material-quick-action-info">
                                    <i class="material-icon">category</i>
                                </div>
                                <div class="material-quick-action-content">
                                    <div class="material-quick-action-title">Add Category</div>
                                    <div class="material-quick-action-subtitle">Create new article categories</div>
                                </div>
                            </a>
                            
                            <a href="{{ route('admin.users.index') }}" class="material-quick-action material-elevation-1">
                                <div class="material-quick-action-icon material-quick-action-success">
                                    <i class="material-icon">people</i>
                                </div>
                                <div class="material-quick-action-content">
                                    <div class="material-quick-action-title">Manage Users</div>
                                    <div class="material-quick-action-subtitle">View and manage user accounts</div>
                                </div>
                            </a>
                            
                            <a href="{{ route('admin.editorial-board.index') }}" class="material-quick-action material-elevation-1">
                                <div class="material-quick-action-icon material-quick-action-error">
                                    <i class="material-icon">groups</i>
                                </div>
                                <div class="material-quick-action-content">
                                    <div class="material-quick-action-title">Editorial Board</div>
                                    <div class="material-quick-action-subtitle">Manage editorial team members</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Articles Chart
    const articlesCtx = document.getElementById('articlesChart').getContext('2d');
    new Chart(articlesCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_keys($articlesPerMonth)) !!},
            datasets: [{
                label: 'Articles Published',
                data: {!! json_encode(array_values($articlesPerMonth)) !!},
                borderColor: '#1976d2',
                backgroundColor: 'rgba(66, 66, 66, 0.1)',
                tension: 0.4,
                fill: true,
                borderWidth: 2,
                pointBackgroundColor: '#1976d2',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        color: '#666666'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    }
                },
                x: {
                    ticks: {
                        color: '#666666'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    }
                }
            }
        }
    });

    // Submissions Chart
    const submissionsCtx = document.getElementById('submissionsChart').getContext('2d');
    new Chart(submissionsCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($submissionsByStatus)) !!},
            datasets: [{
                data: {!! json_encode(array_values($submissionsByStatus)) !!},
                backgroundColor: [
                    '#1976d2',
                    '#d97706',
                    '#22c55e',
                    '#dc2626'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#666666',
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
    });
});
</script>
@endsection 