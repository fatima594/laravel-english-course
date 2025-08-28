@extends('admin.dashboard.master')

@section('title', 'Training')

@section('content')
<div class="container">
    <h1 class="mb-4">Trainings List</h1>
    <a href="{{ route('admin.training.create') }}" class="btn btn-success mb-3">+ Add Training</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Category</th>
                <th>Start Date</th>
                <th>Time</th>
                <th>Location</th>
                <th>Price</th>
                <th>Video</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($trainings as $training)
            <tr>
                <td>{{ $training->title }}</td>
                <td>{{ Str::limit($training->description, 50) }}</td>
                <td>{{ $training->category->name ?? 'N/A' }}</td>
                <td>{{ $training->start_date }}</td>
                <td>{{ $training->time }}</td>
                <td>{{ $training->location }}</td>
                <td>${{ $training->price }}</td>
                  <td>
                    @if($training->video)
                       <video width="320" height="240" controls>
                               <source src="{{ asset('storage/' . $training->video) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                       </video>
                     @endif

                </td>
                <td>
                    <a href="{{ route('admin.training.show', $training) }}" class="btn btn-info btn-sm">Show</a>
                    <a href="{{ route('admin.training.edit', $training) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.training.destroy', $training) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this training?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
