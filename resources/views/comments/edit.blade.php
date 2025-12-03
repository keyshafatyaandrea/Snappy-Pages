@extends('layouts.app')

@section('content')
<h1>Edit Comment</h1>
<form action="{{ route('comments.update', $comment->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>User</label>
        <select name="user_id" class="form-control" required>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ $comment->user_id == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Magazine</label>
        <select name="magazine_id" class="form-control" required>
            @foreach($magazines as $magazine)
                <option value="{{ $magazine->id }}" {{ $comment->magazine_id == $magazine->id ? 'selected' : '' }}>
                    {{ $magazine->title }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Content</label>
        <textarea name="content" class="form-control" rows="3" required>{{ $comment->content }}</textarea>
    </div>

    <button class="btn btn-primary">Update</button>
</form>
@endsection
