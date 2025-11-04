@extends('layouts.app')

@section('content')
<div class="header">
    <h2>Posts</h2>
    <a class="btn btn-success" href="{{ route('posts.create') }}">New Post</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Content</th>
            <th width="280px">Options</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($posts as $post)
        <tr>
            <td>{{ $post->id }}</td>
            <td>{{ $post->user_name }}</td>
            <td>{{ Str::limit($post->content, 50) }}</td>
            <td>
                <form action="{{ route('posts.destroy',$post->id) }}" method="POST">
                    <a class="btn btn-primary" href="{{ route('posts.show',$post->id) }}">View</a>
                    <a class="btn btn-warning" href="{{ route('posts.edit',$post->id) }}">Edit</a>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{!! $posts->links() !!}

@endsection