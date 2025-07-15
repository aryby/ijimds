@extends('layouts.admin')

@section('title', 'User Details')

@section('content')
<div class="container-fluid">
    <div class="admin-card">
        <div class="admin-card-header">
            <h5 class="mb-0">User Details</h5>
        </div>
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">Name</dt>
                <dd class="col-sm-9">{{ $user->name }}</dd>
                <dt class="col-sm-3">Email</dt>
                <dd class="col-sm-9">{{ $user->email }}</dd>
                <dt class="col-sm-3">Role</dt>
                <dd class="col-sm-9"><span class="badge bg-info">{{ ucfirst($user->role) }}</span></dd>
                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9"><span class="badge bg-{{ $user->email_verified_at ? 'success' : 'secondary' }}">{{ $user->email_verified_at ? 'Active' : 'Inactive' }}</span></dd>
                <dt class="col-sm-3">Created At</dt>
                <dd class="col-sm-9">{{ $user->created_at }}</dd>
                <dt class="col-sm-3">Updated At</dt>
                <dd class="col-sm-9">{{ $user->updated_at }}</dd>
            </dl>
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection 