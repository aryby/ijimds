@extends('layouts.admin')

@section('title', 'Category Details')

@section('content')
<div class="container-fluid">
    <div class="admin-card">
        <div class="admin-card-header">
            <h5 class="mb-0">Category Details</h5>
        </div>
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">Name</dt>
                <dd class="col-sm-9">{{ $category->name }}</dd>
                <dt class="col-sm-3">Slug</dt>
                <dd class="col-sm-9">{{ $category->slug }}</dd>
                <dt class="col-sm-3">Description</dt>
                <dd class="col-sm-9">{{ $category->description }}</dd>
                <dt class="col-sm-3">Color</dt>
                <dd class="col-sm-9">{{ $category->color }}</dd>
                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9"><span class="badge bg-{{ $category->is_active ? 'success' : 'secondary' }}">{{ $category->is_active ? 'Active' : 'Inactive' }}</span></dd>
                <dt class="col-sm-3">Created At</dt>
                <dd class="col-sm-9">{{ $category->created_at }}</dd>
                <dt class="col-sm-3">Updated At</dt>
                <dd class="col-sm-9">{{ $category->updated_at }}</dd>
            </dl>
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection 