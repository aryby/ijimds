@extends('layouts.admin')

@section('title', 'Author Details')

@section('header', 'Author Details')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Author Header -->
        <div class="admin-card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="d-flex align-items-center">
                        @if($author->profile_image)
                            <img src="/pro/public/{{ $author->profile_image }}" 
                                 alt="{{ $author->name }}" 
                                 class="rounded-circle me-4" 
                                 width="80" 
                                 height="80"
                                 style="object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-4" 
                                 style="width: 80px; height: 80px;">
                                <i class="fas fa-user fa-2x text-white"></i>
                            </div>
                        @endif
                        <div>
                            <h4 class="mb-1">{{ $author->name }}</h4>
                            <p class="text-muted mb-2">{{ $author->affiliation }}</p>
                            <div class="d-flex align-items-center gap-3">
                                <a href="mailto:{{ $author->email }}" class="text-decoration-none">
                                    <i class="fas fa-envelope me-1"></i>{{ $author->email }}
                                </a>
                                @if($author->orcid)
                                    <a href="https://orcid.org/{{ $author->orcid }}" 
                                       target="_blank" 
                                       class="text-decoration-none">
                                        <i class="fab fa-orcid me-1"></i>ORCID
                                    </a>
                                @endif
                                <span class="badge bg-{{ $author->is_active ? 'success' : 'secondary' }}">
                                    {{ $author->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.authors.edit', $author->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit Author
                        </a>
                        <a href="{{ route('admin.authors.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to List
                        </a>
                    </div>
                </div>
                
                @if($author->bio)
                    <div class="mb-4">
                        <h6 class="fw-semibold mb-2">Biography</h6>
                        <p class="text-muted">{{ $author->bio }}</p>
                    </div>
                @endif
                
                <div class="row">
                    <div class="col-md-3">
                        <div class="text-center p-3 bg-light rounded">
                            <h5 class="mb-1">{{ $author->articles->count() }}</h5>
                            <small class="text-muted">Total Articles</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 bg-light rounded">
                            <h5 class="mb-1">{{ $author->articles->where('status', 'published')->count() }}</h5>
                            <small class="text-muted">Published</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 bg-light rounded">
                            <h5 class="mb-1">{{ $author->articles->where('status', 'under_review')->count() }}</h5>
                            <small class="text-muted">Under Review</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 bg-light rounded">
                            <h5 class="mb-1">{{ $author->articles->where('status', 'draft')->count() }}</h5>
                            <small class="text-muted">Drafts</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Author's Articles -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h5 class="mb-0">Author's Articles</h5>
                <p class="text-muted mb-0">All articles by this author</p>
            </div>
            <div class="card-body p-0">
                @if($author->articles->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Issue</th>
                                    <th>Status</th>
                                    <th>Role</th>
                                    <th>Published</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($author->articles as $article)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-start">
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1 fw-semibold">{{ Str::limit($article->title, 60) }}</h6>
                                                    @if($article->doi)
                                                        <small class="text-muted">DOI: {{ $article->doi }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($article->category)
                                                <span class="badge bg-primary">{{ $article->category->name }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($article->issue)
                                                <span class="badge bg-secondary">
                                                    Vol. {{ $article->issue->volume }} No. {{ $article->issue->issue_number }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'draft' => 'secondary',
                                                    'under_review' => 'warning',
                                                    'published' => 'success'
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $statusColors[$article->status] ?? 'secondary' }}">
                                                {{ ucwords(str_replace('_', ' ', $article->status)) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($article->pivot->is_corresponding_author)
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-star me-1"></i>Corresponding
                                                </span>
                                            @else
                                                <span class="badge bg-info">Co-author</span>
                                            @endif
                                            <small class="d-block text-muted">
                                                Order: {{ $article->pivot->author_order }}
                                            </small>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                @if($article->published_date)
                                                    {{ \Carbon\Carbon::parse($article->published_date)->format('M d, Y') }}
                                                @else
                                                    -
                                                @endif
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.articles.show', $article->id) }}" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   title="View Article">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.articles.edit', $article->id) }}" 
                                                   class="btn btn-sm btn-outline-warning" 
                                                   title="Edit Article">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No Articles Found</h5>
                        <p class="text-muted mb-3">This author hasn't published any articles yet.</p>
                        <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Create Article
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 