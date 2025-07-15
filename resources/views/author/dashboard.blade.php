@extends('layouts.author')

@section('title', 'Dashboard')
@section('header', 'Dashboard')
@section('breadcrumb', 'Overview')

@section('content')
<!-- User Profile Verification Status -->
@php
    $user = auth()->user();
    $author = $user->author;
    $submissions = $user->submissions;
    $profileComplete = $author && $author->affiliation && $author->country && $author->bio;
    $hasActiveSubmissions = $submissions->whereIn('status', ['submitted', 'under_review', 'revision_requested'])->count() > 0;
@endphp

<!-- Profile Completion Banner -->
@if(!$profileComplete)
    <div class="alert alert-warning">
        <i class="fas fa-user-edit alert-icon"></i>
        <div>
            <strong>Complete Your Profile</strong>
            <p>Your profile is incomplete. Please add missing information to ensure smooth submission process.</p>
            <div class="mt-2">
                Missing: 
                @if(!$author) Author Profile @endif
                @if(!$author?->affiliation) Affiliation @endif
                @if(!$author?->country) Country @endif
                @if(!$author?->bio) Biography @endif
            </div>
            <a href="{{ route('author.profile') }}" class="btn btn-warning btn-sm mt-2">
                <i class="fas fa-edit"></i> Complete Profile
            </a>
        </div>
    </div>
@endif

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-title">Total Submissions</span>
            <i class="fas fa-file-alt stat-icon"></i>
        </div>
        <div class="stat-value">{{ $submissions->count() }}</div>
        <div class="stat-change positive">
            <i class="fas fa-arrow-up stat-change-icon"></i>
            {{ $submissions->where('created_at', '>=', now()->subMonth())->count() }} this month
        </div>
        <div class="progress">
            <div class="progress-bar" style="width: {{ $submissions->count() > 0 ? 100 : 0 }}%"></div>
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
            Ready to complete
        </div>
        <div class="progress">
            <div class="progress-bar" style="width: {{ $submissions->count() > 0 ? ($submissions->where('status', 'draft')->count() / $submissions->count()) * 100 : 0 }}%"></div>
        </div>
    </div>

    <div class="stat-card success">
        <div class="stat-header">
            <span class="stat-title">Accepted Papers</span>
            <i class="fas fa-check-circle stat-icon"></i>
        </div>
        <div class="stat-value">{{ $submissions->where('status', 'accepted')->count() }}</div>
        <div class="stat-change positive">
            <i class="fas fa-arrow-up stat-change-icon"></i>
            {{ number_format($submissions->count() > 0 ? ($submissions->where('status', 'accepted')->count() / $submissions->count()) * 100 : 0, 1) }}% success rate
        </div>
        <div class="progress">
            <div class="progress-bar success" style="width: {{ $submissions->count() > 0 ? ($submissions->where('status', 'accepted')->count() / $submissions->count()) * 100 : 0 }}%"></div>
        </div>
    </div>

    <div class="stat-card warning">
        <div class="stat-header">
            <span class="stat-title">Under Review</span>
            <i class="fas fa-clock stat-icon"></i>
        </div>
        <div class="stat-value">{{ $submissions->where('status', 'under_review')->count() }}</div>
        <div class="stat-change">
            <i class="fas fa-clock stat-change-icon"></i>
            {{ $submissions->where('status', 'under_review')->avg('created_at') ? $submissions->where('status', 'under_review')->first()?->getDaysSinceSubmission() ?? 0 : 0 }} avg days
        </div>
        <div class="progress">
            <div class="progress-bar warning" style="width: {{ $submissions->count() > 0 ? ($submissions->where('status', 'under_review')->count() / $submissions->count()) * 100 : 0 }}%"></div>
        </div>
    </div>

    <div class="stat-card danger">
        <div class="stat-header">
            <span class="stat-title">Revisions Needed</span>
            <i class="fas fa-edit stat-icon"></i>
        </div>
        <div class="stat-value">{{ $submissions->where('status', 'revision_requested')->count() }}</div>
        <div class="stat-change negative">
            <i class="fas fa-exclamation-triangle stat-change-icon"></i>
            Requires attention
        </div>
        <div class="progress">
            <div class="progress-bar danger" style="width: {{ $submissions->count() > 0 ? ($submissions->where('status', 'revision_requested')->count() / $submissions->count()) * 100 : 0 }}%"></div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="content-grid">
    <!-- Left Column -->
    <div class="content-left">
        <!-- Recent Submissions -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Recent Submissions</h2>
                <div class="card-actions">
                    <a href="{{ route('author.submissions.index') }}" class="btn btn-outline btn-sm">
                        <i class="fas fa-eye"></i> View All
                    </a>
                    <a href="{{ route('author.submissions.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> New Submission
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($submissions->count() > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($submissions->take(5) as $submission)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ Str::limit($submission->title, 50) }}</strong>
                                                <div class="text-muted" style="font-size: 0.8rem;">
                                                    Category: {{ $submission->category?->name ?? 'N/A' }}
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @php $statusInfo = $submission->getStatusBadge(); @endphp
                                            <span class="status-badge {{ str_replace('_', '-', $submission->status) }}">
                                                <i class="fas fa-circle status-icon"></i>
                                                {{ $statusInfo['text'] }}
                                            </span>
                                        </td>
                                        <td>
                                            <div>{{ $submission->created_at->format('M d, Y') }}</div>
                                            <div class="text-muted" style="font-size: 0.8rem;">
                                                {{ $submission->getDaysSinceSubmission() }} days ago
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                @if($submission->canBeRevised())
                                                    <a href="{{ route('author.submissions.edit', $submission->id) }}" class="btn btn-warning btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endif
                                                <a href="{{ route('author.submissions.show', $submission->id) }}" class="btn btn-outline btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-file-alt text-muted" style="font-size: 3rem; opacity: 0.3;"></i>
                        <h4 class="mt-3 text-muted">No Submissions Yet</h4>
                        <p class="text-muted">Start your publication journey by submitting your first article.</p>
                        <a href="{{ route('author.submissions.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Submit Your First Article
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Submission Timeline -->
        @if($hasActiveSubmissions)
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Active Submissions Timeline</h2>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach($submissions->whereIn('status', ['submitted', 'under_review', 'revision_requested'])->take(3) as $submission)
                            @php $events = $submission->getTimelineEvents(); @endphp
                            @foreach($events as $event)
                                <div class="timeline-item {{ $event['status'] }}">
                                    <div class="timeline-date">
                                        {{ $event['date']->format('M d, Y') }}
                                    </div>
                                    <div class="timeline-title">
                                        {{ $event['title'] }} - {{ Str::limit($submission->title, 40) }}
                                    </div>
                                    <div class="timeline-description">
                                        {{ $event['description'] }}
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Right Column -->
    <div class="content-right">
        <!-- Profile Summary -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Profile Summary</h2>
                <div class="card-actions">
                    <a href="{{ route('author.profile') }}" class="btn btn-outline btn-sm">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=2c3e50&color=fff&size=60" 
                         class="rounded-circle" alt="Profile" style="width: 60px; height: 60px;">
                    <div>
                        <h4 class="m-0">{{ $user->name }}</h4>
                        <p class="text-muted m-0">{{ $user->email }}</p>
                        @if($author)
                            <p class="text-muted m-0" style="font-size: 0.8rem;">{{ $author->affiliation }}</p>
                        @endif
                    </div>
                </div>
                
                <div class="profile-stats">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Profile Completion</span>
                        <span class="text-primary">{{ $profileComplete ? '100' : '60' }}%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar {{ $profileComplete ? 'success' : 'warning' }}" 
                             style="width: {{ $profileComplete ? '100' : '60' }}%"></div>
                    </div>
                </div>

                @if($author)
                    <div class="profile-details mt-3">
                        <div class="detail-item">
                            <i class="fas fa-building text-muted"></i>
                            <span>{{ $author->affiliation ?? 'Not specified' }}</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-globe text-muted"></i>
                            <span>{{ $author->country ?? 'Not specified' }}</span>
                        </div>
                        @if($author->orcid)
                            <div class="detail-item">
                                <i class="fas fa-id-badge text-muted"></i>
                                <span>ORCID: {{ $author->orcid }}</span>
                            </div>
                        @endif
                        @if($author->specialization)
                            <div class="detail-item">
                                <i class="fas fa-microscope text-muted"></i>
                                <span>{{ $author->specialization }}</span>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>


        <!-- Recent Activity -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Recent Activity</h2>
            </div>
            <div class="card-body">
                <div class="activity-feed">
                    @forelse($submissions->take(5) as $submission)
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-title">
                                    Submission "{{ Str::limit($submission->title, 30) }}" 
                                    @if($submission->status === 'submitted')
                                        was submitted
                                    @elseif($submission->status === 'under_review')
                                        is under review
                                    @elseif($submission->status === 'revision_requested')
                                        requires revision
                                    @elseif($submission->status === 'accepted')
                                        was accepted
                                    @else
                                        was updated
                                    @endif
                                </div>
                                <div class="activity-date">
                                    {{ $submission->updated_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-3">
                            <i class="fas fa-history text-muted" style="font-size: 2rem; opacity: 0.3;"></i>
                            <p class="text-muted mt-2">No recent activity</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Verification Modal -->
<div class="modal fade" id="verificationModal" tabindex="-1" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Data Verification</h5>
                <button type="button" class="btn-close" onclick="closeVerificationModal()" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="verification-checklist">
                    <div class="verification-item">
                        <i class="fas fa-check-circle text-success"></i>
                        <span>Email verified</span>
                    </div>
                    <div class="verification-item">
                        <i class="fas fa-{{ $profileComplete ? 'check-circle text-success' : 'times-circle text-danger' }}"></i>
                        <span>Profile complete</span>
                    </div>
                    <div class="verification-item">
                        <i class="fas fa-{{ $author?->orcid ? 'check-circle text-success' : 'times-circle text-warning' }}"></i>
                        <span>ORCID ID provided</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeVerificationModal()">
                    <i class="fas fa-times me-2"></i>Close
                </button>
                @if(!$profileComplete)
                    <a href="{{ route('author.profile') }}" class="btn btn-primary">
                        <i class="fas fa-edit me-2"></i>Complete Profile
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Backdrop -->
<div class="modal-backdrop fade" id="verificationModalBackdrop" style="display: none;" onclick="closeVerificationModal()"></div>

@endsection

@push('styles')
<style>
    .detail-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }

    .detail-item i {
        width: 16px;
        text-align: center;
    }

    .activity-feed {
        max-height: 300px;
        overflow-y: auto;
    }

    /* Verification Modal Styles */
    .verification-checklist {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .verification-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.875rem;
    }

    .verification-item i {
        font-size: 1.25rem;
        width: 20px;
        text-align: center;
    }

    /* Ensure modal is properly positioned */
    #verificationModal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1055;
    }

    #verificationModalBackdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1050;
    }

    /* Modal animation */
    .modal.fade {
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .modal.fade.show {
        opacity: 1;
    }

    .modal-backdrop.fade {
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .modal-backdrop.fade.show {
        opacity: 1;
    }

    .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--border-color);
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--light-gray);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--secondary-color);
        font-size: 0.875rem;
        flex-shrink: 0;
    }

    .activity-title {
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--dark-gray);
        margin-bottom: 0.25rem;
    }

    .activity-date {
        font-size: 0.75rem;
        color: var(--medium-gray);
    }

    .verification-checklist {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .verification-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.875rem;
    }

    .verification-item i {
        width: 20px;
        text-align: center;
    }

    .profile-stats {
        background: var(--light-gray);
        padding: 1rem;
        border-radius: var(--border-radius);
        margin-top: 1rem;
    }

    @media (max-width: 768px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
        
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .card-actions {
            flex-direction: column;
            gap: 0.5rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize verification modal
        const verificationModal = document.getElementById('verificationModal');
        const verificationModalBackdrop = document.getElementById('verificationModalBackdrop');
        
        // Ensure modal is hidden on page load
        if (verificationModal) {
            verificationModal.style.display = 'none';
            verificationModal.classList.remove('show');
        }
        if (verificationModalBackdrop) {
            verificationModalBackdrop.style.display = 'none';
            verificationModalBackdrop.classList.remove('show');
        }
        
        // Auto-refresh stats every 30 seconds
        setInterval(function() {
            // Add stats refresh logic here
            console.log('Refreshing stats...');
        }, 30000);
        
        // Handle profile completion check
        checkProfileCompletion();
        
        function checkProfileCompletion() {
            const profileComplete = {{ $profileComplete ? 'true' : 'false' }};
            if (!profileComplete) {
                // Show profile completion reminder after 5 seconds
                setTimeout(() => {
                    showProfileCompletionReminder();
                }, 5000);
            }
        }
        
        function showProfileCompletionReminder() {
            const alert = document.createElement('div');
            alert.className = 'alert alert-info';
            alert.innerHTML = `
                <i class="fas fa-info-circle alert-icon"></i>
                <span>Complete your profile to enhance your submission experience.</span>
                <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            const content = document.querySelector('.dashboard-content');
            content.insertBefore(alert, content.firstChild);
        }
    });

    // Modal control functions
    function showVerificationModal() {
        const modal = document.getElementById('verificationModal');
        const backdrop = document.getElementById('verificationModalBackdrop');
        
        if (modal && backdrop) {
            modal.style.display = 'block';
            backdrop.style.display = 'block';
            
            setTimeout(() => {
                modal.classList.add('show');
                backdrop.classList.add('show');
            }, 10);
            
            document.body.style.overflow = 'hidden';
        }
    }

    function closeVerificationModal() {
        const modal = document.getElementById('verificationModal');
        const backdrop = document.getElementById('verificationModalBackdrop');
        
        if (modal && backdrop) {
            modal.classList.remove('show');
            backdrop.classList.remove('show');
            
            setTimeout(() => {
                modal.style.display = 'none';
                backdrop.style.display = 'none';
            }, 300);
            
            document.body.style.overflow = '';
        }
    }

    // Close modal on Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeVerificationModal();
        }
    });

    // Force close all modals (debug function)
    function forceCloseAllModals() {
        // Close verification modal
        closeVerificationModal();
        
        // Close any other modals that might be stuck
        const allModals = document.querySelectorAll('.modal');
        const allBackdrops = document.querySelectorAll('.modal-backdrop');
        
        allModals.forEach(modal => {
            modal.style.display = 'none';
            modal.classList.remove('show');
        });
        
        allBackdrops.forEach(backdrop => {
            backdrop.style.display = 'none';
            backdrop.classList.remove('show');
        });
        
        // Reset body overflow
        document.body.style.overflow = '';
        document.body.classList.remove('modal-open');
        
        // Remove any dynamic modals
        const dynamicModals = document.querySelectorAll('[class*="modal"]:not(#verificationModal)');
        dynamicModals.forEach(modal => {
            if (modal.parentNode) {
                modal.parentNode.removeChild(modal);
            }
        });
        
        console.log('All modals force closed');
    }
</script>
@endpush 