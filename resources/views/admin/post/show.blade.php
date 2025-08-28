@extends('admin.dashboard.master')

@section('title', $post->title)

@section('content')
    <div class="container mt-5">
        <h1>{{ $post->title }}</h1>
         <h1>{{ $post->name }}</h1>
        <h1>{{ $post->type }}</h1>



        <!-- Display Image -->
        @if ($post->image)
        <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" style="width:50px; height:50px; !important;">
        @else
            <span>No Image</span>
        @endif

          <!-- Display SmalImage -->
        @if ($post->smalimage)
        <img src="{{ Storage::url($post->smalimage) }}" alt="{{ $post->title }}" style="width:50px; height:50px; !important;">
        @else
            <span>No Image</span>
        @endif

        <!-- Display Slug -->
        <div class="mt-3">
            <strong>Slug:</strong> {{ $post->slug }}
        </div>

        <!-- Display Category -->
        <div class="mt-3">
            <strong>Category:</strong> {{ $post->category->name ?? 'No Category' }}
        </div>


        <!-- Display Description -->
        <div class="mt-3">
            <strong>Description:</strong>
            <p>{!! nl2br(e($post->body)) !!}</p>
        </div>



        <!-- Back to List Button -->
        <a href="{{ route('admin.post.index') }}" class="btn btn-secondary mt-3">Back to post List</a>
    </div>
@endsection
