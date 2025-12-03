@extends('templates.app')

@section('title', $magazine->title)

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-md-5">
                @if($magazine->image)
                    <img src="{{ asset('storage/' . $magazine->image) }}" class="img-fluid rounded shadow-sm"
                        alt="{{ $magazine->title }}">
                @else
                    <img src="{{ asset('images/default-magazine.jpg') }}" class="img-fluid rounded shadow-sm"
                        alt="{{ $magazine->title }}">
                @endif
            </div>
            <div class="col-md-7">
                <h2 class="fw-bold" style="color:#C11D1B;">{{ $magazine->title }}</h2>
                <p class="text-muted">Kategori: {{ $magazine->category->name ?? '-' }}</p>
                <p class="fw-bold fs-5">Rp {{ number_format($magazine->price, 0, ',', '.') }}</p>
                <p>Stok: {{ $magazine->stock }}</p>
                <p>{{ $magazine->description ?? 'Tidak ada deskripsi.' }}</p>

                <small class="text-muted">
                    Last updated: {{ $magazine->updated_at->format('d M Y H:i') }}
                </small>

                <a href="{{ route('magazines.list') }}" class="btn btn-secondary">Kembali</a>
                <form action="{{ route('magazines.buy', $magazine->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger">Beli Sekarang</button>
                </form>
            </div>
        </div>

        {{-- Bagian Komentar --}}
        <div class="row mt-5">
            <div class="col-12">
                <h4 class="mb-4 fw-bold" style="color:#C11D1B;">Komentar</h4>

                {{-- Form komentar untuk user login --}}
                @auth
                    <div class="card mb-4 shadow-sm">
                        <div class="card-body">
                            <form action="{{ route('comments.store', $magazine->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <textarea name="content" class="form-control" rows="3"
                                        placeholder="Tulis komentar..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-danger">Kirim</button>
                            </form>
                        </div>
                    </div>
                @endauth

                {{-- Daftar komentar --}}
                @forelse($magazine->comments as $comment)
                    <div class="card mb-3 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $comment->user->first_name }} {{ $comment->user->last_name }}</strong>
                                <small class="text-muted">{{ $comment->created_at->format('d M Y H:i') }}</small>
                            </div>
                            <p class="mt-2 mb-0">{{ $comment->content }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Belum ada komentar. Jadilah yang pertama!</p>
                @endforelse
            </div>
        </div>
@endsection