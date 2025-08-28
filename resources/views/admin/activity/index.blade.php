@extends('admin.dashboard.master')

@section('content')
    <div class="container">
        <h1 class="mb-4">All Student Activities</h1>

        <a href="{{ route('admin.activity.create') }}" class="btn btn-success mb-3">Create New</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Icon</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $activity)
                    <tr>
                        <td>{{ $activity->id }}</td>
                        <td>{{ $activity->title }}</td>
                        <td>{{ Str::limit($activity->body, 50) }}</td>
                        <td>
                           <img src="{{ asset('storage/' . $activity->icone) }}" alt="Icon" width="50" height="50">
                         </td>

                        <td>
                            <a href="{{ route('admin.activity.show', $activity) }}" class="btn btn-info btn-sm">View</a>
                            <a href="{{ route('admin.activity.edit', $activity) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form action="{{ route('admin.activity.destroy', $activity) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this activity?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No activities found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
