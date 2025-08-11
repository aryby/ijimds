@extends('layouts.admin')

@section('title', 'Issues Management')

@section('header', 'Issues')

@section('header-extras')
    <a href="{{ route('admin.issues.create') }}" class="material-btn material-btn-primary material-btn-elevated">
        <i class="material-icon">add</i>
        <span>Create Issue</span>
    </a>
@endsection

@section('content')
<div class="material-dashboard">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <div>
                <h1 class="page-header-title">Issues Management</h1>
                <p class="text-muted mb-0">Manage journal issues and publications</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ route('admin.issues.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                    <i class="material-icon">add</i>
                    <span>Create Issue</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Issues Data Table -->
    <div class="data-table">
        <div class="data-table-header">
            <div>
                <h3 class="data-table-title">All Issues</h3>
                <p class="text-muted mb-0">{{ $issues->total() }} issues found</p>
            </div>
            <div class="d-flex gap-2">
                <input type="search" class="form-control" placeholder="Search issues..." style="min-width: 250px;">
                <select class="form-control" style="min-width: 150px;">
                    <option value="">All Status</option>
                    <option value="published">Published</option>
                    <option value="draft">Draft</option>
                </select>
            </div>
        </div>
        
        <div class="data-table-content">
            <table class="table">
                <thead>
                    <tr>
                        <th>Cover</th>
                        <th>Issue Details</th>
                        <th>Articles</th>
                        <th>Publication Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($issues as $issue)
                        <tr>
                            <td>
                                @if($issue->cover_image)
                                    <img src="/pro/public/{{ $issue->cover_image }}" alt="Cover" class="rounded" style="width: 60px; height: 80px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 80px;">
                                        <i class="material-icon text-muted">book</i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <div class="fw-semibold">Vol. {{ $issue->volume }} No. {{ $issue->issue_number }}</div>
                                    <div class="text-muted">{{ Str::limit($issue->title, 60) }}</div>
                                    @if($issue->description)
                                        <div class="text-muted small">{{ Str::limit($issue->description, 80) }}</div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="material-chip material-chip-info">
                                        {{ $issue->articles->count() }} articles
                                    </span>
                                    @if($issue->articles->count() > 0)
                                        <div class="text-muted small">
                                            {{ $issue->articles->where('status', 'published')->count() }} published
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($issue->publication_date)
                                    <div>
                                        <div class="fw-semibold">{{ $issue->publication_date->format('M d, Y') }}</div>
                                        <div class="text-muted small">{{ $issue->publication_date->diffForHumans() }}</div>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="material-chip material-chip-{{ $issue->status === 'published' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($issue->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.issues.show', $issue->id) }}" class="material-btn material-btn-icon" title="View Details">
                                        <i class="material-icon">visibility</i>
                                    </a>
                                    <a href="{{ route('admin.issues.edit', $issue->id) }}" class="material-btn material-btn-icon" title="Edit">
                                        <i class="material-icon">edit</i>
                                    </a>
                                    @if($issue->pdf_file)
                                        <a href="/pro/public/{{ $issue->pdf_file }}" target="_blank" class="material-btn material-btn-icon" title="Download PDF">
                                            <i class="material-icon">download</i>
                                        </a>
                                    @endif
                                    <form method="POST" action="{{ route('admin.issues.destroy', $issue->id) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this issue?')">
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
                            <td colspan="6" class="text-center py-5">
                                <div class="material-empty-state">
                                    <div class="material-empty-state-icon">
                                        <i class="material-icon">book</i>
                                    </div>
                                    <h3 class="material-empty-state-title">No Issues Found</h3>
                                    <p class="material-empty-state-subtitle">Start by creating your first journal issue</p>
                                    <a href="{{ route('admin.issues.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                                        <i class="material-icon">add</i>
                                        <span>Create Issue</span>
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
    @if($issues->hasPages())
        <div class="d-flex justify-content-center mt-4">
            <nav aria-label="Issues pagination">
                {{ $issues->links() }}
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