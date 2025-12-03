@extends('templates.app')

@section('title', 'QRIS Payment')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold" style="color:#C11D1B;">QRIS Payment</h2>

    <div class="card shadow-sm p-4">
        <div class="row">
            <div class="col-md-6">
                <h5>Transaction Details</h5>
                <p><strong>Magazine:</strong> {{ $transaction->magazine->title }}</p>
                <p><strong>Quantity:</strong> {{ $transaction->quantity }}</p>
                <p><strong>Price:</strong> Rp {{ number_format($transaction->magazine->price, 0, ',', '.') }}</p>
                <p><strong>Admin Fee:</strong> Rp {{ number_format($transaction->admin_fee, 0, ',', '.') }}</p>
                <p><strong>Total:</strong> <span class="text-danger fw-bold">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span></p>
                <p><strong>Status:</strong> <span class="badge bg-warning">Pending</span></p>
                <p><strong>Transaction ID:</strong> TRX-{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</p>
            </div>
            
            <div class="col-md-6">
                <div class="text-center">
                    <h5 class="mb-3">Scan QRIS to Pay</h5>
                    
                    <!-- QRIS Image -->
                    <div class="border rounded p-3 mb-3" style="background: white;">
                        @php
                            // Cek apakah file QRIS ada di local
                            $qrisPath = public_path('images/qris.png');
                            if (!file_exists($qris