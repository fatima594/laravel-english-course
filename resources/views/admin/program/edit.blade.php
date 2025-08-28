
@extends('admin.dashboard.master')

@section('content')
<div class="container py-4">
    <h2>Edit Program</h2>

    <form action="{{ route('admin.program.update', $program->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Program Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $program->title) }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Program Description</label>
            <textarea name="description" class="form-control" rows="4" required>{{ old('description', $program->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="level" class="form-label">Level</label>
            <input type="text" name="level" class="form-control" value="{{ old('level', $program->level) }}" required>
        </div>

        <div class="mb-3">
            <label for="duration" class="form-label">Duration</label>
            <input type="text" name="duration" class="form-control" value="{{ old('duration', $program->duration) }}" required>
        </div>

        <div class="mb-3">
            <label for="start_dates" class="form-label">Start Date</label>
            <input type="date" name="start_dates" class="form-control" value="{{ old('start_dates', $program->start_dates) }}" required>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $program->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Image:</label><br>
            @if($program->image_path)
                <img src="{{ asset('storage/' . $program->image_path) }}" width="120" class="mb-2 img-thumbnail">
            @else
                <p>No image uploaded.</p>
            @endif
        </div>

        <div class="mb-3">
            <label for="image_path" class="form-label">Update Image</label>
            <input type="file" name="image_path" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label">Is Active?</label>
            <select name="is_active" class="form-select" required>
                <option value="1" {{ $program->is_active ? 'selected' : '' }}>Yes</option>
                <option value="0" {{ !$program->is_active ? 'selected' : '' }}>No</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update Program</button>
    </form>
</div>
@endsection
