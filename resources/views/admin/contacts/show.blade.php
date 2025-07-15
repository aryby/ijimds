@extends('layouts.admin')

@section('title', 'Contact Message')

@section('content')
<div class="container-fluid">
    <div class="admin-card mb-4">
        <div class="admin-card-header">
            <h5 class="mb-0">Contact Message #{{ $contact->id }}</h5>
        </div>
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">Name</dt>
                <dd class="col-sm-9">{{ $contact->name }}</dd>
                <dt class="col-sm-3">Email</dt>
                <dd class="col-sm-9">{{ $contact->email }}</dd>
                <dt class="col-sm-3">Subject</dt>
                <dd class="col-sm-9">{{ $contact->subject }}</dd>
                <dt class="col-sm-3">Message</dt>
                <dd class="col-sm-9">{{ $contact->message }}</dd>
                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9"><span class="badge bg-{{ $contact->status == 'completed' ? 'success' : ($contact->status == 'answered' ? 'info' : ($contact->status == 'processing' ? 'warning' : 'secondary')) }}">{{ ucfirst(str_replace('_', ' ', $contact->status)) }}</span></dd>
                <dt class="col-sm-3">Received</dt>
                <dd class="col-sm-9">{{ $contact->created_at->format('Y-m-d H:i') }}</dd>
            </dl>
        </div>
    </div>
    <div class="admin-card">
        <div class="admin-card-header">
            <h5 class="mb-0">Answer History</h5>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($contact->answers->count())
                <ul class="list-group">
                    @foreach($contact->answers as $answer)
                        <li class="list-group-item d-flex justify-content-between align-items-start">
                            <div>
                                <strong>{{ $answer->admin->name ?? 'Admin' }}:</strong>
                                <div>{{ $answer->answer }}</div>
                                <small class="text-muted">{{ $answer->created_at->format('Y-m-d H:i') }}</small>
                            </div>
                            <div class="ms-3">
                                <a href="{{ route('admin.answers.edit', $answer) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.answers.destroy', $answer) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this answer?')">Delete</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">No answers yet.</p>
            @endif
        </div>
    </div>
    @if($contact->status !== 'completed')
        <a href="{{ route('admin.contacts.answers.create', $contact) }}" class="btn btn-primary mt-3">Answer Contact</a>
    @endif
    <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary mt-3">Back to List</a>
</div>
@endsection 