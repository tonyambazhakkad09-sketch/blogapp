@extends('layouts.master')

@section('content')
<h2 class="mb-4 text-2xl">All Posts</h2>

<a href="{{ route('posts.create') }}" class="btn btn-primary mb-3">Create Post</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Content</th>
            <th>Author</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($posts as $i => $post)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $post->title }}</td>
            <td>{!! $post->content !!}</td>
            <td>{{ $post->user->name }}</td>
            <td>
                @if(Auth::id() === $post->user_id)
                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-primary">Edit</a>

                    <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                            Delete
                        </button>
                    </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
