@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Post</h2>

    <form method="POST" action="{{ route('posts.update', $post) }}">
        @csrf 
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input 
                type="text" 
                name="title" 
                class="form-control" 
                value="{{ old('title', $post->title) }}"
            >
            @error('title')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
    <label class="form-label">Content</label>
    <textarea 
        id="content"
        name="content" 
        class="form-control" 
        rows="5"
    >{{ old('content', $post->content) }}</textarea>
    @error('content')
        <div class="text-danger mt-1">{{ $message }}</div>
    @enderror
</div>

        <button type="submit" class="btn btn-primary">
            Update Post
        </button>
    </form>
</div>

<!-- CKEditor Script -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#content'))
        .catch(error => {
            console.error(error);
        });
</script>

<!-- Increase editor height -->
<style>
.ck-editor__editable_inline {
    min-height: 400px; /* increase editor height */
}
</style>
@endsection
