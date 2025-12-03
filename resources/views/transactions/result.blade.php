@extends('templates.app')

@section('title', 'Transaction Result')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold" style="color:#C11D1B;">Transaction Result</h2>

    <div class="card shadow-sm p-4">
        <p><strong>Magazine:</strong> {{ $transaction->magazine->title }}</p>
        <p><strong>Total:</strong> Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
        <p><strong>Payment Status:</strong> 
            @if($transaction->payment_status === 'success')
                <span class="text-success">Success :D</span>
            @else
                <span class="text-warning">Pending T____T</span>
            @endif
        </p>
    </div>

   <a href="{{ route('account.myMagazines') }}">View My Magazines</a>
</div>
@endsection