@extends('layouts.admin')

@section('content')

    <div class="container">
        <h1>Sidebar Details</h1>

        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <td>{{ $sideBar->id }}</td>
            </tr>
            <tr>
                <th>Editor-in-Chief</th>
                <td>{{ $sideBar->editor_in_chief }}</td>
            </tr>
            <tr>
                <th>University</th>
                <td>{{ $sideBar->university }}</td>
            </tr>
            <tr>
                <th>Country</th>
                <td>{{ $sideBar->country }}</td>
            </tr>
            <tr>
                <th>Frequency</th>
                <td>{{ $sideBar->frequency }}</td>
            </tr>
            <tr>
                <th>Submission to First Decision</th>
                <td>{{ $sideBar->submission_to_first_decision }}</td>
            </tr>
            <tr>
                <th>Submission to Acceptance</th>
                <td>{{ $sideBar->submission_to_acceptance }}</td>
            </tr>
            <tr>
                <th>Accept to Publish</th>
                <td>{{ $sideBar->accept_to_publish }}</td>
            </tr>
            <tr>
                <th>Acceptance Rate</th>
                <td>{{ $sideBar->acceptance_rate }}</td>
            </tr>
            <tr>
                <th>ISSN</th>
                <td>{{ $sideBar->issn }}</td>
            </tr>

        </table>

        <!-- Back Button -->
        <a href="{{ route('admin.settings.sidebar.index') }}" class="btn btn-secondary">Back to Sidebar List</a>

    </div>

@endsection