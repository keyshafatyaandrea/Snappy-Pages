@extends('templates.app')

@section('content')
<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3" style="color:#C11D1B;">
        <h2 class="fw-bold">Data Majalah</h2>
        <a href="{{ route('admin.magazines.create') }}" class="btn btn-danger">+ Tambah Majalah</a>
        <a href="{{ route('admin.magazines.export.excel') }}" class="btn btn-success">Export Excel</a>
        <a href="{{ route('admin.magazines.trash') }}" class="btn btn-secondary">Data Sampah</a>
    </div>

    <table class="table table-bordered table-striped align-middle">
        <thead class="bg-danger text-white">
            <tr>
                <th>#</th>
                <th>Judul</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Kategori</th>
                <th>Cover</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($magazines as $index => $magazine)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $magazine->title }}</td>
                <td>Rp {{ number_format($magazine->price, 0, ',', '.') }}</td>
                <td>{{ $magazine->stock }}</td>
                <td>{{ $magazine->category->name ?? '-' }}</td>
                <td>
                    @if($magazine->image)
                        <img src="{{ asset('storage/'.$magazine->image) }}" width="80" class="rounded">
                    @else
                        <span class="text-muted">Tidak ada cover</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.magazines.edit', $magazine->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.magazines.destroy', $magazine->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus majalah ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada data majalah</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $magazines->links() }}
    </div>
</div>
@endsection