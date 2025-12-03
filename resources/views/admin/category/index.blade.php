@extends('templates.app')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Category Data</h2>

    <a href="{{ route('admin.categories.create') }}" class="btn btn-danger mb-3">Add Category</a>

    <table class="table table-bordered table-striped align-middle text-center">
        <thead class="bg-danger text-white">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $i => $cat)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $cat->name }}</td>
                <td>{{ $cat->description ?? '-' }}</td>
                <td>
                    <a href="{{ route('admin.categories.edit', $cat->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">No categories yet</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection