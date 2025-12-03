@extends('templates.app')

@section('content')
<div class="container">
    <h1>Data Sampah Majalah</h1>

    <a href="{{ route('admin.magazines.index') }}" class="btn btn-danger mb-3">Kembali ke Data Majalah</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Deleted At</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($magazines as $magazine)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $magazine->title }}</td>
                    <td>{{ $magazine->category->name ?? '-' }}</td>
                    <td>Rp {{ number_format($magazine->price, 0, ',', '.') }}</td>
                    <td>{{ $magazine->deleted_at }}</td>
                    <td>
                        <form action="{{ route('admin.magazines.restore', $magazine->id) }}" method="POST" style="display:inline-block">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">Restore</button>
                        </form>
                        <form action="{{ route('admin.magazines.forceDelete', $magazine->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin hapus permanen?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data sampah</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection