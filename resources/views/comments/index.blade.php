@extends('templates.app')

@section('content')
<h1>Comments</h1>
<a href="{{ route('comments.create') }}" class="btn btn-primary">Add Comment</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table mt-3">
    <thead>
        <tr>
            <th>User</th>
            <th>Magazine</th>
            <th>Content</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($comments as $comment)
        <tr>
            <td>{{ $comment->user->name }}</td>
            <td>{{ $comment->magazine->title }}</td>
            <td>{{ $comment->content }}</td>
            <td>
                <a href="{{ route('comments.edit', $comment->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
                @if($comment->trashed())
                    <form action="{{ route('comments.restore', $comment->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button class="btn btn-sm btn-success">Restore</button>
                    </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
