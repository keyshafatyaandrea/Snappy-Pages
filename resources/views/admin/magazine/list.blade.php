@extends('templates.app')

@section('title', 'Kelola Majalah')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4 text-danger">Kelola Majalah</h2>

    <a href="{{ route('admin.magazines.create') }}" class="btn btn-danger mb-3">+ Tambah Majalah</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($magazines as $mag)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $mag->title }}</td>
                    <td>{{ $mag->category->name ?? '-' }}</td>
                    <td>Rp {{ number_format($mag->price,0,',','.') }}</td>
                    <td>{{ $mag->stock }}</td>
                    <td>
                        <a href="{{ route('admin.magazines.show', $mag->id) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('admin.magazines.edit', $mag->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.magazines.destroy', $mag->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada majalah</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-3">
        {{ $magazines->links() }}
    </div>
</div>
@endsection