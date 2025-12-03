@extends('templates.app')

@section('title', $magazine->title)

@section('content')
    <div class="container py-5">
        <div class="row">
            {{-- Gambar Majalah --}}
            <div class="col-md-5">
                @if($magazine->image)
                    <img src="{{ asset('storage/' . $magazine->image) }}" class="img-fluid rounded shadow-sm"
                        alt="{{ $magazine->title }}">
                @else
                    <img src="{{ asset('images/default-magazine.jpg') }}" class="img-fluid rounded shadow-sm"
                        alt="{{ $magazine->title }}">
                @endif
            </div>

            {{-- Detail Majalah --}}
            <div class="col-md-7">
                <h2 class="fw-bold text-danger">{{ $magazine->title }}</h2>
                <p class="text-muted mb-1">
                    Category: <span class="fw-semibold">{{ $magazine->category->name ?? '-' }}</span>
                </p>
                <p class="fw-bold fs-5">Rp {{ number_format($magazine->price, 0, ',', '.') }}</p>
                <p>Available stock: {{ $magazine->stock }}</p>

                {{-- Description --}}
                @if($magazine->description)
                    <p class="mt-3">{{ $magazine->description }}</p>
                @endif

                <div class="mt-4">
                    <a href="{{ route('magazines.list') }}" class="btn btn-secondary">Back</a>

                    @if($alreadyPurchased)
                        <a href="{{ route('magazines.read', $magazine->id) }}" class="btn btn-danger">
                            READ MAGAZINE
                        </a>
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
@endsection