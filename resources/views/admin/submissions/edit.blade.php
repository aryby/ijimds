@extends('layouts.admin')

@section('title', 'Edit Submission')

@section('header', 'Edit Submission')

@section('content')
<div class="material-dashboard">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <div>
                <h1 class="page-header-title">Edit Submission</h1>
                <p class="text-muted mb-0">{{ Str::limit($submission->title, 80) }}</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ route('admin.submissions.show', $submission->id) }}" class="material-btn material-btn-secondary">
                    <i class="material-icon">visibility</i>
                    <span>View Submission</span>
                </a>
                <button type="submit" form="editSubmissionForm" class="material-btn material-btn-primary material-btn-elevated">
                    <i class="material-icon">save</i>
                    <span>Update Submission</span>
                </button>
            </div>
        </div>
    </div>

    <form id="editSubmissionForm" action="{{ route('admin.submissions.update', $submission->id) }}" method="POST" enctype="multipart/form-data">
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
                            <span>Manuscript Details</span>
                        </div>
                    </div>
                    <div class="material-card-content">
                        <div class="material-form-grid">
                            <div class="material-form-field material-form-field-full">
                                <label for="title" class="material-form-label">Manuscript Title <span class="material-required">*</span></label>
                                <input type="text" class="material-form-input @error('title') material-form-input-error @enderror" 
                                       id="title" name="title" value="{{ old('title', $submission->title) }}" required>
                                @error('title')
                                    <div class="material-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="material-form-field material-form-field-full">
                                <label for="abstract" class="material-form-label">Abstract <span class="material-required">*</span></label>
                                <textarea class="material-form-textarea @error('abstract') material-form-input-error @enderror" 
                                          id="abstract" name="abstract" rows="4" required>{{ old('abstract', $submission->abstract) }}</textarea>
                                @error('abstract')
                                    <div class="material-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="material-form-field material-form-field-full">
                                <label for="keywords" class="material-form-label">Keywords <span class="material-required">*</span></label>
                                <input type="text" class="material-form-input @error('keywords') material-form-input-error @enderror" 
                                       id="keywords" name="keywords" value="{{ old('keywords', $submission->keywords) }}" 
                                       placeholder="e.g., artificial intelligence, machine learning, data science" required>
                                <div class="material-form-help">Separate keywords with commas</div>
                                @error('keywords')
                                    <div class="material-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="material-form-field material-form-field-full">
                                <label for="cover_letter" class="material-form-label">Cover Letter</label>
                                <textarea class="material-form-textarea @error('cover_letter') material-form-input-error @enderror" 
                                          id="cover_letter" name="cover_letter" rows="4">{{ old('cover_letter', $submission->cover_letter) }}</textarea>
                                @error('cover_letter')
                                    <div class="material-form-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Files Section -->
                <div class="material-card material-elevation-2">
                    <div class="material-card-header">
                        <div class="material-card-title">
                            <i class="material-icon">attach_file</i>
                            <span>Submission Files</span>
                        </div>
                    </div>
                    <div class="material-card-content">
                        <div class="material-form-grid">
                            @if($submission->manuscript_file)
                                <div class="material-form-field material-form-field-full">
                                    <label class="material-form-label">Current Manuscript</label>
                                    <div class="material-file-preview">
                                        <div class="material-file-preview-icon">
                                            <i class="material-icon">picture_as_pdf</i>
                                        </div>
                                        <div class="material-file-preview-content">
                                            <div class="material-file-preview-title">Current Manuscript File</div>
                                            <a href="{{ Storage::url($submission->manuscript_file) }}" 
                                               target="_blank" 
                                               class="material-btn material-btn-text">
                                                <i class="material-icon">open_in_new</i>
                                                <span>View Current File</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="material-form-field material-form-field-full">
                                <label for="manuscript_file" class="material-form-label">Update Manuscript File</label>
                                <input type="file" class="material-form-file @error('manuscript_file') material-form-input-error @enderror" 
                                       id="manuscript_file" name="manuscript_file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
                                <div class="material-form-help">Max size: 10MB. Formats: PDF, DOC, DOCX</div>
                                @error('manuscript_file')
                                    <div class="material-form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            @if($submission->supplementary_files)
                                <div class="material-form-field material-form-field-full">
                                    <label class="material-form-label">Current Supplementary Files</label>
                                    <div class="material-file-preview">
                                        <div class="material-file-preview-icon">
                                            <i class="material-icon">folder</i>
                                        </div>
                                        <div class="material-file-preview-content">
                                            <div class="material-file-preview-title">Current Supplementary Files</div>
                                            <a href="{{ Storage::url($submission->supplementary_files) }}" 
                                               target="_blank" 
                                               class="material-btn material-btn-text">
                                                <i class="material-icon">open_in_new</i>
                                                <span>View Current Files</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="material-form-field material-form-field-full">
                                <label for="supplementary_files" class="material-form-label">Update Supplementary Files</label>
                                <input type="file" class="material-form-file @error('supplementary_files') material-form-input-error @enderror" 
                                       id="supplementary_files" name="supplementary_files" accept=".pdf,.doc,.docx,.zip,.rar,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/zip,application/x-zip-compressed,application/x-rar-compressed">
                                <div class="material-form-help">Max size: 20MB. Formats: PDF, DOC, DOCX, ZIP, RAR</div>
                                @error('supplementary_files')
                                    <div class="material-form-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Review Comments -->
                <div class="material-card material-elevation-2">
                    <div class="material-card-header">
                        <div class="material-card-title">
                            <i class="material-icon">comment</i>
                            <span>Review Comments</span>
                        </div>
                    </div>
                    <div class="material-card-content">
                        <div class="material-form-row">
                            <div class="material-form-field material-form-field-half">
                                <label for="reviewer_comments" class="material-form-label">Reviewer Comments</label>
                                <textarea class="material-form-textarea @error('reviewer_comments') material-form-input-error @enderror" 
                                          id="reviewer_comments" name="reviewer_comments" rows="3">{{ old('reviewer_comments', $submission->reviewer_comments) }}</textarea>
                                @error('reviewer_comments')
                                    <div class="material-form-error">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="material-form-field material-form-field-half">
                                <label for="editor_comments" class="material-form-label">Editor Comments</label>
                                <textarea class="material-form-textarea @error('editor_comments') material-form-input-error @enderror" 
                                          id="editor_comments" name="editor_comments" rows="3">{{ old('editor_comments', $submission->editor_comments) }}</textarea>
                                @error('editor_comments')
                                    <div class="material-form-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="material-edit-sidebar">
                <!-- Submission Details -->
                <div class="material-card material-elevation-2">
                    <div class="material-card-header">
                        <div class="material-card-title">
                            <i class="material-icon">settings</i>
                            <span>Submission Details</span>
                        </div>
                    </div>
                    <div class="material-card-content">
                        <div class="material-form-field">
                            <label for="user_id" class="material-form-label">Submitter <span class="material-required">*</span></label>
                            <select class="material-form-select @error('user_id') material-form-input-error @enderror" 
                                    id="user_id" name="user_id" required>
                                <option value="">Select Submitter</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" 
                                            {{ old('user_id', $submission->user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="material-form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="material-form-field">
                            <label for="category_id" class="material-form-label">Category <span class="material-required">*</span></label>
                            <select class="material-form-select @error('category_id') material-form-input-error @enderror" 
                                    id="category_id" name="category_id" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                            {{ old('category_id', $submission->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="material-form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="material-form-field">
                            <label for="status" class="material-form-label">Status <span class="material-required">*</span></label>
                            <select class="material-form-select @error('status') material-form-input-error @enderror" 
                                    id="status" name="status" required>
                                <option value="submitted" {{ old('status', $submission->status) == 'submitted' ? 'selected' : '' }}>Submitted</option>
                                <option value="under_review" {{ old('status', $submission->status) == 'under_review' ? 'selected' : '' }}>Under Review</option>
                                <option value="accepted" {{ old('status', $submission->status) == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                <option value="rejected" {{ old('status', $submission->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                            @error('status')
                                <div class="material-form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="material-form-field">
                            <label for="submission_date" class="material-form-label">Submission Date <span class="material-required">*</span></label>
                            <input type="date" class="material-form-input @error('submission_date') material-form-input-error @enderror" 
                                   id="submission_date" name="submission_date" 
                                   value="{{ old('submission_date', $submission->submission_date->format('Y-m-d')) }}" required>
                            @error('submission_date')
                                <div class="material-form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="material-form-field">
                            <label for="review_deadline" class="material-form-label">Review Deadline</label>
                            <input type="date" class="material-form-input @error('review_deadline') material-form-input-error @enderror" 
                                   id="review_deadline" name="review_deadline" 
                                   value="{{ old('review_deadline', $submission->review_deadline ? $submission->review_deadline->format('Y-m-d') : '') }}">
                            @error('review_deadline')
                                <div class="material-form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Suggested Reviewers -->
                <div class="material-card material-elevation-2">
                    <div class="material-card-header">
                        <div class="material-card-title">
                            <i class="material-icon">people</i>
                            <span>Suggested Reviewers</span>
                        </div>
                    </div>
                    <div class="material-card-content">
                        @if($submission->suggestedReviewers && $submission->suggestedReviewers->count() > 0)
                            <div class="material-list">
                                @foreach($submission->suggestedReviewers as $reviewer)
                                    <div class="material-list-item material-elevation-1">
                                        <div class="material-list-item-content">
                                            <div class="material-list-item-primary">
                                                <div class="material-list-item-title" style="font-size: 0.85rem;">
                                                    {{ $reviewer->firstname }} {{ $reviewer->lastname }}
                                                </div>
                                                <div class="material-list-item-subtitle" style="font-size: 0.8rem;">
                                                    {{ $reviewer->email }}
                                                </div>
                                                @if($reviewer->affiliation)
                                                    <div class="material-list-item-meta">
                                                        <span class="material-chip material-chip-outlined" style="font-size: 0.65rem; padding: 0.1rem 0.3rem;">
                                                            {{ Str::limit($reviewer->affiliation, 40) }}
                                                        </span>
                                                    </div>
                                                @endif
                                                @if($reviewer->notes)
                                                    <div class="mt-2">
                                                        <small class="text-muted" style="font-size: 0.75rem; line-height: 1.4;">
                                                            <strong>Notes:</strong> {{ Str::limit($reviewer->notes, 100) }}
                                                        </small>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="material-list-item-actions">
                                                <button type="button" class="material-btn material-btn-icon" 
                                                        onclick="editReviewer({{ $reviewer->id }})" 
                                                        title="Edit Reviewer">
                                                    <i class="material-icon">edit</i>
                                                </button>
                                                <button type="button" class="material-btn material-btn-icon" 
                                                        onclick="deleteReviewer({{ $reviewer->id }})" 
                                                        title="Delete Reviewer"
                                                        style="color: var(--md-error);">
                                                    <i class="material-icon">delete</i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-3">
                                <button type="button" class="material-btn material-btn-secondary w-100" onclick="addReviewer()">
                                    <i class="material-icon">person_add</i>
                                    <span>Add Reviewer</span>
                                </button>
                            </div>
                        @else
                            <div class="material-empty-state">
                                <div class="material-empty-state-icon">
                                    <i class="material-icon">people</i>
                                </div>
                                <h3 class="material-empty-state-title">No Suggested Reviewers</h3>
                                <p class="material-empty-state-subtitle">No reviewers have been suggested for this submission</p>
                                <button type="button" class="material-btn material-btn-primary" onclick="addReviewer()">
                                    <i class="material-icon">person_add</i>
                                    <span>Add First Reviewer</span>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Submission Metadata -->
                <div class="material-card material-elevation-2">
                    <div class="material-card-header">
                        <div class="material-card-title">
                            <i class="material-icon">info</i>
                            <span>Submission Info</span>
                        </div>
                    </div>
                    <div class="material-card-content">
                        <div class="mb-3">
                            <strong style="font-size: 0.85rem;">Days Since Submission:</strong>
                            <div style="font-size: 0.85rem;">{{ $submission->getDaysSinceSubmission() }} days</div>
                        </div>
                        
                        @if($submission->getEstimatedReviewDate())
                            <div class="mb-3">
                                <strong style="font-size: 0.85rem;">Estimated Review Date:</strong>
                                <div style="font-size: 0.85rem;">{{ $submission->getEstimatedReviewDate()->format('M d, Y') }}</div>
                            </div>
                        @endif
                        
                        <div class="mb-3">
                            <strong style="font-size: 0.85rem;">Last Updated:</strong>
                            <div class="text-muted" style="font-size: 0.8rem;">{{ $submission->updated_at->format('M d, Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="material-edit-actions">
            <a href="{{ route('admin.submissions.index') }}" class="material-btn material-btn-secondary">
                <i class="material-icon">arrow_back</i>
                <span>Back to Submissions</span>
            </a>
            <div class="material-edit-actions-right">
                <a href="{{ route('admin.submissions.show', $submission->id) }}" class="material-btn material-btn-outlined">
                    <i class="material-icon">visibility</i>
                    <span>View Submission</span>
                </a>
                <button type="submit" class="material-btn material-btn-primary material-btn-elevated">
                    <i class="material-icon">save</i>
                    <span>Update Submission</span>
                </button>
            </div>
        </div>
    </form>

    <!-- Reviewer Management Section -->
    <div class="material-card material-elevation-2 mt-4">
        <div class="material-card-header">
            <div class="material-card-title">
                <i class="material-icon">assignment</i>
                <span>Reviewer Management</span>
            </div>
        </div>
        <div class="material-card-content">
            <p class="text-muted mb-4">Assign and manage reviewers for this submission. Convert suggested reviewers to actual reviewer accounts.</p>
            
            <!-- Suggested Reviewers to Assign -->
            @if($submission->suggestedReviewers && $submission->suggestedReviewers->count() > 0)
                <div class="mb-4">
                    <h6 class="fw-semibold mb-3">
                        <i class="material-icon">people</i> Suggested Reviewers to Assign
                    </h6>
                    <div class="material-list">
                        @foreach($submission->suggestedReviewers as $suggestedReviewer)
                            @php
                                $existingUser = \App\Models\User::where('email', $suggestedReviewer->email)->first();
                                $isAssigned = $existingUser && $submission->reviewers()->where('reviewer_id', $existingUser->id)->exists();
                            @endphp
                            <div class="material-list-item material-elevation-1">
                                <div class="material-list-item-content">
                                    <div class="material-list-item-primary">
                                        <div class="material-list-item-title" style="font-size: 0.85rem;">
                                            {{ $suggestedReviewer->firstname }} {{ $suggestedReviewer->lastname }}
                                        </div>
                                        <div class="material-list-item-subtitle" style="font-size: 0.8rem;">
                                            {{ $suggestedReviewer->email }}
                                        </div>
                                        @if($suggestedReviewer->affiliation)
                                            <div class="material-list-item-meta">
                                                <span class="material-chip material-chip-outlined" style="font-size: 0.65rem; padding: 0.1rem 0.3rem;">
                                                    {{ Str::limit($suggestedReviewer->affiliation, 40) }}
                                                </span>
                                            </div>
                                        @endif
                                        <div class="mt-2">
                                            @if($existingUser)
                                                @if($existingUser->role === 'reviewer')
                                                    <span class="material-chip material-chip-success" style="font-size: 0.65rem; padding: 0.1rem 0.3rem;">
                                                        <i class="material-icon" style="font-size: 0.75rem;">check_circle</i> Existing Reviewer
                                                    </span>
                                                @else
                                                    <span class="material-chip material-chip-warning" style="font-size: 0.65rem; padding: 0.1rem 0.3rem;">
                                                        <i class="material-icon" style="font-size: 0.75rem;">warning</i> User exists ({{ $existingUser->role }})
                                                    </span>
                                                @endif
                                            @else
                                                <span class="material-chip material-chip-info" style="font-size: 0.65rem; padding: 0.1rem 0.3rem;">
                                                    <i class="material-icon" style="font-size: 0.75rem;">person_add</i> New User
                                                </span>
                                            @endif
                                            
                                            @if($isAssigned)
                                                <span class="material-chip material-chip-primary" style="font-size: 0.65rem; padding: 0.1rem 0.3rem;">
                                                    <i class="material-icon" style="font-size: 0.75rem;">assignment</i> Assigned
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="material-list-item-actions">
                                        @if($existingUser && $existingUser->role === 'reviewer' && !$isAssigned)
                                            <button type="button" class="material-btn material-btn-icon" 
                                                    onclick="assignReviewer({{ $existingUser->id }}, '{{ $suggestedReviewer->firstname }} {{ $suggestedReviewer->lastname }}')" 
                                                    title="Assign Reviewer">
                                                <i class="material-icon">assignment</i>
                                            </button>
                                        @elseif(!$existingUser)
                                            <button type="button" class="material-btn material-btn-icon" 
                                                    onclick="createAndAssignReviewer({{ $suggestedReviewer->id }})" 
                                                    title="Create & Assign Reviewer">
                                                <i class="material-icon">person_add</i>
                                            </button>
                                        @elseif($isAssigned)
                                            <button type="button" class="material-btn material-btn-icon" 
                                                    onclick="unassignReviewer({{ $existingUser->id }})" 
                                                    title="Unassign Reviewer"
                                                    style="color: var(--md-error);">
                                                <i class="material-icon">assignment_return</i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="material-empty-state">
                    <div class="material-empty-state-icon">
                        <i class="material-icon">people</i>
                    </div>
                    <h3 class="material-empty-state-title">No Suggested Reviewers</h3>
                    <p class="material-empty-state-subtitle">Add suggested reviewers first to assign them to this submission</p>
                </div>
            @endif

            <!-- Currently Assigned Reviewers -->
            @if($submission->reviewers && $submission->reviewers->count() > 0)
                <div class="mb-4">
                    <h6 class="fw-semibold mb-3">
                        <i class="material-icon">assignment_ind</i> Currently Assigned Reviewers
                    </h6>
                    <div class="material-list">
                        @foreach($submission->reviewers as $reviewer)
                            @php
                                $assignment = $submission->reviewerAssignments()->where('reviewer_id', $reviewer->id)->first();
                            @endphp
                            <div class="material-list-item material-elevation-1">
                                <div class="material-list-item-content">
                                    <div class="material-list-item-primary">
                                        <div class="material-list-item-title" style="font-size: 0.85rem;">
                                            {{ $reviewer->name }}
                                        </div>
                                        <div class="material-list-item-subtitle" style="font-size: 0.8rem;">
                                            {{ $reviewer->email }}
                                        </div>
                                        <div class="mt-2">
                                            <span class="material-chip material-chip-primary" style="font-size: 0.65rem; padding: 0.1rem 0.3rem;">
                                                <i class="material-icon" style="font-size: 0.75rem;">assignment</i> Assigned
                                            </span>
                                            @if($assignment)
                                                <span class="material-chip material-chip-outlined" style="font-size: 0.65rem; padding: 0.1rem 0.3rem;">
                                                    Invited: {{ $assignment->invited_at ? $assignment->invited_at->format('M d, Y') : 'N/A' }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="material-list-item-actions">
                                        <button type="button" class="material-btn material-btn-icon" 
                                                onclick="unassignReviewer({{ $reviewer->id }})" 
                                                title="Unassign Reviewer"
                                                style="color: var(--md-error);">
                                            <i class="material-icon">assignment_return</i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Bulk Actions -->
            @if($submission->suggestedReviewers && $submission->suggestedReviewers->count() > 0)
                <div class="mt-4 pt-3 border-top">
                    <h6 class="fw-semibold mb-3">Bulk Actions</h6>
                    
                    <!-- Select Specific Reviewers -->
                    <div class="mb-4">
                        <label class="material-form-label">Select Specific Reviewers to Assign</label>
                        <div class="material-select-container">
                            <select id="bulkReviewerSelect" class="material-form-select" multiple style="min-height: 120px;">
                                <!-- Suggested Reviewers Section -->
                                @if($submission->suggestedReviewers && $submission->suggestedReviewers->count() > 0)
                                    <optgroup label="Suggested Reviewers">
                                        @foreach($submission->suggestedReviewers as $suggestedReviewer)
                                            @php
                                                $existingUser = \App\Models\User::where('email', $suggestedReviewer->email)->first();
                                                $isAssigned = $existingUser && $submission->reviewers()->where('reviewer_id', $existingUser->id)->exists();
                                            @endphp
                                            <option value="suggested_{{ $suggestedReviewer->id }}" 
                                                    data-email="{{ $suggestedReviewer->email }}"
                                                    data-name="{{ $suggestedReviewer->firstname }} {{ $suggestedReviewer->lastname }}"
                                                    data-affiliation="{{ $suggestedReviewer->affiliation }}"
                                                    data-existing="{{ $existingUser ? 'true' : 'false' }}"
                                                    data-role="{{ $existingUser ? $existingUser->role : '' }}"
                                                    data-assigned="{{ $isAssigned ? 'true' : 'false' }}"
                                                    data-type="suggested"
                                                    {{ $isAssigned ? 'disabled' : '' }}>
                                                {{ $suggestedReviewer->firstname }} {{ $suggestedReviewer->lastname }} 
                                                ({{ $suggestedReviewer->email }})
                                                @if($existingUser)
                                                    - {{ $existingUser->role === 'reviewer' ? 'Existing Reviewer' : 'User exists (' . $existingUser->role . ')' }}
                                                @else
                                                    - New User
                                                @endif
                                                @if($isAssigned)
                                                    - Already Assigned
                                                @endif
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif

                                <!-- All Available Reviewers Section -->
                                @php
                                    $allReviewers = \App\Models\User::where('role', 'reviewer')->orderBy('name')->get();
                                @endphp
                                @if($allReviewers->count() > 0)
                                    <optgroup label="All Available Reviewers">
                                        @foreach($allReviewers as $reviewer)
                                            @php
                                                $isAssigned = $submission->reviewers()->where('reviewer_id', $reviewer->id)->exists();
                                                $isSuggested = $submission->suggestedReviewers->where('email', $reviewer->email)->count() > 0;
                                            @endphp
                                            <option value="user_{{ $reviewer->id }}" 
                                                    data-email="{{ $reviewer->email }}"
                                                    data-name="{{ $reviewer->name }}"
                                                    data-affiliation=""
                                                    data-existing="true"
                                                    data-role="reviewer"
                                                    data-assigned="{{ $isAssigned ? 'true' : 'false' }}"
                                                    data-type="user"
                                                    {{ $isAssigned ? 'disabled' : '' }}
                                                    style="{{ $isSuggested ? 'font-style: italic;' : '' }}">
                                                {{ $reviewer->name }} ({{ $reviewer->email }})
                                                @if($isSuggested)
                                                    - Also in Suggested Reviewers
                                                @endif
                                                @if($isAssigned)
                                                    - Already Assigned
                                                @endif
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            </select>
                            <div class="material-form-help">Hold Ctrl/Cmd to select multiple reviewers. Already assigned reviewers are disabled. Suggested reviewers will create new accounts if they don't exist.</div>
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="button" class="material-btn material-btn-primary" onclick="assignSelectedReviewers()">
                                <i class="material-icon">assignment</i>
                                <span>Assign Selected Reviewers</span>
                            </button>
                            <button type="button" class="material-btn material-btn-secondary" onclick="clearSelection()">
                                <i class="material-icon">clear</i>
                                <span>Clear Selection</span>
                            </button>
                        </div>
                    </div>

                    <!-- All Reviewers Actions -->
                    <div class="d-flex gap-2">
                        <button type="button" class="material-btn material-btn-primary" onclick="assignAllReviewers()">
                            <i class="material-icon">assignment</i>
                            <span>Assign All Suggested Reviewers</span>
                        </button>
                        <button type="button" class="material-btn material-btn-secondary" onclick="sendInvitations()">
                            <i class="material-icon">mail</i>
                            <span>Send Invitation Emails</span>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Add/Edit Reviewer Modal -->
<div class="modal fade" id="reviewerModal" tabindex="-1" aria-labelledby="reviewerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="reviewerForm" enctype="multipart/form-data" style="padding: 0 1.5rem 1.5rem 1.5rem;">
                <div class="modal-header">
                    <h5 class="modal-title" id="reviewerModalLabel">
                        <i class="material-icon">person_add</i> 
                        <span id="modalTitle">Add Suggested Reviewer</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="material-form-grid" style="max-width: 340px; margin: 0 auto;">
                        <input type="hidden" id="reviewer_id" name="reviewer_id">
                        
                        <div class="material-form-field">
                            <label for="reviewer_firstname" class="material-form-label">First Name <span class="material-required">*</span></label>
                            <input type="text" class="material-form-input" id="reviewer_firstname" name="firstname" required style="max-width: 320px;">
                        </div>
                        
                        <div class="material-form-field">
                            <label for="reviewer_lastname" class="material-form-label">Last Name <span class="material-required">*</span></label>
                            <input type="text" class="material-form-input" id="reviewer_lastname" name="lastname" required style="max-width: 320px;">
                        </div>
                        
                        <div class="material-form-field">
                            <label for="reviewer_email" class="material-form-label">Email <span class="material-required">*</span></label>
                            <input type="email" class="material-form-input" id="reviewer_email" name="email" required style="max-width: 320px;">
                        </div>
                        
                        <div class="material-form-field">
                            <label for="reviewer_affiliation" class="material-form-label">Affiliation</label>
                            <input type="text" class="material-form-input" id="reviewer_affiliation" name="affiliation" style="max-width: 320px;">
                        </div>
                        
                        <div class="material-form-field">
                            <label for="reviewer_notes" class="material-form-label">Notes</label>
                            <textarea class="material-form-input" id="reviewer_notes" name="notes" rows="3" style="max-width: 320px;"></textarea>
                        </div>
                        
                        <div id="reviewerError" class="alert alert-danger d-none" style="max-width: 320px;"></div>
                    </div>
                </div>
                <div class="modal-footer" style="max-width: 340px; margin: 0 auto;">
                    <button type="button" class="material-btn material-btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="material-btn material-btn-primary">
                        <span id="submitButtonText">Add Reviewer</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteReviewerModal" tabindex="-1" aria-labelledby="deleteReviewerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteReviewerModalLabel">
                    <i class="material-icon">delete</i> Delete Suggested Reviewer
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this suggested reviewer?</p>
                <p class="text-muted">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="material-btn material-btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="material-btn material-btn-error" id="confirmDeleteReviewer">Delete Reviewer</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let reviewerModal = new bootstrap.Modal(document.getElementById('reviewerModal'));
    let deleteReviewerModal = new bootstrap.Modal(document.getElementById('deleteReviewerModal'));
    let currentReviewerId = null;

    // Add Reviewer
    window.addReviewer = function() {
        document.getElementById('modalTitle').textContent = 'Add Suggested Reviewer';
        document.getElementById('submitButtonText').textContent = 'Add Reviewer';
        document.getElementById('reviewerForm').reset();
        document.getElementById('reviewer_id').value = '';
        document.getElementById('reviewerError').classList.add('d-none');
        currentReviewerId = null;
        reviewerModal.show();
    };

    // Edit Reviewer
    window.editReviewer = function(reviewerId) {
        // Fetch reviewer data and populate form
        fetch(`/admin/submissions/{{ $submission->id }}/suggested-reviewers/${reviewerId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('modalTitle').textContent = 'Edit Suggested Reviewer';
                    document.getElementById('submitButtonText').textContent = 'Update Reviewer';
                    document.getElementById('reviewer_id').value = reviewerId;
                    document.getElementById('reviewer_firstname').value = data.reviewer.firstname;
                    document.getElementById('reviewer_lastname').value = data.reviewer.lastname;
                    document.getElementById('reviewer_email').value = data.reviewer.email;
                    document.getElementById('reviewer_affiliation').value = data.reviewer.affiliation || '';
                    document.getElementById('reviewer_notes').value = data.reviewer.notes || '';
                    document.getElementById('reviewerError').classList.add('d-none');
                    currentReviewerId = reviewerId;
                    reviewerModal.show();
                }
            })
            .catch(err => {
                console.error('Error fetching reviewer data:', err);
            });
    };

    // Delete Reviewer
    window.deleteReviewer = function(reviewerId) {
        currentReviewerId = reviewerId;
        deleteReviewerModal.show();
    };

    // Handle reviewer form submission
    document.getElementById('reviewerForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        
        const url = currentReviewerId 
            ? `/admin/submissions/{{ $submission->id }}/suggested-reviewers/${currentReviewerId}`
            : `/admin/submissions/{{ $submission->id }}/suggested-reviewers`;
        
        const method = currentReviewerId ? 'PUT' : 'POST';
        
        fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                reviewerModal.hide();
                location.reload(); // Refresh to show updated data
            } else {
                document.getElementById('reviewerError').textContent = data.message || 'Failed to save reviewer.';
                document.getElementById('reviewerError').classList.remove('d-none');
            }
        })
        .catch(err => {
            document.getElementById('reviewerError').textContent = 'Failed to save reviewer.';
            document.getElementById('reviewerError').classList.remove('d-none');
        });
    });

    // Handle delete confirmation
    document.getElementById('confirmDeleteReviewer').addEventListener('click', function() {
        if (currentReviewerId) {
            fetch(`/admin/submissions/{{ $submission->id }}/suggested-reviewers/${currentReviewerId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    deleteReviewerModal.hide();
                    location.reload(); // Refresh to show updated data
                }
            })
            .catch(err => {
                console.error('Error deleting reviewer:', err);
            });
        }
    });

    // Reviewer Management Functions
    window.assignReviewer = function(userId, reviewerName) {
        if (confirm(`Assign ${reviewerName} as a reviewer for this submission?`)) {
            fetch(`/admin/submissions/{{ $submission->id }}/assign-reviewer`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ user_id: userId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message || 'Reviewer assigned successfully and invitation email sent.');
                    location.reload();
                } else {
                    alert(data.message || 'Failed to assign reviewer.');
                }
            })
            .catch(err => {
                console.error('Error assigning reviewer:', err);
                alert('Failed to assign reviewer.');
            });
        }
    };

    window.createAndAssignReviewer = function(suggestedReviewerId) {
        if (confirm('Create a new reviewer account and assign them to this submission?')) {
            fetch(`/admin/submissions/{{ $submission->id }}/create-and-assign-reviewer`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ suggested_reviewer_id: suggestedReviewerId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`Reviewer account created successfully!\n\nEmail: ${data.email}\nPassword: ${data.password}\n\nInvitation email has been sent to the reviewer.`);
                    location.reload();
                } else {
                    alert(data.message || 'Failed to create and assign reviewer.');
                }
            })
            .catch(err => {
                console.error('Error creating reviewer:', err);
                alert('Failed to create and assign reviewer.');
            });
        }
    };

    window.unassignReviewer = function(userId) {
        if (confirm('Unassign this reviewer from the submission?')) {
            fetch(`/admin/submissions/{{ $submission->id }}/unassign-reviewer`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ user_id: userId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Failed to unassign reviewer.');
                }
            })
            .catch(err => {
                console.error('Error unassigning reviewer:', err);
                alert('Failed to unassign reviewer.');
            });
        }
    };

    window.assignAllReviewers = function() {
        if (confirm('Assign all suggested reviewers to this submission? This will create new accounts for reviewers who don\'t exist yet.')) {
            fetch(`/admin/submissions/{{ $submission->id }}/assign-all-reviewers`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.created_accounts && data.created_accounts.length > 0) {
                        let message = 'Reviewers assigned successfully!\n\nNew accounts created:\n';
                        data.created_accounts.forEach(account => {
                            message += `Email: ${account.email}, Password: ${account.password}\n`;
                        });
                        message += '\nInvitation emails have been sent to all assigned reviewers.';
                        alert(message);
                    } else {
                        alert('All reviewers assigned successfully and invitation emails sent!');
                    }
                    location.reload();
                } else {
                    alert(data.message || 'Failed to assign all reviewers.');
                }
            })
            .catch(err => {
                console.error('Error assigning all reviewers:', err);
                alert('Failed to assign all reviewers.');
            });
        }
    };

    window.sendInvitations = function() {
        if (confirm('Send invitation emails to all assigned reviewers?')) {
            fetch(`/admin/submissions/{{ $submission->id }}/send-invitations`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`Invitation emails sent to ${data.sent_count} reviewers.`);
                } else {
                    alert(data.message || 'Failed to send invitations.');
                }
            })
            .catch(err => {
                console.error('Error sending invitations:', err);
                alert('Failed to send invitations.');
            });
        }
    };

    // Bulk Selection Functions
    window.assignSelectedReviewers = function() {
        const select = document.getElementById('bulkReviewerSelect');
        const selectedOptions = Array.from(select.selectedOptions);
        
        if (selectedOptions.length === 0) {
            alert('Please select at least one reviewer to assign.');
            return;
        }

        const selectedReviewers = selectedOptions.map(option => ({
            id: option.value,
            name: option.dataset.name,
            email: option.dataset.email,
            existing: option.dataset.existing === 'true',
            role: option.dataset.role,
            type: option.dataset.type
        }));

        const reviewerNames = selectedReviewers.map(r => r.name).join(', ');
        if (confirm(`Assign the following reviewers to this submission?\n\n${reviewerNames}`)) {
            fetch(`/admin/submissions/{{ $submission->id }}/assign-selected-reviewers`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ 
                    selected_reviewers: selectedReviewers
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.created_accounts && data.created_accounts.length > 0) {
                        let message = 'Reviewers assigned successfully!\n\nNew accounts created:\n';
                        data.created_accounts.forEach(account => {
                            message += `Email: ${account.email}, Password: ${account.password}\n`;
                        });
                        message += '\nInvitation emails have been sent to all assigned reviewers.';
                        alert(message);
                    } else {
                        alert('Selected reviewers assigned successfully and invitation emails sent!');
                    }
                    location.reload();
                } else {
                    alert(data.message || 'Failed to assign selected reviewers.');
                }
            })
            .catch(err => {
                console.error('Error assigning selected reviewers:', err);
                alert('Failed to assign selected reviewers.');
            });
        }
    };

    window.clearSelection = function() {
        const select = document.getElementById('bulkReviewerSelect');
        Array.from(select.options).forEach(option => {
            option.selected = false;
        });
    };

    // Add search functionality to the select
    document.addEventListener('DOMContentLoaded', function() {
        const select = document.getElementById('bulkReviewerSelect');
        if (select) {
            // Create search input
            const searchContainer = document.createElement('div');
            searchContainer.className = 'material-search-container mb-2';
            searchContainer.innerHTML = `
                <input type="text" id="reviewerSearch" class="material-form-input" 
                       placeholder="Search reviewers..." style="width: 100%;">
            `;
            select.parentNode.insertBefore(searchContainer, select);

            const searchInput = document.getElementById('reviewerSearch');
            
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                Array.from(select.options).forEach(option => {
                    const text = option.text.toLowerCase();
                    if (text.includes(searchTerm)) {
                        option.style.display = '';
                    } else {
                        option.style.display = 'none';
                    }
                });
            });

            // Clear search when selection is cleared
            window.clearSelection = function() {
                const select = document.getElementById('bulkReviewerSelect');
                Array.from(select.options).forEach(option => {
                    option.selected = false;
                });
                document.getElementById('reviewerSearch').value = '';
                Array.from(select.options).forEach(option => {
                    option.style.display = '';
                });
            };
        }
    });
});
</script>

<style>
/* Material list adjustments for suggested reviewers */
.material-list-item {
    padding: 0.75rem;
    margin-bottom: 0.5rem;
}

.material-list-item-title {
    font-size: 0.85rem !important;
    font-weight: 600;
}

.material-list-item-subtitle {
    font-size: 0.8rem !important;
    color: var(--md-text-secondary);
}

/* Bulk selection styles */
.material-select-container {
    position: relative;
}

.material-search-container {
    position: relative;
}

.material-search-container input {
    padding-left: 2.5rem;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23666' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: 0.75rem center;
    background-size: 1rem;
}

#bulkReviewerSelect {
    border: 1px solid var(--md-secondary-light);
    border-radius: var(--md-radius-md);
    padding: 0.5rem;
    font-size: var(--md-font-size-small);
    background: var(--md-surface);
    color: var(--md-text-primary);
    transition: all var(--md-transition-fast);
}

#bulkReviewerSelect:focus {
    outline: none;
    border-color: var(--md-primary);
    box-shadow: 0 0 0 3px rgba(25, 118, 210, 0.1);
}

#bulkReviewerSelect option {
    padding: 0.5rem;
    border-bottom: 1px solid var(--md-surface-container-high);
}

#bulkReviewerSelect option:disabled {
    color: var(--md-text-disabled);
    background-color: var(--md-surface-variant);
}

#bulkReviewerSelect option:checked {
    background-color: var(--md-primary);
    color: var(--md-text-on-primary);
}

/* Responsive adjustments for bulk selection */
@media (max-width: 768px) {
    .material-select-container {
        margin-bottom: 1rem;
    }
    
    #bulkReviewerSelect {
        min-height: 100px;
    }
}

.material-list-item-meta {
    margin-top: 0.5rem;
}

.material-list-item-actions {
    display: flex;
    gap: 0.25rem;
    opacity: 0.7;
    transition: opacity var(--md-transition-fast);
}

.material-list-item:hover .material-list-item-actions {
    opacity: 1;
}

/* Material chip adjustments */
.material-chip {
    font-size: 0.75rem !important;
    padding: 0.2rem 0.5rem !important;
    border-radius: 12px !important;
}

/* Card header adjustments */
.material-card-header {
    padding: 0.75rem 1rem;
}

.material-card-title {
    font-size: 0.95rem;
}

/* Content padding adjustments */
.material-card-content {
    padding: 1rem;
}

/* Responsive adjustments */
@media (max-width: 1200px) {
    .material-edit-grid {
        grid-template-columns: 1fr;
    }
    
    .material-edit-sidebar {
        order: -1;
    }
}

@media (max-width: 768px) {
    .material-edit-page {
        padding: var(--md-spacing-md);
    }
    
    .material-page-header-content {
        flex-direction: column;
        gap: var(--md-spacing-md);
        text-align: center;
    }
    
    .material-page-header-actions {
        width: 100%;
        justify-content: center;
    }
    
    .material-form-row {
        flex-direction: column;
    }
    
    .material-form-field-half {
        width: 100%;
    }
    
    .material-edit-actions {
        flex-direction: column;
        gap: var(--md-spacing-md);
    }
    
    .material-edit-actions-right {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endsection 