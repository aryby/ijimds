@extends('layouts.admin')

@section('title', 'Contacts Management')

@section('header', 'Contacts')

@section('content')
<div class="material-dashboard">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <div>
                <h1 class="page-header-title">Contacts Management</h1>
                <p class="text-muted mb-0">Manage contact messages and inquiries</p>
            </div>
        </div>
    </div>

    <!-- Contacts Data Table -->
    <div class="data-table">
        <div class="data-table-header">
            <div>
                <h3 class="data-table-title">All Contact Messages</h3>
                <p class="text-muted mb-0">{{ $contacts->total() }} messages found</p>
            </div>
            <div class="d-flex gap-2">
                <input type="search" class="form-control" placeholder="Search contacts..." style="min-width: 250px;">
                <select class="form-control" style="min-width: 150px;">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="under_review">Under Review</option>
                    <option value="processing">Processing</option>
                    <option value="answered">Answered</option>
                    <option value="completed">Completed</option>
                </select>
            </div>
        </div>
        
        <div class="data-table-content">
            <table class="table">
                <thead>
                    <tr>
                        <th>Contact</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Received</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $contact)
                        <tr class="{{ $contact->status === 'pending' ? 'table-warning' : '' }}">
                            <td>
                                <div>
                                    <div class="fw-semibold">{{ $contact->name }}</div>
                                    <div class="text-muted small">{{ $contact->email }}</div>
                                    @if($contact->phone)
                                        <div class="text-muted small">{{ $contact->phone }}</div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ Str::limit($contact->subject, 50) }}</div>
                            </td>
                            <td>
                                <div class="text-muted">{{ Str::limit($contact->message, 80) }}</div>
                            </td>
                            <td>
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'under_review' => 'info',
                                        'processing' => 'primary',
                                        'answered' => 'success',
                                        'completed' => 'secondary'
                                    ];
                                @endphp
                                <span class="material-chip material-chip-{{ $statusColors[$contact->status] ?? 'secondary' }}">
                                    {{ ucwords(str_replace('_', ' ', $contact->status)) }}
                                </span>
                            </td>
                            <td>
                                <div>
                                    <div class="fw-semibold">{{ $contact->created_at->format('M d, Y') }}</div>
                                    <div class="text-muted small">{{ $contact->created_at->diffForHumans() }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.contacts.show', $contact) }}" class="material-btn material-btn-icon" title="View Details">
                                        <i class="material-icon">visibility</i>
                                    </a>
                                    @if($contact->status !== 'answered' && $contact->status !== 'completed')
                                        <a href="{{ route('admin.contacts.answers.create', $contact) }}" class="material-btn material-btn-icon" title="Reply">
                                            <i class="material-icon">reply</i>
                                        </a>
                                    @endif
                                    <a href="mailto:{{ $contact->email }}" class="material-btn material-btn-icon" title="Send Email">
                                        <i class="material-icon">email</i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="material-empty-state">
                                    <div class="material-empty-state-icon">
                                        <i class="material-icon">contact_support</i>
                                    </div>
                                    <h3 class="material-empty-state-title">No Contact Messages</h3>
                                    <p class="material-empty-state-subtitle">Contact messages will appear here when visitors submit inquiries</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($contacts->hasPages())
        <div class="d-flex justify-content-center mt-4">
            <nav aria-label="Contacts pagination">
                {{ $contacts->links() }}
            </nav>
        </div>
    @endif
</div>

<style>
/* Custom pagination styles for material design */
.pagination {
    gap: 0.25rem;
}

.page-link {
    border: none;
    border-radius: var(--md-radius-md);
    color: var(--md-text-primary);
    padding: var(--md-spacing-sm) var(--md-spacing-md);
    transition: all var(--md-transition-fast);
}

.page-link:hover {
    background: var(--md-surface-container-high);
    color: var(--md-text-primary);
}

.page-item.active .page-link {
    background: var(--md-primary);
    color: var(--md-text-on-primary);
}

.page-item.disabled .page-link {
    color: var(--md-text-disabled);
    background: transparent;
}
</style>
@endsection 