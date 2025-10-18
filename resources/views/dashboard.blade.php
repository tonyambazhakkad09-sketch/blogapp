@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Dashboard</h2>

    <a href="{{ route('posts.create') }}" class="btn btn-primary mb-3">Create Post</a>

    @if($posts->count() > 0)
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
                        <td>{{ $post->user->name }}</td> {{-- Display author name --}}
                        <td>
                            @if(Auth::id() === $post->user_id)
                                <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            @else
                                <span class="text-muted">Not allowed</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No posts found. Create one!</p>
    @endif
</div>
@endsection
