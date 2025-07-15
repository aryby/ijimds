<div>
    <h6 class="fw-semibold mb-3">Reviewer Assignments</h6>
    
    <!-- Summary Statistics -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h4 class="mb-0">{{ $currentAssignments->count() }}</h4>
                    <small>Total Assignments</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h4 class="mb-0">{{ $currentAssignments->where('status', 'invited')->count() }}</h4>
                    <small>Invited</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h4 class="mb-0">{{ $currentAssignments->where('status', 'submitted')->count() }}</h4>
                    <small>Submitted</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h4 class="mb-0">{{ $currentAssignments->where('recommendation', '!=', null)->count() }}</h4>
                    <small>With Recommendations</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h4 class="mb-0">{{ $currentAssignments->where('review_due_at', '<', now())->where('status', '!=', 'submitted')->count() }}</h4>
                    <small>Overdue</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-secondary text-white">
                <div class="card-body text-center">
                    <h4 class="mb-0">{{ $currentAssignments->where('reviewer_comments', '!=', null)->count() }}</h4>
                    <small>With Comments</small>
                </div>
            </div>
        </div>
    </div>
    
    @if($message)
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if($error)
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>{{ $error }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    <!-- Current Assignments Table -->
    <div class="mb-4">
        <h6 class="fw-semibold mb-3">Current Assignments</h6>
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead class="table-light">
                    <tr>
                        <th>Reviewer</th>
                        <th>Submission</th>
                        <th>Invited</th>
                        <th>Agreed</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Recommendation</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($currentAssignments as $assignment)
                        <tr class="{{ $assignment->review_due_at && $assignment->review_due_at < now() && $assignment->status !== 'submitted' ? 'table-danger' : '' }}">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">{{ $assignment->reviewer->name ?? 'Unknown Reviewer' }}</div>
                                        <small class="text-muted">{{ $assignment->reviewer->email ?? 'No email' }}</small>
                                    </div>
                                    @if($assignment->review_due_at && $assignment->review_due_at < now() && $assignment->status !== 'submitted')
                                        <span class="badge bg-danger ms-2" title="Overdue">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 200px;" title="{{ $assignment->submission->title ?? 'N/A' }}">
                                    {{ Str::limit($assignment->submission->title ?? 'N/A', 50) }}
                                </div>
                            </td>
                            <td>{{ $assignment->invited_at ? $assignment->invited_at->format('Y-m-d') : '-' }}</td>
                            <td>{{ $assignment->agreed_at ? $assignment->agreed_at->format('Y-m-d') : '-' }}</td>
                            <td>{{ $assignment->review_due_at ? $assignment->review_due_at->format('Y-m-d') : '-' }}</td>
                            <td>
                                @switch($assignment->status)
                                    @case('invited')
                                        <span class="badge bg-warning">Invited</span>
                                        @break
                                    @case('agreed')
                                        <span class="badge bg-info">Agreed</span>
                                        @break
                                    @case('submitted')
                                        <span class="badge bg-success">Submitted</span>
                                        @break
                                    @case('completed')
                                        <span class="badge bg-primary">Completed</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">{{ ucfirst($assignment->status) }}</span>
                                @endswitch
                            </td>
                            <td>
                                @if($assignment->recommendation)
                                    <span class="badge bg-{{ $assignment->recommendation == 'accept' ? 'success' : ($assignment->recommendation == 'reject' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($assignment->recommendation) }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.submissions.show', $assignment->submission_id) }}" 
                                       class="btn btn-outline-primary" 
                                       title="View Submission"
                                       target="_blank">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($assignment->reviewer_comments)
                                        <button type="button" 
                                                class="btn btn-outline-info" 
                                                title="View Comments"
                                                wire:click="showComments({{ $assignment->id }})">
                                            <i class="fas fa-comments"></i>
                                        </button>
                                    @endif
                                    @if(!$assignment->recommendation && $assignment->status === 'submitted')
                                        <a href="{{ route('reviewer.assignment.recommend.form', $assignment->id) }}" 
                                           class="btn btn-outline-success" 
                                           title="Submit Recommendation"
                                           target="_blank">
                                            <i class="fas fa-check-circle"></i>
                                        </a>
                                    @endif
                                    <a href="mailto:{{ $assignment->reviewer->email ?? '' }}" 
                                       class="btn btn-outline-secondary" 
                                       title="Send Email to Reviewer">
                                        <i class="fas fa-envelope"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" title="Unassign Reviewer" disabled>
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">
                                <i class="fas fa-users fa-2x mb-2"></i><br>
                                No reviewers assigned yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Assign New Reviewer Form -->
    <div class="card border-primary">
        <div class="card-header bg-primary text-white">
            <h6 class="mb-0">
                <i class="fas fa-plus me-2"></i>Assign New Reviewer
            </h6>
        </div>
        <div class="card-body">
            <form wire:submit.prevent="assignReviewer" class="row g-3">
                <div class="col-md-5">
                    <label for="reviewer_id" class="form-label">Select Reviewer *</label>
                    <select wire:model="reviewer_id" id="reviewer_id" class="form-select @error('reviewer_id') is-invalid @enderror" required>
                        <option value="">Choose a reviewer...</option>
                        @foreach($reviewers as $reviewer)
                            <option value="{{ $reviewer->id }}">
                                {{ $reviewer->name }} ({{ $reviewer->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('reviewer_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="review_due_at" class="form-label">Review Due Date</label>
                    <input type="date" wire:model="review_due_at" id="review_due_at" class="form-control @error('review_due_at') is-invalid @enderror">
                    @error('review_due_at')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-plus me-2"></i>Assign Reviewer
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Comments Modal -->
    @if($selectedAssignment)
    <div class="modal fade show" id="commentsModal" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-comments me-2"></i>Reviewer Comments
                    </h5>
                    <button type="button" class="btn-close" wire:click="closeComments"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <h6>Reviewer Information</h6>
                        <p class="mb-1">
                            <strong>Name:</strong> {{ $selectedAssignment->reviewer->name ?? 'N/A' }}
                        </p>
                        <p class="mb-1">
                            <strong>Email:</strong> {{ $selectedAssignment->reviewer->email ?? 'N/A' }}
                        </p>
                        <p class="mb-3">
                            <strong>Assignment Date:</strong> {{ $selectedAssignment->invited_at ? $selectedAssignment->invited_at->format('F d, Y') : 'N/A' }}
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <h6>Review Details</h6>
                        <p class="mb-1">
                            <strong>Status:</strong> 
                            @switch($selectedAssignment->status)
                                @case('invited')
                                    <span class="badge bg-warning">Invited</span>
                                    @break
                                @case('agreed')
                                    <span class="badge bg-info">Agreed</span>
                                    @break
                                @case('submitted')
                                    <span class="badge bg-success">Submitted</span>
                                    @break
                                @case('completed')
                                    <span class="badge bg-primary">Completed</span>
                                    @break
                                @default
                                    <span class="badge bg-secondary">{{ ucfirst($selectedAssignment->status) }}</span>
                            @endswitch
                        </p>
                        @if($selectedAssignment->recommendation)
                            <p class="mb-1">
                                <strong>Recommendation:</strong> 
                                <span class="badge bg-{{ $selectedAssignment->recommendation == 'accept' ? 'success' : ($selectedAssignment->recommendation == 'reject' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($selectedAssignment->recommendation) }}
                                </span>
                            </p>
                        @endif
                        @if($selectedAssignment->review_due_at)
                            <p class="mb-3">
                                <strong>Due Date:</strong> {{ $selectedAssignment->review_due_at->format('F d, Y') }}
                            </p>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <h6>Reviewer Comments</h6>
                        <div class="border rounded p-3 bg-light">
                            @if($selectedAssignment->reviewer_comments)
                                {!! nl2br(e($selectedAssignment->reviewer_comments)) !!}
                            @else
                                <em class="text-muted">No comments provided by the reviewer.</em>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="closeComments">Close</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
