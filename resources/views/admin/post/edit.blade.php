@extends('admin.dashboard.master')

@section('title', 'Edit Blog Post')

@section('content')


  @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div class="container mt-5">
        <h1>Edit Blog Post</h1>
        <form id="editBlogForm" action="{{ route('admin.post.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" id="title" name="title" class="form-control" value="{{ $post->title }}" required>
            </div>
            <div class="mb-3">
                <label for="alt" class="form-label">Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="enter your text   ">
            </div>
               <div class="mb-3">
                <label for="alt" class="form-label">Type</label>
                <input type="text" id="type" name="type" class="form-control" value="{{ old('type') }}" placeholder="enter your type   ">
            </div>

            <div class="mb-3">
                <label for="body" class="form-label">body</label>
                <textarea id="body" name="body" class="form-control" rows="5" required>{{ old('body', $post->body) }}</textarea>
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Category</label>
                <select id="category_id" name="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $post->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>




            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" id="image" name="image" class="form-control">
                @if ($post->image)
                <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" width="100">
                @else
                    <span>No Image</span>
                @endif
            </div>




            <div class="mb-3">
                <label for="smalimage" class="form-label">Smal Image</label>
                <input type="file" id="smalimage" name="smalimage" class="form-control">
                @if ($post->smalimage)
                <img src="{{ Storage::url($post->smalimage) }}" alt="{{ $post->title }}" width="100">
                @else
                    <span>No Image</span>
                @endif
            </div>
            <button type="submit" class="btn btn-success">Update Post</button>
        </form>
    </div>


    <script src="https://cdn.ckeditor.com/ckeditor5/latest/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#body'), {
                language: 'en',  // جعل المحرر يعمل باللغة العربية
                directionality: 'ltr',  // الكتابة من اليمين لليسار
                toolbar: [
                    'heading',
                    '|',
                    'bold',
                    'italic',
                    'link',
                    'bulletedList',
                    'numberedList',
                    '|',
                    'blockQuote',
                    'undo',
                    'redo'
                ],
                heading: {
                    options: [
                        { model: 'paragraph', view: 'p', title: 'Paragraph', class: 'ck-heading_paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                        { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                        { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                        { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' }

                    ]
                }
            })
            .catch(error => {
                console.error(error);
            });
    </script>


@endsection
