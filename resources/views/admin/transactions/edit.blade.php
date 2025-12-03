@extends('layouts.app')

@section('content')
<h1>Edit Transaction</h1>
<form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>User</label>
        <select name="user_id" class="form-control" required>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ $transaction->user_id == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Magazine</label>
        <select name="magazine_id" class="form-control" required>
            @foreach($magazines as $magazine)
                <option value="{{ $magazine->id }}" {{ $transaction->magazine_id == $magazine->id ? 'selected' : '' }}>
                    {{ $magazine->title }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Quantity</label>
        <input type="number" name="quantity" class="form-control" value="{{ $transaction->quantity }}" required>
    </div>

    <div class="mb-3">
        <label>Payment Method</label>
        <input type="text" name="payment_method" class="form-control" value="{{ $transaction->payment_method }}" required>
    </div>

    <div class="mb-3">
        <label>Status Payment</label>
        <input type="text" name="status_payment" class="form-control" value="{{ $transaction->status_payment }}" required>
    </div>

    <button class="btn btn-primary">Update</button>
</form>
@endsection
