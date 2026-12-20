@extends('layouts.admin')

@section('title', 'Settings Management')

@section('header', 'Settings Management')

@section('content')
    <div class="container">
        <h1>Settings Management</h1>

        <a href="{{ route('admin.settings.sidebar.index') }}" class="btn btn-primary mb-3">Manage Sidebar</a>
        <a href="{{ route('admin.settings.home.index') }}" class="btn btn-primary mb-3">Manage Home</a>
    </div>

@endsection