@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            {{ $event->title }}
        </h1>
        <p class="text-gray-500 mt-1">
            Xác nhận thông tin & hoàn tất thanh toán
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        {{-- LEFT: Buyer info --}}
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-lg font-semibold mb-6">
                Thông tin người mua
            </h2>

            <form action="{{ route('orders.confirm.submit', $order) }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Họ và tên
                    </label>
                    <input name="buyer_name" type="text" required placeholder="Nguyễn Văn A"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Email nhận vé
                    </label>
                    <input name="buyer_email" type="email" required placeholder="email@example.com"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Phương thức thanh toán
                    </label>

                    <div class="flex items-center gap-4 border rounded-xl p-4 bg-gray-50">
                        <img src="https://vinadesign.vn/uploads/images/2023/05/vnpay-logo-vinadesign-25-12-57-55.jpg"
                            class="h-8">
                        <span class="font-medium text-gray-800">
                            Thanh toán qua VNPay
                        </span>
                    </div>

                    <input type="hidden" name="payment_method" value="vnpay">
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl font-semibold text-lg transition">
                    Thanh toán {{ number_format($total) }}đ
                </button>
            </form>
        </div>

        {{-- RIGHT: Order summary --}}
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-lg font-semibold mb-6">
                Chi tiết đơn hàng
            </h2>

            <ul class="divide-y">
                @foreach ($items as $item)
                <li class="py-4 flex justify-between items-center">
                    <div>
                        <p class="font-medium text-gray-800">
                            Ghế {{ $item->seat->seat_code }}
                        </p>
                        <p class="text-sm text-gray-500">
                            Vé tham dự sự kiện
                        </p>
                    </div>
                    <span class="font-semibold text-gray-800">
                        {{ number_format($item->price) }}đ
                    </span>
                </li>
                @endforeach
            </ul>

            <div class="border-t mt-6 pt-4 flex justify-between items-center">
                <span class="text-lg font-semibold">
                    Tổng cộng
                </span>
                <span class="text-xl font-bold text-indigo-600">
                    {{ number_format($total) }}đ
                </span>
            </div>

            <p class="text-sm text-gray-500 mt-4">
                Vé sẽ được gửi qua email sau khi thanh toán thành công.
            </p>
        </div>

    </div>
</div>
@endsection