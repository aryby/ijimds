@extends('layouts.reviewer')

@section('title', 'Review Comments')
@section('header', 'Review Comments')

@section('content')
<div class="reviewer-section">
    <div class="reviewer-card">
        <div class="reviewer-card-header">
            <h5 class="reviewer-card-title mb-0">
                <i class="fas fa-comments me-2"></i>My Review Comments
            </h5>
        </div>
        <div class="reviewer-card-body">
            <div class="row mb-4">
                <div class="col-md-8">
                    <h4 class="text-primary mb-2">{{ $assignment->submission->title ?? 'N/A' }}</h4>
                    <p class="text-muted">by {{ $assignment->submission->user->name ?? 'N/A' }}</p>
                </div>
                <div class="col-md-4 text-end">
                    @if($assignment->recommendation)
                        <span class="badge bg-success fs-6">
                            <i class="fas fa-check-circle me-1"></i>{{ ucfirst(str_replace('_', ' ', $assignment->recommendation)) }}
                        </span>
                    @endif
                </div>
            </div>

            @if($assignment->recommendation)
                <div class="mb-4">
                    <h6 class="fw-semibold mb-2">
                        <i class="fas fa-star me-2"></i>Recommendation
                    </h6>
                    <div class="bg-light p-3 rounded">
                        <strong>{{ ucfirst(str_replace('_', ' ', $assignment->recommendation)) }}</strong>
                        @switch($assignment->recommendation)
                            @case('accept')
                                <br><small class="text-muted">The manuscript is suitable for publication as is.</small>
                                @break
                            @case('minor_revision')
                                <br><small class="text-muted">The manuscript requires minor revisions before publication.</small>
                                @break
                            @case('major_revision')
                                <br><small class="text-muted">The manuscript requires substantial revisions and should be resubmitted.</small>
                                @break
                            @case('reject')
                                <br><small class="text-muted">The manuscript is not suitable for publication in its current form.</small>
                                @break
                        @endswitch
                    </div>
                </div>
            @endif

            @if($assignment->reviewer_comments)
                <div class="mb-4">
                    <h6 class="fw-semibold mb-2">
                        <i class="fas fa-comments me-2"></i>Review Comments
                    </h6>
                    <div class="bg-light p-3 rounded">
                        {!! nl2br(e($assignment->reviewer_comments)) !!}
                    </div>
                </div>
            @endif

            @if(!$assignment->recommendation && !$assignment->reviewer_comments)
                <div class="text-center py-5">
                    <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Comments Yet</h5>
                    <p class="text-muted mb-4">
                        You haven't submitted your review comments yet. 
                        Please submit your recommendation and comments.
                    </p>
                    <a href="{{ route('reviewer.assignment.recommend.form', $assignment->id) }}" 
                       class="btn btn-reviewer">
                        <i class="fas fa-edit me-2"></i>Submit Review
                    </a>
                </div>
            @endif

            <hr class="my-4">

            <div class="d-flex gap-2">
                @if(!$assignment->recommendation)
                    <a href="{{ route('reviewer.assignment.recommend.form', $assignment->id) }}" 
                       class="btn btn-reviewer">
                        <i class="fas fa-edit me-2"></i>Submit Recommendation
                    </a>
                @endif
                <a href="{{ route('reviewer.assignment.show', $assignment->id) }}" 
                   class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Submission
                </a>
                <a href="{{ route('reviewer.dashboard') }}" 
                   class="btn btn-outline-secondary">
                    <i class="fas fa-home me-2"></i>Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection 