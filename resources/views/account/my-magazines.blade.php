@extends('templates.app')

@section('title', 'My Magazines')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold text-danger mb-4">My Magazines</h2>
    <p class="text-muted">A list of magazines you have bought and can read at any time.</p>

    <div class="row">
        @foreach($magazines as $magazine)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    @if($magazine->image)
                        <img src="{{ asset('storage/' . $magazine->image) }}" class="card-img-top" alt="{{ $magazine->title }}">
                    @else
                        <img src="{{ asset('images/default-magazine.jpg') }}" class="card-img-top" alt="{{ $magazine->title }}">
                    @endif

                    <div class="card-body d-flex flex-column justify-content-between">
                        <h5 class="card-title text-danger">{{ $magazine->title }}</h5>
                        <a href="{{ route('magazines.read', $magazine->id) }}" class="btn btn-outline-danger mt-auto">
                            READ MAGAZINE
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection