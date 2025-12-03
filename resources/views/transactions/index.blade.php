@extends('templates.admin')

@section('title', 'Transaction Data')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Transaction Data</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped shadow-sm">
        <thead class="bg-danger text-white">
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Magazine</th>
                <th>Quantity</th> {{-- qty : quantity/jumlah --}}
                <th>Admin Fee</th>
                <th>Total</th>
                <th>Method</th>
                <th>Status</th>
                <th>Date</th>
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
                <td>{{ ucfirst($trx->payment_method) }}</td>
                <td>
                    <span class="badge bg-{{ $trx->payment_status == 'success' ? 'success' : ($trx->payment_status == 'pending' ? 'warning' : 'danger') }}">
                        {{ ucfirst($trx->payment_status) }}
                    </span>
                </td>
                <td>{{ $trx->created_at->format('d M Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">No transactions yet</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection