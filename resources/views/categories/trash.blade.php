@extends('templates.app') 

@section('content')
<div class="container">
    <h1>Data Sampah Kategori</h1>

    <a href="{{ route('admin.categories.index') }}" class="btn btn-primary mb-3">Kembali ke Data Kategori</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Deleted At</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->deleted_at }}</td>
                    <td>
                        <form action="{{ route('admin.categories.restore', $category->id) }}" method="POST" style="display:inline-block">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">Restore</button>
                        </form>
                        <form action="{{ route('admin.categories.forceDelete', $category->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin hapus permanen?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada kategori di sampah</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection