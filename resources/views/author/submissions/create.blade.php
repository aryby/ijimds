@extends('layouts.author')

@section('title', 'Submit New Article')
@section('header', 'Submit New Article')
@section('breadcrumb', 'New Submission')

@section('content')
@php
    $categories = $categories ?? \App\Models\Category::active()->get();
@endphp

<!-- Submission Guidelines Alert -->
<div class="alert alert-info">
    <i class="fas fa-info-circle alert-icon"></i>
    <div>
        <strong>Submission Guidelines:</strong>
        <ul style="margin: 0.5rem 0 0 1.5rem;">
            <li>Manuscript must be in PDF or DOC format (max 10MB)</li>
            <li>Include a comprehensive abstract (150-250 words)</li>
            <li>Provide relevant keywords for indexing</li>
            <li>All authors must be listed in the authors section</li>
            <li>Cover letter is recommended but optional</li>
        </ul>
    </div>
</div>

<form method="POST" action="{{ route('author.submissions.store') }}" enctype="multipart/form-data" id="submissionForm">
    @csrf
    
    <div class="content-grid">
        <!-- Left Column - Main Content -->
        <div class="content-left">
            <!-- Article Information -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-file-alt"></i>
                        Article Information
                    </h2>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="title" class="form-label">
                            Article Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               class="form-control @error('title') error @enderror" 
                               value="{{ old('title') }}" 
                               required
                               maxlength="255">
                        @error('title')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">Enter a clear, descriptive title for your article</div>
                    </div>

                    <div class="form-group">
                        <label for="abstract" class="form-label">
                            Abstract <span class="text-danger">*</span>
                        </label>
                        <textarea id="abstract" 
                                  name="abstract" 
                                  class="form-control @error('abstract') error @enderror" 
                                  rows="6" 
                                  required
                                  maxlength="2000">{{ old('abstract') }}</textarea>
                        @error('abstract')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">Write a comprehensive abstract (150-250 words recommended)</div>
                    </div>

                    <div class="form-group">
                        <label for="keywords" class="form-label">
                            Keywords
                        </label>
                        <input type="text" 
                               id="keywords" 
                               name="keywords" 
                               class="form-control @error('keywords') error @enderror" 
                               value="{{ old('keywords') }}"
                               placeholder="keyword1, keyword2, keyword3">
                        @error('keywords')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">Enter keywords separated by commas (3-6 keywords recommended)</div>
                    </div>

                    <div class="form-group">
                        <label for="category_id" class="form-label">
                            Category <span class="text-danger">*</span>
                        </label>
                        <select id="category_id" 
                                name="category_id" 
                                class="form-control @error('category_id') error @enderror" 
                                required>
                            <option value="">Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">Select the most appropriate category for your article</div>
                    </div>
                </div>
            </div>

            <!-- Files Upload -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-upload"></i>
                        File Upload
                    </h2>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="manuscript_file" class="form-label">
                            Manuscript File <span class="text-danger">*</span>
                        </label>
                        <input type="file" 
                               id="manuscript_file" 
                               name="manuscript_file" 
                               class="form-control @error('manuscript_file') error @enderror" 
                               accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                               data-max-size="10485760"
                               required>
                        @error('manuscript_file')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">Upload your manuscript in PDF or DOC format (max 10MB)</div>
                        <div class="file-info" id="manuscriptInfo" style="display: none;">
                            <i class="fas fa-file-pdf"></i>
                            <span class="file-name"></span>
                            <span class="file-size"></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="supplementary_files" class="form-label">
                            Supplementary Files
                        </label>
                        <input type="file" 
                               id="supplementary_files" 
                               name="supplementary_files" 
                               class="form-control @error('supplementary_files') error @enderror" 
                               accept=".zip,.rar,application/zip,application/x-zip-compressed,application/x-rar-compressed"
                               data-max-size="10485760">
                        @error('supplementary_files')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">Upload additional files as ZIP or RAR archive (max 10MB)</div>
                        <div class="file-info" id="supplementaryInfo" style="display: none;">
                            <i class="fas fa-file-archive"></i>
                            <span class="file-name"></span>
                            <span class="file-size"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cover Letter -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-envelope"></i>
                        Cover Letter
                    </h2>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="cover_letter" class="form-label">
                            Cover Letter
                        </label>
                        <textarea id="cover_letter" 
                                  name="cover_letter" 
                                  class="form-control @error('cover_letter') error @enderror" 
                                  rows="6"
                                  maxlength="2000">{{ old('cover_letter') }}</textarea>
                        @error('cover_letter')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">Optional cover letter to the editors (recommended)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Sidebar -->
        <div class="content-right">
            <!-- Submission Progress -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-tasks"></i>
                        Submission Progress
                    </h2>
                </div>
                <div class="card-body">
                    <div class="submission-progress">
                        <div class="progress-step active" id="step1">
                            <div class="progress-dot"></div>
                            <div class="progress-content">
                                <div class="progress-title">Article Information</div>
                                <div class="progress-description">Title, abstract, keywords</div>
                            </div>
                        </div>
                        <div class="progress-step" id="step2">
                            <div class="progress-dot"></div>
                            <div class="progress-content">
                                <div class="progress-title">File Upload</div>
                                <div class="progress-description">Manuscript and supplementary files</div>
                            </div>
                        </div>
                        <div class="progress-step" id="step3">
                            <div class="progress-dot"></div>
                            <div class="progress-content">
                                <div class="progress-title">Cover Letter</div>
                                <div class="progress-description">Optional cover letter</div>
                            </div>
                        </div>
                        <div class="progress-step" id="step4">
                            <div class="progress-dot"></div>
                            <div class="progress-content">
                                <div class="progress-title">Authors Information</div>
                                <div class="progress-description">Author details</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Authors Information -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-users"></i>
                        Authors Information
                    </h2>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="authors_list" class="form-label">
                            Authors List
                        </label>
                        <textarea id="authors_list" 
                                  name="authors_list" 
                                  class="form-control @error('authors_list') error @enderror" 
                                  rows="4"
                                  maxlength="1000"
                                  placeholder="List all authors with their affiliations">{{ old('authors_list') }}</textarea>
                        @error('authors_list')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">List all authors with their names, affiliations, and email addresses</div>
                    </div>
                </div>
            </div>

            <!-- Suggested Reviewers -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-user-check"></i>
                        Suggested Reviewers
                    </h2>
                    <div class="card-actions">
                        <button type="button" class="btn btn-outline btn-sm" onclick="addSuggestedReviewer()">
                            <i class="fas fa-plus"></i>
                            Add Reviewer
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="form-help mb-3">
                        <i class="fas fa-info-circle"></i>
                        Please suggest qualified reviewers who have expertise in your research area. Do not suggest reviewers with conflicts of interest.
                    </div>
                    
                    <div id="suggested-reviewers-container">
                        <!-- Suggested reviewers will be added here dynamically -->
                    </div>
                    
                    @if(old('suggested_reviewers'))
                        @foreach(old('suggested_reviewers') as $index => $reviewer)
                            <div class="suggested-reviewer-item" data-index="{{ $index }}">
                                <div class="reviewer-header">
                                    <h4 class="reviewer-title">
                                        <i class="fas fa-user"></i>
                                        Reviewer #<span class="reviewer-number">{{ $index + 1 }}</span>
                                    </h4>
                                    <button type="button" class="btn btn-outline btn-sm remove-reviewer" onclick="removeSuggestedReviewer(this)">
                                        <i class="fas fa-times"></i>
                                        Remove
                                    </button>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">First Name</label>
                                            <input type="text" 
                                                   name="suggested_reviewers[{{ $index }}][firstname]" 
                                                   class="form-control @error('suggested_reviewers.'.$index.'.firstname') error @enderror"
                                                   value="{{ $reviewer['firstname'] ?? '' }}"
                                                   placeholder="First name">
                                            @error('suggested_reviewers.'.$index.'.firstname')
                                                <div class="form-error">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Last Name</label>
                                            <input type="text" 
                                                   name="suggested_reviewers[{{ $index }}][lastname]" 
                                                   class="form-control @error('suggested_reviewers.'.$index.'.lastname') error @enderror"
                                                   value="{{ $reviewer['lastname'] ?? '' }}"
                                                   placeholder="Last name">
                                            @error('suggested_reviewers.'.$index.'.lastname')
                                                <div class="form-error">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Email Address</label>
                                            <input type="email" 
                                                   name="suggested_reviewers[{{ $index }}][email]" 
                                                   class="form-control @error('suggested_reviewers.'.$index.'.email') error @enderror"
                                                   value="{{ $reviewer['email'] ?? '' }}"
                                                   placeholder="email@example.com">
                                            @error('suggested_reviewers.'.$index.'.email')
                                                <div class="form-error">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Affiliation</label>
                                            <input type="text" 
                                                   name="suggested_reviewers[{{ $index }}][affiliation]" 
                                                   class="form-control @error('suggested_reviewers.'.$index.'.affiliation') error @enderror"
                                                   value="{{ $reviewer['affiliation'] ?? '' }}"
                                                   placeholder="University/Institution">
                                            @error('suggested_reviewers.'.$index.'.affiliation')
                                                <div class="form-error">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Notes (Optional)</label>
                                    <input type="text" 
                                           name="suggested_reviewers[{{ $index }}][notes]" 
                                           class="form-control @error('suggested_reviewers.'.$index.'.notes') error @enderror"
                                           value="{{ $reviewer['notes'] ?? '' }}"
                                           placeholder="Why this reviewer is qualified for your submission">
                                    @error('suggested_reviewers.'.$index.'.notes')
                                        <div class="form-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        @endforeach
                    @endif
                    
                    <div class="text-center mt-3" id="add-first-reviewer" style="{{ old('suggested_reviewers') ? 'display: none;' : '' }}">
                        <button type="button" class="btn btn-outline" onclick="addSuggestedReviewer()">
                            <i class="fas fa-plus"></i>
                            Add Your First Suggested Reviewer
                        </button>
                        <div class="form-help mt-2">
                            Suggested reviewers are optional but help expedite the review process
                        </div>
                    </div>
                </div>
            </div>



            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">
                        <i class="fas fa-bolt"></i>
                        Quick Actions
                    </h2>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-12">
                            <button type="button" class="btn btn-outline-primary w-100" onclick="saveAsDraft()" id="draftBtn">
                                <i class="fas fa-save me-2"></i>
                                Save as Draft
                            </button>
                        </div>
                        <div class="col-12">
                            <button type="button" class="btn btn-outline-info w-100" onclick="previewSubmission()" id="previewBtn">
                                <i class="fas fa-eye me-2"></i>
                                Preview Submission
                            </button>
                        </div>
                        <div class="col-12">
                            <a href="{{ asset('assets/docx/guide-for-authors.docx') }}" class="btn btn-outline-success w-100" target="_blank">
                                <i class="fas fa-download me-2"></i>
                                Download Guidelines
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="card">
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('author.submissions.index') }}" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i>
                    Back to Submissions
                </a>
                
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline" onclick="saveAsDraft()">
                        <i class="fas fa-save"></i>
                        Save as Draft
                    </button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-paper-plane"></i>
                        Submit Article
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection

@push('styles')
<style>
    .submission-progress {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .progress-step {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 0.5rem;
        border-radius: var(--border-radius);
        transition: var(--transition);
    }

    .progress-step.active {
        background: rgba(52, 152, 219, 0.1);
        color: var(--secondary-color);
    }

    .progress-step.completed {
        background: rgba(39, 174, 96, 0.1);
        color: var(--success-color);
    }

    .progress-dot {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: var(--border-color);
        flex-shrink: 0;
        margin-top: 0.25rem;
    }

    .progress-step.active .progress-dot {
        background: var(--secondary-color);
    }

    .progress-step.completed .progress-dot {
        background: var(--success-color);
    }

    .progress-title {
        font-weight: 600;
        font-size: 0.875rem;
        margin-bottom: 0.25rem;
    }

    .progress-description {
        font-size: 0.75rem;
        color: var(--medium-gray);
    }

    .checklist {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .checklist-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem;
        border-radius: var(--border-radius);
        transition: var(--transition);
    }

    .checklist-item:hover {
        background: var(--light-gray);
    }

    .checklist-checkbox {
        width: 16px;
        height: 16px;
        accent-color: var(--secondary-color);
    }

    .checklist-item label {
        font-size: 0.875rem;
        cursor: pointer;
        margin: 0;
    }

    .file-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem;
        background: var(--light-gray);
        border-radius: var(--border-radius);
        margin-top: 0.5rem;
        font-size: 0.875rem;
    }

    .file-info i {
        color: var(--secondary-color);
    }

    .file-name {
        font-weight: 500;
        color: var(--primary-color);
    }

    .file-size {
        color: var(--medium-gray);
        margin-left: auto;
    }

    .form-group {
        position: relative;
    }

    .form-control:focus + .form-help {
        color: var(--secondary-color);
    }

    .character-count {
        position: absolute;
        right: 0.75rem;
        bottom: 0.75rem;
        font-size: 0.75rem;
        color: var(--medium-gray);
        background: white;
        padding: 0.25rem 0.5rem;
        border-radius: 12px;
        border: 1px solid var(--border-color);
    }

    @media (max-width: 768px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
        
        .submission-progress {
            flex-direction: row;
            overflow-x: auto;
            padding-bottom: 1rem;
        }
        
        .progress-step {
            flex-direction: column;
            text-align: center;
            min-width: 120px;
        }
    }

    /* Suggested Reviewers Styles */
    .suggested-reviewer-item {
        background: var(--light-gray);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        transition: var(--transition);
    }

    .suggested-reviewer-item:hover {
        border-color: var(--secondary-color);
        box-shadow: 0 2px 8px rgba(52, 152, 219, 0.1);
    }

    .reviewer-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--border-color);
    }

    .reviewer-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--primary-color);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .reviewer-title i {
        color: var(--secondary-color);
    }

    .remove-reviewer {
        background: transparent;
        border: 1px solid var(--border-color);
        color: var(--medium-gray);
        padding: 0.25rem 0.5rem;
        border-radius: var(--border-radius);
        font-size: 0.85rem;
        transition: var(--transition);
    }

    .remove-reviewer:hover {
        background: var(--accent-color);
        border-color: var(--accent-color);
        color: white;
    }

    .card-actions {
        display: flex;
        gap: 0.5rem;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .form-help {
        font-size: 0.875rem;
        color: var(--medium-gray);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-help i {
        color: var(--secondary-color);
    }

    #add-first-reviewer {
        padding: 2rem 1rem;
        border: 2px dashed var(--border-color);
        border-radius: var(--border-radius);
        background: rgba(52, 152, 219, 0.05);
    }

    #add-first-reviewer .btn {
        margin-bottom: 0.5rem;
    }
</style>
@endpush

@push('styles')
<style>
    /* Submission Modal Styles */
    .submission-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 10000;
        backdrop-filter: blur(5px);
    }
    
    .submission-modal {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        width: 90%;
        max-width: 400px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        animation: modalSlideIn 0.3s ease-out;
    }
    
    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-30px) scale(0.9);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    
    .submission-modal-header {
        text-align: center;
        margin-bottom: 1.5rem;
    }
    
    .submission-modal-header h3 {
        margin: 0 0 1rem 0;
        color: var(--primary-color);
        font-size: 1.25rem;
        font-weight: 600;
    }
    
    .submission-spinner {
        width: 60px;
        height: 60px;
        margin: 0 auto;
        border-radius: 50%;
        background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
        display: flex;
        align-items: center;
        justify-content: center;
        animation: pulse 2s infinite;
    }
    
    .submission-spinner i {
        color: white;
        font-size: 1.5rem;
        animation: bounce 1.5s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.05); opacity: 0.8; }
    }
    
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
    
    .submission-modal-body {
        text-align: center;
    }
    
    .progress-container {
        margin-top: 1rem;
    }
    
    .progress-bar {
        width: 100%;
        height: 8px;
        background: #f0f0f0;
        border-radius: 4px;
        overflow: hidden;
        margin-bottom: 1rem;
    }
    
    .progress-fill {
        height: 100%;
        background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
        border-radius: 4px;
        transition: width 0.5s ease-in-out, background-color 0.3s ease;
        width: 0%;
    }
    
    .progress-text {
        font-size: 0.9rem;
        color: var(--medium-gray);
        font-weight: 500;
        transition: color 0.3s ease;
    }
    
    .file-info-container {
        margin-bottom: 1rem;
        padding: 0.75rem;
        background: #f8f9fa;
        border-radius: 6px;
        border-left: 3px solid var(--primary-color);
    }
    
    .file-info-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        color: var(--medium-gray);
        margin-bottom: 0.25rem;
    }
    
    .file-info-item:last-child {
        margin-bottom: 0;
    }
    
    .file-info-item i {
        color: var(--primary-color);
        width: 16px;
    }
    
    /* Responsive modal */
    @media (max-width: 768px) {
        .submission-modal {
            margin: 1rem;
            padding: 1.5rem;
        }
        
        .submission-modal-header h3 {
            font-size: 1.1rem;
        }
        
        .submission-spinner {
            width: 50px;
            height: 50px;
        }
        
        .submission-spinner i {
            font-size: 1.2rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Form validation and progress tracking
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('submissionForm');
        const submitBtn = document.getElementById('submitBtn');
        
        // File upload handling
        const manuscriptFile = document.getElementById('manuscript_file');
        const supplementaryFile = document.getElementById('supplementary_files');
        
        if (manuscriptFile) {
            manuscriptFile.addEventListener('change', function() {
                handleFileUpload(this, 'manuscriptInfo');
                updateProgress();
            });
        }
        
        if (supplementaryFile) {
            supplementaryFile.addEventListener('change', function() {
                handleFileUpload(this, 'supplementaryInfo');
            });
        }
        
        // Form field tracking
        const requiredFields = ['title', 'abstract', 'category_id', 'manuscript_file'];
        requiredFields.forEach(field => {
            const element = document.getElementById(field);
            if (element) {
                element.addEventListener('change', updateProgress);
                element.addEventListener('input', updateProgress);
            }
        });
        
        // Character counting
        const textareas = document.querySelectorAll('textarea[maxlength]');
        textareas.forEach(textarea => {
            addCharacterCounter(textarea);
        });
        
        // Checklist validation
        const checkboxes = document.querySelectorAll('.checklist-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                updateSubmitButton();
            });
        });
        
        // Form submission
        if (form) {
            form.addEventListener('submit', function(e) {
                if (!validateForm()) {
                    e.preventDefault();
                    return false;
                }
                
                e.preventDefault(); // Prevent default form submission
                showSubmissionModal();
                submitSubmissionForm(this);
            });
        }
        
        // Initial progress update
        if (form) {
            updateProgress();
        }
    });
    
    function handleFileUpload(input, infoId) {
        if (!input || !input.files || !input.files[0]) {
            const info = document.getElementById(infoId);
            if (info) {
                info.style.display = 'none';
            }
            return;
        }
        
        const file = input.files[0];
        const info = document.getElementById(infoId);
        
        if (!info) {
            console.warn('File info element not found:', infoId);
            return;
        }
        
        if (file) {
            const fileName = file.name;
            const fileSize = formatFileSize(file.size);
            
            const fileNameElement = info.querySelector('.file-name');
            const fileSizeElement = info.querySelector('.file-size');
            
            if (fileNameElement) fileNameElement.textContent = fileName;
            if (fileSizeElement) fileSizeElement.textContent = fileSize;
            info.style.display = 'flex';
            
            // Validate file
            if (input.dataset.maxSize && file.size > parseInt(input.dataset.maxSize)) {
                showAlert('error', `File size exceeds maximum limit of ${formatFileSize(parseInt(input.dataset.maxSize))}`);
                input.value = '';
                info.style.display = 'none';
                return;
            }
        } else {
            info.style.display = 'none';
        }
    }
    
    function updateProgress() {
        const titleElement = document.getElementById('title');
        const abstractElement = document.getElementById('abstract');
        const categoryElement = document.getElementById('category_id');
        const manuscriptElement = document.getElementById('manuscript_file');
        const coverLetterElement = document.getElementById('cover_letter');
        const authorsElement = document.getElementById('authors_list');
        
        const title = titleElement ? titleElement.value : '';
        const abstract = abstractElement ? abstractElement.value : '';
        const category = categoryElement ? categoryElement.value : '';
        const manuscript = manuscriptElement ? manuscriptElement.files[0] : null;
        const coverLetter = coverLetterElement ? coverLetterElement.value : '';
        const authors = authorsElement ? authorsElement.value : '';
        
        // Update step indicators
        updateStep('step1', title && abstract && category);
        updateStep('step2', manuscript);
        updateStep('step3', true); // Cover letter is optional
        updateStep('step4', authors);
    }
    
    function updateStep(stepId, completed) {
        const step = document.getElementById(stepId);
        if (completed) {
            step.classList.add('completed');
            step.classList.remove('active');
        } else {
            step.classList.remove('completed');
            step.classList.add('active');
        }
    }
    
    function updateSubmitButton() {
        const checkedBoxes = document.querySelectorAll('.checklist-checkbox:checked');
        const submitBtn = document.getElementById('submitBtn');
        
        if (checkedBoxes.length >= 4) { // At least 4 items checked
            submitBtn.disabled = false;
            submitBtn.classList.remove('btn-outline');
            submitBtn.classList.add('btn-primary');
        } else {
            submitBtn.disabled = true;
            submitBtn.classList.add('btn-outline');
            submitBtn.classList.remove('btn-primary');
        }
    }
    
    function addCharacterCounter(textarea) {
        const maxLength = parseInt(textarea.maxLength);
        const counter = document.createElement('div');
        counter.className = 'character-count';
        textarea.parentNode.appendChild(counter);
        
        function updateCounter() {
            const remaining = maxLength - textarea.value.length;
            counter.textContent = `${remaining} characters remaining`;
            
            if (remaining < 50) {
                counter.style.color = 'var(--accent-color)';
            } else if (remaining < 100) {
                counter.style.color = 'var(--warning-color)';
            } else {
                counter.style.color = 'var(--medium-gray)';
            }
        }
        
        textarea.addEventListener('input', updateCounter);
        updateCounter();
    }
    
    function validateForm() {
        const titleElement = document.getElementById('title');
        const abstractElement = document.getElementById('abstract');
        const categoryElement = document.getElementById('category_id');
        const manuscriptElement = document.getElementById('manuscript_file');
        
        const title = titleElement ? titleElement.value.trim() : '';
        const abstract = abstractElement ? abstractElement.value.trim() : '';
        const category = categoryElement ? categoryElement.value : '';
        const manuscript = manuscriptElement ? manuscriptElement.files[0] : null;
        
        if (!title) {
            showAlert('error', 'Please enter an article title');
            return false;
        }
        
        if (!abstract) {
            showAlert('error', 'Please provide an abstract');
            return false;
        }
        
        if (abstract.length < 150) {
            showAlert('warning', 'Abstract should be at least 150 words for better indexing');
        }
        
        if (!category) {
            showAlert('error', 'Please select a category');
            return false;
        }
        
        if (!manuscript) {
            showAlert('error', 'Please upload your manuscript file');
            return false;
        }
        
        return true;
    }
    
    function saveAsDraft() {
        const form = document.getElementById('submissionForm');
        const formData = new FormData(form);
        const draftBtn = document.getElementById('draftBtn');
        
        // Check if title is provided (minimum requirement for draft)
        if (!formData.get('title')) {
            showAlert('warning', 'Please provide at least a title to save as draft');
            return;
        }
        
        // Show loading state
        draftBtn.disabled = true;
        draftBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
        
        fetch('{{ route("author.submissions.save-draft") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(data => {
                    throw new Error(data.message || 'Server error');
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                showAlert('success', data.message);
                // Optionally redirect to submissions list
                setTimeout(() => {
                    window.location.href = '{{ route("author.submissions.index") }}';
                }, 2000);
            } else {
                showAlert('error', data.message || 'Failed to save draft. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('error', error.message || 'An error occurred while saving the draft.');
        })
        .finally(() => {
            // Reset button state
            draftBtn.disabled = false;
            draftBtn.innerHTML = '<i class="fas fa-save me-2"></i>Save as Draft';
        });
    }
    
    function previewSubmission() {
        const form = document.getElementById('submissionForm');
        const formData = new FormData(form);
        const previewBtn = document.getElementById('previewBtn');
        
        // Check if minimum data is provided
        if (!formData.get('title')) {
            showAlert('warning', 'Please provide at least a title to preview');
            return;
        }
        
        // Show loading state
        previewBtn.disabled = true;
        previewBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generating Preview...';
        
        fetch('{{ route("author.submissions.preview") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showPreviewModal(data.preview);
            } else {
                showAlert('error', 'Failed to generate preview. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('error', 'An error occurred while generating the preview.');
        })
        .finally(() => {
            // Reset button state
            previewBtn.disabled = false;
            previewBtn.innerHTML = '<i class="fas fa-eye me-2"></i>Preview Submission';
        });
    }
    
    function showPreviewModal(preview) {
        const modal = document.createElement('div');
        modal.className = 'modal fade show';
        modal.style.display = 'block';
        modal.innerHTML = `
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-eye me-2"></i>
                            Submission Preview
                        </h5>
                        <button type="button" class="btn-close" onclick="this.closest('.modal').remove()"></button>
                    </div>
                    <div class="modal-body">
                        <div class="preview-content">
                            <div class="mb-3">
                                <h6 class="text-primary">Title:</h6>
                                <p class="mb-2">${preview.title || 'Not provided'}</p>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-primary">Category:</h6>
                                <p class="mb-2">${preview.category || 'Not selected'}</p>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-primary">Abstract:</h6>
                                <p class="mb-2">${preview.abstract || 'Not provided'}</p>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-primary">Keywords:</h6>
                                <p class="mb-2">${preview.keywords || 'Not provided'}</p>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-primary">Authors:</h6>
                                <p class="mb-2">${preview.authors_list || 'Not provided'}</p>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-primary">Cover Letter:</h6>
                                <p class="mb-2">${preview.cover_letter || 'Not provided'}</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="this.closest('.modal').remove()">
                            <i class="fas fa-times me-2"></i>Close
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        // Add backdrop
        const backdrop = document.createElement('div');
        backdrop.className = 'modal-backdrop fade show';
        backdrop.onclick = () => {
            modal.remove();
            backdrop.remove();
        };
        document.body.appendChild(backdrop);
        
        // Remove modal when closed
        modal.addEventListener('hidden.bs.modal', () => {
            backdrop.remove();
        });
    }
    
    function showAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type}`;
        alertDiv.innerHTML = `
            <i class="fas fa-${type === 'error' ? 'exclamation-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'} alert-icon"></i>
            <span>${message}</span>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        const content = document.querySelector('.dashboard-content');
        content.insertBefore(alertDiv, content.firstChild);
        
        // Auto-hide after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    }

    // Suggested Reviewers Management
    let reviewerIndex = {{ old('suggested_reviewers') ? count(old('suggested_reviewers')) : 0 }};

    function addSuggestedReviewer() {
        const container = document.getElementById('suggested-reviewers-container');
        const addFirstBtn = document.getElementById('add-first-reviewer');
        
        // Hide the "Add First Reviewer" button
        if (addFirstBtn) {
            addFirstBtn.style.display = 'none';
        }
        
        const reviewerHtml = `
            <div class="suggested-reviewer-item" data-index="${reviewerIndex}">
                <div class="reviewer-header">
                    <h4 class="reviewer-title">
                        <i class="fas fa-user"></i>
                        Reviewer #<span class="reviewer-number">${reviewerIndex + 1}</span>
                    </h4>
                    <button type="button" class="btn btn-outline btn-sm remove-reviewer" onclick="removeSuggestedReviewer(this)">
                        <i class="fas fa-times"></i>
                        Remove
                    </button>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">First Name</label>
                            <input type="text" 
                                   name="suggested_reviewers[${reviewerIndex}][firstname]" 
                                   class="form-control"
                                   placeholder="First name">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Last Name</label>
                            <input type="text" 
                                   name="suggested_reviewers[${reviewerIndex}][lastname]" 
                                   class="form-control"
                                   placeholder="Last name">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" 
                                   name="suggested_reviewers[${reviewerIndex}][email]" 
                                   class="form-control"
                                   placeholder="email@example.com">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Affiliation</label>
                            <input type="text" 
                                   name="suggested_reviewers[${reviewerIndex}][affiliation]" 
                                   class="form-control"
                                   placeholder="University/Institution">
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Notes (Optional)</label>
                    <input type="text" 
                           name="suggested_reviewers[${reviewerIndex}][notes]" 
                           class="form-control"
                           placeholder="Why this reviewer is qualified for your submission">
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', reviewerHtml);
        reviewerIndex++;
        
        // Show success message
        showAlert('success', 'Suggested reviewer added successfully');
    }

    function removeSuggestedReviewer(button) {
        const reviewerItem = button.closest('.suggested-reviewer-item');
        const container = document.getElementById('suggested-reviewers-container');
        const addFirstBtn = document.getElementById('add-first-reviewer');
        
        // Remove the reviewer item
        reviewerItem.remove();
        
        // Renumber remaining reviewers
        const remainingReviewers = container.querySelectorAll('.suggested-reviewer-item');
        remainingReviewers.forEach((item, index) => {
            const numberSpan = item.querySelector('.reviewer-number');
            if (numberSpan) {
                numberSpan.textContent = index + 1;
            }
        });
        
        // Show "Add First Reviewer" button if no reviewers left
        if (remainingReviewers.length === 0 && addFirstBtn) {
            addFirstBtn.style.display = 'block';
        }
        
        // Show success message
        showAlert('info', 'Suggested reviewer removed');
    }
    
    // Progress Modal Functions
    function submitSubmissionForm(submitButton) {
        const form = submitButton.closest('form');
        const formData = new FormData(form);
        
        // Show loading state
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        updateModalProgress('Preparing submission...', 10);
        
        // Check for file uploads and show appropriate progress
        const manuscriptInput = document.getElementById('manuscript_file');
        const supplementaryInput = document.getElementById('supplementary_files');
        
        const manuscriptFile = manuscriptInput ? manuscriptInput.files[0] : null;
        const supplementaryFile = supplementaryInput ? supplementaryInput.files[0] : null;
        
        if (manuscriptFile || supplementaryFile) {
            updateModalProgress('Uploading files...', 20);
        }
        
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            updateModalProgress('Validating submission...', 40);
            
            if (!response.ok) {
                return response.json().then(data => {
                    throw new Error(data.message || 'Server error occurred');
                });
            }
            return response.text();
        })
        .then(html => {
            updateModalProgress('Processing submission...', 60);
            
            // Simulate processing time
            setTimeout(() => {
                updateModalProgress('Sending notifications...', 80);
            }, 500);
            
            return html;
        })
        .then(html => {
            
            // Wait a bit to show final progress
            setTimeout(() => {
                updateModalProgress('Submission completed successfully!', 100);
                
                // Wait another moment then redirect or show success
                setTimeout(() => {
                    hideSubmissionModal();
                    
                    // Check if response contains redirect URL or just show success
                    if (html.includes('window.location')) {
                        // Handle redirect from response
                        document.body.innerHTML = html;
                    } else {
                        // Manual redirect to submissions list with success message
                        window.location.href = '{{ route("author.submissions.index") }}';
                    }
                }, 1000);
            }, 500);
        })
        .catch(error => {
            console.error('Submission error:', error);
            updateModalProgress('Error: ' + error.message, 0, true);
            
            // Reset button state
            submitButton.disabled = false;
            submitButton.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Article';
            
            // Hide modal after showing error
            setTimeout(() => {
                hideSubmissionModal();
                showAlert('error', 'Failed to send submission: ' + error.message);
            }, 3000);
        });
    }
    
    function showSubmissionModal() {
        // Get file information for display
        const manuscriptInput = document.getElementById('manuscript_file');
        const supplementaryInput = document.getElementById('supplementary_files');
        
        const manuscriptFile = manuscriptInput ? manuscriptInput.files[0] : null;
        const supplementaryFile = supplementaryInput ? supplementaryInput.files[0] : null;
        
        let fileInfo = '';
        if (manuscriptFile) {
            fileInfo += `<div class="file-info-item">
                <i class="fas fa-file-pdf"></i>
                <span>${manuscriptFile.name} (${formatFileSize(manuscriptFile.size)})</span>
            </div>`;
        }
        if (supplementaryFile) {
            fileInfo += `<div class="file-info-item">
                <i class="fas fa-file-archive"></i>
                <span>${supplementaryFile.name} (${formatFileSize(supplementaryFile.size)})</span>
            </div>`;
        }
        
        // Create modal HTML
        const modalHTML = `
            <div id="submissionModal" class="submission-modal-overlay">
                <div class="submission-modal">
                    <div class="submission-modal-header">
                        <h3>Sending Submission</h3>
                        <div class="submission-spinner">
                            <i class="fas fa-paper-plane"></i>
                        </div>
                    </div>
                    <div class="submission-modal-body">
                        ${fileInfo ? `<div class="file-info-container">${fileInfo}</div>` : ''}
                        <div class="progress-container">
                            <div class="progress-bar">
                                <div class="progress-fill" id="progressFill"></div>
                            </div>
                            <div class="progress-text" id="progressText">Initializing...</div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', modalHTML);
        document.body.style.overflow = 'hidden';
    }
    
    function updateModalProgress(text, percentage, isError = false) {
        const progressFill = document.getElementById('progressFill');
        const progressText = document.getElementById('progressText');
        
        if (progressFill && progressText) {
            progressFill.style.width = percentage + '%';
            progressText.textContent = text;
            
            if (isError) {
                progressFill.style.backgroundColor = '#e74c3c';
                progressText.style.color = '#e74c3c';
            } else if (percentage === 100) {
                progressFill.style.backgroundColor = '#27ae60';
                progressText.style.color = '#27ae60';
            }
        }
    }
    
    function hideSubmissionModal() {
        const modal = document.getElementById('submissionModal');
        if (modal) {
            modal.remove();
            document.body.style.overflow = '';
        }
    }
</script>
@endpush