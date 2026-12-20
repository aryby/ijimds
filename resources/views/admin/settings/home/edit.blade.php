@extends('layouts.admin')

@section('content')
    <div class="container">
        <h1>Home Page Settings</h1>

        <form action="{{ route('admin.settings.home.update', $homePage) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="welcome_message">Welcome Message</label>
                <input type="text" name="welcome_message" id="welcome_message" class="form-control" value="{{ $homePage->welcome_message }}">
            </div>

            <div class="form-group">
                <label for="content_1">Content 1</label>
                <textarea name="content_1" id="content_1" class="form-control">{{ $homePage->content_1 }}</textarea>
            </div>

            <div class="form-group">
                <label for="subtitle_2">Subtitle 2</label>
                <input type="text" name="subtitle_2" id="subtitle_2" class="form-control" value="{{ $homePage->subtitle_2 }}">
            </div>

            <div class="form-group">
                <label for="content_2">Content 2</label>
                <textarea name="content_2" id="content_2" class="form-control">{{ $homePage->content_2 }}</textarea>
            </div>

            <div class="form-group">
                <label for="image">Image</label>
                {{-- image input --}}
                <input type="file" name="image" id="image" class="form-control">
                @if($homePage->image)
                    <img src="{{ asset('storage/' . $homePage->image) }}" alt="Home Image" class="img-thumbnail mt-2" style="max-width: 200px;">
                @endif
            </div>

            <button type="submit" class="btn btn-primary mt-3">Update Home Settings</button>
        </form>
    </div>
@endsection