@extends('admin.dashboard.master')

@section('content')

    <!-- عرض رسائل الأخطاء إن وجدت -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- عرض رسالة النجاح إن وجدت -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
     <h1>Edit Activity</h1>

    <form action="{{ route('admin.activity.update', $activity) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="text" name="title" value="{{ $activity->title }}" required><br>
        <textarea name="body" required>{{ $activity->body }}</textarea><br>
   <div class="mb-3">
            <label> Icon</label>
            <input type="file" name="icone" class="form-control">
            @if($activity->icone)
            <img src="{{ Storage::url($activity->icone) }}" alt="icon " width="100">
            @endif
        </div>
         <button type="submit">Update</button>
    </form>
@endsection
