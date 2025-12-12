@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Thanh toán thành công!</h2>

    <div class="card p-3">
        <p><strong>Mã đơn hàng:</strong> {{ $order->id }}</p>
        <p><strong>Trạng thái:</strong> {{ $order->status }}</p>
        <p><strong>Phương thức thanh toán:</strong> {{ $order->payment_method }}</p>

        <h4 class="mt-3">Danh sách vé:</h4>
        <ul>
            @foreach ($order->items as $item)
                <li>
                    Ghế: {{ $item->seat->seat_code ?? '' }} –
                    Giá: {{ number_format($item->price) }}đ
                </li>
            @endforeach
        </ul>

        <h3 class="mt-3">Tổng tiền: {{ number_format($order->total_amount) }}đ</h3>
    </div>
</div>
@endsection
