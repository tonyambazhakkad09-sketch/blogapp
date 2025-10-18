@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4 text-2xl">Create Post</h1>

    <form method="POST" action="{{ route('posts.store') }}">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}">
            @error('title')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
    <label for="content" class="form-label">Content</label>
    <textarea id="content" name="content" class="form-control">{{ old('content') }}</textarea>
    @error('content')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>


        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#content'))
        .catch(error => {
            console.error(error);
        });
</script>
<style>
.ck-editor__editable_inline {
    min-height: 400px; /* increase editor height */
}
</style>
@endsection
