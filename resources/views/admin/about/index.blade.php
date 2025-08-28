@extends('admin.dashboard.master')


@section('content')
<div>
    <h1>About Us</h1>
    <a href="{{ route('admin.about.create') }}" class="btn btn-primary">Create New</a>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Years</th>
                <th>Students</th>
                <th>Faculty</th>
                <th>Signature Image</th>
                <th>Signature Name</th>
                <th>Signature Title</th>
                <th>Image Top</th>
                <th>Image Bottom</th>
                <th>Mission</th>
                <th>Vision</th>
                <th>Values</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($about_us as $about)
            <tr>
                <td>{{ $about->id }}</td>
                <td>{{ $about->title }}</td>
                <td>{{ Str::limit($about->description, 50) }}</td>
                <td>{{ $about->years }}</td>
                <td>{{ $about->students }}</td>
                <td>{{ $about->faculty }}</td>
                <td>
                    @if($about->signature_image)
                    <img src="{{ Storage::url($about->signature_image) }}" alt="Signature Image" width="50">
                    @endif
                </td>
                <td>{{ $about->signature_name }}</td>
                <td>{{ $about->signature_title }}</td>
                <td>
                    @if($about->image_top)
                    <img src="{{ Storage::url($about->image_top) }}" alt="Image Top" width="50">
                    @endif
                </td>
                <td>
                    @if($about->image_bottom)
                    <img src="{{ Storage::url($about->image_bottom) }}" alt="Image Bottom" width="50">
                    @endif
                </td>
                <td>{{ Str::limit($about->mission, 50) }}</td>
                <td>{{ Str::limit($about->vision, 50) }}</td>
                <td>{{ Str::limit($about->values, 50) }}</td>
                <td>
                    <a href="{{ route('admin.about.edit', $about->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('admin.about.destroy', $about->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
