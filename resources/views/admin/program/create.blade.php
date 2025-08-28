
@extends('admin.dashboard.master')

@section('content')
<div class="container py-4">
    <h2>Create Program</h2>

    <form action="{{ route('admin.program.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Program Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Program Description</label>
            <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="level" class="form-label">Level</label>
            <input type="text" name="level" class="form-control" value="{{ old('level') }}" required>
        </div>

        <div class="mb-3">
            <label for="duration" class="form-label">Duration</label>
            <input type="text" name="duration" class="form-control" value="{{ old('duration') }}" required>
        </div>

        <div class="mb-3">
            <label for="start_dates" class="form-label">Start Date</label>
            <input type="date" name="start_dates" class="form-control" value="{{ old('start_dates') }}" required>
        </div>

        <br>

        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                <option disabled selected>Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <br>

        <div class="mb-3">
            <label for="image_path" class="form-label">Program Image</label>
            <input type="file" name="image_path" class="form-control" accept="image/*" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Is Active?</label>
            <select name="is_active" class="form-select" required>
                <option value="1" {{ old('is_active') == 1 ? 'selected' : '' }}>Yes</option>
                <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>No</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Create Program</button>
    </form>
</div>
@endsection
