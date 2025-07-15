@extends('layouts.admin')

@section('title', 'Create Article')

@section('header', 'Create New Article')

@section('content')
<div class="material-dashboard">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <div>
                <h1 class="page-header-title">Create New Article</h1>
                <p class="text-muted mb-0">Add a new article to the journal</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ route('admin.articles.index') }}" class="material-btn material-btn-secondary">
                    <i class="material-icon">arrow_back</i>
                    <span>Back to Articles</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Article Creation Form -->
    <div class="material-form">
        <form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <!-- Main Article Information -->
                <div class="col-lg-8">
                    <div class="material-card material-elevation-1 mb-4">
                        <div class="material-card-header">
                            <div class="material-card-title">
                                <i class="material-icon">article</i>
                                <span>Article Information</span>
                            </div>
                        </div>
                        <div class="material-card-content">
                            <div class="form-group">
                                <label for="title" class="form-label">Article Title <span class="text-danger" aria-required="true">*</span></label>
                                <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required aria-required="true">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="abstract" class="form-label">Abstract <span class="text-danger" aria-required="true">*</span></label>
                                <textarea id="abstract" name="abstract" class="form-control @error('abstract') is-invalid @enderror" rows="3" required aria-required="true" style="max-height: 120px;"></textarea>
                                @error('abstract')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="keywords" class="form-label">Keywords <span class="text-muted">(optional)</span></label>
                                <input type="text" id="keywords" name="keywords" class="form-control @error('keywords') is-invalid @enderror" value="{{ old('keywords') }}" placeholder="Separate keywords with commas">
                                @error('keywords')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                        </div>
                    </div>

                    <!-- Authors Section -->
                    <div class="material-card material-elevation-1 mb-4">
                        <div class="material-card-header">
                            <div class="material-card-title">
                                <i class="material-icon">people</i>
                                <span>Authors</span>
                            </div>
                        </div>
                        <div class="material-card-content">
                            <div class="form-group">
                                <label for="author_ids" class="form-label">Select Authors <span class="text-muted">(optional)</span></label>
                                <select id="author_ids" name="author_ids[]" class="form-control @error('author_ids') is-invalid @enderror" multiple>
                                    @foreach($authors as $author)
                                        <option value="{{ $author->id }}" {{ in_array($author->id, old('author_ids', [])) ? 'selected' : '' }}>
                                            {{ $author->name }} ({{ $author->email }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text">Hold Ctrl/Cmd to select multiple authors</div>
                                @error('author_ids')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="button" class="material-btn material-btn-secondary mt-2" id="addAuthorBtn">
                                <i class="material-icon">person_add</i> Add Author
                            </button>
                        </div>
                    </div>

                    <!-- Corresponding Author -->
                    <div class="material-card material-elevation-1 mb-4">
                        <div class="material-card-header">
                            <div class="material-card-title">
                                <i class="material-icon">person</i>
                                <span>Corresponding Author</span>
                            </div>
                        </div>
                        <div class="material-card-content">
                            <div class="form-group">
                                <label for="corresponding_author_id" class="form-label">Corresponding Author <span class="text-muted">(optional)</span></label>
                                <select id="corresponding_author_id" name="corresponding_author_id" class="form-control @error('corresponding_author_id') is-invalid @enderror">
                                    <option value="">Select corresponding author</option>
                                    @foreach($authors as $author)
                                        <option value="{{ $author->id }}" {{ old('corresponding_author_id') == $author->id ? 'selected' : '' }}>
                                            {{ $author->name }} ({{ $author->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('corresponding_author_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar - Metadata & Files -->
                <div class="col-lg-4">
                    <!-- Publication Details -->
                    <div class="material-card material-elevation-1 mb-4">
                        <div class="material-card-header">
                            <div class="material-card-title">
                                <i class="material-icon">publish</i>
                                <span>Publication Details</span>
                            </div>
                        </div>
                        <div class="material-card-content">
                            <div class="form-group">
                                <label for="category_id" class="form-label">Category <span class="text-muted">(optional)</span></label>
                                <select id="category_id" name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                                    <option value="">Select category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="issue_id" class="form-label">Issue</label>
                                <select id="issue_id" name="issue_id" class="form-control @error('issue_id') is-invalid @enderror">
                                    <option value="">Select issue (optional)</option>
                                    @foreach($issues as $issue)
                                        <option value="{{ $issue->id }}" {{ old('issue_id') == $issue->id ? 'selected' : '' }}>
                                            Vol. {{ $issue->volume }} No. {{ $issue->issue_number }} - {{ $issue->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('issue_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="status" class="form-label">Status *</label>
                                <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="under_review" {{ old('status') == 'under_review' ? 'selected' : '' }}>Under Review</option>
                                    <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="doi" class="form-label">DOI</label>
                                <input type="text" id="doi" name="doi" class="form-control @error('doi') is-invalid @enderror" value="{{ old('doi') }}" placeholder="10.xxxx/xxxxx">
                                @error('doi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="page_start" class="form-label">Page Start</label>
                                        <input type="number" id="page_start" name="page_start" class="form-control @error('page_start') is-invalid @enderror" value="{{ old('page_start') }}" min="1">
                                        @error('page_start')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="page_end" class="form-label">Page End</label>
                                        <input type="number" id="page_end" name="page_end" class="form-control @error('page_end') is-invalid @enderror" value="{{ old('page_end') }}" min="1">
                                        @error('page_end')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="published_date" class="form-label">Publication Date</label>
                                <input type="date" id="published_date" name="published_date" class="form-control @error('published_date') is-invalid @enderror" value="{{ old('published_date') }}">
                                @error('published_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- File Uploads -->
                    <div class="material-card material-elevation-1 mb-4">
                        <div class="material-card-header">
                            <div class="material-card-title">
                                <i class="material-icon">attach_file</i>
                                <span>Files</span>
                            </div>
                        </div>
                        <div class="material-card-content">
                            <div class="form-group">
                                <label for="pdf_file" class="form-label">PDF File</label>
                                <input type="file" id="pdf_file" name="pdf_file" class="form-control @error('pdf_file') is-invalid @enderror" accept=".pdf">
                                <div class="form-text">Max size: 10MB</div>
                                @error('pdf_file')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="cover_image" class="form-label">Cover Image</label>
                                <input type="file" id="cover_image" name="cover_image" class="form-control @error('cover_image') is-invalid @enderror" accept="image/*">
                                <div class="form-text">Max size: 2MB. Recommended: 300x400px</div>
                                @error('cover_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="material-card material-elevation-1">
                        <div class="material-card-content">
                            <div class="d-grid gap-2">
                                <button type="submit" class="material-btn material-btn-primary material-btn-elevated">
                                    <i class="material-icon">save</i>
                                    <span>Create Article</span>
                                </button>
                                <a href="{{ route('admin.articles.index') }}" class="material-btn material-btn-secondary">
                                    <i class="material-icon">cancel</i>
                                    <span>Cancel</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Add Author Modal -->
<div class="modal fade" id="addAuthorModal" tabindex="-1" aria-labelledby="addAuthorModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="addAuthorForm" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title" id="addAuthorModalLabel"><i class="material-icon">person_add</i> Add New Author</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body">
          <div class="material-form-grid">
            <div class="material-form-field">
              <label for="author_name" class="material-form-label">Name <span class="material-required">*</span></label>
              <input type="text" class="material-form-input" id="author_name" name="name" required>
            </div>
            <div class="material-form-field">
              <label for="author_email" class="material-form-label">Email <span class="text-muted">(optional)</span></label>
              <input type="email" class="material-form-input" id="author_email" name="email" placeholder="If provided, an account will be created">
              <small class="form-text">If email is provided, an invitation will be sent to create an account</small>
            </div>
            <div class="material-form-field">
              <label for="author_affiliation" class="material-form-label">Affiliation <span class="text-muted">(optional)</span></label>
              <input type="text" class="material-form-input" id="author_affiliation" name="affiliation">
            </div>
            <div class="material-form-field">
              <label for="author_orcid" class="material-form-label">ORCID <span class="text-muted">(optional)</span></label>
              <input type="text" class="material-form-input" id="author_orcid" name="orcid" placeholder="e.g., 0000-0000-0000-0000">
            </div>
            <div class="material-form-field">
              <label for="author_bio" class="material-form-label">Bio <span class="text-muted">(optional)</span></label>
              <textarea class="material-form-input" id="author_bio" name="bio" rows="3" placeholder="Brief author biography"></textarea>
            </div>
            <div class="material-form-field">
              <label for="author_profile_image" class="material-form-label">Profile Image <span class="text-muted">(optional)</span></label>
              <input type="file" class="material-form-input" id="author_profile_image" name="profile_image" accept="image/*">
            </div>
            <div id="addAuthorError" class="alert alert-danger d-none"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="material-btn material-btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="material-btn material-btn-primary">Add Author</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-calculate page end when page start changes
    const pageStart = document.getElementById('page_start');
    const pageEnd = document.getElementById('page_end');
    
    if (pageStart && pageEnd) {
        pageStart.addEventListener('change', function() {
            if (this.value && !pageEnd.value) {
                pageEnd.value = parseInt(this.value) + 1;
            }
        });
    }
    
    // Preview cover image
    const coverImage = document.getElementById('cover_image');
    if (coverImage) {
        coverImage.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // You can add image preview functionality here
                    console.log('Cover image selected:', e.target.result);
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }

    // Add Author Modal logic
    const addAuthorBtn = document.getElementById('addAuthorBtn');
    const addAuthorModal = new bootstrap.Modal(document.getElementById('addAuthorModal'));
    addAuthorBtn.addEventListener('click', function() {
        document.getElementById('addAuthorForm').reset();
        document.getElementById('addAuthorError').classList.add('d-none');
        addAuthorModal.show();
    });
    // AJAX Author Creation
    document.getElementById('addAuthorForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        fetch("{{ route('admin.authors.store') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.author) {
                // Add new author to select
                const select = document.getElementById('author_ids');
                const option = document.createElement('option');
                option.value = data.author.id;
                option.textContent = data.author.name + (data.author.email ? ' (' + data.author.email + ')' : '');
                option.selected = true;
                select.appendChild(option);
                
                // Show success message
                if (data.message) {
                    const successAlert = document.createElement('div');
                    successAlert.className = 'alert alert-success alert-dismissible fade show';
                    successAlert.innerHTML = `
                        <i class="material-icon">check_circle</i>
                        ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    document.querySelector('.material-dashboard').insertBefore(successAlert, document.querySelector('.material-dashboard').firstChild);
                    
                    // Auto-dismiss after 5 seconds
                    setTimeout(() => {
                        if (successAlert.parentNode) {
                            successAlert.remove();
                        }
                    }, 5000);
                }
                
                addAuthorModal.hide();
            } else {
                document.getElementById('addAuthorError').textContent = data.message || 'Failed to add author.';
                document.getElementById('addAuthorError').classList.remove('d-none');
            }
        })
        .catch(err => {
            document.getElementById('addAuthorError').textContent = 'Failed to add author.';
            document.getElementById('addAuthorError').classList.remove('d-none');
        });
    });
});
</script>
@endsection
