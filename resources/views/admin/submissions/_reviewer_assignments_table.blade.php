<table class="table table-bordered table-sm">
    <thead class="table-light">
        <tr>
            <th>Reviewer</th>
            <th>Invited</th>
            <th>Agreed</th>
            <th>Due</th>
            <th>Status</th>
            <th>Recommendation</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($currentAssignments as $assignment)
            <tr>
                <td>
                    <strong>{{ $assignment->reviewer->name ?? 'N/A' }}</strong><br>
                    <small class="text-muted">{{ $assignment->reviewer->email ?? '' }}</small>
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
                        <button type="button" class="btn btn-outline-danger" title="Unassign Reviewer" disabled>
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-3">
                    <i class="fas fa-users fa-2x mb-2"></i><br>
                    No reviewers assigned yet.
                </td>
            </tr>
        @endforelse
    </tbody>
</table> 