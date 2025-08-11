@extends('layouts.admin')

@section('title', 'Mail Campaigns')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <div>
                <h1 class="page-header-title">Mail Campaigns</h1>
                <p class="page-header-subtitle">Create and manage email campaigns with tracking</p>
            </div>
            <div class="page-header-actions">
                <a href="{{ route('admin.mail-campaigns.create') }}" class="material-btn material-btn-primary material-btn-elevated">
                    <i class="material-icon">add</i>
                    <span>Create Campaign</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.mail-campaigns.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Search by name or subject...">
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="">All Status</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="sending" {{ request('status') === 'sending' ? 'selected' : '' }}>Sending</option>
                        <option value="sent" {{ request('status') === 'sent' ? 'selected' : '' }}>Sent</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="type" class="form-label">Type</label>
                    <select class="form-control" id="type" name="type">
                        <option value="">All Types</option>
                        <option value="news" {{ request('type') === 'news' ? 'selected' : '' }}>News</option>
                        <option value="offer" {{ request('type') === 'offer' ? 'selected' : '' }}>Offer</option>
                        <option value="announcement" {{ request('type') === 'announcement' ? 'selected' : '' }}>Announcement</option>
                        <option value="custom" {{ request('type') === 'custom' ? 'selected' : '' }}>Custom</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div>
                        <button type="submit" class="material-btn material-btn-secondary">
                            <i class="material-icon">search</i>
                            <span>Search</span>
                        </button>
                        @if(request('search') || request('status') || request('type'))
                            <a href="{{ route('admin.mail-campaigns.index') }}" class="material-btn material-btn-text">
                                <i class="material-icon">clear</i>
                                <span>Clear</span>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Campaigns Grid -->
    <div class="row">
        @forelse($campaigns as $campaign)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0">{{ $campaign->name }}</h6>
                    <span class="badge bg-{{ $campaign->status === 'sent' ? 'success' : ($campaign->status === 'sending' ? 'warning' : ($campaign->status === 'draft' ? 'secondary' : 'info')) }}">
                        {{ ucfirst($campaign->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <p class="card-text text-muted mb-2">{{ $campaign->subject }}</p>
                    
                    <div class="row text-center mb-3">
                        <div class="col-4">
                            <div class="stat-item">
                                <div class="stat-number">{{ $campaign->total_recipients }}</div>
                                <div class="stat-label">Recipients</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-item">
                                <div class="stat-number">{{ $campaign->sent_count }}</div>
                                <div class="stat-label">Sent</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-item">
                                <div class="stat-number">{{ $campaign->opened_count }}</div>
                                <div class="stat-label">Opened</div>
                            </div>
                        </div>
                    </div>

                    @if($campaign->status === 'sent' && $campaign->delivered_count > 0)
                    <div class="progress mb-2" style="height: 6px;">
                        <div class="progress-bar bg-success" style="width: {{ $campaign->delivery_rate }}%"></div>
                    </div>
                    <small class="text-muted">Delivery Rate: {{ $campaign->delivery_rate }}%</small>
                    @endif

                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="material-icon">schedule</i>
                            Created: {{ $campaign->created_at->format('M d, Y') }}
                        </small>
                        @if($campaign->sent_at)
                        <br>
                        <small class="text-muted">
                            <i class="material-icon">send</i>
                            Sent: {{ $campaign->sent_at->format('M d, Y H:i') }}
                        </small>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <div class="btn-group w-100" role="group">
                        <a href="{{ route('admin.mail-campaigns.show', $campaign) }}" class="btn btn-sm btn-outline-primary">
                            <i class="material-icon">visibility</i> View
                        </a>
                        @if($campaign->status === 'draft')
                        <a href="{{ route('admin.mail-campaigns.edit', $campaign) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="material-icon">edit</i> Edit
                        </a>
                        @endif
                        @if($campaign->status !== 'sent')
                        <form action="{{ route('admin.mail-campaigns.destroy', $campaign) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this campaign?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="material-icon">delete</i> Delete
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <div class="text-muted">
                        <i class="material-icon" style="font-size: 48px;">email</i>
                        <h5 class="mt-3">No campaigns found</h5>
                        <p>Create your first email campaign to get started.</p>
                        <a href="{{ route('admin.mail-campaigns.create') }}" class="material-btn material-btn-primary">
                            <i class="material-icon">add</i>
                            <span>Create Campaign</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $campaigns->links() }}
    </div>
</div>

<style>
.stat-item {
    padding: 8px;
}

.stat-number {
    font-size: 1.5rem;
    font-weight: bold;
    color: #1976d2;
}

.stat-label {
    font-size: 0.75rem;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.card {
    transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
</style>
@endsection 