
@extends('admin.dashboard.master')
@section('content')
<div class="container py-4">
    <h2 class="mb-4">Program Details</h2>

    <div class="card shadow-sm">
        <div class="row g-0">
            @if($program->image_path)
                <div class="col-md-4">
                    <img src="{{ asset('storage/' . $program->image_path) }}" class="img-fluid rounded-start" alt="Program Image">
                </div>
            @endif
            <div class="col-md-8">
                <div class="card-body">
                    <h4 class="card-title">{{ $program->title }}</h4>

                    <p><strong>Description:</strong> {{ $program->description }}</p>

                    <p><strong>Level:</strong> {{ $program->level }}</p>

                    <p><strong>Duration:</strong> {{ $program->duration }}</p>

                    <p><strong>Start Date:</strong> {{ $program->start_dates }}</p>

                    <p><strong>Category:</strong> {{ $program->category->name ?? 'N/A' }}</p>

                    <p>
                        <strong>Status:</strong>
                        <span class="badge {{ $program->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $program->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </p>

                    <a href="{{ route('admin.program.index') }}" class="btn btn-secondary mt-3">← Back to List</a>
                    <a href="{{ route('admin.program.edit', $program->id) }}" class="btn btn-warning mt-3">Edit Program</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection







