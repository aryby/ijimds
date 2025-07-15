@php $isAuthor = auth()->user()->role === 'author'; @endphp
@extends('layouts.admin')

@section('title', 'Add Submission')

@section('header', 'Add New Submission')

@section('content')
<div class="material-dashboard">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <div>
                <h1 class="page-header-title">Add New Submission</h1>
                <p class="text-muted mb-0">Create a new manuscript submission</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ $isAuthor ? route('author.submissions.index') : route('admin.submissions.index') }}" class="material-btn material-btn-secondary">
                    <i class="material-icon">arrow_back</i>
                    <span>Back to Submissions</span>
                </a>
            </div>
        </div>
    </div>

    <div class="material-card material-elevation-2">
        <div class="material-card-header">
            <div class="material-card-title">
                <i class="material-icon">upload</i>
                <span>Submission Information</span>
            </div>
            <div class="material-card-subtitle">Fill in the required details to add a new manuscript submission</div>
        </div>
        
        <div class="material-card-content">
            <!-- Submission Requirements Alert -->
            <div class="material-alert material-alert-info mb-4">
                <div class="material-alert-icon">
                    <i class="material-icon">info</i>
                </div>
                <div class="material-alert-content">
                    <h6 class="material-alert-title">Submission Requirements</h6>
                    <ul class="mb-0">
                        <li>The paper submitter must be the author of the paper</li>
                        <li>Manuscripts must be in DOC or DOCX format (Max: 8MB)</li>
                        <li>Papers should not have been published before or under consideration elsewhere</li>
                        <li>All co-authors must approve the submission</li>
                        <li>Proper citations must be included for any referenced work</li>
                    </ul>
                </div>
            </div>

            <form action="{{ $isAuthor ? route('author.submissions.store') : route('admin.submissions.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-lg-8">
                        <!-- Basic Information -->
                        <div class="mb-4">
                            <h6 class="material-section-title mb-3">Manuscript Details</h6>
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Manuscript Title *</label>
                                <input type="text" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       id="title" 
                                       name="title" 
                                       value="{{ old('title') }}" 
                                       required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="abstract" class="form-label">Abstract *</label>
                                <textarea class="form-control @error('abstract') is-invalid @enderror" 
                                          id="abstract" 
                                          name="abstract" 
                                          rows="4" 
                                          required>{{ old('abstract') }}</textarea>
                                @error('abstract')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="keywords" class="form-label">Keywords</label>
                                <input type="text" 
                                       class="form-control @error('keywords') is-invalid @enderror" 
                                       id="keywords" 
                                       name="keywords" 
                                       value="{{ old('keywords') }}" 
                                       placeholder="e.g., artificial intelligence, machine learning, data science">
                                <div class="form-text">Separate keywords with commas</div>
                                @error('keywords')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="cover_letter" class="form-label">Cover Letter</label>
                                <textarea class="form-control @error('cover_letter') is-invalid @enderror" 
                                          id="cover_letter" 
                                          name="cover_letter" 
                                          rows="4">{{ old('cover_letter') }}</textarea>
                                @error('cover_letter')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <!-- Submission Details -->
                        <div class="mb-4">
                            <h6 class="material-section-title mb-3">Submission Details</h6>
                            
                            @if($isAuthor)
                                <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                                <div class="mb-3">
                                    <label class="form-label">Submitter</label>
                                    <input type="text" class="form-control" value="{{ auth()->user()->name }} ({{ auth()->user()->email }})" readonly>
                                </div>
                            @else
                                <div class="mb-3">
                                    <label for="user_id" class="form-label">Submitter</label>
                                    <select class="form-select @error('user_id') is-invalid @enderror" 
                                            id="user_id" 
                                            name="user_id">
                                        <option value="">Select Submitter</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }} ({{ $user->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endif
                            
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" 
                                        name="category_id">
                                    <option value="">Select Category</option>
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
                            
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status">
                                    <option value="submitted" {{ old('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                                    <option value="under_review" {{ old('status') == 'under_review' ? 'selected' : '' }}>Under Review</option>
                                    <option value="accepted" {{ old('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                    <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="submission_date" class="form-label">Submission Date</label>
                                <input type="date" 
                                       class="form-control @error('submission_date') is-invalid @enderror" 
                                       id="submission_date" 
                                       name="submission_date" 
                                       value="{{ old('submission_date', date('Y-m-d')) }}">
                                @error('submission_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="review_deadline" class="form-label">Review Deadline</label>
                                <input type="date" 
                                       class="form-control @error('review_deadline') is-invalid @enderror" 
                                       id="review_deadline" 
                                       name="review_deadline" 
                                       value="{{ old('review_deadline') }}">
                                @error('review_deadline')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- File Uploads -->
                        <div class="mb-4">
                            <h6 class="material-section-title mb-3">Files</h6>
                            
                            <div class="mb-3">
                                <label for="manuscript_file" class="form-label">Manuscript File *</label>
                                <input type="file" 
                                       class="form-control @error('manuscript_file') is-invalid @enderror" 
                                       id="manuscript_file" 
                                       name="manuscript_file" 
                                       accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                       required>
                                <div class="form-text">Max size: 8MB. Formats: PDF, DOC, DOCX (as per International Journal of Intelligent Management and Data Systems requirements)</div>
                                @error('manuscript_file')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="supplementary_files" class="form-label">Supplementary Files</label>
                                <input type="file" 
                                       class="form-control @error('supplementary_files') is-invalid @enderror" 
                                       id="supplementary_files" 
                                       name="supplementary_files" 
                                       accept=".pdf,.doc,.docx,.zip,.rar,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/zip,application/x-zip-compressed,application/x-rar-compressed">
                                <div class="form-text">Max size: 20MB. Formats: PDF, DOC, DOCX, ZIP, RAR</div>
                                @error('supplementary_files')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Review Comments -->
                <div class="mb-4">
                    <h6 class="material-section-title mb-3">Review Comments</h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="reviewer_comments" class="form-label">Reviewer Comments</label>
                            <textarea class="form-control @error('reviewer_comments') is-invalid @enderror" 
                                      id="reviewer_comments" 
                                      name="reviewer_comments" 
                                      rows="3">{{ old('reviewer_comments') }}</textarea>
                            @error('reviewer_comments')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="editor_comments" class="form-label">Editor Comments</label>
                            <textarea class="form-control @error('editor_comments') is-invalid @enderror" 
                                      id="editor_comments" 
                                      name="editor_comments" 
                                      rows="3">{{ old('editor_comments') }}</textarea>
                            @error('editor_comments')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Form Actions -->
                <div class="d-flex justify-content-end gap-3 pt-4 border-top">
                    <a href="{{ $isAuthor ? route('author.submissions.index') : route('admin.submissions.index') }}" class="material-btn material-btn-secondary">
                        <i class="material-icon">close</i>
                        <span>Cancel</span>
                    </a>
                    <button type="submit" class="material-btn material-btn-primary material-btn-elevated">
                        <i class="material-icon">save</i>
                        <span>Create Submission</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.material-section-title {
    font-size: 1rem;
    font-weight: 600;
    color: var(--md-text-primary);
    margin-bottom: 1rem;
}

.material-alert {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1rem;
    border-radius: var(--md-radius-md);
    border: 1px solid;
}

.material-alert-info {
    background: rgba(33, 150, 243, 0.1);
    border-color: rgba(33, 150, 243, 0.3);
    color: #1976d2;
}

.material-alert-icon {
    flex-shrink: 0;
    margin-top: 0.125rem;
}

.material-alert-title {
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.material-alert ul {
    margin: 0;
    padding-left: 1.25rem;
}

.material-alert li {
    margin-bottom: 0.25rem;
}
</style>
@endsection 