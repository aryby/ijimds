@extends('layouts.admin')

@section('title', 'Editorial Board Member Details')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Editorial Board Member Details</h1>
        <div>
            <a href="{{ route('admin.editorial-board.edit', $member) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('admin.editorial-board.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5 class="mb-0">Profile Information</h5>
                </div>
                <div class="card-body text-center">
                    @if($member->profile_image)
                        <img src="/pro/public{{ $member->profile_image }}" 
                             alt="{{ $member->name }}" 
                             class="img-fluid rounded-circle mb-3" 
                             style="width: 150px; height: 150px; object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                             style="width: 150px; height: 150px;">
                            <i class="fas fa-user fa-3x"></i>
                        </div>
                    @endif
                    
                    <h4>{{ $member->name }}</h4>
                    
                    @switch($member->role)
                        @case('editor_in_chief')
                            <span class="badge bg-danger fs-6">Editor-in-Chief</span>
                            @break
                        @case('associate_editor')
                            <span class="badge bg-warning fs-6">Associate Editor</span>
                            @break
                        @case('board_member')
                            <span class="badge bg-info fs-6">Board Member</span>
                            @break
                    @endswitch
                    
                    <div class="mt-3">
                        @if($member->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5 class="mb-0">Member Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="120">Affiliation:</th>
                                    <td>{{ $member->affiliation }}</td>
                                </tr>
                                <tr>
                                    <th>Country:</th>
                                    <td>{{ $member->country }}</td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>
                                        @if($member->email)
                                            <a href="mailto:{{ $member->email }}">{{ $member->email }}</a>
                                        @else
                                            <span class="text-muted">Not provided</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Sort Order:</th>
                                    <td>{{ $member->sort_order }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="120">ORCID:</th>
                                    <td>
                                        @if($member->orcid_link)
                                            <a href="{{ $member->orcid_link }}" target="_blank" class="text-decoration-none">
                                                <i class="fab fa-orcid"></i> View Profile
                                            </a>
                                        @else
                                            <span class="text-muted">Not provided</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Scopus:</th>
                                    <td>
                                        @if($member->scopus_link)
                                            <a href="{{ $member->scopus_link }}" target="_blank" class="text-decoration-none">
                                                <i class="fas fa-external-link-alt"></i> View Profile
                                            </a>
                                        @else
                                            <span class="text-muted">Not provided</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Website:</th>
                                    <td>
                                        @if($member->website_link)
                                            <a href="{{ $member->website_link }}" target="_blank" class="text-decoration-none">
                                                <i class="fas fa-external-link-alt"></i> Visit Website
                                            </a>
                                        @else
                                            <span class="text-muted">Not provided</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created:</th>
                                    <td>{{ $member->created_at->format('M d, Y') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($member->specialization)
                        <div class="mt-4">
                            <h6>Research Areas/Specialization:</h6>
                            <p class="text-muted">{{ $member->specialization }}</p>
                        </div>
                    @endif

                    @if($member->bio)
                        <div class="mt-4">
                            <h6>Biography:</h6>
                            <p class="text-muted">{{ $member->bio }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5 class="mb-0">Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.editorial-board.edit', $member) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Member
                    </a>
                    <form action="{{ route('admin.editorial-board.destroy', $member) }}" 
                          method="POST" 
                          style="display: inline-block;"
                          onsubmit="return confirm('Are you sure you want to delete this member? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Delete Member
                        </button>
                    </form>
                    <a href="{{ route('admin.editorial-board.index') }}" class="btn btn-secondary">
                        <i class="fas fa-list"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 