@extends('layouts.admin')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold">Loại vé – {{ $event->name }}</h2>
        <a href="{{ route('admin.tickettypes.create', $event->id) }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">Thêm loại vé</a>
    </div>

    <table class="w-full bg-white shadow rounded">
        <thead>
            <tr class="border-b bg-gray-100">
                <th class="text-left p-2">Tên vé</th>
                <th class="text-left p-2">Giá</th>
                <th class="text-left p-2">Số lượng</th>
                <th class="text-left p-2">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ticketTypes as $tt)
            <tr class="border-b">
                <td class="p-2">{{ $tt->name }}</td>
                <td class="p-2">{{ number_format($tt->price) }}đ</td>
                <td class="p-2">{{ $tt->stock }}</td>
                <td class="p-2 flex gap-2">
                    <a href="{{ route('admin.tickettypes.edit', [$event->id, $tt->id]) }}"
                       class="text-blue-600">Sửa</a>

                    <form onsubmit="return confirm('Xác nhận xóa?')" method="POST"
                          action="{{ route('admin.tickettypes.destroy', [$event->id, $tt->id]) }}">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600">Xóa</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
