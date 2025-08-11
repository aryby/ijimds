@extends('layouts.admin')

@section('title', 'Authors Management')

@section('header', 'Authors')

@section('header-extras')
    <a href="{{ route('admin.authors.create') }}" class="material-btn material-btn-primary material-btn-elevated">
        <i class="material-icon">person_add</i>
        <span>Add Author</span>
    </a>
@endsection

@section('content')
<div class="material-dashboard">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <div>
                <h1 class="page-header-title">Authors Management</h1>
                <p class="text-muted mb-0">Manage journal authors and their profiles</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ route('admin.authors.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                    <i class="material-icon">person_add</i>
                    <span>Add Author</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Authors Data Table -->
    <div class="data-table">
        <div class="data-table-header">
            <div>
                <h3 class="data-table-title">All Authors</h3>
                <p class="text-muted mb-0">{{ $authors->total() }} authors found</p>
            </div>
            <div class="d-flex gap-2">
                <input type="search" class="form-control" placeholder="Search authors..." style="min-width: 250px;">
                <select class="form-control" style="min-width: 150px;">
                    <option value="">All Status</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
        </div>
        
        <div class="data-table-content">
            <table class="table">
                <thead>
                    <tr>
                        <th>Profile</th>
                        <th>Name & Contact</th>
                        <th>Affiliation</th>
                        <th>Articles</th>
                        <th>ORCID</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($authors as $author)
                        <tr>
                            <td>
                                @if($author->profile_image)
                                    <img src="/pro/public/{{ $author->profile_image }}" alt="Profile" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($author->name) }}&background=1976d2&color=fff" 
                                         alt="Avatar" class="rounded-circle" style="width: 50px; height: 50px;">
                                @endif
                            </td>
                            <td>
                                <div>
                                    <div class="fw-semibold">{{ $author->name }}</div>
                                    <div class="text-muted small">{{ $author->email }}</div>
                                    @if($author->country)
                                        <div class="text-muted small">
                                            <i class="material-icon" style="font-size: 0.875rem;">location_on</i>
                                            {{ $author->country }}
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="text-muted">{{ Str::limit($author->affiliation, 60) }}</div>
                                @if($author->is_editorial_board_member)
                                    <span class="material-chip material-chip-primary" style="font-size: 0.75rem;">
                                        <i class="material-icon" style="font-size: 0.75rem;">groups</i>
                                        Editorial Board
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="material-chip material-chip-info">
                                        {{ $author->articles_count }} articles
                                    </span>
                                </div>
                            </td>
                            <td>
                                @if($author->orcid)
                                    <a href="https://orcid.org/{{ $author->orcid }}" target="_blank" class="text-primary">
                                        <i class="material-icon">badge</i>
                                        {{ $author->orcid }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($author->is_active)
                                    <span class="material-chip material-chip-success">
                                        <i class="material-icon" style="font-size: 0.875rem;">check_circle</i>
                                        Active
                                    </span>
                                @else
                                    <span class="material-chip material-chip-secondary">
                                        <i class="material-icon" style="font-size: 0.875rem;">block</i>
                                        Inactive
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.authors.show', $author) }}" class="material-btn material-btn-icon" title="View Details">
                                        <i class="material-icon">visibility</i>
                                    </a>
                                    <a href="{{ route('admin.authors.edit', $author) }}" class="material-btn material-btn-icon" title="Edit">
                                        <i class="material-icon">edit</i>
                                    </a>
                                    <a href="mailto:{{ $author->email }}" class="material-btn material-btn-icon" title="Send Email">
                                        <i class="material-icon">email</i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.authors.destroy', $author) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this author?')">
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
                                        <i class="material-icon">people</i>
                                    </div>
                                    <h3 class="material-empty-state-title">No Authors Found</h3>
                                    <p class="material-empty-state-subtitle">Start by adding your first author</p>
                                    <a href="{{ route('admin.authors.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                                        <i class="material-icon">person_add</i>
                                        <span>Add Author</span>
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
    @if($authors->hasPages())
        <div class="d-flex justify-content-center mt-4">
            <nav aria-label="Authors pagination">
                {{ $authors->links() }}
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