@extends('templates.app')

@section('title', 'Detail Majalah')

@section('content')
    <div class="container py-5">
        <h2 class="fw-bold text-danger mb-4">Detail Majalah</h2>

        <div class="card shadow-sm">
            <div class="row g-0">
                {{-- Gambar Majalah --}}
                <div class="col-md-4">
                    @if($magazine->image)
                        <img src="{{ asset('storage/' . $magazine->image) }}" class="img-fluid rounded-start"
                            alt="{{ $magazine->title }}">
                    @else
                        <img src="{{ asset('images/default-magazine.jpg') }}" class="img-fluid rounded-start"
                            alt="{{ $magazine->title }}">
                    @endif
                </div>

                {{-- Detail Majalah --}}
                <div class="col-md-8">
                    <div class="card-body">
                        <h4 class="card-title fw-bold">{{ $magazine->title }}</h4>
                        <p><strong>Kategori:</strong> {{ $magazine->category->name ?? '-' }}</p>
                        <p><strong>Harga:</strong> Rp {{ number_format($magazine->price, 0, ',', '.') }}</p>
                        <p><strong>Stok:</strong> {{ $magazine->stock }}</p>
                        <p><strong>Deskripsi:</strong><br>
                            {{ $magazine->description ?? 'Tidak ada deskripsi.' }}
                        </p>

                        <div class="mt-3">
                            <a href="{{ route('magazines.list') }}" class="btn btn-secondary">Back</a>

                            @if($alreadyPurchased)
                                <a href="{{ route('magazines.read', $magazine->id) }}" class="btn btn-danger">READ MAGAZINE</a>
                            @else
                                <form action="{{ route('magazines.buy', $magazine->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">BUY NOW</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection