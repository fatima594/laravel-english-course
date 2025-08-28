@extends('admin.dashboard.master')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Programs</h2>
        <a href="{{ route('admin.program.create') }}" class="btn btn-success">+ Add Program</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($programs->count())
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Level</th>
                    <th>Duration</th>
                    <th>Start Date</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($programs as $program)
                <tr>
                    <td>{{ $program->id }}</td>
                    <td>{{ $program->title }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($program->description, 50) }}</td>
                    <td>{{ $program->level }}</td>
                    <td>{{ $program->duration }}</td>
                    <td>{{ $program->start_dates }}</td>
                    <td>{{ $program->category->name ?? 'N/A' }}</td>
                    <td>
                        <span class="badge {{ $program->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $program->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        @if($program->image_path)
                            <img src="{{ asset('storage/' . $program->image_path) }}" width="60" class="img-thumbnail">
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.program.show', $program->id) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('admin.program.edit', $program->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.program.destroy', $program->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this program?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $programs->links() }}
    @else
        <div class="alert alert-info">No programs found.</div>
    @endif
</div>
@endsection
