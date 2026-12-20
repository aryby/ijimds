@extends('layouts.admin')

@section('content')
    <div class="container">
        <h1>Home Page Settings</h1>

            <div class="form-group">
                <label for="home_content">Home Content</label>
                {{-- create new home page link  --}}
                <a href="{{ route('admin.settings.home.create') }}" class="btn btn-primary mb-3">Create New Home Page</a>
                {{-- table of all homePages --}}
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Subtitle 1</th>
                            <th>Content 1</th>
                            <th>Subtitle 2</th>
                            <th>Content 2</th>
                            <th>Image</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($homePages as $homePage)
                            <tr>
                                <td>{{ $homePage->id }}</td>
                                <td>{{ $homePage->title }}</td>
                                <td>{{ $homePage->subtitle_1 }}</td>
                                <td>{{ $homePage->content_1 }}</td>
                                <td>{{ $homePage->subtitle_2 }}</td>
                                <td>{{ $homePage->content_2 }}</td>
                                <td>
                                    @if($homePage->image)
                                        <img src="{{ asset('storage/' . $homePage->image) }}" alt="Home Image" class="img-thumbnail" style="max-width: 100px;">
                                    @else
                                        No Image
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Update Home Content</button>
    </div>
@endsection