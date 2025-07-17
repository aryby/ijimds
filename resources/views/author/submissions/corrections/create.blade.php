@extends('layouts.author')

@section('title', 'Create Correction - Version ' . $nextVersion)
@section('header', 'Create Correction')
@section('breadcrumb', 'Submission #' . $submission->id . ' - Version ' . $nextVersion)

@section('content')
<!-- Back Navigation -->
<div class="mb-3">
    <a href="{{ route('author.submissions.show', $submission) }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i>
        Back to Submission
    </a>
</div>

<!-- Header -->
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="card-title">
                    <i class="fas fa-code-branch"></i>
                    Create Correction - Version {{ $nextVersion }}
                </h2>
                <p class="text-muted mb-0">Original Submission: {{ Str::limit($submission->title, 80) }}</p>
            </div>
            <div class="submission-status">
                <span class="status-badge {{ str_replace('_', '-', $submission->status) }}">
                    <i class="fas fa-circle status-icon"></i>
                    {{ ucfirst(str_replace('_', ' ', $submission->status)) }}
                </span>
            </div>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('author.submissions.corrections.store', $submission) }}" enctype="multipart/form-data" id="correctionForm">
    @csrf
    
    <div class="content-grid">
        <!-- Left Column - Main Content -->
        <div class="content-left">
            <!-- Manuscript Details -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-alt"></i>
                        Corrected Manuscript Details
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               class="form-control @error('title') error @enderror" 
                               value="{{ old('title', $submission->title) }}" 
                               required>
                        @error('title')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="abstract" class="form-label">Abstract <span class="text-danger">*</span></label>
                        <textarea id="abstract" 
                                  name="abstract" 
                                  class="form-control @error('abstract') error @enderror" 
                                  rows="6" 
                                  required>{{ old('abstract', $submission->abstract) }}</textarea>
                        @error('abstract')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="keywords" class="form-label">Keywords</label>
                        <input type="text" 
                               id="keywords" 
                               name="keywords" 
                               class="form-control @error('keywords') error @enderror" 
                               value="{{ old('keywords', $submission->keywords) }}" 
                               placeholder="e.g., artificial intelligence, machine learning, data science">
                        <div class="form-help">Separate keywords with commas</div>
                        @error('keywords')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Response to Reviewers -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-reply"></i>
                        Response to Reviewers
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="response_to_reviewers" class="form-label">Detailed Response <span class="text-danger">*</span></label>
                        <textarea id="response_to_reviewers" 
                                  name="response_to_reviewers" 
                                  class="form-control @error('response_to_reviewers') error @enderror" 
                                  rows="8" 
                                  required 
                                  placeholder="Please provide a detailed response addressing each reviewer's comments and concerns...">{{ old('response_to_reviewers') }}</textarea>
                        <div class="form-help">Address each reviewer's comments point by point and explain how you have addressed their concerns in this revision.</div>
                        @error('response_to_reviewers')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="change_summary" class="form-label">Summary of Changes <span class="text-danger">*</span></label>
                        <textarea id="change_summary" 
                                  name="change_summary" 
                                  class="form-control @error('change_summary') error @enderror" 
                                  rows="4" 
                                  required 
                                  placeholder="Provide a brief summary of the main changes made to the manuscript...">{{ old('change_summary') }}</textarea>
                        <div class="form-help">Briefly summarize the major changes made to address reviewer feedback.</div>
                        @error('change_summary')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Cover Letter -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-envelope"></i>
                        Cover Letter (Optional)
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="cover_letter" class="form-label">Cover Letter</label>
                        <textarea id="cover_letter" 
                                  name="cover_letter" 
                                  class="form-control @error('cover_letter') error @enderror" 
                                  rows="4" 
                                  placeholder="Additional comments for the editorial team...">{{ old('cover_letter', $submission->cover_letter) }}</textarea>
                        @error('cover_letter')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - File Upload -->
        <div class="content-right">
            <!-- File Upload -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cloud-upload-alt"></i>
                        Corrected Files
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="manuscript_file" class="form-label">Corrected Manuscript <span class="text-danger">*</span></label>
                        <input type="file" 
                               id="manuscript_file" 
                               name="manuscript_file" 
                               class="form-control @error('manuscript_file') error @enderror" 
                               accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                               required>
                        @error('manuscript_file')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">Upload your corrected manuscript file (PDF, DOC, DOCX - Max 10MB)</div>
                        <div class="file-info" id="manuscriptInfo" style="display: none;">
                            <i class="fas fa-file-pdf"></i>
                            <span class="file-name"></span>
                            <span class="file-size"></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="supplementary_files" class="form-label">Supplementary Files (Optional)</label>
                        <input type="file" 
                               id="supplementary_files" 
                               name="supplementary_files" 
                               class="form-control @error('supplementary_files') error @enderror" 
                               accept=".zip,.rar,application/zip,application/x-zip-compressed,application/x-rar-compressed">
                        @error('supplementary_files')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">Optional: Upload additional files (ZIP, RAR - Max 10MB)</div>
                        <div class="file-info" id="supplementaryInfo" style="display: none;">
                            <i class="fas fa-file-archive"></i>
                            <span class="file-name"></span>
                            <span class="file-size"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Original Files Reference -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-archive"></i>
                        Original Files
                    </h3>
                </div>
                <div class="card-body">
                    @if($submission->manuscript_file)
                        <div class="file-reference">
                            <div class="file-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div class="file-details">
                                <div class="file-name">Original Manuscript</div>
                                <a href="{{ Storage::url($submission->manuscript_file) }}" 
                                   target="_blank" 
                                   class="btn btn-outline btn-sm">
                                    <i class="fas fa-download"></i>
                                    Download
                                </a>
                            </div>
                        </div>
                    @endif

                    @if($submission->supplementary_files)
                        <div class="file-reference">
                            <div class="file-icon">
                                <i class="fas fa-file-archive"></i>
                            </div>
                            <div class="file-details">
                                <div class="file-name">Original Supplementary Files</div>
                                <a href="{{ Storage::url($submission->supplementary_files) }}" 
                                   target="_blank" 
                                   class="btn btn-outline btn-sm">
                                    <i class="fas fa-download"></i>
                                    Download
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Correction Info -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle"></i>
                        Correction Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <strong>Version Number:</strong>
                        <span>{{ $nextVersion }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Original Submission:</strong>
                        <span>{{ $submission->submission_date->format('M d, Y') }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Status:</strong>
                        <span class="status-badge {{ str_replace('_', '-', $submission->status) }}">
                            {{ ucfirst(str_replace('_', ' ', $submission->status)) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="card">
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('author.submissions.show', $submission) }}" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i>
                    Back to Submission
                </a>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-upload"></i>
                        Submit Correction v{{ $nextVersion }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection

@push('styles')
<style>
    .file-reference {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.75rem;
        background: var(--light-gray);
        border-radius: var(--border-radius);
        margin-bottom: 0.75rem;
    }

    .file-icon {
        color: var(--secondary-color);
        font-size: 1.25rem;
    }

    .file-details {
        flex: 1;
    }

    .file-name {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid var(--border-color);
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .file-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.5rem;
        padding: 0.5rem;
        background: var(--light-gray);
        border-radius: var(--border-radius);
        font-size: 0.875rem;
    }

    .file-info i {
        color: var(--secondary-color);
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('correctionForm');
    const submitBtn = document.getElementById('submitBtn');
    
    // File upload handling
    const manuscriptFile = document.getElementById('manuscript_file');
    const supplementaryFile = document.getElementById('supplementary_files');
    
    if (manuscriptFile) {
        manuscriptFile.addEventListener('change', function() {
            handleFileUpload(this, 'manuscriptInfo');
        });
    }
    
    if (supplementaryFile) {
        supplementaryFile.addEventListener('change', function() {
            handleFileUpload(this, 'supplementaryInfo');
        });
    }
    
    // Form submission
    if (form) {
        form.addEventListener('submit', function(e) {
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting Correction...';
            }
        });
    }
});

function handleFileUpload(input, infoId) {
    const file = input.files[0];
    const info = document.getElementById(infoId);
    
    if (!info) return;
    
    if (file) {
        const fileName = file.name;
        const fileSize = formatFileSize(file.size);
        
        info.querySelector('.file-name').textContent = fileName;
        info.querySelector('.file-size').textContent = fileSize;
        info.style.display = 'flex';
        
        // Validate file size (10MB limit)
        if (file.size > 10485760) {
            showAlert('error', 'File size exceeds 10MB limit');
            input.value = '';
            info.style.display = 'none';
            return;
        }
    } else {
        info.style.display = 'none';
    }
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function showAlert(type, message) {
    // Simple alert for now - can be enhanced with toast notifications
    alert(message);
}
</script>
@endpush 