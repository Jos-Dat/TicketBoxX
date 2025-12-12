@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3>Thanh toán – {{ $event->title }}</h3>

    <div class="card p-3 mt-3">
        <h5>Ghế đã chọn:</h5>

        <ul>
            @foreach ($items as $item)
                <li>{{ $item['seat_code'] }} – {{ number_format($item['price']) }}đ</li>
            @endforeach
        </ul>

        <h4 class="mt-3">Tổng tiền: <strong>{{ number_format($total) }}đ</strong></h4>

        <form action="{{ route('orders.create') }}" method="POST">
            @csrf

            <input type="hidden" name="event_id" value="{{ $event->id }}">
            <input type="hidden" name="total_amount" value="{{ $total }}">
            <input type="hidden" name="items" value="{{ json_encode($items) }}">

            <div class="mt-3">
                <label>Họ tên</label>
                <input name="user_name" class="form-control" required>
            </div>

            <div class="mt-3">
                <label>Email</label>
                <input name="user_email" class="form-control" required>
            </div>

            <div class="mt-3">
                <label>Phương thức thanh toán</label>
                <select name="payment_method" class="form-control">
                    <option value="mock">Mock (Test)</option>
                    <option value="momo">MoMo</option>
                    <option value="vnpay">VNPay</option>
                </select>
            </div>

            <button class="btn btn-success mt-4">Thanh toán</button>
        </form>

    </div>
</div>
@endsection
