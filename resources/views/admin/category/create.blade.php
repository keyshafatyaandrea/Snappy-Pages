@extends('templates.app')

@section('title', 'Add Category')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold text-danger mb-4">Add New Category</h2>

    {{-- tampilkan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Oops!</strong> There is a problem with your input.<br><br>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Nama Kategori --}}
        <div class="mb-3">
            <label for="name" class="form-label">Category Name</label>
            <input type="text" name="name" class="form-control" id="name" placeholder="Enter category name" value="{{ old('name') }}" required>
        </div>

        {{-- Deskripsi --}}
        <div class="mb-3">
            <label for="description" class="form-label">Description (optional)</label>
            <textarea name="description" class="form-control" id="description" rows="3" placeholder="Write category description">{{ old('description') }}</textarea>
        </div>

        {{-- Upload Gambar --}}
        <div class="mb-3">
            <label for="image" class="form-label">Category Image (optional)</label>
            <input type="file" name="image" class="form-control" id="image" accept="image/*">
            <small class="text-muted">Format: jpg, jpeg, png, webp. Max 2MB.</small>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-danger">Save</button>
        </div>
    </form>
</div>
@endsection