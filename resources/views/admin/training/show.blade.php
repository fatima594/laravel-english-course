@extends('admin.dashboard.master')

@section('title', $post->title)

@section('content')
<div class="container">
    <h1 class="mb-4">Training Details</h1>

    <div class="card">
        <div class="card-body">
            <h4>{{ $training->title }}</h4>
            <p><strong>Category:</strong> {{ $training->category->name ?? 'N/A' }}</p>
            <p><strong>Description:</strong> {{ $training->description }}</p>
            <p><strong>Start Date:</strong> {{ $training->start_date }}</p>
            <p><strong>Time:</strong> {{ $training->time }}</p>
            <p><strong>Location:</strong> {{ $training->location }}</p>
            <p><strong>Price:</strong> ${{ $training->price }}</p>
        </div>
        <div class="card-footer text-end">
            <a href="{{ route('admin.training.edit', $training->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('admin.training.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
