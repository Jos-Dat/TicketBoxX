@extends('layouts.app')

@section('content')
<div class="container p-4">
    <h1 class="text-2xl font-bold">Đăng ký: {{ $event->title }}</h1>

    <form method="POST" action="{{ route('registrations.store', $event->id) }}">
        @csrf
        <div class="mt-2">
            <label>Tên</label>
            <input type="text" name="name" class="border p-2 w-full" required>
        </div>
        <div class="mt-2">
            <label>Email</label>
            <input type="email" name="email" class="border p-2 w-full" required>
        </div>
        <div class="mt-2">
            <label>Điện thoại</label>
            <input type="text" name="phone" class="border p-2 w-full">
        </div>

        <div class="mt-4">
            <button class="btn">Đăng ký</button>
        </div>
    </form>
</div>
@endsection
