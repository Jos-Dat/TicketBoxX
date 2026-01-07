@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-soft overflow-hidden">

        <div class="bg-gradient-to-r from-blue-700 to-purple-700 text-white px-5 py-4">
            <h4 class="text-lg font-bold">
                🎫 {{ $order->event->title }}
            </h4>
            <p class="text-sm text-while-500">
                Mã đơn: #{{ $order->id }}
            </p>
        </div>

        <div class="p-5">
            <p class="mb-2">
                <strong>Trạng thái:</strong>
                <span class="badge 
                    {{ $order->status === 'paid' ? 'bg-success' : 'bg-warning' }}">
                    {{ strtoupper($order->status) }}
                </span>
            </p>

            <p><strong>Người mua:</strong> {{ $order->buyer_name }}</p>
            <p><strong>Email:</strong> {{ $order->buyer_email }}</p>

            <hr>

            <h6>Ghế đã đặt</h6>
            <div class="flex gap-2 flex-wrap mt-2">
                @foreach ($order->items as $item)
                <span class="px-3 py-1 bg-indigo-50 text-indigo-700 rounded-full text-sm">
                    {{ $item->seat->seat_code }}
                </span>
                @endforeach
            </div>

            <hr>

            <p class="text-end fs-5 fw-bold text-indigo-600">
                {{ number_format($order->total_amount) }}đ
            </p>
        </div>
    </div>
</div>
@endsection