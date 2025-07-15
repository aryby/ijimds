@extends('layouts.admin')

@section('title', 'Answer History')

@section('content')
<div class="container-fluid">
    <div class="admin-card">
        <div class="admin-card-header">
            <h5 class="mb-0">Answer History for Contact: {{ $contact->name }}</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Answered By</th>
                        <th>Answer</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($answers as $answer)
                        <tr>
                            <td>{{ $answer->id }}</td>
                            <td>{{ $answer->admin->name ?? 'Admin' }}</td>
                            <td>{{ $answer->answer }}</td>
                            <td>{{ $answer->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.answers.edit', $answer) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.answers.destroy', $answer) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this answer?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-3">
                {{ $answers->links() }}
            </div>
        </div>
    </div>
    <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-secondary mt-3">Back to Contact</a>
</div>
@endsection 