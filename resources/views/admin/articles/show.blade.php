@extends('layouts.admin')

@section('title', $article->title)

@section('header', 'Article Details')

@section('header-extras')
    <a href="{{ route('admin.articles.edit', $article) }}" class="material-btn material-btn-primary material-btn-elevated">
        <i class="material-icon">edit</i>
        <span>Edit Article</span>
    </a>
@endsection

@section('content')
<div class="material-dashboard">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <div>
                <h1 class="page-header-title">Article Details</h1>
                <p class="text-muted mb-0" style="font-size: 0.9rem;">{{ Str::limit($article->title, 80) }}</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ route('admin.articles.edit', $article->id) }}" class="material-btn material-btn-primary material-btn-elevated">
                    <i class="material-icon">edit</i>
                    <span>Edit Article</span>
                </a>
                <a href="{{ route('admin.articles.index') }}" class="material-btn material-btn-secondary">
                    <i class="material-icon">arrow_back</i>
                    <span>Back to Articles</span>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Article Information -->
        <div class="col-lg-8">
            <!-- Article Header -->
            <div class="material-card material-elevation-2 mb-4">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">article</i>
                        <span>Article Information</span>
                    </div>
                </div>
                <div class="material-card-content">
                    <div class="row">
                        <div class="col-md-8">
                            <h2 class="mb-3" style="font-size: 1.4rem; line-height: 1.3;">{{ $article->title }}</h2>
                            <div class="mb-3">
                                @if($article->doi)
                                    <div class="mb-2">
                                        <strong style="font-size: 0.85rem;">DOI:</strong> 
                                        <a href="https://doi.org/{{ $article->doi }}" target="_blank" class="text-primary" style="font-size: 0.85rem;">
                                            {{ $article->doi }}
                                        </a>
                                    </div>
                                @endif
                                <div class="mb-2">
                                    <strong style="font-size: 0.85rem;">Status:</strong>
                                    <span class="material-chip material-chip-{{ $article->status === 'published' ? 'success' : ($article->status === 'under_review' ? 'warning' : 'secondary') }}" style="font-size: 0.75rem; padding: 0.2rem 0.5rem;">
                                        {{ ucfirst($article->status) }}
                                    </span>
                                </div>
                                @if($article->published_date)
                                    <div class="mb-2">
                                        <strong style="font-size: 0.85rem;">Published:</strong> <span style="font-size: 0.85rem;">{{ $article->published_date->format('F d, Y') }}</span>
                                    </div>
                                @endif
                                @if($article->page_start && $article->page_end)
                                    <div class="mb-2">
                                        <strong style="font-size: 0.85rem;">Pages:</strong> <span style="font-size: 0.85rem;">{{ $article->page_start }} - {{ $article->page_end }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            @if($article->cover_image)
                                <img src="/pro/public/{{ $article->cover_image }}" alt="Cover" class="img-fluid rounded" style="max-width: 180px;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 180px; height: 225px;">
                                    <i class="material-icon text-muted" style="font-size: 2.5rem;">article</i>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Abstract -->
            <div class="material-card material-elevation-1 mb-4">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">description</i>
                        <span>Abstract</span>
                    </div>
                </div>
                <div class="material-card-content">
                    <p class="mb-0" style="font-size: 0.9rem; line-height: 1.5;">{{ $article->abstract }}</p>
                </div>
            </div>

            <!-- Keywords -->
            <div class="material-card material-elevation-1 mb-4">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">label</i>
                        <span>Keywords</span>
                    </div>
                </div>
                <div class="material-card-content">
                    <div class="d-flex flex-wrap gap-2">
                        @foreach(explode(',', $article->keywords) as $keyword)
                            <span class="material-chip material-chip-outlined" style="font-size: 0.75rem; padding: 0.2rem 0.5rem;">{{ trim($keyword) }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="material-card material-elevation-1 mb-4">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">content_copy</i>
                        <span>Content</span>
                    </div>
                </div>
                <div class="material-card-content">
                    <div class="article-content" style="font-size: 0.9rem; line-height: 1.6;">
                        {!! $article->content !!}
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Authors -->
            <div class="material-card material-elevation-1 mb-4">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">people</i>
                        <span>Authors</span>
                    </div>
                </div>
                <div class="material-card-content">
                    @if($article->authors->count() > 0)
                        <div class="material-list">
                            @foreach($article->authors as $author)
                                <div class="material-list-item material-elevation-1">
                                    <div class="material-list-item-content">
                                        <div class="material-list-item-primary">
                                            <div class="material-list-item-title" style="font-size: 0.85rem;">{{ $author->name }}</div>
                                            <div class="material-list-item-subtitle" style="font-size: 0.8rem;">{{ $author->email }}</div>
                                            <div class="material-list-item-meta">
                                                @if($author->pivot->is_corresponding_author)
                                                    <span class="material-chip material-chip-primary" style="font-size: 0.65rem; padding: 0.1rem 0.3rem;">Corr.</span>
                                                @endif
                                                <span class="material-chip material-chip-outlined" style="font-size: 0.65rem; padding: 0.1rem 0.3rem;">Order: {{ $author->pivot->author_order }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted" style="font-size: 0.85rem;">No authors assigned</p>
                    @endif
                </div>
            </div>

            <!-- Publication Details -->
            <div class="material-card material-elevation-1 mb-4">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">publish</i>
                        <span>Publication Details</span>
                    </div>
                </div>
                <div class="material-card-content">
                    <div class="mb-3">
                        <strong style="font-size: 0.85rem;">Category:</strong>
                        @if($article->category)
                            <span class="material-chip material-chip-outlined" style="font-size: 0.75rem; padding: 0.2rem 0.5rem;">{{ $article->category->name }}</span>
                        @else
                            <span class="text-muted" style="font-size: 0.85rem;">Not assigned</span>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <strong style="font-size: 0.85rem;">Issue:</strong>
                        @if($article->issue)
                            <div>
                                <div class="fw-semibold" style="font-size: 0.85rem;">Vol. {{ $article->issue->volume }} No. {{ $article->issue->issue_number }}</div>
                                <div class="text-muted" style="font-size: 0.8rem;">{{ $article->issue->title }}</div>
                            </div>
                        @else
                            <span class="text-muted" style="font-size: 0.85rem;">Not assigned</span>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <strong style="font-size: 0.85rem;">Created by:</strong>
                        <div style="font-size: 0.85rem;">{{ $article->user->name ?? 'Unknown' }}</div>
                        <div class="text-muted" style="font-size: 0.8rem;">{{ $article->created_at->format('M d, Y') }}</div>
                    </div>
                    
                    <div class="mb-3">
                        <strong style="font-size: 0.85rem;">Last updated:</strong>
                        <div class="text-muted" style="font-size: 0.8rem;">{{ $article->updated_at->format('M d, Y H:i') }}</div>
                    </div>
                </div>
            </div>

            <!-- Files -->
            <div class="material-card material-elevation-1 mb-4">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">attach_file</i>
                        <span>Files</span>
                    </div>
                </div>
                <div class="material-card-content">
                    @if($article->pdf_file)
                        <div class="mb-3">
                            <a href="/pro/public/{{ $article->pdf_file }}" target="_blank" class="material-btn material-btn-secondary w-100">
                                <i class="material-icon">download</i>
                                <span>Download PDF</span>
                            </a>
                        </div>
                    @endif
                    
                    @if($article->cover_image)
                        <div class="mb-3">
                            <a href="/pro/public/{{ $article->cover_image }}" target="_blank" class="material-btn material-btn-outline-primary w-100">
                                <i class="material-icon">image</i>
                                <span>View Cover Image</span>
                            </a>
                        </div>
                    @endif
                    
                    @if(!$article->pdf_file && !$article->cover_image)
                        <p class="text-muted" style="font-size: 0.85rem;">No files attached</p>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="material-card material-elevation-1">
                <div class="material-card-header">
                    <div class="material-card-title">
                        <i class="material-icon">settings</i>
                        <span>Actions</span>
                    </div>
                </div>
                <div class="material-card-content">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.articles.edit', $article->id) }}" class="material-btn material-btn-primary">
                            <i class="material-icon">edit</i>
                            <span>Edit Article</span>
                        </a>
                        <a href="{{ route('admin.articles.index') }}" class="material-btn material-btn-secondary">
                            <i class="material-icon">arrow_back</i>
                            <span>Back to Articles</span>
                        </a>
                        <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Are you sure you want to delete this article?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="material-btn material-btn-error w-100">
                                <i class="material-icon">delete</i>
                                <span>Delete Article</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.article-content {
    line-height: 1.6;
}

.article-content h1, .article-content h2, .article-content h3, 
.article-content h4, .article-content h5, .article-content h6 {
    margin-top: 1.5rem;
    margin-bottom: 1rem;
    color: var(--md-text-primary);
    font-size: 1.1rem;
}

.article-content p {
    margin-bottom: 1rem;
}

.article-content ul, .article-content ol {
    margin-bottom: 1rem;
    padding-left: 2rem;
}

.article-content blockquote {
    border-left: 4px solid var(--md-primary);
    padding-left: 1rem;
    margin: 1rem 0;
    font-style: italic;
    color: var(--md-text-secondary);
}

/* Compact material list styles */
.material-list-item {
    padding: 0.75rem;
    margin-bottom: 0.5rem;
}

.material-list-item-title {
    font-size: 0.85rem !important;
    font-weight: 600;
}

.material-list-item-subtitle {
    font-size: 0.8rem !important;
    color: var(--md-text-secondary);
}

.material-list-item-meta {
    margin-top: 0.5rem;
}

/* Material chip adjustments */
.material-chip {
    font-size: 0.75rem !important;
    padding: 0.2rem 0.5rem !important;
    border-radius: 12px !important;
}

/* Card header adjustments */
.material-card-header {
    padding: 0.75rem 1rem;
}

.material-card-title {
    font-size: 0.95rem;
}

/* Content padding adjustments */
.material-card-content {
    padding: 1rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .page-header-content {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .page-header-actions {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .material-card-content {
        padding: 0.75rem;
    }
}
</style>
@endsection 