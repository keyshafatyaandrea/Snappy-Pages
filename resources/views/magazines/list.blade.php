@extends('templates.app')

@section('title', 'Daftar Majalah')

@section('content')
    <div class="container py-5">
        <h2 class="fw-bold mb-4" style="color:#C11D1B;">Daftar Majalah</h2>
   <div class="row">
        @forelse($magazines as $magazine)
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm position-relative">
                    <img src="{{ asset('storage/'.$magazine->image) }}" class="card-img-top">

                    <!-- Icon Love -->
<button type="button" class="btn btn-light btn-sm like-btn position-absolute top-0 end-0 m-2"
        data-id="{{ $magazine->id }}">
    <i class="bi bi-heart like-icon"></i>
</button>

                    <div class="card-body">
                        <h5 class="card-title">{{ $magazine->title }}</h5>
                        <p class="text-muted">Kategori: {{ $magazine->category->name ?? '-' }}</p>
                        <p class="fw-bold text-danger">Rp {{ number_format($magazine->price,0,',','.') }}</p>
                        <a href="{{ route('magazines.detail', $magazine->id) }}" class="btn btn-sm btn-danger">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada majalah tersedia.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection


@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".like-btn").forEach(function(btn) {
        btn.addEventListener("click", function() {
            let icon = this.querySelector(".like-icon");
            let magazineId = this.getAttribute("data-id");

            fetch(`/magazines/${magazineId}/like`, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Content-Type": "application/json"
                },
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "liked") {
                    icon.classList.remove("bi-heart");
                    icon.classList.add("bi-heart-fill", "text-danger");
                } else {
                    icon.classList.remove("bi-heart-fill", "text-danger");
                    icon.classList.add("bi-heart");
                }
            });
        });
    });
});
</script>
@endpush