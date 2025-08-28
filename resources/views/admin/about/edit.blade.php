
@extends('admin.dashboard.master')

@section('content')
<div>
    <h1>Edit About Us</h1>
    <form action="{{ route('admin.about.update', $about->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ $about->title }}">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ $about->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Years</label>
            <input type="number" name="years" class="form-control" value="{{ $about->years }}">
        </div>

        <div class="mb-3">
            <label>Students</label>
            <input type="number" name="students" class="form-control" value="{{ $about->students }}">
        </div>

        <div class="mb-3">
            <label>Faculty</label>
            <input type="text" name="faculty" class="form-control" value="{{ $about->faculty }}">
        </div>

        <div class="mb-3">
            <label>Signature Image</label>
            <input type="file" name="signature_image" class="form-control">
            @if($about->signature_image)
            <img src="{{ Storage::url($about->signature_image) }}" alt="Signature Image" width="100">
            @endif
        </div>

        <div class="mb-3">
            <label>Signature Name</label>
            <input type="text" name="signature_name" class="form-control" value="{{ $about->signature_name }}">
        </div>

        <div class="mb-3">
            <label>Signature Title</label>
            <input type="text" name="signature_title" class="form-control" value="{{ $about->signature_title }}">
        </div>

        <div class="mb-3">
            <label>Image Top</label>
            <input type="file" name="image_top" class="form-control">
            @if($about->image_top)
            <img src="{{ Storage::url($about->image_top) }}" alt="Image Top" width="100">
            @endif
        </div>

        <div class="mb-3">
            <label>Image Bottom</label>
            <input type="file" name="image_bottom" class="form-control">
            @if($about->image_bottom)
            <img src="{{ Storage::url($about->image_bottom) }}" alt="Image Bottom" width="100">
            @endif
        </div>

        <div class="mb-3">
            <label>Mission</label>
            <textarea name="mission" class="form-control">{{ $about->mission }}</textarea>
        </div>

        <div class="mb-3">
            <label>Vision</label>
            <textarea name="vision" class="form-control">{{ $about->vision }}</textarea>
        </div>

        <div class="mb-3">
            <label>Values</label>
            <textarea name="values" class="form-control">{{ $about->values }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
@endsection
