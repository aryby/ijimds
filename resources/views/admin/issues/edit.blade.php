@extends('layouts.admin')

@section('title', 'Edit Issue')

@section('header', 'Edit Issue')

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
            <div>
                <a href="{{ route('admin.issues.show', $issue->id) }}" class="btn btn-outline-primary">
                    <i class="fas fa-eye me-2"></i>View Issue
                </a>
            </div>
        </div>
    </div>

    <!-- Edit Issue Form Section -->
    <div class="admin-section">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5 class="mb-0">Edit Issue: {{ $issue->full_title }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.issues.update', $issue->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-4">
                        <!-- Basic Information Section -->
                        <div class="col-lg-8">
                            <div class="form-section">
                                <div class="form-section-header">
                                    <h6 class="form-section-title">Basic Information</h6>
                                    <p class="form-section-subtitle">Update the issue's core details</p>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="volume" class="form-label fw-semibold">Volume <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('volume') is-invalid @enderror" 
                                                   id="volume" name="volume" value="{{ old('volume', $issue->volume) }}" 
                                                   min="1" required>
                                            @error('volume')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="issue_number" class="form-label fw-semibold">Issue Number <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('issue_number') is-invalid @enderror" 
                                                   id="issue_number" name="issue_number" value="{{ old('issue_number', $issue->issue_number) }}" 
                                                   min="1" required>
                                            @error('issue_number')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="title" class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title', $issue->title) }}" 
                                           maxlength="255" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label fw-semibold">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="4">{{ old('description', $issue->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Sidebar Section -->
                        <div class="col-lg-4">
                            <!-- Publication Details Section -->
                            <div class="form-section">
                                <div class="form-section-header">
                                    <h6 class="form-section-title">Publication Details</h6>
                                    <p class="form-section-subtitle">Set publication information</p>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="publication_date" class="form-label fw-semibold">Publication Date</label>
                                    <input type="date" class="form-control @error('publication_date') is-invalid @enderror" 
                                           id="publication_date" name="publication_date" 
                                           value="{{ old('publication_date', $issue->publication_date ? $issue->publication_date->format('Y-m-d') : '') }}">
                                    @error('publication_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="draft" {{ old('status', $issue->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="published" {{ old('status', $issue->status) === 'published' ? 'selected' : '' }}>Published</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- File Upload Section -->
                            <div class="form-section">
                                <div class="form-section-header">
                                    <h6 class="form-section-title">File Upload</h6>
                                    <p class="form-section-subtitle">Update issue files</p>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="cover_image" class="form-label fw-semibold">Cover Image</label>
                                    @if($issue->cover_image)
                                        <div class="mb-2">
                                            <img src="/pro/public/{{ $issue->cover_image }}" alt="Cover Image" style="max-width: 200px;">
                                            <div class="small text-muted">Current cover image</div>
                                        </div>
                                    @endif
                                    <input type="file" class="form-control @error('cover_image') is-invalid @enderror" 
                                           id="cover_image" name="cover_image" accept="image/*">
                                    <div class="form-text">Accepted formats: JPEG, PNG, JPG, GIF. Max size: 2MB</div>
                                    @error('cover_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="pdf_file" class="form-label fw-semibold">PDF File</label>
                                    @if($issue->pdf_file)
                                        <div class="mb-2">
                                            <a href="/pro/public/{{ $issue->pdf_file }}" target="_blank" class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-file-pdf me-1"></i>View Current PDF
                                            </a>
                                            <div class="small text-muted">Current PDF file</div>
                                        </div>
                                    @endif
                                    <input type="file" class="form-control @error('pdf_file') is-invalid @enderror" 
                                           id="pdf_file" name="pdf_file" accept=".pdf">
                                    <div class="form-text">Max size: 10MB</div>
                                    @error('pdf_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions Section -->
                    <div class="section-divider"></div>
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.issues.show', $issue->id) }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Issue
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image preview functionality
    const coverImageInput = document.getElementById('cover_image');
    if (coverImageInput) {
        coverImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // You can add preview functionality here if needed
                    console.log('New cover image selected');
                };
                reader.readAsDataURL(file);
            }
        });
    }
});
</script>
@endsection 