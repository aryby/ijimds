@extends('layouts.admin')

@section('content')
    <div class="container">
        <h1>Create New Home Page</h1>

        <form action="{{ route('admin.settings.home.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="subtitle_1">Subtitle 1</label>
                <input type="text" name="subtitle_1" id="subtitle_1" class="form-control">
            </div>

            <div class="form-group">
                <label for="content_1">Content 1</label>
                <textarea name="content_1" id="content_1" class="form-control"></textarea>
            </div>

            <div class="form-group">
                <label for="subtitle_2">Subtitle 2</label>
                <input type="text" name="subtitle_2" id="subtitle_2" class="form-control">
            </div>

            <div class="form-group">
                <label for="content_2">Content 2</label>
                <textarea name="content_2" id="content_2" class="form-control"></textarea>
            </div>

            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" name="image" id="image" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Create Home Page</button>
        </form>
    </div>
@endsection
                