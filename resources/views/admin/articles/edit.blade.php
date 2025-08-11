@extends('layouts.admin')

@section('title', 'Edit Article')

@section('header', 'Edit Article')

@section('content')
<div class="material-edit-page">
    <!-- Page Header -->
    <div class="material-page-header material-elevation-1">
        <div class="material-page-header-content">
            <div class="material-page-header-text">
                <h1 class="material-page-header-title">Edit Article</h1>
                <p class="material-page-header-subtitle">{{ Str::limit($article->title, 80) }}</p>
            </div>
            <div class="material-page-header-actions">
                <a href="{{ route('admin.articles.show', $article->id) }}" class="material-btn material-btn-secondary material-btn-elevated">
                    <i class="material-icon">visibility</i>
                    <span>View Article</span>
                </a>
                <button type="submit" form="editArticleForm" class="material-btn material-btn-primary material-btn-elevated">
                    <i class="material-icon">save</i>
                    <span>Update Article</span>
                </button>
            </div>
        </div>
    </div>

    <form id="editArticleForm" action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="material-edit-grid">
            <!-- Main Content -->
            <div class="material-edit-main">
                <!-- Basic Information -->
                <div class="material-card material-elevation-2">
                    <div class="material-card-header">
                        <div class="material-card-title">
                            <i class="material-icon">article</i>
                            <span>Basic Information</span>
                        </div>
                    </div>
                    <div class="material-card-content">
                        <div class="material-form-grid">
                            <div class="material-form-field material-form-field-full">
                                <label for="title" class="material-form-label">Title <span class="material-required">*</span></label>
                                <input type="text" class="material-form-input @error('title') material-form-input-error @enderror" 
                                       id="title" name="title" value="{{ old('title', $article->title) }}" required>
                                @error('title')
                                    <div class="material-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="material-form-field material-form-field-full">
                                <label for="abstract" class="material-form-label">Abstract <span class="material-required">*</span></label>
                                <textarea class="material-form-textarea @error('abstract') material-form-input-error @enderror" 
                                          id="abstract" name="abstract" rows="4" required>{{ old('abstract', $article->abstract) }}</textarea>
                                @error('abstract')
                                    <div class="material-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="material-form-field material-form-field-full">
                                <label for="content" class="material-form-label">Content</label>
                                <textarea class="material-form-textarea @error('content') material-form-input-error @enderror" 
                                          id="content" name="content" rows="8">{{ old('content', $article->content) }}</textarea>
                                @error('content')
                                    <div class="material-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="material-form-field material-form-field-full">
                                <label for="keywords" class="material-form-label">Keywords</label>
                                <input type="text" class="material-form-input @error('keywords') material-form-input-error @enderror" 
                                       id="keywords" name="keywords" value="{{ old('keywords', $article->keywords) }}" 
                                       placeholder="Enter keywords separated by commas">
                                @error('keywords')
                                    <div class="material-form-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Authors Section -->
                <div class="material-card material-elevation-2">
                    <div class="material-card-header">
                        <div class="material-card-title">
                            <i class="material-icon">people</i>
                            <span>Authors</span>
                        </div>
                    </div>
                    <div class="material-card-content">
                        <div class="material-form-field">
                            <label class="material-form-label">Select Authors</label>
                            <div class="material-authors-grid">
                                @foreach($authors as $author)
                                    <div class="material-author-item">
                                        <label class="material-checkbox">
                                            <input type="checkbox" name="author_ids[]" value="{{ $author->id }}" 
                                                   id="author_{{ $author->id }}"
                                                   {{ in_array($author->id, old('author_ids', $article->authors->pluck('id')->toArray())) ? 'checked' : '' }}>
                                            <span class="material-checkbox-mark"></span>
                                            <div class="material-checkbox-content">
                                                <div class="material-checkbox-title">{{ $author->name }}</div>
                                                @if($author->affiliation)
                                                    <div class="material-checkbox-subtitle">{{ Str::limit($author->affiliation, 60) }}</div>
                                                @endif
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="material-btn material-btn-secondary mt-2" id="addAuthorBtn">
                                <i class="material-icon">person_add</i> Add Author
                            </button>
                            @error('author_ids')
                                <div class="material-form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="material-form-field">
                            <label for="corresponding_author_id" class="material-form-label">Corresponding Author</label>
                            <select class="material-form-select @error('corresponding_author_id') material-form-input-error @enderror" 
                                    id="corresponding_author_id" name="corresponding_author_id">
                                <option value="">Select Corresponding Author</option>
                                @php
                                    $currentCorrespondingAuthorId = '';
                                    if ($article->authors->count() > 0) {
                                        foreach ($article->authors as $articleAuthor) {
                                            if ($articleAuthor->pivot && $articleAuthor->pivot->is_corresponding_author) {
                                                $currentCorrespondingAuthorId = $articleAuthor->id;
                                                break;
                                            }
                                        }
                                    }
                                @endphp
                                @foreach($authors as $author)
                                    <option value="{{ $author->id }}" 
                                            {{ old('corresponding_author_id', $currentCorrespondingAuthorId) == $author->id ? 'selected' : '' }}>
                                        {{ $author->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('corresponding_author_id')
                                <div class="material-form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="material-edit-sidebar">
                <!-- Publication Details -->
                <div class="material-card material-elevation-2">
                    <div class="material-card-header">
                        <div class="material-card-title">
                            <i class="material-icon">publish</i>
                            <span>Publication Details</span>
                        </div>
                    </div>
                    <div class="material-card-content">
                        <div class="material-form-field">
                            <label for="status" class="material-form-label">Status <span class="material-required">*</span></label>
                            <select class="material-form-select @error('status') material-form-input-error @enderror" id="status" name="status" required>
                                <option value="">Select Status</option>
                                <option value="draft" {{ old('status', $article->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="under_review" {{ old('status', $article->status) == 'under_review' ? 'selected' : '' }}>Under Review</option>
                                <option value="published" {{ old('status', $article->status) == 'published' ? 'selected' : '' }}>Published</option>
                            </select>
                            @error('status')
                                <div class="material-form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="material-form-field">
                            <label for="issue_id" class="material-form-label">Issue</label>
                            <select class="material-form-select @error('issue_id') material-form-input-error @enderror" id="issue_id" name="issue_id">
                                <option value="">Select Issue</option>
                                @foreach($issues as $issue)
                                    <option value="{{ $issue->id }}" {{ old('issue_id', $article->issue_id) == $issue->id ? 'selected' : '' }}>
                                        {{ Str::limit($issue->full_title, 50) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('issue_id')
                                <div class="material-form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="material-form-field">
                            <label for="category_id" class="material-form-label">Category</label>
                            <select class="material-form-select @error('category_id') material-form-input-error @enderror" id="category_id" name="category_id">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="material-form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="material-form-row">
                            <div class="material-form-field material-form-field-half">
                                <label for="page_start" class="material-form-label">Page Start</label>
                                <input type="number" class="material-form-input @error('page_start') material-form-input-error @enderror" 
                                       id="page_start" name="page_start" value="{{ old('page_start', $article->page_start) }}" min="1">
                                @error('page_start')
                                    <div class="material-form-error">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="material-form-field material-form-field-half">
                                <label for="page_end" class="material-form-label">Page End</label>
                                <input type="number" class="material-form-input @error('page_end') material-form-input-error @enderror" 
                                       id="page_end" name="page_end" value="{{ old('page_end', $article->page_end) }}" min="1">
                                @error('page_end')
                                    <div class="material-form-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="material-form-field">
                            <label for="published_date" class="material-form-label">Publication Date</label>
                            <input type="date" class="material-form-input @error('published_date') material-form-input-error @enderror" 
                                   id="published_date" name="published_date" 
                                   value="{{ old('published_date', $article->published_date ? $article->published_date->format('Y-m-d') : '') }}">
                            @error('published_date')
                                <div class="material-form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="material-form-field">
                            <label for="doi" class="material-form-label">DOI</label>
                            <input type="text" class="material-form-input @error('doi') material-form-input-error @enderror" 
                                   id="doi" name="doi" value="{{ old('doi', $article->doi) }}" 
                                   placeholder="e.g., 10.1000/182">
                            @error('doi')
                                <div class="material-form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- PDF File -->
                <div class="material-card material-elevation-2">
                    <div class="material-card-header">
                        <div class="material-card-title">
                            <i class="material-icon">picture_as_pdf</i>
                            <span>PDF File</span>
                        </div>
                    </div>
                    <div class="material-card-content">
                        @if($article->pdf_file)
                            <div class="material-file-preview">
                                <div class="material-file-preview-icon">
                                    <i class="material-icon">picture_as_pdf</i>
                                </div>
                                <div class="material-file-preview-content">
                                    <div class="material-file-preview-title">Current PDF</div>
                                    <a href="/pro/public/{{ $article->pdf_file }}" target="_blank" class="material-btn material-btn-text">
                                        <i class="material-icon">open_in_new</i>
                                        <span>View PDF</span>
                                    </a>
                                </div>
                            </div>
                        @endif
                        
                        <div class="material-form-field">
                            <label for="pdf_file" class="material-form-label">Upload New PDF</label>
                            <input type="file" class="material-form-file @error('pdf_file') material-form-input-error @enderror" 
                                   id="pdf_file" name="pdf_file" accept=".pdf">
                            <div class="material-form-help">Max size: 10MB. Leave empty to keep current file.</div>
                            @error('pdf_file')
                                <div class="material-form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Cover Image -->
                <div class="material-card material-elevation-2">
                    <div class="material-card-header">
                        <div class="material-card-title">
                            <i class="material-icon">image</i>
                            <span>Cover Image</span>
                        </div>
                    </div>
                    <div class="material-card-content">
                        @if($article->cover_image)
                            <div class="material-image-preview">
                                <div class="material-image-preview-label">Current cover image:</div>
                                <div class="material-image-preview-container">
                                    <img src="/pro/public/{{ $article->cover_image }}" alt="Current Cover" class="material-image-preview-img">
                                </div>
                            </div>
                        @endif
                        
                        <div class="material-form-field">
                            <label for="cover_image" class="material-form-label">Upload New Cover Image</label>
                            <input type="file" class="material-form-file @error('cover_image') material-form-input-error @enderror" 
                                   id="cover_image" name="cover_image" accept="image/*">
                            <div class="material-form-help">Accepted formats: JPEG, PNG, JPG, GIF. Max size: 2MB.</div>
                            @error('cover_image')
                                <div class="material-form-error">{{ $message }}</div>
                            @enderror
                            <div id="coverImagePreview" class="material-image-preview material-image-preview-new d-none">
                                <div class="material-image-preview-label">New image preview:</div>
                                <div class="material-image-preview-container">
                                    <img id="previewImg" src="" alt="Cover Preview" class="material-image-preview-img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="material-edit-actions">
            <a href="{{ route('admin.articles.index') }}" class="material-btn material-btn-secondary">
                <i class="material-icon">arrow_back</i>
                <span>Back to Articles</span>
            </a>
            <div class="material-edit-actions-right">
                <a href="{{ route('admin.articles.show', $article->id) }}" class="material-btn material-btn-outlined">
                    <i class="material-icon">visibility</i>
                    <span>View Article</span>
                </a>
                <button type="submit" class="material-btn material-btn-primary material-btn-elevated">
                    <i class="material-icon">save</i>
                    <span>Update Article</span>
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Add Author Modal -->
<div class="modal fade" id="addAuthorModal" tabindex="-1" aria-labelledby="addAuthorModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="addAuthorForm" enctype="multipart/form-data" style="padding: 0 1.5rem 1.5rem 1.5rem;">
        <div class="modal-header">
          <h5 class="modal-title" id="addAuthorModalLabel"><i class="material-icon">person_add</i> Add New Author</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="material-form-grid" style="max-width: 340px; margin: 0 auto;">
            <div class="material-form-field">
              <label for="author_name" class="material-form-label">Name <span class="material-required">*</span></label>
              <input type="text" class="material-form-input" id="author_name" name="name" required style="max-width: 320px;">
            </div>
            <div class="material-form-field">
              <label for="author_email" class="material-form-label">Email</label>
              <input type="email" class="material-form-input" id="author_email" name="email" style="max-width: 320px;">
            </div>
            <div class="material-form-field">
              <label for="author_affiliation" class="material-form-label">Affiliation</label>
              <input type="text" class="material-form-input" id="author_affiliation" name="affiliation" style="max-width: 320px;">
            </div>
            <div class="material-form-field">
              <label for="author_orcid" class="material-form-label">ORCID</label>
              <input type="text" class="material-form-input" id="author_orcid" name="orcid" style="max-width: 320px;">
            </div>
            <div class="material-form-field">
              <label for="author_bio" class="material-form-label">Bio</label>
              <textarea class="material-form-input" id="author_bio" name="bio" rows="2" style="max-width: 320px;"></textarea>
            </div>
            <div class="material-form-field">
              <label for="author_profile_image" class="material-form-label">Profile Image</label>
              <input type="file" class="material-form-input" id="author_profile_image" name="profile_image" accept="image/*" style="max-width: 320px;">
            </div>
            <div id="addAuthorError" class="alert alert-danger d-none" style="max-width: 320px;"></div>
          </div>
        </div>
        <div class="modal-footer" style="max-width: 340px; margin: 0 auto;">
          <button type="button" class="material-btn material-btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="material-btn material-btn-primary">Add Author</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Cover image preview functionality
    const coverImageInput = document.getElementById('cover_image');
    const coverImagePreview = document.getElementById('coverImagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (coverImageInput) {
        coverImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    coverImagePreview.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            } else {
                coverImagePreview.classList.add('d-none');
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
                // Add new author to authors grid and select
                const authorsGrid = document.querySelector('.material-authors-grid');
                const newAuthorId = data.author.id;
                const newAuthorName = data.author.name;
                const newAuthorAffiliation = data.author.affiliation || '';
                // Create new checkbox
                const authorItem = document.createElement('div');
                authorItem.className = 'material-author-item';
                authorItem.innerHTML = `
                    <label class="material-checkbox">
                        <input type="checkbox" name="author_ids[]" value="${newAuthorId}" id="author_${newAuthorId}" checked>
                        <span class="material-checkbox-mark"></span>
                        <div class="material-checkbox-content">
                            <div class="material-checkbox-title">${newAuthorName}</div>
                            <div class="material-checkbox-subtitle">${newAuthorAffiliation}</div>
                        </div>
                    </label>
                `;
                authorsGrid.appendChild(authorItem);
                // Add to corresponding author select
                const corrSelect = document.getElementById('corresponding_author_id');
                const option = document.createElement('option');
                option.value = newAuthorId;
                option.textContent = newAuthorName;
                corrSelect.appendChild(option);
                // Select new author as corresponding if none selected
                if (!corrSelect.value) corrSelect.value = newAuthorId;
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