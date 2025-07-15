@extends('layouts.admin')

@section('title', 'Answer Contact')

@section('content')
<div class="container-fluid">
    <div class="admin-card">
        <div class="admin-card-header">
            <h5 class="mb-0">Answer Contact: {{ $contact->name }}</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.contacts.answers.store', $contact) }}">
                @csrf
                <div class="mb-3">
                    <label for="answer" class="form-label">Your Answer *</label>
                    <textarea class="form-control @error('answer') is-invalid @enderror" id="answer" name="answer" rows="6" required>{{ old('answer') }}</textarea>
                    @error('answer')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Update Status</label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="under_review" {{ old('status', $contact->status) == 'under_review' ? 'selected' : '' }}>Under Review</option>
                        <option value="processing" {{ old('status', $contact->status) == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="answered" {{ old('status', $contact->status) == 'answered' ? 'selected' : '' }}>Answered</option>
                        <option value="completed" {{ old('status', $contact->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Send Answer</button>
                <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection 