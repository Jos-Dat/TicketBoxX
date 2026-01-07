@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="max-w-3xl mx-auto">

        <!-- SUCCESS ICON -->
        <div class="text-center mb-4">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-green-100 shadow-soft">
                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" stroke-width="3"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h2 class="mt-4 text-3xl font-bold text-gray-800">
                Thanh toán thành công 🎉
            </h2>

            <p class="text-gray-500 mt-2">
                Vé của bạn đã được xác nhận. Vui lòng lưu lại thông tin bên dưới.
            </p>
        </div>

        <!-- TICKET CARD -->
        <div class="bg-white rounded-3xl shadow-soft overflow-hidden">

            <!-- HEADER -->
            <div class="bg-gradient-to-r from-pink-600 to-purple-600 text-white px-5 py-4">
                <h4 class="text-lg font-semibold">
                    🎫 {{ $order->event->title }}
                </h4>
                <p class="text-sm opacity-90">
                    Mã đơn hàng: <strong>#{{ $order->id }}</strong>
                </p>
            </div>

            <!-- BODY -->
            <div class="p-5">

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <p class="text-sm text-gray-500 mb-1">Người mua</p>
                        <p class="font-semibold">{{ $order->buyer_name }}</p>
                        <p class="text-sm text-gray-600">{{ $order->buyer_email }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <p class="text-sm text-gray-500 mb-1">Thời gian thanh toán</p>
                        <p class="font-semibold">
                            {{ $order->updated_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                </div>

                <!-- SEATS -->
                <div class="mb-4">
                    <p class="text-sm text-gray-500 mb-2">Ghế đã đặt</p>

                    <div class="flex flex-wrap gap-2">
                        @foreach ($order->items as $item)
                        <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-sm font-medium">
                            {{ $item->seat->seat_code }}
                        </span>
                        @endforeach
                    </div>
                </div>
                <div class="text-center mt-4">
                    {{-- {!! QrCode::size(180)->generate(route('orders.show', $order)) !!} --}}
                    <p class="text-sm text-gray-500 mt-2">
                        Vé pdf kèm QR code đã được gửi đến email của bạn.
                    </p>          
                </div>

                <!-- TOTAL -->
                <div class="border-t pt-4 flex justify-between items-center">
                    <span class="text-lg font-semibold text-gray-700">
                        Tổng tiền
                    </span>
                    <span class="text-2xl font-bold text-indigo-600">
                        {{ number_format($order->total_amount) }}đ
                    </span>
                </div>
            </div>
        </div>
    {{-- <a href="{{ route('orders.show', $order) }}" class="btn bg-green-600 hover:bg-green-800 text-white px-3">
            Xem chi tiết đơn hàng</a> --}}
    </div>

    <!-- ACTIONS -->
    <div class="text-center mt-5">
        <a href="{{ route('events.index') }}"
            class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition">
            ← Quay về trang sự kiện
        </a>
    </div>
</div>
@endsection