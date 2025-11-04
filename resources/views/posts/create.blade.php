@extends('layouts.app')

@section('content')
<h2>Create Post</h2>

<a class="btn btn-primary" href="{{ route('posts.index') }}"> Back</a>

<form action="{{ route('posts.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="user_name">Name:</label>
        <input type="text" name="user_name" class="form-control" required>
        @error('user_name')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
        <label for="content">Content:</label>
        <textarea class="form-control" name="content" rows="5" required></textarea>
        @error('content')<span class="error">{{ $message }}</span>@enderror
    </div>

    <button type="submit" class="btn btn-success">Save</button>
</form>
@endsection