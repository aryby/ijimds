@extends('layouts.admin')

@section('content')

    <div class="container">
        <h1>Sidebar Management</h1>

        <a href="{{ route('admin.settings.sidebar.create') }}" class="btn btn-primary mb-3">Create New Sidebar</a>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Editor-in-Chief</th>
                    <th>University</th>
                    <th>Country</th>
                    <th>Frequency</th>
                    <th>Submission to First Decision</th>
                    <th>Submission to Acceptance</th>
                    <th>Accept to Publish</th>
                    <th>Acceptance Rate</th>
                    <th>ISSN</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sidebars as $sidebar)
                    <tr>
                        <td>{{ $sidebar->id }}</td>
                        <td>{{ $sidebar->editor_in_chief }}</td>
                        <td>{{ $sidebar->university }}</td>
                        <td>{{ $sidebar->country }}</td>
                        <td>{{ $sidebar->frequency }}</td>
                        <td>{{ $sidebar->submission_to_first_decision }}</td>
                        <td>{{ $sidebar->submission_to_acceptance }}</td>
                        <td>{{ $sidebar->accept_to_publish }}</td>
                        <td>{{ $sidebar->acceptance_rate }}</td>
                        <td>{{ $sidebar->issn }}</td>
                        <td>
                            <a href="{{ route('admin.settings.sidebar.edit', ['sidebar' => $sidebar->id]) }}" class="btn btn-warning btn-sm">Edit</a>

                            <!-- Delete Form -->
                            <form action="{{ route('admin.settings.sidebar.destroy', ['sidebar' => $sidebar->id]) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this sidebar?');">Delete</button>
                            </form>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection