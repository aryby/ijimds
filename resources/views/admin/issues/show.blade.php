@extends('layouts.admin')

@section('title', 'Issue Details')

@section('header', 'Issue Details')

@section('content')
<div class="content-wrapper">
    <!-- Back Button Section -->
    <div class="admin-section">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <a href="{{ route('admin.issues.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Issues
                </a>
            </div>
            <div class="action-buttons">
                <a href="{{ route('admin.issues.edit', $issue->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-2"></i>Edit Issue
                </a>
                <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $issue->id }})">
                    <i class="fas fa-trash me-2"></i>Delete Issue
                </button>
            </div>
        </div>
    </div>

    <!-- Issue Details Section -->
    <div class="admin-section">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5 class="mb-0">
                    <i class="fas fa-book me-2"></i>
                    Issue Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-8">
                        <h4 class="fw-bold text-primary mb-4">{{ $issue->full_title }}</h4>
                        
                        @if($issue->description)
                            <div class="mb-4">
                                <h6 class="fw-bold mb-2">Description</h6>
                                <div class="p-3 bg-light rounded">
                                    {{ $issue->description }}
                                </div>
                            </div>
                        @endif

                        @if($issue->publication_date)
                            <div class="mb-3">
                                <h6 class="fw-bold mb-2">Publication Details</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-muted">Publication Date:</span>
                                            <span class="fw-semibold">{{ $issue->publication_date->format('F d, Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-4">
                        <div class="form-section">
                            <div class="form-section-header">
                                <h6 class="form-section-title">Issue Details</h6>
                            </div>
                            
                            <div class="list-group list-group-flush">
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="text-muted">Volume:</span>
                                    <span class="fw-semibold">{{ $issue->volume }}</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="text-muted">Issue Number:</span>
                                    <span class="fw-semibold">{{ $issue->issue_number }}</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="text-muted">Status:</span>
                                    <span class="badge bg-{{ $issue->status === 'published' ? 'success' : 'warning' }}">
                                        {{ ucfirst($issue->status) }}
                                    </span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="text-muted">Articles:</span>
                                    <span class="badge bg-primary">{{ $issue->articles->count() }} articles</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="text-muted">Created:</span>
                                    <span class="small">{{ $issue->created_at->format('M d, Y H:i') }}</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="text-muted">Updated:</span>
                                    <span class="small">{{ $issue->updated_at->format('M d, Y H:i') }}</span>
                                </div>
                            </div>
                        </div>

                        @if($issue->cover_image)
                            <div class="form-section">
                                <div class="form-section-header">
                                    <h6 class="form-section-title">Cover Image</h6>
                                </div>
                                <div class="text-center">
                                    <img src="/pro/public/{{ $issue->cover_image }}" 
                                         alt="Issue Cover" 
                                         class="img-fluid rounded" 
                                         style="max-height: 200px;">
                                </div>
                            </div>
                        @endif

                        @if($issue->pdf_file)
                            <div class="form-section">
                                <div class="form-section-header">
                                    <h6 class="form-section-title">PDF File</h6>
                                </div>
                                <div class="text-center">
                                    <a href="/pro/public/{{ $issue->pdf_file }}" 
                                       class="btn btn-outline-primary" 
                                       target="_blank">
                                        <i class="fas fa-file-pdf me-2"></i>View PDF
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Articles in this Issue Section -->
    <div class="admin-section">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5 class="mb-0">
                    <i class="fas fa-file-alt me-2"></i>
                    Articles in this Issue
                </h5>
            </div>
            <div class="card-body p-0">
                @if($issue->articles->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Authors</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Published Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($issue->articles as $article)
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
                                            @if($article->authors->count() > 0)
                                                <div class="d-flex flex-column">
                                                    @foreach($article->authors->take(2) as $author)
                                                        <small class="text-muted">
                                                            {{ $author->name }}
                                                            @if($author->pivot->is_corresponding_author)
                                                                <i class="fas fa-star text-warning ms-1" title="Corresponding Author"></i>
                                                            @endif
                                                        </small>
                                                    @endforeach
                                                    @if($article->authors->count() > 2)
                                                        <small class="text-muted">+{{ $article->authors->count() - 2 }} more</small>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($article->category)
                                                <span class="badge bg-primary">{{ $article->category->name }}</span>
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
                                            <small class="text-muted">
                                                @if($article->published_date)
                                                    {{ $article->published_date->format('M d, Y') }}
                                                @else
                                                    -
                                                @endif
                                            </small>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="{{ route('admin.articles.show', $article->id) }}" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.articles.edit', $article->id) }}" 
                                                   class="btn btn-sm btn-outline-warning" 
                                                   title="Edit">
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
                        <p class="text-muted mb-3">This issue doesn't have any articles yet.</p>
                        <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Article to Issue
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this issue? This action cannot be undone.</p>
                <p class="text-warning"><strong>Note:</strong> Issues with existing articles cannot be deleted.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete Issue</button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Delete Form -->
<form id="delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
function confirmDelete(issueId) {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    const deleteForm = document.getElementById('delete-form');
    
    confirmBtn.onclick = function() {
        deleteForm.action = "{{ route('admin.issues.destroy', ':id') }}".replace(':id', issueId);
        deleteForm.submit();
    };
    
    modal.show();
}
</script>
@endsection 