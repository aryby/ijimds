@extends('layouts.admin')

@section('title', 'Edit Submission')

@section('header', 'Edit Submission')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="h3 mb-1">Edit Submission</h1>
                            <p class="text-muted mb-0">{{ Str::limit($submission->title, 80) }}</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.submissions.show', $submission->id) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <button type="submit" form="editSubmissionForm" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Left Column - Main Form -->
        <div class="col-lg-8">
            <!-- Submission Form -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-file-alt"></i> Submission Details</h5>
                </div>
                <div class="card-body">
                    <form id="editSubmissionForm" action="{{ route('admin.submissions.update', $submission->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title', $submission->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Abstract -->
                        <div class="mb-3">
                            <label for="abstract" class="form-label">Abstract <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('abstract') is-invalid @enderror" 
                                      id="abstract" name="abstract" rows="4" required>{{ old('abstract', $submission->abstract) }}</textarea>
                            @error('abstract')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Keywords -->
                        <div class="mb-3">
                            <label for="keywords" class="form-label">Keywords</label>
                            <input type="text" class="form-control @error('keywords') is-invalid @enderror" 
                                   id="keywords" name="keywords" value="{{ old('keywords', $submission->keywords) }}" 
                                   placeholder="e.g., artificial intelligence, machine learning, data science">
                            <div class="form-text">Separate keywords with commas</div>
                            @error('keywords')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Files Section -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="manuscript_file" class="form-label">Manuscript File</label>
                                    @if($submission->manuscript_file)
                                        <div class="alert alert-info">
                                            <i class="fas fa-file-pdf"></i> Current file available
                                            <a href="{{ Storage::url($submission->manuscript_file) }}" target="_blank" class="btn btn-sm btn-outline-primary ms-2">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        </div>
                                    @endif
                                    <input type="file" class="form-control @error('manuscript_file') is-invalid @enderror" 
                                           id="manuscript_file" name="manuscript_file" accept=".pdf,.doc,.docx">
                                    <div class="form-text">Upload new file to replace current one. Max size: 10MB</div>
                                    @error('manuscript_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="supplementary_files" class="form-label">Supplementary Files</label>
                                    @if($submission->supplementary_files)
                                        <div class="alert alert-info">
                                            <i class="fas fa-file-archive"></i> Current files available
                                            <a href="{{ Storage::url($submission->supplementary_files) }}" target="_blank" class="btn btn-sm btn-outline-primary ms-2">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        </div>
                                    @endif
                                    <input type="file" class="form-control @error('supplementary_files') is-invalid @enderror" 
                                           id="supplementary_files" name="supplementary_files" accept=".pdf,.doc,.docx,.zip,.rar">
                                    <div class="form-text">Upload new files to replace current ones. Max size: 20MB</div>
                                    @error('supplementary_files')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Comments -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="reviewer_comments" class="form-label">Reviewer Comments</label>
                                    <textarea class="form-control @error('reviewer_comments') is-invalid @enderror" 
                                              id="reviewer_comments" name="reviewer_comments" rows="3">{{ old('reviewer_comments', $submission->reviewer_comments) }}</textarea>
                                    @error('reviewer_comments')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editor_comments" class="form-label">Editor Comments</label>
                                    <textarea class="form-control @error('editor_comments') is-invalid @enderror" 
                                              id="editor_comments" name="editor_comments" rows="3">{{ old('editor_comments', $submission->editor_comments) }}</textarea>
                                    @error('editor_comments')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Cover Letter -->
                        <div class="mb-3">
                            <label for="cover_letter" class="form-label">Cover Letter</label>
                            <textarea class="form-control @error('cover_letter') is-invalid @enderror" 
                                      id="cover_letter" name="cover_letter" rows="4">{{ old('cover_letter', $submission->cover_letter) }}</textarea>
                            @error('cover_letter')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </form>
                </div>
            </div>

            <!-- Corrections Historic Section -->
            @if($submission->corrections && $submission->corrections->count() > 0)
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-history text-primary"></i> 
                        Corrections Historic ({{ $submission->corrections->count() }} {{ Str::plural('version', $submission->corrections->count()) }})
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">View and manage all correction versions submitted by the author.</p>
                    
                    @foreach($submission->corrections->sortByDesc('version_number') as $correction)
                        <div class="border rounded p-4 mb-4 bg-light">
                            <!-- Correction Header -->
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h6 class="text-primary mb-1">
                                        <i class="fas fa-edit"></i> Version {{ $correction->version_number }}
                                    </h6>
                                    <div class="text-muted small">
                                        <i class="fas fa-user"></i> {{ $correction->user->name }} • 
                                        <i class="fas fa-clock"></i> {{ $correction->created_at->format('M d, Y H:i') }}
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="viewCorrectionDetails({{ $correction->id }})">
                                        <i class="fas fa-eye"></i> View Details
                                    </button>
                                    @if($correction->reviewerComments->where('status', 'invited')->count() > 0)
                                    <button type="button" class="btn btn-sm btn-warning" onclick="sendAllCorrectionReminders({{ $correction->id }})">
                                        <i class="fas fa-bell"></i> Send Reminders
                                    </button>
                                    @endif
                                    @if($correction->reviewerComments->where('status', 'completed')->count() === $correction->reviewerComments->count() && $correction->reviewerComments->count() > 0)
                                    <button type="button" class="btn btn-sm btn-success" onclick="markCorrectionComplete({{ $correction->id }})">
                                        <i class="fas fa-check-circle"></i> Mark Complete
                                    </button>
                                    @endif
                                </div>
                            </div>

                            <!-- Correction Content -->
                            <div class="row">
                                <!-- Change Summary -->
                                <div class="col-md-6 mb-3">
                                    <h6><i class="fas fa-list"></i> Summary of Changes</h6>
                                    <div class="bg-white p-3 rounded border">
                                        {!! nl2br(e($correction->change_summary)) !!}
                                    </div>
                                </div>

                                <!-- Response to Reviewers -->
                                <div class="col-md-6 mb-3">
                                    <h6><i class="fas fa-reply"></i> Response to Reviewers</h6>
                                    <div class="bg-white p-3 rounded border">
                                        {!! nl2br(e($correction->response_to_reviewers)) !!}
                                    </div>
                                </div>
                            </div>

                            <!-- Manuscript File -->
                            @if($correction->manuscript_file)
                            <div class="mb-3">
                                <h6><i class="fas fa-file-pdf"></i> Corrected Manuscript</h6>
                                <div class="d-flex align-items-center bg-white p-3 rounded border">
                                    <i class="fas fa-file-pdf text-danger fs-3 me-3"></i>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">Corrected_Manuscript_V{{ $correction->version_number }}.pdf</div>
                                        <div class="text-muted small">{{ $correction->created_at->format('M d, Y') }}</div>
                                    </div>
                                    <a href="{{ Storage::url($correction->manuscript_file) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                </div>
                            </div>
                            @endif

                            <!-- Reviewer Comments -->
                            @if($correction->reviewerComments && $correction->reviewerComments->count() > 0)
                            <div class="mb-3">
                                <h6><i class="fas fa-comments"></i> Reviewer Comments</h6>
                                @foreach($correction->reviewerComments as $reviewerComment)
                                    <div class="bg-white border rounded p-3 mb-2">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <strong>{{ $reviewerComment->reviewer->name }}</strong>
                                                <span class="badge 
                                                    @if($reviewerComment->status === 'completed') bg-success
                                                    @elseif($reviewerComment->status === 'agreed') bg-primary
                                                    @else bg-warning @endif ms-2">
                                                    {{ ucfirst($reviewerComment->status) }}
                                                </span>
                                            </div>
                                            <div class="d-flex gap-2">
                                                @if($reviewerComment->reviewed_at)
                                                    <small class="text-muted">{{ $reviewerComment->reviewed_at->format('M d, Y') }}</small>
                                                @endif
                                                @if($reviewerComment->status !== 'completed')
                                                    <button type="button" class="btn btn-sm btn-outline-warning" onclick="sendCorrectionReminder({{ $reviewerComment->id }})">
                                                        <i class="fas fa-bell"></i> Remind
                                                    </button>
                                                @endif
                                            </div>
                                        </div>

                                        @if($reviewerComment->status === 'completed')
                                            @if($reviewerComment->recommendation)
                                            <div class="mb-2">
                                                <strong>Recommendation:</strong> 
                                                <span class="badge 
                                                    @if($reviewerComment->recommendation === 'accept') bg-success
                                                    @elseif($reviewerComment->recommendation === 'minor_revision') bg-warning
                                                    @elseif($reviewerComment->recommendation === 'major_revision') bg-danger
                                                    @else bg-secondary @endif">
                                                    {{ ucwords(str_replace('_', ' ', $reviewerComment->recommendation)) }}
                                                </span>
                                            </div>
                                            @endif

                                            @if($reviewerComment->reviewer_comments)
                                            <div>
                                                <strong>Comments:</strong>
                                                <div class="mt-2 p-2 bg-light rounded">
                                                    {!! nl2br(e($reviewerComment->reviewer_comments)) !!}
                                                </div>
                                            </div>
                                            @endif
                                        @else
                                            <div class="text-muted">
                                                <i class="fas fa-clock"></i> Review pending
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            @else
            <!-- No Corrections Message -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-history text-muted"></i> Corrections Historic</h5>
                </div>
                <div class="card-body text-center py-5">
                    <i class="fas fa-history text-muted" style="font-size: 3rem;"></i>
                    <h5 class="text-muted mt-3">No Corrections Yet</h5>
                    <p class="text-muted">No correction versions have been submitted for this manuscript.</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column - Sidebar -->
        <div class="col-lg-4">
            <!-- Submission Info -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Submission Info</h6>
                </div>
                <div class="card-body">
                    <!-- Submitter -->
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Submitter <span class="text-danger">*</span></label>
                        <select class="form-select @error('user_id') is-invalid @enderror" 
                                id="user_id" name="user_id" form="editSubmissionForm" required>
                            <option value="">Select Submitter</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" 
                                        {{ old('user_id', $submission->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                        <select class="form-select @error('category_id') is-invalid @enderror" 
                                id="category_id" name="category_id" form="editSubmissionForm" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ old('category_id', $submission->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status" form="editSubmissionForm" required>
                            <option value="submitted" {{ old('status', $submission->status) == 'submitted' ? 'selected' : '' }}>Submitted</option>
                            <option value="under_review" {{ old('status', $submission->status) == 'under_review' ? 'selected' : '' }}>Under Review</option>
                            <option value="accepted" {{ old('status', $submission->status) == 'accepted' ? 'selected' : '' }}>Accepted</option>
                            <option value="rejected" {{ old('status', $submission->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Dates -->
                    <div class="mb-3">
                        <label for="submission_date" class="form-label">Submission Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('submission_date') is-invalid @enderror" 
                               id="submission_date" name="submission_date" form="editSubmissionForm"
                               value="{{ old('submission_date', $submission->submission_date->format('Y-m-d')) }}" required>
                        @error('submission_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="review_deadline" class="form-label">Review Deadline</label>
                        <input type="date" class="form-control @error('review_deadline') is-invalid @enderror" 
                               id="review_deadline" name="review_deadline" form="editSubmissionForm"
                               value="{{ old('review_deadline', $submission->review_deadline ? $submission->review_deadline->format('Y-m-d') : '') }}">
                        @error('review_deadline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Reviewer Comments -->
            @if($submission->reviewerAssignments && $submission->reviewerAssignments->count())
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-comments"></i> Current Reviews</h6>
                </div>
                <div class="card-body">
                    @foreach($submission->reviewerAssignments as $assignment)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <strong>{{ $assignment->reviewer ? $assignment->reviewer->name : 'Reviewer' }}</strong>
                                <span class="badge bg-{{ $assignment->status === 'completed' ? 'success' : 'warning' }}">
                                    {{ ucfirst(str_replace('_', ' ', $assignment->status)) }}
                                </span>
                            </div>
                            @if($assignment->reviewed_at)
                                <small class="text-muted d-block mb-2">Reviewed: {{ $assignment->reviewed_at->format('M d, Y') }}</small>
                            @endif
                            @if($assignment->reviewer_comments)
                                <div class="small bg-light p-2 rounded">
                                    {!! nl2br(e(Str::limit($assignment->reviewer_comments, 150))) !!}
                                </div>
                            @endif
                            @if($assignment->recommendation)
                                <div class="mt-2">
                                    <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $assignment->recommendation)) }}</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Suggested Reviewers -->
            @if($submission->suggestedReviewers && $submission->suggestedReviewers->count() > 0)
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="fas fa-user-friends"></i> Suggested Reviewers</h6>
                    <span class="badge bg-info">{{ $submission->suggestedReviewers->count() }}</span>
                </div>
                <div class="card-body">
                    @foreach($submission->suggestedReviewers as $reviewer)
                        @php
                            // Check if this suggested reviewer is already assigned
                            $existingUser = \App\Models\User::where('email', $reviewer->email)->first();
                            $isAssigned = false;
                            $assignmentId = null;
                            if ($existingUser) {
                                $assignment = $submission->reviewerAssignments()->where('reviewer_id', $existingUser->id)->first();
                                $isAssigned = $assignment !== null;
                                $assignmentId = $assignment ? $assignment->id : null;
                            }
                        @endphp
                        <div class="suggested-reviewer-item border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <strong>{{ $reviewer->firstname }} {{ $reviewer->lastname }}</strong>
                                        @if($isAssigned)
                                            <span class="badge bg-success">
                                                <i class="fas fa-check"></i> Assigned
                                            </span>
                                        @elseif($existingUser)
                                            <span class="badge bg-info">
                                                <i class="fas fa-user"></i> User Exists
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-user-plus"></i> New User
                                            </span>
                                        @endif
                                    </div>
                                    @if($reviewer->email)
                                        <div class="small text-muted">
                                            <i class="fas fa-envelope"></i> {{ $reviewer->email }}
                                        </div>
                                    @endif
                                    @if($reviewer->affiliation)
                                        <div class="small text-muted">
                                            <i class="fas fa-university"></i> {{ $reviewer->affiliation }}
                                        </div>
                                    @endif
                                    @if($isAssigned && $existingUser)
                                        <div class="small text-muted">
                                            <i class="fas fa-user-check"></i> Assigned as: {{ ucfirst($existingUser->role) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="reviewer-actions d-flex gap-1">
                                    <!-- Edit Button -->
                                    <button class="btn btn-sm btn-outline-primary" onclick="editSuggestedReviewer({{ $reviewer->id }})" title="Edit Details">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    
                                    <!-- Assign/Unassign Button -->
                                    @if($isAssigned)
                                        <button class="btn btn-sm btn-outline-warning" onclick="unassignReviewer({{ $assignmentId }}, '{{ $reviewer->firstname }} {{ $reviewer->lastname }}')" title="Unassign Reviewer">
                                            <i class="fas fa-user-minus"></i>
                                        </button>
                                    @else
                                        <button class="btn btn-sm btn-outline-success" onclick="assignSuggestedReviewer({{ $reviewer->id }})" title="Assign as Reviewer">
                                            <i class="fas fa-user-plus"></i>
                                        </button>
                                    @endif
                                    
                                    <!-- View Profile Button (if user exists and not assigned) -->
                                    @if($existingUser && !$isAssigned)
                                        <button class="btn btn-sm btn-outline-info" onclick="viewUserProfile({{ $existingUser->id }})" title="View User Profile">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    @endif
                                    
                                    <!-- Remove Button -->
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteSuggestedReviewer({{ $reviewer->id }})" title="Remove">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            @if($reviewer->notes)
                                <div class="small bg-light p-2 rounded">
                                    <strong>Notes:</strong> {{ $reviewer->notes }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                    
                    <div class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addSuggestedReviewer()">
                            <i class="fas fa-plus"></i> Add New Suggested Reviewer
                        </button>
                    </div>
                </div>
            </div>
            @else
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-user-friends"></i> Suggested Reviewers</h6>
                </div>
                <div class="card-body text-center">
                    <div class="text-muted mb-3">
                        <i class="fas fa-user-friends fa-2x"></i>
                        <p class="mt-2">No suggested reviewers found</p>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addSuggestedReviewer()">
                        <i class="fas fa-plus"></i> Add Suggested Reviewer
                    </button>
                </div>
            </div>
            @endif

            <!-- Quick Stats -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Quick Stats</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="fw-bold text-primary fs-4">{{ $submission->getDaysSinceSubmission() }}</div>
                            <small class="text-muted">Days Since Submission</small>
                        </div>
                        <div class="col-6">
                            <div class="fw-bold text-success fs-4">{{ $submission->corrections ? $submission->corrections->count() : 0 }}</div>
                            <small class="text-muted">Correction Versions</small>
                        </div>
                    </div>
                    @if($submission->getEstimatedReviewDate())
                    <hr>
                    <div class="text-center">
                        <small class="text-muted">Estimated Review Date</small>
                        <div class="fw-semibold">{{ $submission->getEstimatedReviewDate()->format('M d, Y') }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('admin.submissions.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Submissions
                            </a>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.submissions.show', $submission->id) }}" class="btn btn-outline-primary">
                                <i class="fas fa-eye"></i> View Submission
                            </a>
                            <button type="submit" form="editSubmissionForm" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Submission
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Correction Management Functions
function sendCorrectionReminder(commentId) {
    if (!confirm('Send reminder email to this reviewer?')) return;
    
    showLoading();
    fetch(`/admin/corrections/comment/${commentId}/reminder`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showNotification('Reminder sent successfully', 'success');
        } else {
            showNotification('Failed to send reminder', 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showNotification('Error sending reminder', 'error');
    });
}

function sendAllCorrectionReminders(correctionId) {
    if (!confirm('Send reminder emails to all pending reviewers for this correction?')) return;
    
    showLoading();
    fetch(`/admin/corrections/${correctionId}/reminders`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showNotification(`Reminders sent to ${data.count} reviewer(s)`, 'success');
        } else {
            showNotification('Failed to send reminders', 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showNotification('Error sending reminders', 'error');
    });
}

function viewCorrectionDetails(correctionId) {
    window.open(`/admin/corrections/${correctionId}`, '_blank');
}

function markCorrectionComplete(correctionId) {
    if (!confirm('Mark this correction as complete? This will notify the author.')) return;
    
    showLoading();
    fetch(`/admin/corrections/${correctionId}/complete`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showNotification('Correction marked as complete', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showNotification('Failed to mark correction complete', 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showNotification('Error marking correction complete', 'error');
    });
}

function showNotification(message, type) {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close ms-auto" onclick="this.parentElement.parentElement.remove()"></button>
        </div>
    `;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 5000);
}

function showLoading() {
    const loading = document.createElement('div');
    loading.id = 'loading-overlay';
    loading.style.cssText = `
        position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
        background: rgba(0,0,0,0.3); z-index: 9999; 
        display: flex; align-items: center; justify-content: center;
    `;
    loading.innerHTML = '<div class="spinner-border text-primary" role="status"></div>';
    document.body.appendChild(loading);
}

function hideLoading() {
    const loading = document.getElementById('loading-overlay');
    if (loading) loading.remove();
}

// Suggested Reviewers Management
function addSuggestedReviewer() {
    const modal = createSuggestedReviewerModal();
    document.body.appendChild(modal);
    modal.style.display = 'block';
}

function editSuggestedReviewer(reviewerId) {
    showLoading();
    fetch(`/admin/submissions/{{ $submission->id }}/suggested-reviewers/${reviewerId}`)
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            const modal = createSuggestedReviewerModal(data.reviewer);
            document.body.appendChild(modal);
            modal.style.display = 'block';
        } else {
            showNotification('Failed to load reviewer data', 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showNotification('Error loading reviewer data', 'error');
    });
}

function assignSuggestedReviewer(reviewerId) {
    if (!confirm('Create user account and assign this suggested reviewer?')) return;
    
    showLoading();
    fetch(`/admin/submissions/{{ $submission->id }}/assign-selected-reviewers`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            selected_reviewers: [{
                id: `suggested_${reviewerId}`,
                type: 'suggested'
            }]
        })
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showNotification('Reviewer assigned successfully', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showNotification('Failed to assign reviewer', 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showNotification('Error assigning reviewer', 'error');
    });
}

function deleteSuggestedReviewer(reviewerId) {
    if (!confirm('Are you sure you want to remove this suggested reviewer?')) return;
    
    showLoading();
    fetch(`/admin/submissions/{{ $submission->id }}/suggested-reviewers/${reviewerId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showNotification('Suggested reviewer removed', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showNotification('Failed to remove reviewer', 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showNotification('Error removing reviewer', 'error');
    });
}

function createSuggestedReviewerModal(reviewer = null) {
    const isEdit = reviewer !== null;
    
    const modal = document.createElement('div');
    modal.className = 'modal fade show';
    modal.style.cssText = 'display: block; background: rgba(0,0,0,0.5);';
    modal.innerHTML = `
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">${isEdit ? 'Edit' : 'Add'} Suggested Reviewer</h5>
                    <button type="button" class="btn-close" onclick="this.closest('.modal').remove()"></button>
                </div>
                <div class="modal-body">
                    <form id="suggestedReviewerForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" name="firstname" class="form-control" value="${reviewer?.firstname || ''}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" name="lastname" class="form-control" value="${reviewer?.lastname || ''}" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" value="${reviewer?.email || ''}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Affiliation</label>
                                <input type="text" name="affiliation" class="form-control" value="${reviewer?.affiliation || ''}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3">${reviewer?.notes || ''}</textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="this.closest('.modal').remove()">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveSuggestedReviewer(${reviewer?.id || 'null'})">${isEdit ? 'Update' : 'Add'} Reviewer</button>
                </div>
            </div>
        </div>
    `;
    
    return modal;
}

function saveSuggestedReviewer(reviewerId) {
    const form = document.getElementById('suggestedReviewerForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    
    if (!data.firstname || !data.lastname || !data.email) {
        showNotification('Please fill in all required fields', 'error');
        return;
    }
    
    const isEdit = reviewerId !== null;
    const url = isEdit 
        ? `/admin/submissions/{{ $submission->id }}/suggested-reviewers/${reviewerId}`
        : `/admin/submissions/{{ $submission->id }}/suggested-reviewers`;
    const method = isEdit ? 'PUT' : 'POST';
    
    showLoading();
    fetch(url, {
        method: method,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showNotification(data.message, 'success');
            document.querySelector('.modal').remove();
            setTimeout(() => location.reload(), 1500);
        } else {
            showNotification('Failed to save reviewer', 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showNotification('Error saving reviewer', 'error');
    });
}

function unassignReviewer(assignmentId, reviewerName) {
    if (!confirm(`Are you sure you want to unassign ${reviewerName} from this submission?`)) return;
    
    showLoading();
    fetch(`/admin/submissions/{{ $submission->id }}/unassign-reviewer`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            assignment_id: assignmentId
        })
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showNotification(`${reviewerName} has been unassigned successfully`, 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showNotification('Failed to unassign reviewer', 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showNotification('Error unassigning reviewer', 'error');
    });
}

function viewUserProfile(userId) {
    window.open(`/admin/users/${userId}`, '_blank');
}
</script>

<style>
.fs-3 { font-size: 1.75rem !important; }
.card { transition: box-shadow 0.15s ease-in-out; }
.card:hover { box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important; }
.badge { font-size: 0.75em; }
.btn-sm { padding: 0.25rem 0.5rem; font-size: 0.875rem; }

/* Suggested Reviewers Styling */
.suggested-reviewer-item {
    transition: background-color 0.2s ease;
    border-radius: 6px;
    padding: 0.75rem;
    margin: 0 -0.75rem 1rem -0.75rem;
}

.suggested-reviewer-item:hover {
    background-color: #f8f9fa;
}

.reviewer-actions {
    flex-shrink: 0;
}

.reviewer-actions .btn {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    transition: all 0.2s ease;
}

.reviewer-actions .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

.reviewer-actions .btn i {
    font-size: 0.875rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .reviewer-actions {
        flex-wrap: wrap;
        gap: 0.25rem !important;
    }
    
    .reviewer-actions .btn {
        width: 32px;
        height: 32px;
    }
    
    .reviewer-actions .btn i {
        font-size: 0.75rem;
    }
}
</style>

@endsection 