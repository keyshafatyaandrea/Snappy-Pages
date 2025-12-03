@extends('layouts.app')

@section('content')
<h1>Add Transaction</h1>
<form action="{{ route('transactions.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>User</label>
        <select name="user_id" class="form-control" required>
            <option value="">--Select User--</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Magazine</label>
        <select name="magazine_id" class="form-control" required>
            <option value="">--Select Magazine--</option>
            @foreach($magazines as $magazine)
                <option value="{{ $magazine->id }}">{{ $magazine->title }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Quantity</label>
        <input type="number" name="quantity" class="form-control" value="1" required>
    </div>

    <div class="mb-3">
        <label>Payment Method</label>
        <input type="text" name="payment_method" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Status Payment</label>
        <input type="text" name="status_payment" class="form-control" required>
    </div>

    <button class="btn btn-primary">Save</button>
</form>
@endsection
