@extends('layouts.admin')

@section('title', 'Create Sidebar')

@section('content')

    <div class="container">
        <h1>Create Sidebar</h1>

        <form action="{{ route('admin.settings.sidebar.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="editor_in_chief" class="form-label">Editor-in-Chief</label>
                <input type="text" class="form-control" id="editor_in_chief" name="editor_in_chief" required>
            </div>

            <div class="mb-3">
                <label for="university" class="form-label">University</label>
                <input type="text" class="form-control" id="university" name="university">
            </div>

            <div class="mb-3">
                <label for="country" class="form-label">Country</label>
                <input type="text" class="form-control" id="country" name="country">
            </div>

            <div class="mb-3">
                <label for="frequency" class="form-label">Frequency</label>
                <input type="text" class="form-control" id="frequency" name="frequency">
            </div>

            <div class="mb-3">
                <label for="submission_to_first_decision" class="form-label">Submission to First Decision</label>
                <input type="text" class="form-control" id="submission_to_first_decision"
                    name="submission_to_first_decision">
            </div>

            <div class="mb-3">
                <label for="submission_to_acceptance" class="form-label">Submission to Acceptance</label>
                <input type="text" class="form-control" id="submission_to_acceptance"
                    name="submission_to_acceptance">
            </div>

            <div class="mb-3">
                <label for="accept_to_publish" class="form-label">Accept to Publish</label>
                <input type="text" class="form-control" id="accept_to_publish" name="accept_to_publish">
            </div>

            <div class="mb-3">
                <label for="acceptance_rate" class="form-label">Acceptance Rate</label>
                <input type="text" class="form-control" id="acceptance_rate" name="acceptance_rate">
            </div>

            <div class="mb-3">
                <label for="issn" class="form-label">ISSN</label>
                <input type="text" class="form-control" id="issn" name="issn">
            </div>

            <button type="submit" class="btn btn-primary">Create Sidebar</button>
        </form>
    </div>

@endsection