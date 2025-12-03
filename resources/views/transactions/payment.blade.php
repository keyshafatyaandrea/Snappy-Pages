@extends('templates.app')

@section('title', 'QRIS Payment')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold" style="color:#C11D1B;">QRIS Payment</h2>

    <div class="card shadow-sm p-4">
        <p><strong>Magazine:</strong> {{ $transaction->magazine->title }}</p>
        <p><strong>Total:</strong> Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
        <p><strong>Status:</strong> {{ ucfirst($transaction->payment_status) }}</p>

        <div class="text-center my-4">
            <img src="{{ $qrisImage }}" alt="QRIS Code" class="img-fluid" style="max-width:300px;">
            <p class="mt-3">Scan the QRIS code above to make payment.</p>
        </div>

        <form action="{{ route('transactions.confirm', $transaction->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger">I have paid</button>
        </form>
    </div>
</div>
@endsection