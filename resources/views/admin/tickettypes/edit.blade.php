@extends('layouts.admin')

@section('content')
<div class="p-6 max-w-lg mx-auto">

    <h2 class="text-xl font-semibold mb-4">Thêm loại vé – {{ $event->name }}</h2>

    <form method="POST" action="{{ route('admin.tickettypes.store', $event->id) }}">
        @csrf

        <label class="block mb-2">Tên loại vé</label>
        <input type="text" name="name" value="{{ $ticketType->name }}" class="w-full border p-2 rounded mb-4">

        <label class="block mb-2">Giá vé</label>
        <input type="number" name="price" value="{{ $ticketType->price }}" class="w-full border p-2 rounded mb-4">
        <label class="block mb-2">Số lượng</label>
        <input type="number" name="stock" value="{{ $ticketType->stock }}" class="w-full border p-2 rounded mb-4">

        <label class="block mb-2">Mô tả</label>
        <textarea name="description" class="w-full border p-2 rounded mb-4">{{ $ticketType->description }}</textarea>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Lưu
        </button>
    </form>
</div>
@endsection
