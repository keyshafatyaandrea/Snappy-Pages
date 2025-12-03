@extends('templates.app')

@section('title', 'Home')

@section('content')

  {{-- Carousel --}}
  <div id="mainCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="{{ asset('images/banner30.png') }}" class="d-block w-100" alt="Fashion Banner">
        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
          <h3 class="fw-bold">Vogue: Your Gateway to Fashion & Lifestyle</h3>
          <p>Discover the latest fashion trends, beauty tips, and inspiring stories.</p>
          <a href="{{ route('magazines.list') }}" class="btn btn-danger btn-sm">View Magazine List</a>
        </div>
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/banner31.png') }}" class="d-block w-100" alt="Lifestyle Banner">
        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
          <h3 class="fw-bold">Vogue: Where Style Meets Inspiration</h3>
          <p>Explore the world of fashion, beauty, and lifestyle through insightful stories.</p>
          <a href="{{ route('magazines.list') }}" class="btn btn-danger btn-sm">Lihat Daftar Majalah</a>
        </div>
      </div>
    </div>
  </div>
{{-- Popular Categories --}}
<section class="py-5" style="background-color: #C11D1B;">
  <div class="container">
    <h2 class="fw-bold mb-5 text-white text-center">Popular Categories</h2>
    <div class="row g-4">
      @foreach($categories as $cat)
        <div class="col-6 col-md-4 col-lg-2">
          <div class="card h-100 border-0 shadow-sm rounded-3 category-card">
            @if($cat->image)
              <img src="{{ asset('storage/'.$cat->image) }}" class="card-img-top rounded-top" alt="{{ $cat->name }}">
            @else
              <img src="{{ asset('images/default-category.jpg') }}" class="card-img-top rounded-top" alt="{{ $cat->name }}">
            @endif

            <div class="card-body text-center">
              <h6 class="fw-semibold">{{ $cat->name }}</h6>
              <a href="{{ route('magazines.byCategory', $cat->id) }}" class="btn btn-danger btn-sm mt-2">Explore</a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>


{{-- Quick Access Buttons (User Flow) --}}
<section class="py-5 bg-white text-center">
    {{-- untuk user biasa pakai magazines.list, bukan admin.magazines.index --}}
    <a href="{{ route('magazines.list') }}" class="btn btn-outline-danger m-2">View Magazine List</a>
    <a href="{{ route('account.menu') }}" class="btn btn-outline-danger m-2">Account Menu</a>
</section>

@endsection

@push('styles')
  <style>
    .category-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .category-card:hover {
      transform: translateY(-5px) scale(1.03);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    /* Tambahan styling untuk semua button */
    .btn {
      border-radius: 50px !important;
      /* bikin bulet */
      border-width: 2px !important;
      /* border lebih tegas */
      font-weight: 500;
      padding: 6px 18px;
    }

    /* Variasi danger */
    .btn-danger {
      background-color: #C11D1B !important;
      border-color: #C11D1B !important;
      color: #fff !important;
    }

    .btn-danger:hover {
      background-color: #a81816 !important;
      border-color: #a81816 !important;
    }

    /* Variasi outline-danger */
    .btn-outline-danger {
      color: #C11D1B !important;
      border-color: #C11D1B !important;
      background-color: transparent !important;
    }

    .btn-outline-danger:hover {
      background-color: #C11D1B !important;
      color: #fff !important;
    }
  </style>
@endpush