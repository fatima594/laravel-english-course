@extends('admin.dashboard.master')

@section('title', 'Edit Blog Post')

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
    <h1 class="mb-4">Edit Training</h1>

    <form action="{{ route('admin.training.update', $training->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $training->title) }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ old('description', $training->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select name="category_id" class="form-select">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $training->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $training->start_date) }}">
        </div>

        <div class="mb-3">
            <label for="time" class="form-label">Time</label>
            <input type="text" name="time" class="form-control" value="{{ old('time', $training->time) }}">
        </div>

        <div class="mb-3">
            <label for="location" class="form-label">Location</label>
            <input type="text" name="location" class="form-control" value="{{ old('location', $training->location) }}">
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price ($)</label>
            <input type="number" name="price" class="form-control" value="{{ old('price', $training->price) }}">
        </div>
            <div class="mb-3">
            <label for="video" class="form-label">Video Link</label>
            <input type="file" name="video" class="form-control"  value="{{ old('video') }}">
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.training.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
