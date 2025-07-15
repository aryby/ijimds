@extends('layouts.app')

@section('title', 'Test Page')

@section('header', 'Test')

@section('content')
<div class="container">
    <h1>Test Page</h1>
    <p>This is a test page to check Blade compilation.</p>
    <p>Current time: {{ now() }}</p>
    <p>Issue title: {{ $issue->full_title ?? 'No issue' }}</p>
</div>
@endsection 