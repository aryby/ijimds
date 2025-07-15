@extends('layouts.admin')

@section('title', 'Edit Answer')

@section('content')
<div class="container-fluid">
    <div class="admin-card">
        <div class="admin-card-header">
            <h5 class="mb-0">Edit Answer for Contact: {{ $answer->contact->name }}</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.answers.update', $answer) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="answer" class="form-label">Your Answer *</label>
                    <textarea class="form-control @error('answer') is-invalid @enderror" id="answer" name="answer" rows="6" required>{{ old('answer', $answer->answer) }}</textarea>
                    @error('answer')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Update Answer</button>
                <a href="{{ route('admin.contacts.show', $answer->contact_id) }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection 