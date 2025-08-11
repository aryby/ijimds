@extends('layouts.admin')

@section('title', 'Edit Editorial Board Member')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Edit Editorial Board Member</h1>
        <a href="{{ route('admin.editorial-board.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h5 class="mb-0">Edit Member: {{ $member->name }}</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.editorial-board.update', $member) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $member->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $member->email) }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="affiliation" class="form-label">Affiliation *</label>
                            <input type="text" class="form-control @error('affiliation') is-invalid @enderror" 
                                   id="affiliation" name="affiliation" value="{{ old('affiliation', $member->affiliation) }}" required>
                            @error('affiliation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="country" class="form-label">Country *</label>
                            <input type="text" class="form-control @error('country') is-invalid @enderror" 
                                   id="country" name="country" value="{{ old('country', $member->country) }}" required>
                            @error('country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">Role *</label>
                            <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                                <option value="">Select Role</option>
                                <option value="editor_in_chief" {{ old('role', $member->role) == 'editor_in_chief' ? 'selected' : '' }}>
                                    Editor-in-Chief
                                </option>
                                <option value="associate_editor" {{ old('role', $member->role) == 'associate_editor' ? 'selected' : '' }}>
                                    Associate Editor
                                </option>
                                <option value="board_member" {{ old('role', $member->role) == 'board_member' ? 'selected' : '' }}>
                                    Board Member
                                </option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="specialization" class="form-label">Research Areas/Specialization</label>
                            <textarea class="form-control @error('specialization') is-invalid @enderror" 
                                      id="specialization" name="specialization" rows="3">{{ old('specialization', $member->specialization) }}</textarea>
                            @error('specialization')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="orcid_link" class="form-label">ORCID Link</label>
                            <input type="url" class="form-control @error('orcid_link') is-invalid @enderror" 
                                   id="orcid_link" name="orcid_link" value="{{ old('orcid_link', $member->orcid_link) }}" 
                                   placeholder="https://orcid.org/0000-0000-0000-0000">
                            @error('orcid_link')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="scopus_link" class="form-label">Scopus Profile</label>
                            <input type="url" class="form-control @error('scopus_link') is-invalid @enderror" 
                                   id="scopus_link" name="scopus_link" value="{{ old('scopus_link', $member->scopus_link) }}" 
                                   placeholder="https://www.scopus.com/authid/detail.uri?authorId=...">
                            @error('scopus_link')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="website_link" class="form-label">Personal Website</label>
                            <input type="url" class="form-control @error('website_link') is-invalid @enderror" 
                                   id="website_link" name="website_link" value="{{ old('website_link', $member->website_link) }}" 
                                   placeholder="https://example.com">
                            @error('website_link')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="profile_image" class="form-label">Profile Image</label>
                            @if($member->profile_image)
                                <div class="mb-2">
                                    <img src="/pro/public{{ $member->profile_image }}" 
                                         alt="{{ $member->name }}" 
                                         class="img-thumbnail" 
                                         style="width: 100px; height: 100px; object-fit: cover;">
                                    <small class="d-block text-muted">Current image</small>
                                </div>
                            @endif
                            <input type="file" class="form-control @error('profile_image') is-invalid @enderror" 
                                   id="profile_image" name="profile_image" accept="image/*">
                            <div class="form-text">Leave empty to keep current image. Recommended size: 300x300 pixels. Max size: 2MB.</div>
                            @error('profile_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="bio" class="form-label">Biography</label>
                    <textarea class="form-control @error('bio') is-invalid @enderror" 
                              id="bio" name="bio" rows="4">{{ old('bio', $member->bio) }}</textarea>
                    @error('bio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="sort_order" class="form-label">Sort Order</label>
                            <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                   id="sort_order" name="sort_order" value="{{ old('sort_order', $member->sort_order) }}" 
                                   min="0">
                            <div class="form-text">Lower numbers appear first.</div>
                            @error('sort_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                       value="1" {{ old('is_active', $member->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Active Member
                                </label>
                            </div>
                            <div class="form-text">Inactive members won't appear on the public editorial board page.</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.editorial-board.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Member
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection 