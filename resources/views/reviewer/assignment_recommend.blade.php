@extends('layouts.reviewer')

@section('title', 'Submit Recommendation')
@section('header', 'Submit Recommendation')

@section('content')

<div class="container-fluid">
    <div class="reviewer-section">
        <div class="reviewer-card">
            
            <div class="reviewer-card-body">
                <div class="row mb-4">
                    <div class="col-md-8">
                        <h4 class="text-primary mb-2">{{ $assignment->submission->title ?? 'N/A' }}</h4>
                        <p class="text-muted">by {{ $assignment->submission->user->name ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <span class="badge bg-info fs-6">
                            Review Due: {{ $assignment->review_due_at ? $assignment->review_due_at->format('M d, Y') : 'Not set' }}
                        </span>
                    </div>
                </div>
    
                <form method="POST" action="{{ route('reviewer.assignment.recommend.submit', $assignment->id) }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="recommendation" class="form-label fw-semibold">
                            </i>Recommendation
                        </label>
                        <select class="form-select @error('recommendation') is-invalid @enderror" 
                                id="recommendation" 
                                name="recommendation" 
                                required>
                            <option value="">Select your recommendation...</option>
                            <option value="accept" {{ old('recommendation') == 'accept' ? 'selected' : '' }}>
                                Accept 
                            </option>
                            <option value="minor_revision" {{ old('recommendation') == 'minor_revision' ? 'selected' : '' }}>
                                Minor Revision
                            </option>
                            <option value="major_revision" {{ old('recommendation') == 'major_revision' ? 'selected' : '' }}>
                                Major Revision
                            </option>
                            <option value="reject" {{ old('recommendation') == 'reject' ? 'selected' : '' }}>
                                Reject
                            </option>
                        </select>
                        @error('recommendation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
    
                    <div class="mb-4">
                        <label for="reviewer_comments" class="form-label fw-semibold">
                            Review Comments
                        </label>
                        <textarea class="form-control @error('reviewer_comments') is-invalid @enderror" 
                                  id="reviewer_comments" 
                                  name="reviewer_comments" 
                                  rows="8" 
                                  placeholder="Please provide detailed comments about the manuscript, including strengths, weaknesses, and specific suggestions for improvement..."
                                  required>{{ old('reviewer_comments') }}</textarea>
                        @error('reviewer_comments')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Be constructive and specific in your feedback. Consider the manuscript's originality, methodology, results, and contribution to the field.
                        </div>
                    </div>
    
                    <div class="alert alert-info">
                        <h6 class="alert-heading">
                            <i class="fas fa-lightbulb me-2"></i>Review Guidelines
                        </h6>
                        <ul class="mb-0">
                            <li><strong>Originality:</strong> Is the work original and contributes to the field?</li>
                            <li><strong>Methodology:</strong> Are the methods appropriate and well-described?</li>
                            <li><strong>Results:</strong> Are the findings clearly presented and supported by data?</li>
                            <li><strong>Discussion:</strong> Are the conclusions justified and relevant?</li>
                            <li><strong>Writing:</strong> Is the manuscript well-written and clear?</li>
                        </ul>
                    </div>
    
                    <hr class="my-4">
    
                    <div class="d-flex gap-2 justify-content-end">
                        <button type="submit" class="btn btn-reviewer btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>Submit Recommendation
                        </button>
                        <a href="{{ route('reviewer.assignment.show', $assignment->id) }}" 
                           class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Submission
                        </a>
                        <a href="{{ route('reviewer.dashboard') }}" 
                           class="btn btn-outline-secondary">
                            <i class="fas fa-home me-2"></i>Dashboard
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@endsection 