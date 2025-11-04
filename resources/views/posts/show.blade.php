@extends('layouts.app')

@section('content')
<h2>Post Content</h2>

<a class="btn btn-primary" href="{{ route('posts.index') }}"> Back</a>

<div style="margin-top: 20px; border: 1px solid #ccc; padding: 15px; border-radius: 5px;">
    <div class="form-group">
        <strong>User Name:</strong>
        {{ $post->user_name }}
    </div>
    <div class="form-group">
        <strong>Content:</strong>
        {{ $post->content }}
    </div>
    <div class="form-group">
        <strong>Posted:</strong>
        {{ $post->created_at->diffForHumans() }}
    </div>
</div>
@endsection