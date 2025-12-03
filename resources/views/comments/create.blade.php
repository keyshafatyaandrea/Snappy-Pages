@extends('layouts.app')

@section('content')
<h1>Add Comment</h1>
<form action="{{ route('comments.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>User</label>
        <select name="user_id" class="form-control" required>
            <option value="">--Select User--</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Magazine</label>
        <select name="magazine_id" class="form-control" required>
            <option value="">--Select Magazine--</option>
            @foreach($magazines as $magazine)
                <option value="{{ $magazine->id }}">{{ $magazine->title }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Content</label>
        <textarea name="content" class="form-control" rows="3" required></textarea>
    </div>

    <button class="btn btn-primary">Save</button>
</form>
@endsection
