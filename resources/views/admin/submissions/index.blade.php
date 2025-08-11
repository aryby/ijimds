@extends('layouts.admin')

@section('title', 'Submissions Management')

@section('header', 'Submissions')

@section('header-extras')
    <a href="{{ route('admin.submissions.create') }}" class="material-btn material-btn-primary material-btn-elevated">
        <i class="material-icon">add</i>
        <span>Add Submission</span>
    </a>
@endsection

@section('content')
<div class="material-dashboard">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <div>
                <h1 class="page-header-title">Submissions Management</h1>
                <p class="text-muted mb-0">Manage article submissions and review process</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ route('admin.submissions.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                    <i class="material-icon">add</i>
                    <span>Add Submission</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Submissions Data Table -->
    <div class="data-table">
        <div class="data-table-header">
            <div>
                <h3 class="data-table-title">All Submissions</h3>
                <p class="text-muted mb-0">{{ $submissions->total() }} submissions found</p>
            </div>
            <div class="d-flex gap-2">
                <form method="GET" action="" class="d-flex gap-2" style="width:100%">
                    <input type="search" name="search" class="form-control" placeholder="Search submissions..." style="min-width: 250px;" value="{{ request('search') }}">
                    <select name="status" class="form-control" style="min-width: 150px;" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                        <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>Under Review</option>
                        <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                    <button type="submit" class="material-btn material-btn-primary">Search</button>
                </form>
            </div>
        </div>
        
        <div class="data-table-content">
            <table class="table">
                <thead>
                    <tr>
                        <th class="title-column">Title</th>
                        <th class="author-column">Author</th>
                        <th>Category</th>
                        <th>Submission Date</th>
                        <th>Status</th>
                        <th>Review Deadline</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $submission)
                        <tr class="{{ $submission->review_deadline && $submission->review_deadline < now() && $submission->status !== 'accepted' && $submission->status !== 'rejected' ? 'table-danger' : '' }}">
                            <td class="title-column">
                                <div>
                                    <div class="fw-semibold text-truncate" title="{{ $submission->title }}">{{ $submission->title }}</div>
                                    <div class="text-muted small text-truncate-2" title="{{ $submission->abstract }}">{{ $submission->abstract }}</div>
                                </div>
                            </td>
                            <td class="author-column">
                                @if($submission->user)
                                    <div>
                                        <div class="fw-semibold text-truncate">
                                            <span title="{{ $submission->user->name }}">{{ $submission->user->name }}</span>
                                        </div>
                                        <div class="text-muted small text-truncate" title="{{ $submission->user->email }}">{{ $submission->user->email }}</div>
                                    </div>
                                @else
                                    <span class="text-muted">Unknown</span>
                                @endif
                            </td>
                            <td>
                                @if($submission->category)
                                    <span class="material-chip material-chip-outlined">
                                        {{ $submission->category->name }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($submission->submission_date)
                                    <div>
                                        <div class="fw-semibold">{{ $submission->submission_date->format('M d, Y') }}</div>
                                        <div class="text-muted small">{{ $submission->submission_date->diffForHumans() }}</div>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusColors = [
                                        'submitted' => 'info',
                                        'under_review' => 'warning',
                                        'accepted' => 'success',
                                        'rejected' => 'error'
                                    ];
                                @endphp
                                <span class="material-chip material-chip-{{ $statusColors[$submission->status] ?? 'secondary' }}">
                                    {{ ucwords(str_replace('_', ' ', $submission->status)) }}
                                </span>
                            </td>
                            <td>
                                @if($submission->review_deadline)
                                    <div>
                                        <div class="fw-semibold {{ $submission->review_deadline < now() && $submission->status !== 'accepted' && $submission->status !== 'rejected' ? 'text-danger' : '' }}">
                                            {{ $submission->review_deadline->format('M d, Y') }}
                                        </div>
                                        <div class="text-muted small">
                                            @if($submission->review_deadline < now() && $submission->status !== 'accepted' && $submission->status !== 'rejected')
                                                <span class="text-danger">Overdue</span>
                                            @else
                                                {{ $submission->review_deadline->diffForHumans() }}
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.submissions.show', $submission) }}" class="material-btn material-btn-icon" title="View Details">
                                        <i class="material-icon">visibility</i>
                                    </a>
                                    <a href="{{ route('admin.submissions.edit', $submission) }}" class="material-btn material-btn-icon" title="Edit">
                                        <i class="material-icon">edit</i>
                                    </a>
                                    @if($submission->manuscript_file)
                                        <a href="/pro/public/{{ $submission->manuscript_file }}" target="_blank" class="material-btn material-btn-icon" title="Download Manuscript">
                                            <i class="material-icon">download</i>
                                        </a>
                                    @endif
                                    @if($submission->supplementary_files)
                                        <a href="/pro/public/{{ $submission->supplementary_files }}" target="_blank" class="material-btn material-btn-icon" title="Download Supplementary Files">
                                            <i class="material-icon">attachment</i>
                                        </a>
                                    @endif
                                    <form method="POST" action="{{ route('admin.submissions.destroy', $submission) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this submission?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="material-btn material-btn-icon" title="Delete" style="color: var(--md-error);">
                                            <i class="material-icon">delete</i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="material-empty-state">
                                    <div class="material-empty-state-icon">
                                        <i class="material-icon">upload</i>
                                    </div>
                                    <h3 class="material-empty-state-title">No Submissions Found</h3>
                                    <p class="material-empty-state-subtitle">Submissions will appear here when authors submit articles</p>
                                    <a href="{{ route('admin.submissions.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                                        <i class="material-icon">add</i>
                                        <span>Add Submission</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($submissions->hasPages())
        <div class="d-flex justify-content-center mt-4">
            <nav aria-label="Submissions pagination">
                {{ $submissions->links() }}
            </nav>
        </div>
    @endif
</div>

<style>
/* Custom pagination styles for material design */
.pagination {
    gap: 0.25rem;
}

.page-link {
    border: none;
    border-radius: var(--md-radius-md);
    color: var(--md-text-primary);
    padding: var(--md-spacing-sm) var(--md-spacing-md);
    transition: all var(--md-transition-fast);
}

.page-link:hover {
    background: var(--md-surface-container-high);
    color: var(--md-text-primary);
}

.page-item.active .page-link {
    background: var(--md-primary);
    color: var(--md-text-on-primary);
}

.page-item.disabled .page-link {
    color: var(--md-text-disabled);
    background: transparent;
}
</style>
@endsection 