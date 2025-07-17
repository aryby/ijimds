@extends('layouts.reviewer')

@section('title', 'Review Correction')
@section('header', 'Review Correction')
@section('breadcrumb', 'Comment on Correction')

@section('content')
@php
    $submission = $correction->submission;
    $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
@endphp

<div class="correction-comment-page">
    <!-- Correction Header -->
    <div class="correction-header">
        <div class="header-content">
            <div class="manuscript-info">
                <h1 class="manuscript-title">{{ $submission->title }}</h1>
                <div class="manuscript-meta">
                    <div class="meta-item">
                        <strong>Manuscript ID:</strong> {{ $referenceNumber }}
                    </div>
                    <div class="meta-item">
                        <strong>Correction Version:</strong> {{ $correction->version_number }}
                    </div>
                    <div class="meta-item">
                        <strong>Author:</strong> {{ $submission->user->name }}
                    </div>
                    <div class="meta-item">
                        <strong>Correction Submitted:</strong> {{ $correction->created_at->format('F d, Y') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Correction Details (Left Column) -->
        <div class="col-md-8">
            <!-- Author's Changes Summary -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list-alt"></i>
                        Summary of Changes
                    </h3>
                </div>
                <div class="card-body">
                    <div class="change-summary">
                        {!! nl2br(e($correction->change_summary)) !!}
                    </div>
                </div>
            </div>

            <!-- Author's Response to Reviewers -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-reply"></i>
                        Response to Reviewers
                    </h3>
                </div>
                <div class="card-body">
                    <div class="reviewer-response">
                        {!! nl2br(e($correction->response_to_reviewers)) !!}
                    </div>
                </div>
            </div>

            <!-- Manuscript Files -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-pdf"></i>
                        Corrected Manuscript
                    </h3>
                </div>
                <div class="card-body">
                    @if($correction->corrected_manuscript_path)
                        <div class="file-download">
                            <div class="file-info">
                                <i class="fas fa-file-pdf"></i>
                                <span class="file-name">Corrected Manuscript (Version {{ $correction->version_number }})</span>
                            </div>
                            <a href="{{ Storage::url($correction->corrected_manuscript_path) }}" 
                               class="btn btn-primary" 
                               target="_blank">
                                <i class="fas fa-download"></i>
                                Download
                            </a>
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-file-times"></i>
                            <p>No corrected manuscript file available</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Review Form (Right Column) -->
        <div class="col-md-4">
            <div class="card sticky-form">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-comment"></i>
                        Your Review
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('reviewer.corrections.comment.store', $correction->id) }}" 
                          method="POST" 
                          class="review-form">
                        @csrf

                        <!-- Recommendation -->
                        <div class="form-group">
                            <label for="recommendation" class="form-label required">
                                <i class="fas fa-thumbs-up"></i>
                                Recommendation
                            </label>
                            <select name="recommendation" 
                                    id="recommendation" 
                                    class="form-control @error('recommendation') is-invalid @enderror" 
                                    required>
                                <option value="">Select recommendation...</option>
                                <option value="accept" {{ old('recommendation') === 'accept' ? 'selected' : '' }}>
                                    Accept - Changes adequately address concerns
                                </option>
                                <option value="minor_revision" {{ old('recommendation') === 'minor_revision' ? 'selected' : '' }}>
                                    Minor Revision - Small additional changes needed
                                </option>
                                <option value="major_revision" {{ old('recommendation') === 'major_revision' ? 'selected' : '' }}>
                                    Major Revision - Significant changes still required
                                </option>
                                <option value="reject" {{ old('recommendation') === 'reject' ? 'selected' : '' }}>
                                    Reject - Changes do not adequately address concerns
                                </option>
                            </select>
                            @error('recommendation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Review Comments -->
                        <div class="form-group">
                            <label for="reviewer_comments" class="form-label required">
                                <i class="fas fa-comment-alt"></i>
                                Your Comments
                            </label>
                            <textarea name="reviewer_comments" 
                                      id="reviewer_comments" 
                                      rows="12" 
                                      class="form-control @error('reviewer_comments') is-invalid @enderror" 
                                      placeholder="Provide your detailed review of the correction. Please comment on:&#10;&#10;1. Whether the author has adequately addressed your previous concerns&#10;2. Quality of the changes made&#10;3. Any remaining issues or new concerns&#10;4. Overall assessment of the corrected manuscript"
                                      required>{{ old('reviewer_comments') }}</textarea>
                            @error('reviewer_comments')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-help">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i>
                                    Please provide constructive feedback to help the author improve their manuscript.
                                </small>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-paper-plane"></i>
                                Submit Review
                            </button>
                            <a href="{{ route('reviewer.corrections.show', $correction->id) }}" 
                               class="btn btn-outline btn-block">
                                <i class="fas fa-arrow-left"></i>
                                Back to View
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Guidelines Card -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fas fa-lightbulb"></i>
                        Review Guidelines
                    </h4>
                </div>
                <div class="card-body">
                    <div class="guidelines">
                        <h5>What to Consider:</h5>
                        <ul>
                            <li>Have your previous concerns been addressed?</li>
                            <li>Are the changes appropriate and well-executed?</li>
                            <li>Is the response to reviewers clear and complete?</li>
                            <li>Does the corrected manuscript meet publication standards?</li>
                        </ul>

                        <h5>Review Recommendations:</h5>
                        <div class="recommendation-guide">
                            <div class="guide-item">
                                <strong>Accept:</strong> All concerns adequately addressed
                            </div>
                            <div class="guide-item">
                                <strong>Minor Revision:</strong> Small additional changes needed
                            </div>
                            <div class="guide-item">
                                <strong>Major Revision:</strong> Significant changes still required
                            </div>
                            <div class="guide-item">
                                <strong>Reject:</strong> Changes inadequate or new concerns identified
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.correction-comment-page {
    max-width: 1400px;
    margin: 0 auto;
}

.correction-header {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 24px;
    margin-bottom: 24px;
    border: 1px solid #e9ecef;
}

.manuscript-title {
    font-size: 24px;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 16px;
    line-height: 1.4;
}

.manuscript-meta {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 12px;
}

.meta-item {
    color: #666;
    font-size: 14px;
}

.meta-item strong {
    color: #2c3e50;
}

.row {
    display: flex;
    gap: 24px;
    margin: 0;
}

.col-md-8 {
    flex: 0 0 66.666667%;
    max-width: 66.666667%;
}

.col-md-4 {
    flex: 0 0 33.333333%;
    max-width: 33.333333%;
}

.sticky-form {
    position: sticky;
    top: 24px;
}

.card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    margin-bottom: 24px;
    border: 1px solid #e9ecef;
}

.card-header {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    background: #f8f9fa;
}

.card-title {
    font-size: 18px;
    font-weight: 600;
    color: #2c3e50;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.card-body {
    padding: 24px;
}

.change-summary, .reviewer-response {
    color: #495057;
    line-height: 1.6;
    font-size: 15px;
}

.file-download {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px;
    background: #f8f9fa;
    border-radius: 6px;
    border: 1px solid #e9ecef;
}

.file-info {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #495057;
}

.file-info i {
    font-size: 20px;
    color: #dc3545;
}

.form-group {
    margin-bottom: 24px;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 8px;
}

.form-label.required::after {
    content: '*';
    color: #dc3545;
    margin-left: 4px;
}

.form-control {
    width: 100%;
    padding: 12px;
    border: 1px solid #ced4da;
    border-radius: 6px;
    font-size: 14px;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.form-control:focus {
    border-color: #007bff;
    outline: 0;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.form-control.is-invalid {
    border-color: #dc3545;
}

.invalid-feedback {
    display: block;
    color: #dc3545;
    font-size: 13px;
    margin-top: 4px;
}

.form-help {
    margin-top: 8px;
}

.form-help small {
    display: flex;
    align-items: center;
    gap: 4px;
}

.form-actions {
    margin-top: 32px;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    border: 1px solid transparent;
    transition: all 0.2s;
    text-align: center;
}

.btn-block {
    width: 100%;
    margin-bottom: 12px;
}

.btn-primary {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
}

.btn-primary:hover {
    background-color: #0056b3;
    border-color: #0056b3;
}

.btn-outline {
    background-color: white;
    color: #6c757d;
    border-color: #dee2e6;
}

.btn-outline:hover {
    background-color: #f8f9fa;
    border-color: #adb5bd;
}

.guidelines h5 {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 12px;
    margin-top: 20px;
}

.guidelines h5:first-child {
    margin-top: 0;
}

.guidelines ul {
    margin-left: 20px;
    color: #495057;
}

.guidelines li {
    margin-bottom: 6px;
}

.recommendation-guide {
    margin-top: 12px;
}

.guide-item {
    margin-bottom: 8px;
    font-size: 13px;
    color: #495057;
}

.guide-item strong {
    color: #2c3e50;
}

.empty-state {
    text-align: center;
    padding: 40px;
    color: #6c757d;
}

.empty-state i {
    font-size: 48px;
    margin-bottom: 16px;
    opacity: 0.5;
}

@media (max-width: 768px) {
    .row {
        flex-direction: column;
    }
    
    .col-md-8, .col-md-4 {
        flex: none;
        max-width: 100%;
    }
    
    .sticky-form {
        position: static;
    }
    
    .manuscript-meta {
        grid-template-columns: 1fr;
    }
    
    .file-download {
        flex-direction: column;
        gap: 12px;
        text-align: center;
    }
}
</style>
@endsection 