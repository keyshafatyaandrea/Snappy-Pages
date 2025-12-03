@extends('templates.app')

@section('title', 'Data Sampah User')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4" style="color:#C11D1B;">Data Sampah User</h2>

    <a href="{{ route('admin.users') }}" class="btn btn-outline-danger mb-3">← Kembali</a>
    

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="bg-secondary text-white">
                <tr>
                    <th>No</th>
                    <th>Nama Depan</th>
                    <th>Nama Belakang</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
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
                        <form action="{{ route('admin.users.restore', $user->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-warning">Restore</button>
                        </form>
                        <form action="{{ route('admin.users.forceDelete', $user->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin mau hapus permanen user ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data di sampah</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection