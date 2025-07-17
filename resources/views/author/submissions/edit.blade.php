@extends('layouts.author')

@section('title', 'Edit Submission')
@section('header', 'Edit Submission')
@section('breadcrumb', 'Edit Submission #' . $submission->id)

@section('content')
@php 
    $editable = $submission->canBeEdited();
    $canRevise = $submission->canBeRevised();
@endphp

<!-- Status Alert -->
@if(!$editable && !$canRevise)
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle alert-icon"></i>
        <div>
            <strong>Submission cannot be edited:</strong>
            This submission is currently in "{{ ucfirst(str_replace('_', ' ', $submission->status)) }}" status and cannot be modified.
        </div>
    </div>
@elseif($canRevise)
    <div class="alert alert-info">
        <i class="fas fa-info-circle alert-icon"></i>
        <div>
            <strong>Revision Required:</strong>
            This submission requires revisions. Please upload your revised manuscript and response to reviewers.
        </div>
    </div>
@endif

<form method="POST" 
      action="{{ $canRevise ? route('author.submissions.revise.submit', $submission) : route('author.submissions.update', $submission) }}" 
      enctype="multipart/form-data" 
      id="editSubmissionForm">
    @csrf
    @if(!$canRevise)
        @method('PUT')
    @endif
    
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
                               value="{{ old('title', $submission->title) }}" 
                               required
                               {{ (!$editable && !$canRevise) ? 'readonly' : '' }}
                               maxlength="255">
                        @error('title')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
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
                                  {{ (!$editable && !$canRevise) ? 'readonly' : '' }}
                                  maxlength="2000">{{ old('abstract', $submission->abstract) }}</textarea>
                        @error('abstract')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="keywords" class="form-label">
                            Keywords
                        </label>
                        <input type="text" 
                               id="keywords" 
                               name="keywords" 
                               class="form-control @error('keywords') error @enderror" 
                               value="{{ old('keywords', $submission->keywords) }}"
                               {{ (!$editable && !$canRevise) ? 'readonly' : '' }}
                               placeholder="keyword1, keyword2, keyword3">
                        @error('keywords')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="category_id" class="form-label">
                            Category <span class="text-danger">*</span>
                        </label>
                        <select id="category_id" 
                                name="category_id" 
                                class="form-control @error('category_id') error @enderror" 
                                required
                                {{ (!$editable && !$canRevise) ? 'disabled' : '' }}>
                            <option value="">Select a category</option>
                            @foreach(\App\Models\Category::active()->get() as $category)
                                <option value="{{ $category->id }}" 
                                        {{ old('category_id', $submission->category_id) == $category->id ? 'selected' : '' }}>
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
                    </div>

                    <div class="form-group">
                        <label for="authors_list" class="form-label">
                            Authors List
                        </label>
                        <textarea id="authors_list" 
                                  name="authors_list" 
                                  class="form-control @error('authors_list') error @enderror" 
                                  rows="4"
                                  {{ (!$editable && !$canRevise) ? 'readonly' : '' }}
                                  maxlength="1000"
                                  placeholder="List all authors with their affiliations">{{ old('authors_list', $submission->authors_list) }}</textarea>
                        @error('authors_list')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="cover_letter" class="form-label">
                            Cover Letter
                        </label>
                        <textarea id="cover_letter" 
                                  name="cover_letter" 
                                  class="form-control @error('cover_letter') error @enderror" 
                                  rows="6"
                                  {{ (!$editable && !$canRevise) ? 'readonly' : '' }}
                                  maxlength="2000">{{ old('cover_letter', $submission->cover_letter) }}</textarea>
                        @error('cover_letter')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    @if($canRevise)
                        <div class="form-group">
                            <label for="response_to_reviewers" class="form-label">
                                Response to Reviewers <span class="text-danger">*</span>
                            </label>
                            <textarea id="response_to_reviewers" 
                                      name="response_to_reviewers" 
                                      class="form-control @error('response_to_reviewers') error @enderror" 
                                      rows="6"
                                      required
                                      maxlength="3000"
                                      placeholder="Provide a detailed response to reviewer comments">{{ old('response_to_reviewers', $submission->response_to_reviewers) }}</textarea>
                            @error('response_to_reviewers')
                                <div class="form-error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-help">Address each reviewer comment systematically</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Suggested Reviewers -->
            @if($editable || $canRevise)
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
                            <!-- Existing suggested reviewers -->
                            @if($submission->suggestedReviewers && $submission->suggestedReviewers->count() > 0)
                                @foreach($submission->suggestedReviewers as $index => $reviewer)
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
                                        
                                        <input type="hidden" name="suggested_reviewers[{{ $index }}][id]" value="{{ $reviewer->id }}">
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">First Name</label>
                                                    <input type="text" 
                                                           name="suggested_reviewers[{{ $index }}][firstname]" 
                                                           class="form-control @error('suggested_reviewers.'.$index.'.firstname') error @enderror"
                                                           value="{{ old('suggested_reviewers.'.$index.'.firstname', $reviewer->firstname) }}"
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
                                                           value="{{ old('suggested_reviewers.'.$index.'.lastname', $reviewer->lastname) }}"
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
                                                           value="{{ old('suggested_reviewers.'.$index.'.email', $reviewer->email) }}"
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
                                                           value="{{ old('suggested_reviewers.'.$index.'.affiliation', $reviewer->affiliation) }}"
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
                                                   value="{{ old('suggested_reviewers.'.$index.'.notes', $reviewer->notes) }}"
                                                   placeholder="Why this reviewer is qualified for your submission">
                                            @error('suggested_reviewers.'.$index.'.notes')
                                                <div class="form-error">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                            
                            <!-- Handle old input for validation errors -->
                            @if(old('suggested_reviewers') && !$submission->suggestedReviewers->count())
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
                        </div>
                        
                        <div class="text-center mt-3" id="add-first-reviewer" 
                             style="{{ ($submission->suggestedReviewers && $submission->suggestedReviewers->count() > 0) || old('suggested_reviewers') ? 'display: none;' : '' }}">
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
            @endif
        </div>

        <!-- Right Column - Sidebar -->
        <div class="content-right">
            <!-- File Upload Section -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cloud-upload-alt"></i>
                        File Upload
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="manuscript_file" class="form-label">
                            {{ $canRevise ? 'Revised Manuscript' : 'Manuscript File' }}
                            @if($canRevise)
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <input type="file" 
                               id="manuscript_file" 
                               name="{{ $canRevise ? 'revised_manuscript' : 'manuscript_file' }}" 
                               class="form-control @error('manuscript_file') error @enderror @error('revised_manuscript') error @enderror" 
                               accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                               data-max-size="10485760"
                               {{ (!$editable && !$canRevise) ? 'disabled' : '' }}
                               {{ $canRevise ? 'required' : '' }}>
                        @error('manuscript_file')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        @error('revised_manuscript')
                            <div class="form-error">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-help">
                            @if($canRevise)
                                Upload your revised manuscript addressing reviewer comments
                            @else
                                Leave empty to keep current file
                            @endif
                        </div>
                        <div class="file-info" id="manuscriptInfo" style="display: none;">
                            <i class="fas fa-file-pdf"></i>
                            <span class="file-name"></span>
                            <span class="file-size"></span>
                        </div>
                    </div>

                    @if($submission->manuscript_file)
                        <div class="current-file">
                            <div class="current-file-header">
                                <i class="fas fa-file-pdf"></i>
                                <span>Current manuscript:</span>
                            </div>
                            <a href="{{ asset('uploads/submissions/' . $submission->manuscript_file) }}" 
                               target="_blank" 
                               class="btn btn-outline btn-sm">
                                <i class="fas fa-download"></i>
                                Download Current
                            </a>
                        </div>
                    @endif

                    @if($submission->revised_manuscript)
                        <div class="current-file">
                            <div class="current-file-header">
                                <i class="fas fa-file-pdf text-success"></i>
                                <span>Previous revision:</span>
                            </div>
                            <a href="{{ asset('uploads/submissions/' . $submission->revised_manuscript) }}" 
                               target="_blank" 
                               class="btn btn-outline btn-sm">
                                <i class="fas fa-download"></i>
                                Download Previous
                            </a>
                        </div>
                    @endif

                    @if(!$canRevise)
                        <div class="form-group">
                            <label for="supplementary_files" class="form-label">
                                Supplementary Files
                            </label>
                            <input type="file" 
                                   id="supplementary_files" 
                                   name="supplementary_files" 
                                   class="form-control @error('supplementary_files') error @enderror" 
                                   accept=".zip,.rar,application/zip,application/x-zip-compressed,application/x-rar-compressed"
                                   data-max-size="10485760"
                                   {{ !$editable ? 'disabled' : '' }}>
                            @error('supplementary_files')
                                <div class="form-error">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-help">Leave empty to keep current file</div>
                            <div class="file-info" id="supplementaryInfo" style="display: none;">
                                <i class="fas fa-file-archive"></i>
                                <span class="file-name"></span>
                                <span class="file-size"></span>
                            </div>
                        </div>

                        @if($submission->supplementary_files)
                            <div class="current-file">
                                <div class="current-file-header">
                                    <i class="fas fa-file-archive"></i>
                                    <span>Current supplementary files:</span>
                                </div>
                                <a href="{{ asset('uploads/submissions/' . $submission->supplementary_files) }}" 
                                   target="_blank" 
                                   class="btn btn-outline btn-sm">
                                    <i class="fas fa-download"></i>
                                    Download Current
                                </a>
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Submission Status -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle"></i>
                        Submission Status
                    </h3>
                </div>
                <div class="card-body">
                    <div class="status-overview">
                        <div class="status-item">
                            <div class="status-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="status-content">
                                <div class="status-label">Status</div>
                                <div class="status-value">
                                    @php $statusBadge = $submission->getStatusBadge(); @endphp
                                    <span class="status-badge {{ str_replace('_', '-', $submission->status) }}">
                                        <i class="fas fa-circle status-icon"></i>
                                        {{ $statusBadge['text'] }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="status-item">
                            <div class="status-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="status-content">
                                <div class="status-label">Submitted</div>
                                <div class="status-value">{{ $submission->created_at->format('M d, Y') }}</div>
                            </div>
                        </div>

                        <div class="status-item">
                            <div class="status-icon">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                            <div class="status-content">
                                <div class="status-label">Days Ago</div>
                                <div class="status-value">{{ $submission->getDaysSinceSubmission() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comments Section -->
            @if($submission->reviewer_comments || $submission->editor_comments)
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-comments"></i>
                            Comments & Feedback
                        </h3>
                    </div>
                    <div class="card-body">
                        @if($submission->reviewer_comments)
                            <div class="comment-section">
                                <h4 class="comment-title">
                                    <i class="fas fa-user-graduate"></i>
                                    Reviewer Comments
                                </h4>
                                <div class="comment-content">
                                    {{ $submission->reviewer_comments }}
                                </div>
                            </div>
                        @endif
                        
                        @if($submission->editor_comments)
                            <div class="comment-section">
                                <h4 class="comment-title">
                                    <i class="fas fa-user-edit"></i>
                                    Editor Comments
                                </h4>
                                <div class="comment-content">
                                    {{ $submission->editor_comments }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Submission Status -->
            @if($submission->status === 'draft')
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-info-circle"></i>
                            Submission Status
                        </h3>
                    </div>
                    <div class="card-body">
                        @if($submission->canBeSent())
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                <strong>Ready to Send:</strong> All required fields are completed. You can now send this submission to the editorial team.
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Incomplete:</strong> Please complete all required fields before sending the submission.
                                <ul class="mt-2 mb-0">
                                    @if(empty($submission->title))<li>Article title is required</li>@endif
                                    @if(empty($submission->abstract))<li>Abstract is required</li>@endif
                                    @if(empty($submission->category_id))<li>Category selection is required</li>@endif
                                    @if(empty($submission->manuscript_file))<li>Manuscript file is required</li>@endif
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Guidelines -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-check-circle"></i>
                        {{ $canRevise ? 'Revision Guidelines' : 'Submission Guidelines' }}
                    </h3>
                </div>
                <div class="card-body">
                    <div class="guidelines-list">
                        @if($canRevise)
                            <div class="guideline-item">
                                <i class="fas fa-check-circle text-success"></i>
                                <span>Address all reviewer comments</span>
                            </div>
                            <div class="guideline-item">
                                <i class="fas fa-check-circle text-success"></i>
                                <span>Provide detailed response</span>
                            </div>
                            <div class="guideline-item">
                                <i class="fas fa-check-circle text-success"></i>
                                <span>Upload revised manuscript</span>
                            </div>
                            <div class="guideline-item">
                                <i class="fas fa-check-circle text-success"></i>
                                <span>Highlight changes made</span>
                            </div>
                        @else
                            <div class="guideline-item">
                                <i class="fas fa-check-circle text-success"></i>
                                <span>Use the journal template</span>
                            </div>
                            <div class="guideline-item">
                                <i class="fas fa-check-circle text-success"></i>
                                <span>Include all required sections</span>
                            </div>
                            <div class="guideline-item">
                                <i class="fas fa-check-circle text-success"></i>
                                <span>Check for plagiarism</span>
                            </div>
                            <div class="guideline-item">
                                <i class="fas fa-check-circle text-success"></i>
                                <span>List all co-authors</span>
                            </div>
                        @endif
                    </div>

                    <a href="{{ asset('assets/EMD_template.docx') }}" 
                       class="btn btn-outline btn-sm mt-3">
                        <i class="fas fa-download"></i>
                        Download Template
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="card">
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex gap-2">
                    <a href="{{ route('author.submissions.show', $submission) }}" class="btn btn-outline">
                        <i class="fas fa-eye"></i>
                        View Details
                    </a>
                    <a href="{{ route('author.submissions.index') }}" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i>
                        Back to List
                    </a>
                </div>
                
                @if($editable || $canRevise)
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline" onclick="saveAsDraft()">
                            <i class="fas fa-save"></i>
                            Save as Draft
                        </button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-{{ $canRevise ? 'upload' : 'save' }}"></i>
                            {{ $canRevise ? 'Submit Revision' : 'Update Submission' }}
                        </button>
                        @if($submission->canBeSent())
                            <form method="POST" action="{{ route('author.submissions.send-submission', $submission) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-success" id="sendSubmissionBtn" onclick="return confirmSendSubmission()">
                                    <i class="fas fa-paper-plane"></i>
                                    Send Submission
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</form>

@endsection

@push('styles')
<style>
    .current-file {
        background: var(--light-gray);
        padding: 1rem;
        border-radius: var(--border-radius);
        border: 1px solid var(--border-color);
        margin-top: 1rem;
    }

    .current-file-header {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: var(--medium-gray);
        margin-bottom: 0.5rem;
    }

    .status-overview {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .status-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem;
        background: var(--light-gray);
        border-radius: var(--border-radius);
        border: 1px solid var(--border-color);
    }

    .status-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--secondary-color);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .status-content {
        flex: 1;
    }

    .status-label {
        font-size: 0.75rem;
        color: var(--medium-gray);
        margin-bottom: 0.25rem;
    }

    .status-value {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--primary-color);
    }

    .comment-section {
        margin-bottom: 1.5rem;
    }

    .comment-section:last-child {
        margin-bottom: 0;
    }

    .comment-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .comment-content {
        background: var(--light-gray);
        padding: 1rem;
        border-radius: var(--border-radius);
        border: 1px solid var(--border-color);
        font-size: 0.875rem;
        line-height: 1.6;
        color: var(--dark-gray);
    }

    .guidelines-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .guideline-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: var(--dark-gray);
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

    @media (max-width: 768px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
        
        .d-flex.gap-2 {
            flex-direction: column;
            gap: 0.5rem !important;
        }
        
        .d-flex.gap-2 .btn {
            width: 100%;
        }
    }
    
    /* Send Submission button styling */
    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
        color: white;
    }
    
    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
        color: white;
    }
    
    .btn-success:focus {
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }
    
    /* Status alert styling */
    .alert ul {
        margin: 0.5rem 0 0 0;
        padding-left: 1.5rem;
    }
    
    .alert ul li {
        margin-bottom: 0.25rem;
    }
    
    .alert ul li:last-child {
        margin-bottom: 0;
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
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('editSubmissionForm');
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
                showLoading();
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
                }
            });
        }
        
        // Send submission button handling
        const sendSubmissionBtn = document.getElementById('sendSubmissionBtn');
        if (sendSubmissionBtn) {
            sendSubmissionBtn.addEventListener('click', function(e) {
                e.preventDefault(); // Prevent default form submission
                
                if (confirmSendSubmission()) {
                    showSubmissionModal();
                    submitSubmissionForm(this);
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
    
    function saveAsDraft() {
        showAlert('info', 'Save as draft feature coming soon!');
    }
    
    function confirmSendSubmission() {
        return confirm('Are you sure you want to send this submission? This action will change the status to "Submitted" and notify the editorial team.');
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
</script>

@push('scripts')
<script>
    // Suggested Reviewers Management for Edit Form
    let reviewerIndex = {{ ($submission->suggestedReviewers && $submission->suggestedReviewers->count() > 0) ? $submission->suggestedReviewers->count() : (old('suggested_reviewers') ? count(old('suggested_reviewers')) : 0) }};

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
</script>

@push('scripts')
<script>
    function submitSubmissionForm(submitButton) {
        const form = submitButton.closest('form');
        const formData = new FormData(form);
        
        // Show loading state
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        updateModalProgress('Preparing submission...', 20);
        
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            updateModalProgress('Validating submission...', 50);
            
            if (!response.ok) {
                return response.json().then(data => {
                    throw new Error(data.message || 'Server error occurred');
                });
            }
            return response.text();
        })
        .then(html => {
            updateModalProgress('Sending notifications...', 80);
            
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
            submitButton.innerHTML = '<i class="fas fa-paper-plane"></i> Send Submission';
            
            // Hide modal after showing error
            setTimeout(() => {
                hideSubmissionModal();
                showAlert('error', 'Failed to send submission: ' + error.message);
            }, 3000);
        });
    }
    
    function showSubmissionModal() {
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