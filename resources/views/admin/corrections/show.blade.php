@extends('layouts.admin')

@section('title', 'Correction Details')

@section('header', 'Correction Details')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="h3 mb-1">Correction Details</h1>
                            <p class="text-muted mb-0">
                                Version {{ $correction->version_number }} • 
                                Submission: {{ Str::limit($correction->submission->title, 60) }}
                            </p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.submissions.edit', $correction->submission->id) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Edit
                            </a>
                            <a href="{{ route('admin.submissions.show', $correction->submission->id) }}" class="btn btn-outline-primary">
                                <i class="fas fa-eye"></i> View Submission
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Correction Information -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-edit"></i> 
                        Correction Version {{ $correction->version_number }}
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Metadata -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6><i class="fas fa-info-circle text-primary"></i> Submission Information</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td width="120"><strong>Author:</strong></td>
                                    <td>{{ $correction->user->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Submitted:</strong></td>
                                    <td>{{ $correction->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $correction->status === 'submitted' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($correction->status) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Reference:</strong></td>
                                    <td>EMD-{{ str_pad($correction->submission->id, 4, '0', STR_PAD_LEFT) }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-chart-bar text-success"></i> Review Progress</h6>
                            @php
                                $totalReviewers = $correction->reviewerComments->count();
                                $completedReviews = $correction->reviewerComments->where('status', 'completed')->count();
                                $progressPercent = $totalReviewers > 0 ? ($completedReviews / $totalReviewers) * 100 : 0;
                            @endphp
                            <div class="mb-2">
                                <div class="d-flex justify-content-between">
                                    <span>Progress:</span>
                                    <span>{{ $completedReviews }}/{{ $totalReviewers }} completed</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-success" style="width: {{ $progressPercent }}%"></div>
                                </div>
                            </div>
                            <div class="small text-muted">
                                @if($totalReviewers === 0)
                                    No reviewers assigned yet
                                @elseif($completedReviews === $totalReviewers)
                                    All reviews completed
                                @else
                                    {{ $totalReviewers - $completedReviews }} reviews pending
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Updated Content -->
                    <div class="row">
                        <!-- Title -->
                        @if($correction->title !== $correction->submission->title)
                        <div class="col-12 mb-3">
                            <h6><i class="fas fa-heading text-warning"></i> Updated Title</h6>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <strong>New:</strong> {{ $correction->title }}<br>
                                    <small class="text-muted"><strong>Original:</strong> {{ $correction->submission->title }}</small>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Abstract -->
                        @if($correction->abstract !== $correction->submission->abstract)
                        <div class="col-12 mb-3">
                            <h6><i class="fas fa-align-left text-info"></i> Updated Abstract</h6>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <strong>New:</strong><br>
                                    <p>{{ $correction->abstract }}</p>
                                    <small class="text-muted">
                                        <strong>Original:</strong><br>
                                        {{ $correction->submission->abstract }}
                                    </small>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Keywords -->
                        @if($correction->keywords !== $correction->submission->keywords)
                        <div class="col-12 mb-3">
                            <h6><i class="fas fa-tags text-secondary"></i> Updated Keywords</h6>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <strong>New:</strong> {{ $correction->keywords }}<br>
                                    <small class="text-muted"><strong>Original:</strong> {{ $correction->submission->keywords }}</small>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Change Summary -->
                    <div class="mb-4">
                        <h6><i class="fas fa-list-ul text-primary"></i> Summary of Changes</h6>
                        <div class="card bg-light">
                            <div class="card-body">
                                {!! nl2br(e($correction->change_summary)) !!}
                            </div>
                        </div>
                    </div>

                    <!-- Response to Reviewers -->
                    <div class="mb-4">
                        <h6><i class="fas fa-reply text-success"></i> Response to Reviewers</h6>
                        <div class="card bg-light">
                            <div class="card-body">
                                {!! nl2br(e($correction->response_to_reviewers)) !!}
                            </div>
                        </div>
                    </div>

                    <!-- Cover Letter -->
                    @if($correction->cover_letter)
                    <div class="mb-4">
                        <h6><i class="fas fa-envelope text-secondary"></i> Cover Letter</h6>
                        <div class="card bg-light">
                            <div class="card-body">
                                {!! nl2br(e($correction->cover_letter)) !!}
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Files Section -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-file-alt"></i> Correction Files</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Manuscript File -->
                        @if($correction->manuscript_file)
                        <div class="col-md-6 mb-3">
                            <h6><i class="fas fa-file-pdf text-danger"></i> Corrected Manuscript</h6>
                            <div class="card border-2 border-danger">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file-pdf text-danger fs-1 me-3"></i>
                                        <div class="flex-grow-1">
                                            <div class="fw-bold">Corrected Manuscript V{{ $correction->version_number }}</div>
                                            <div class="text-muted small">
                                                Uploaded: {{ $correction->created_at->format('M d, Y H:i') }}
                                            </div>
                                        </div>
                                        <a href="{{ Storage::url($correction->manuscript_file) }}" target="_blank" class="btn btn-outline-danger">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Supplementary Files -->
                        @if($correction->supplementary_files)
                        <div class="col-md-6 mb-3">
                            <h6><i class="fas fa-file-archive text-warning"></i> Supplementary Files</h6>
                            <div class="card border-2 border-warning">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file-archive text-warning fs-1 me-3"></i>
                                        <div class="flex-grow-1">
                                            <div class="fw-bold">Supplementary Files V{{ $correction->version_number }}</div>
                                            <div class="text-muted small">
                                                Uploaded: {{ $correction->created_at->format('M d, Y H:i') }}
                                            </div>
                                        </div>
                                        <a href="{{ Storage::url($correction->supplementary_files) }}" target="_blank" class="btn btn-outline-warning">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    @if(!$correction->manuscript_file && !$correction->supplementary_files)
                    <div class="text-center py-4">
                        <i class="fas fa-file-excel text-muted" style="font-size: 3rem;"></i>
                        <h5 class="text-muted mt-3">No Files Uploaded</h5>
                        <p class="text-muted">No correction files were uploaded with this version.</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Reviewer Comments -->
            @if($correction->reviewerComments && $correction->reviewerComments->count() > 0)
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-comments"></i> 
                        Reviewer Comments ({{ $correction->reviewerComments->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($correction->reviewerComments as $reviewerComment)
                        <div class="card mb-3 
                            @if($reviewerComment->status === 'completed') border-success
                            @elseif($reviewerComment->status === 'agreed') border-primary
                            @else border-warning @endif">
                            
                            <div class="card-header 
                                @if($reviewerComment->status === 'completed') bg-success text-white
                                @elseif($reviewerComment->status === 'agreed') bg-primary text-white
                                @else bg-warning text-dark @endif">
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $reviewerComment->reviewer->name }}</strong>
                                        <span class="badge 
                                            @if($reviewerComment->status === 'completed') bg-light text-dark
                                            @elseif($reviewerComment->status === 'agreed') bg-light text-dark
                                            @else bg-dark @endif ms-2">
                                            {{ ucfirst($reviewerComment->status) }}
                                        </span>
                                    </div>
                                    <div class="d-flex gap-2">
                                        @if($reviewerComment->reviewed_at)
                                            <small>Reviewed: {{ $reviewerComment->reviewed_at->format('M d, Y') }}</small>
                                        @endif
                                        @if($reviewerComment->status !== 'completed')
                                            <button type="button" class="btn btn-sm btn-light" onclick="sendCorrectionReminder({{ $reviewerComment->id }})">
                                                <i class="fas fa-bell"></i> Send Reminder
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                @if($reviewerComment->status === 'completed')
                                    @if($reviewerComment->recommendation)
                                    <div class="mb-3">
                                        <h6><i class="fas fa-thumbs-up"></i> Recommendation</h6>
                                        <span class="badge fs-6 
                                            @if($reviewerComment->recommendation === 'accept') bg-success
                                            @elseif($reviewerComment->recommendation === 'minor_revision') bg-warning
                                            @elseif($reviewerComment->recommendation === 'major_revision') bg-danger
                                            @else bg-secondary @endif">
                                            {{ ucwords(str_replace('_', ' ', $reviewerComment->recommendation)) }}
                                        </span>
                                    </div>
                                    @endif

                                    @if($reviewerComment->reviewer_comments)
                                    <div>
                                        <h6><i class="fas fa-comment"></i> Comments</h6>
                                        <div class="bg-light p-3 rounded">
                                            {!! nl2br(e($reviewerComment->reviewer_comments)) !!}
                                        </div>
                                    </div>
                                    @endif
                                @else
                                    <div class="text-center py-3">
                                        <i class="fas fa-clock text-muted fs-1"></i>
                                        <p class="text-muted mt-2 mb-0">Review pending</p>
                                        <small class="text-muted">
                                            Invited: {{ $reviewerComment->created_at->format('M d, Y') }}
                                        </small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-cog"></i> Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($correction->reviewerComments->where('status', 'invited')->count() > 0)
                        <button type="button" class="btn btn-warning" onclick="sendAllCorrectionReminders({{ $correction->id }})">
                            <i class="fas fa-bell"></i> Send All Reminders
                        </button>
                        @endif
                        
                        @if($correction->reviewerComments->where('status', 'completed')->count() === $correction->reviewerComments->count() && $correction->reviewerComments->count() > 0)
                        <button type="button" class="btn btn-success" onclick="markCorrectionComplete({{ $correction->id }})">
                            <i class="fas fa-check-circle"></i> Mark Complete
                        </button>
                        @endif
                        
                        <a href="{{ route('admin.submissions.edit', $correction->submission->id) }}" class="btn btn-outline-primary">
                            <i class="fas fa-edit"></i> Edit Submission
                        </a>
                        
                        <a href="{{ route('admin.submissions.show', $correction->submission->id) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-eye"></i> View Submission
                        </a>
                    </div>
                </div>
            </div>

            <!-- Original Submission Info -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Original Submission</h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <td width="80"><strong>ID:</strong></td>
                            <td>#{{ $correction->submission->id }}</td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td>
                                <span class="badge bg-{{ $correction->submission->status === 'accepted' ? 'success' : ($correction->submission->status === 'under_review' ? 'warning' : 'secondary') }}">
                                    {{ ucfirst(str_replace('_', ' ', $correction->submission->status)) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Category:</strong></td>
                            <td>{{ $correction->submission->category->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Submitted:</strong></td>
                            <td>{{ $correction->submission->submission_date->format('M d, Y') }}</td>
                        </tr>
                        @if($correction->submission->review_deadline)
                        <tr>
                            <td><strong>Deadline:</strong></td>
                            <td>{{ $correction->submission->review_deadline->format('M d, Y') }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>

            <!-- Statistics -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Statistics</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="fw-bold text-primary fs-3">{{ $correction->version_number }}</div>
                            <small class="text-muted">Version Number</small>
                        </div>
                        <div class="col-6">
                            <div class="fw-bold text-success fs-3">{{ $correction->reviewerComments->count() }}</div>
                            <small class="text-muted">Total Reviewers</small>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="fw-bold text-warning fs-4">{{ $correction->reviewerComments->where('status', 'invited')->count() }}</div>
                            <small class="text-muted">Pending</small>
                        </div>
                        <div class="col-6">
                            <div class="fw-bold text-success fs-4">{{ $correction->reviewerComments->where('status', 'completed')->count() }}</div>
                            <small class="text-muted">Completed</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Correction Management Functions (same as in edit page)
function sendCorrectionReminder(commentId) {
    if (!confirm('Send reminder email to this reviewer?')) return;
    
    showLoading();
    fetch(`/admin/corrections/comment/${commentId}/reminder`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showNotification('Reminder sent successfully', 'success');
        } else {
            showNotification('Failed to send reminder', 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showNotification('Error sending reminder', 'error');
    });
}

function sendAllCorrectionReminders(correctionId) {
    if (!confirm('Send reminder emails to all pending reviewers for this correction?')) return;
    
    showLoading();
    fetch(`/admin/corrections/${correctionId}/reminders`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showNotification(`Reminders sent to ${data.count} reviewer(s)`, 'success');
        } else {
            showNotification('Failed to send reminders', 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showNotification('Error sending reminders', 'error');
    });
}

function markCorrectionComplete(correctionId) {
    if (!confirm('Mark this correction as complete? This will notify the author.')) return;
    
    showLoading();
    fetch(`/admin/corrections/${correctionId}/complete`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showNotification('Correction marked as complete', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showNotification('Failed to mark correction complete', 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showNotification('Error marking correction complete', 'error');
    });
}

function showNotification(message, type) {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close ms-auto" onclick="this.parentElement.parentElement.remove()"></button>
        </div>
    `;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 5000);
}

function showLoading() {
    const loading = document.createElement('div');
    loading.id = 'loading-overlay';
    loading.style.cssText = `
        position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
        background: rgba(0,0,0,0.3); z-index: 9999; 
        display: flex; align-items: center; justify-content: center;
    `;
    loading.innerHTML = '<div class="spinner-border text-primary" role="status"></div>';
    document.body.appendChild(loading);
}

function hideLoading() {
    const loading = document.getElementById('loading-overlay');
    if (loading) loading.remove();
}
</script>

<style>
.fs-1 { font-size: 2.5rem !important; }
.fs-3 { font-size: 1.75rem !important; }
.fs-6 { font-size: 1rem !important; }
.card { transition: box-shadow 0.15s ease-in-out; }
.card:hover { box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important; }
.progress { height: 8px; }
.badge { font-size: 0.75em; }
</style>

@endsection 