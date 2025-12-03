@extends('templates.app')

@section('content')
<h1>All Magazines</h1>

<!-- Filter by Category -->
<form method="GET" action="{{ route('home') }}">
    <select name="category_id" onchange="this.form.submit()">
        <option value="">All Categories</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</form>

<div class="row mt-3">
    @foreach($magazines as $magazine)
    <div class="col-md-4 mb-3">
        <div class="card">
            <img src="{{ asset('images/magazines/'.$magazine->cover_image) }}" class="card-img-top" alt="{{ $magazine->title }}">
            <div class="card-body">
                <h5 class="card-title">{{ $magazine->title }}</h5>
                <p class="card-text">${{ $magazine->price }}</p>
                <a href="{{ route('magazine.show', $magazine->id) }}" class="btn btn-primary">View Details</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
