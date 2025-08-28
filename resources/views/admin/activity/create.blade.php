@extends('admin.dashboard.master')

@section('content')
    <h1>Create Activity</h1>

    <form action="{{ route('admin.activity.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="text" name="title" placeholder="Title" required><br>
        <textarea name="body" placeholder="Description" required></textarea><br>
        <input type="file" name="icone" placeholder="Icon class" required><br>
        <button type="submit">Save</button>
    </form>
@endsection
