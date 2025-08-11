@extends('layouts.admin')

@section('title', 'Articles Management')

@section('header', 'Articles')

@section('header-extras')
    <a href="{{ route('admin.articles.create') }}" class="material-btn material-btn-primary material-btn-elevated">
        <i class="material-icon">add</i>
        <span>Create Article</span>
    </a>
@endsection

@section('content')
<div class="material-dashboard">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <div>
                <h1 class="page-header-title">Articles Management</h1>
                <p class="text-muted mb-0">Manage journal articles and publications</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ route('admin.articles.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                    <i class="material-icon">add</i>
                    <span>Create Article</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Articles Data Table -->
    <div class="data-table">
        <div class="data-table-header">
            <div>
                <h3 class="data-table-title">All Articles</h3>
                <p class="text-muted mb-0">{{ $articles->total() }} articles found</p>
            </div>
            <div class="d-flex gap-2">
                <input type="search" class="form-control" placeholder="Search articles..." style="min-width: 250px;">
                <select class="form-control" style="min-width: 150px;">
                    <option value="">All Status</option>
                    <option value="draft">Draft</option>
                    <option value="under_review">Under Review</option>
                    <option value="published">Published</option>
                </select>
            </div>
        </div>
        
        <div class="data-table-content">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="cover-column">Cover</th>
                        <th class="title-column">Title & Abstract</th>
                        <th class="author-column">Authors</th>
                        <th>Issue</th>
                        <th>Status</th>
                        <th>Published</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $article)
                        <tr>
                            <td class="cover-column">
                                @if($article->cover_image)
                                    <img src="/pro/public/{{ $article->cover_image }}" alt="Cover" class="article-cover-image">
                                @else
                                    <div class="article-cover-placeholder">
                                        <i class="material-icon">article</i>
                                    </div>
                                @endif
                            </td>
                            <td class="title-column">
                                <div class="article-title-content">
                                    <div class="article-title text-truncate" title="{{ $article->title }}">{{ $article->title }}</div>
                                    <div class="article-abstract text-truncate-2" title="{{ $article->abstract }}">{{ $article->abstract }}</div>
                                    @if($article->doi)
                                        <div class="article-doi">DOI: {{ $article->doi }}</div>
                                    @endif
                                </div>
                            </td>
                            <td class="author-column">
                                @if($article->authors->count() > 0)
                                    <div class="article-authors">
                                        @foreach($article->authors->take(2) as $author)
                                            <div class="article-author">
                                                <span class="author-name text-truncate" title="{{ $author->name }}">{{ $author->name }}</span>
                                                @if($author->pivot->is_corresponding_author)
                                                    <span class="material-chip material-chip-primary article-author-badge">Corr.</span>
                                                @endif
                                            </div>
                                        @endforeach
                                        @if($article->authors->count() > 2)
                                            <div class="article-authors-more">+{{ $article->authors->count() - 2 }} more</div>
                                        @endif
                                    </div>
                                @else
                                    <span class="article-no-authors">No authors</span>
                                @endif
                            </td>
                            <td>
                                @if($article->issue)
                                    <div>
                                        <div class="fw-semibold small" style="font-size: 0.8rem; color:black;">Vol. {{ $article->issue->volume }} No. {{ $article->issue->issue_number }}</div>
                                        <div class="text-muted small" style="font-size: 0.75rem;color:black;">{{ Str::limit($article->issue->title, 25) }}</div>
                                    </div>
                                @else
                                    <span class="text-muted small" style="font-size: 0.8rem;">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="material-chip material-chip-{{ $article->status === 'published' ? 'success' : ($article->status === 'under_review' ? 'warning' : 'secondary') }}" style="font-size: 0.75rem; padding: 0.2rem 0.5rem;">
                                    {{ ucfirst($article->status) }}
                                </span>
                            </td>
                            <td>
                                @if($article->published_date)
                                    <div>
                                        <div class="text-muted small" style="font-size: 0.8rem;color:black;">{{ $article->published_date->format('M d, Y') }}</div>
                                        <div class="text-muted small" style="font-size: 0.75rem;">{{ $article->published_date->diffForHumans() }}</div>
                                    </div>
                                @else
                                    <span class="text-muted small" style="font-size: 0.8rem;">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.articles.show', $article->id) }}" class="material-btn material-btn-icon" title="View Details" style="padding: 0.3rem;">
                                        <i class="material-icon" style="font-size: 1rem;">visibility</i>
                                    </a>
                                    <a href="{{ route('admin.articles.edit', $article->id) }}" class="material-btn material-btn-icon" title="Edit" style="padding: 0.3rem;">
                                        <i class="material-icon" style="font-size: 1rem;">edit</i>
                                    </a>
                                    @if($article->pdf_file)
                                        <a href="/pro/public/{{ $article->pdf_file }}" target="_blank" class="material-btn material-btn-icon" title="Download PDF" style="padding: 0.3rem;">
                                            <i class="material-icon" style="font-size: 1rem;">download</i>
                                        </a>
                                    @endif
                                    <form method="POST" action="{{ route('admin.articles.destroy', $article->id) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this article?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="material-btn material-btn-icon" title="Delete" style="color: var(--md-error); padding: 0.3rem;">
                                            <i class="material-icon" style="font-size: 1rem;">delete</i>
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
                                        <i class="material-icon">article</i>
                                    </div>
                                    <h3 class="material-empty-state-title">No Articles Found</h3>
                                    <p class="material-empty-state-subtitle">Start by creating your first article</p>
                                    <a href="{{ route('admin.articles.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                                        <i class="material-icon">add</i>
                                        <span>Create Article</span>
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
    @if($articles->hasPages())
        <div class="d-flex justify-content-center mt-4">
            <nav aria-label="Articles pagination">
                {{ $articles->links() }}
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

/* Compact table styles */
.table {
    font-size: 0.875rem;
}

.table th {
    font-size: 0.8rem;
    font-weight: 600;
    padding: 0.75rem 0.5rem;
    border-bottom: 2px solid var(--md-outline-variant);
}

.table td {
    padding: 0.75rem 0.5rem;
    vertical-align: middle;
}

.table-hover tbody tr:hover {
    background-color: var(--md-surface-container-high);
}

/* Material chip adjustments for smaller size */
.material-chip {
    font-size: 0.75rem !important;
    padding: 0.2rem 0.5rem !important;
    border-radius: 12px !important;
}

/* Button adjustments for smaller size */
.material-btn-icon {
    width: 32px !important;
    height: 32px !important;
    min-width: 32px !important;
}

/* Text size utilities */
.text-sm {
    font-size: 0.875rem !important;
}

.small {
    font-size: 0.8rem !important;
}

/* Compact data table */
.data-table-content {
    overflow-x: auto;
}

.data-table-content .table {
    margin-bottom: 0;
}

/* Responsive adjustments */
@media (max-width: 1200px) {
    .table th, .table td {
        padding: 0.5rem 0.25rem;
    }
    
    .material-btn-icon {
        width: 28px !important;
        height: 28px !important;
        min-width: 28px !important;
    }
}

@media (max-width: 768px) {
    .data-table-header {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .data-table-header .d-flex {
        flex-direction: column;
    }
}
</style>
@endsection 