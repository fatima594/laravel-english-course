
@extends('admin.dashboard.master')

@section('content')
<div>
    <h1>About Us Details</h1>

    <div class="mb-3">
        <strong>Title:</strong>
        <p>{{ $about->title }}</p>
    </div>

    <div class="mb-3">
        <strong>Description:</strong>
        <p>{{ $about->description }}</p>
    </div>

    <div class="mb-3">
        <strong>Years:</strong>
        <p>{{ $about->years ?? 'Not specified' }}</p>
    </div>

    <div class="mb-3">
        <strong>Students:</strong>
        <p>{{ $about->students ?? 'Not specified' }}</p>
    </div>

    <div class="mb-3">
        <strong>Faculty:</strong>
        <p>{{ $about->faculty ?? 'Not specified' }}</p>
    </div>

    <div class="mb-3">
        <strong>Signature Name:</strong>
        <p>{{ $about->signature_name ?? 'Not specified' }}</p>
    </div>

    <div class="mb-3">
        <strong>Signature Title:</strong>
        <p>{{ $about->signature_title ?? 'Not specified' }}</p>
    </div>

    <div class="mb-3">
        <strong>Mission:</strong>
        <p>{{ $about->mission ?? 'Not specified' }}</p>
    </div>

    <div class="mb-3">
        <strong>Vision:</strong>
        <p>{{ $about->vision ?? 'Not specified' }}</p>
    </div>

    <div class="mb-3">
        <strong>Values:</strong>
        <p>{{ $about->values ?? 'Not specified' }}</p>
    </div>

    <div class="mb-3">
        <strong>Signature Image:</strong>
        @if($about->signature_image)
        <img src="{{ Storage::url($about->signature_image) }}" alt="Signature Image" width="150">
        @else
        <p>Not uploaded</p>
        @endif
    </div>

    <div class="mb-3">
        <strong>Image Top:</strong>
        @if($about->image_top)
        <img src="{{ Storage::url($about->image_top) }}" alt="Image Top" width="150">
        @else
        <p>Not uploaded</p>
        @endif
    </div>

    <div class="mb-3">
        <strong>Image Bottom:</strong>
        @if($about->image_bottom)
        <img src="{{ Storage::url($about->image_bottom) }}" alt="Image Bottom" width="150">
        @else
        <p>Not uploaded</p>
        @endif
    </div>

    <a href="{{ route('admin.about.index') }}" class="btn btn-secondary">Back to List</a>
</div>
@endsection








