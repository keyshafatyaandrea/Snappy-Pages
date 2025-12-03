@extends('templates.app')

@section('title', 'Manage Users')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Manage User Data</h2>

    <div class="mb-3 d-flex gap-2">
        <a href="{{ route('admin.users.create') }}" class="btn btn-danger">+ Add User</a>
        <a href="{{ route('admin.users.export.excel') }}" class="btn btn-success">Export Excel</a>

        <!-- Tombol Export PDF baru -->
        <a href="{{ route('admin.users.export.pdf') }}" class="btn btn-warning">
            <i class="fa fa-file-pdf"></i> Export PDF
        </a>

        <a href="{{ route('admin.users.trash') }}" class="btn btn-secondary">Trash Data</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="bg-danger text-white">
                <tr>
                    <th>No</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $user)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $user->first_name }}</td>
                    <td>{{ $user->last_name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'secondary' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this user?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">No user data yet</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection