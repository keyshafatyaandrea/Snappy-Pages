@extends('templates.app')

@section('title', 'Read Magazine')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <h2 class="fw-bold text-danger mb-4 text-center">{{ $magazine->title }}</h2>

            @if($magazine->image)
                <div class="text-center mb-4">
                    <img src="{{ asset('storage/' . $magazine->image) }}" 
                         class="img-fluid rounded shadow-sm" 
                         alt="{{ $magazine->title }}">
                </div>
            @endif

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <p class="fs-5 text-muted">
                        {{ $magazine->description ?? 'No description available.' }}
                    </p>
                </div>
            </div>

            <div class="text-center">
                <a href="{{ route('account.myMagazines') }}" class="btn btn-secondary">
                    ← Back to My Magazines
                </a>
            </div>

        </div>
    </div>
</div>
@endsection