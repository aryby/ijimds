@extends('layouts.admin')

@section('title', 'Edit Author')

@section('header', 'Edit Author')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5 class="mb-0">Edit Author Information</h5>
                <p class="text-muted mb-0">Update the author's details</p>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.authors.update', $author->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Basic Information -->
                            <div class="mb-4">
                                <h6 class="fw-semibold mb-3">Basic Information</h6>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Full Name *</label>
                                        <input type="text" 
                                               class="form-control @error('name') is-invalid @enderror" 
                                               id="name" 
                                               name="name" 
                                               value="{{ old('name', $author->name) }}" 
                                               required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email Address *</label>
                                        <input type="email" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               id="email" 
                                               name="email" 
                                               value="{{ old('email', $author->email) }}" 
                                               required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="affiliation" class="form-label">Affiliation *</label>
                                    <input type="text" 
                                           class="form-control @error('affiliation') is-invalid @enderror" 
                                           id="affiliation" 
                                           name="affiliation" 
                                           value="{{ old('affiliation', $author->affiliation) }}" 
                                           placeholder="e.g., University of Example, Department of Computer Science"
                                           required>
                                    @error('affiliation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="orcid" class="form-label">ORCID ID</label>
                                    <input type="text" 
                                           class="form-control @error('orcid') is-invalid @enderror" 
                                           id="orcid" 
                                           name="orcid" 
                                           value="{{ old('orcid', $author->orcid) }}" 
                                           placeholder="e.g., 0000-0000-0000-0000">
                                    <div class="form-text">Optional: Enter the author's ORCID identifier</div>
                                    @error('orcid')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="bio" class="form-label">Biography</label>
                                    <textarea class="form-control @error('bio') is-invalid @enderror" 
                                              id="bio" 
                                              name="bio" 
                                              rows="4" 
                                              placeholder="Brief biography or research interests...">{{ old('bio', $author->bio) }}</textarea>
                                    @error('bio')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <!-- Profile Image -->
                            <div class="mb-4">
                                <h6 class="fw-semibold mb-3">Profile Image</h6>
                                
                                @if($author->profile_image)
                                    <div class="mb-3">
                                        <label class="form-label">Current Image</label>
                                        <div>
                                            <img src="/pro/public/{{ $author->profile_image }}" 
                                                 alt="{{ $author->name }}" 
                                                 class="img-fluid rounded" 
                                                 style="max-height: 150px;">
                                        </div>
                                    </div>
                                @endif
                                
                                <div class="mb-3">
                                    <label for="profile_image" class="form-label">Update Image</label>
                                    <input type="file" 
                                           class="form-control @error('profile_image') is-invalid @enderror" 
                                           id="profile_image" 
                                           name="profile_image" 
                                           accept="image/*">
                                    <div class="form-text">Max size: 2MB. Formats: JPEG, PNG, JPG, GIF</div>
                                    @error('profile_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div id="imagePreview" class="d-none">
                                    <label class="form-label">New Image Preview</label>
                                    <img id="previewImg" src="" alt="Preview" class="img-fluid rounded" style="max-height: 150px;">
                                </div>
                            </div>
                            
                            <!-- Status -->
                            <div class="mb-4">
                                <h6 class="fw-semibold mb-3">Status</h6>
                                
                                <div class="form-check form-switch">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           id="is_active" 
                                           name="is_active" 
                                           value="1" 
                                           {{ old('is_active', $author->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        Active Author
                                    </label>
                                </div>
                                <div class="form-text">Inactive authors won't appear in public listings</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.authors.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Author
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Image preview functionality
document.getElementById('profile_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    } else {
        preview.classList.add('d-none');
    }
});
</script>
@endsection 