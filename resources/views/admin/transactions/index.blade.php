@extends('templates.app')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Data Transaksi</h2>

    <table class="table table-bordered table-striped align-middle text-center">
        <thead class="bg-danger text-white">
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Majalah</th>
                <th>Qty</th>
                <th>Admin Fee</th>
                <th>Total</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $i => $trx)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $trx->user->first_name }} {{ $trx->user->last_name }}</td>
                <td>{{ $trx->magazine->title }}</td>
                <td>{{ $trx->quantity }}</td>
                <td>Rp {{ number_format($trx->admin_fee,0,',','.') }}</td>
                <td>Rp {{ number_format($trx->total_price,0,',','.') }}</td>
                <td>{{ $trx->payment_method ?? '-' }}</td>
                <td>
                    <span class="badge bg-{{ $trx->payment_status == 'paid' ? 'success' : ($trx->payment_status == 'pending' ? 'warning' : 'danger') }}">
                        {{ ucfirst($trx->payment_status) }}
                    </span>
                </td>
                <td>{{ $trx->created_at->format('d M Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">Belum ada transaksi</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection