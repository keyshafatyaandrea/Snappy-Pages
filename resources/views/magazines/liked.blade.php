@extends('templates.app')

@section('title', 'Majalah yang Disukai')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4" style="color:#C11D1B;">Majalah yang Kamu Sukai</h2>

    <div class="row">
        @forelse($magazines as $magazine)
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm position-relative">
                    @if($magazine->image)
                        <img src="{{ asset('storage/'.$magazine->image) }}" class="card-img-top" alt="{{ $magazine->title }}">
                    @else
                        <img src="{{ asset('images/default-magazine.jpg') }}" class="card-img-top" alt="{{ $magazine->title }}">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold text-truncate">{{ $magazine->title }}</h5>
                        <p class="text-muted mb-1">Kategori: {{ $magazine->category->name ?? '-' }}</p>
                        <p class="fw-bold text-danger mb-2">Rp {{ number_format($magazine->price,0,',','.') }}</p>

                        <a href="{{ route('magazines.detail', $magazine->id) }}" class="btn btn-sm btn-danger mt-auto">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada majalah yang kamu sukai.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection