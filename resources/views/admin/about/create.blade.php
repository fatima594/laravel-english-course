
@extends('admin.dashboard.master')


@section('content')
<div>
    <h1>Create About Us</h1>
    <form action="{{ route('admin.about.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div>
            <label>Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>

        <div>
            <label>Years</label>
            <input type="number" name="years" class="form-control">
        </div>

        <div>
            <label>Students</label>
            <input type="number" name="students" class="form-control">
        </div>

        <div>
            <label>Faculty</label>
            <input type="text" name="faculty" class="form-control">
        </div>

        <div>
            <label>Signature Image</label>
            <input type="file" name="signature_image" class="form-control">
        </div>

        <div>
            <label>Signature Name</label>
            <input type="text" name="signature_name" class="form-control">
        </div>

        <div>
            <label>Signature Title</label>
            <input type="text" name="signature_title" class="form-control">
        </div>

        <div>
            <label>Image Top</label>
            <input type="file" name="image_top" class="form-control">
        </div>

        <div>
            <label>Image Bottom</label>
            <input type="file" name="image_bottom" class="form-control">
        </div>

        <div>
            <label>Mission</label>
            <textarea name="mission" class="form-control"></textarea>
        </div>

        <div>
            <label>Vision</label>
            <textarea name="vision" class="form-control"></textarea>
        </div>

        <div>
            <label>Values</label>
            <textarea name="values" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>
@endsection
