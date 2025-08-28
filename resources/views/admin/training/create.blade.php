
@extends('admin.dashboard.master')

@section('title', 'Create Blog Post')
@section('content')

   @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
       @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif



<div class="container">
    <h1 class="mb-4">Add New Training</h1>

    <form action="{{ route('admin.training.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required value="{{ old('title') }}">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" rows="4" class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}">
        </div>

        <div class="mb-3">
            <label for="time" class="form-label">Time</label>
            <input type="text" name="time" class="form-control" placeholder="e.g., 10:00 AM - 12:00 PM" value="{{ old('time') }}">
        </div>

        <div class="mb-3">
            <label for="location" class="form-label">Location</label>
            <input type="text" name="location" class="form-control" value="{{ old('location') }}">
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price ($)</label>
            <input type="number" name="price" class="form-control" value="{{ old('price', 0) }}">
        </div>
        <div class="mb-3">
            <label for="video" class="form-label">Video Link</label>
            <input type="file" name="video" class="form-control"  placeholder="https://example.com/video.mp4"  value="{{ old('video') }}">
        </div>

        <button type="submit" class="btn btn-success">Create Training</button>
        <a href="{{ route('admin.training.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
