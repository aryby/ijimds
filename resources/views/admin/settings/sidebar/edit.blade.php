@extends('layouts.admin')

@section('content')
    <div class="container">
        <h1>Edit Sidebar</h1>

        <form action="{{ route('admin.settings.sidebar.update', ['sidebar' => $sideBar->id]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="editor_in_chief">Editor-in-Chief</label>
                <input type="text" name="editor_in_chief" id="editor_in_chief" class="form-control" value="{{ $sideBar->editor_in_chief }}" required>
            </div>

            <div class="form-group">
                <label for="university">University</label>
                <input type="text" name="university" id="university" class="form-control" value="{{ $sideBar->university }}" required>
            </div>

            <div class="form-group">
                <label for="country">Country</label>
                <input type="text" name="country" id="country" class="form-control" value="{{ $sideBar->country }}" required>
            </div>

            <div class="form-group">
                <label for="frequency">Frequency</label>
                <input type="text" name="frequency" id="frequency" class="form-control" value="{{ $sideBar->frequency }}" required>
            </div>

            <div class="form-group">
                <label for="submission_to_first_decision">Submission to First Decision</label>
                <input type="text" name="submission_to_first_decision" id="submission_to_first_decision" class("form-control") value="{{ $sideBar->submission_to_first_decision }}" required>
            </div>

            <div class="form-group">
                <label for="submission_to_acceptance">Submission to Acceptance</label>
                <input type="text" name="submission_to_acceptance" id("submission_to_acceptance") class("form-control") value="{{ $sideBar->submission_to_acceptance }}" required>
            </div>

            <div class "form-group">
                <label for "accept_to_publish">Accept to Publish</label>
                <input type "text" name "accept_to_publish" id "accept_to_publish" class "form-control" value "{{ $sideBar->accept_to_publish }}" required>
            </div>

            <div class "form-group">
                <label for "acceptance_rate">Acceptance Rate</label>
                <input type "text" name "acceptance_rate" id "acceptance_rate" class "form-control" value "{{ $sideBar->acceptance_rate }}" required>
            </div>

            <div class "form-group">
                <label for "issn">ISSN</label>
                <input type "text" name "issn" id "issn" class "form-control" value "{{ $sideBar->issn }}" required>
            </div>

            <button type "submit" class "btn btn-primary">Update Sidebar</button>
        </form>
    </div>
@endsection