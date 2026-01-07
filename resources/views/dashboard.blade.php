@extends('layouts.app')
@section('content')
    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow rounded">
                <h1 class="text-2xl font-bold mb-4">Chào mừng 👋</h1>

                <p class="text-gray-600">
                    Bạn đã đăng nhập thành công!  
                    Trang này sẽ là Dashboard của hệ thống Booking Ticket.
                </p>

                <a href="{{ route('events.index') }}"
                    class="mt-6 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    ➜ Đi tới danh sách sự kiện
                </a>
            </div>

        </div>
    </div>
@endsection
