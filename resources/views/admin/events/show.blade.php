@extends('layouts.admin')

@section('title', 'Chi tiết sự kiện')

@section('content')

<h1 class="text-3xl font-bold mb-6">Chi tiết Sự kiện</h1>

<div class="bg-white shadow rounded-xl p-6">

    @if($event->banner)
    <img src="{{ asset('storage/'.$event->banner) }}" class="w-72 rounded shadow">
    @endif


    <h2 class="text-2xl font-semibold">{{ $event->title }}</h2>
    <p class="mt-3 text-gray-700">
        <strong>Thông tin chi tiết:</strong> {{ $event->description }}
    </p>
    <p class="mt-3 text-gray-700">
        <strong>Địa điểm:</strong> {{ $event->location }}
    </p>

    <p class="mt-3 text-gray-700">
        <strong>Thời gian:</strong> {{ $event->start_time }} → {{ $event->end_time }}
    </p>

    <p class="mt-3 text-gray-700">
        <strong>Trạng thái:</strong>
        <span class="px-3 py-1 rounded text-white 
            {{ $event->status=='published'?'bg-green-600':'bg-gray-500' }}">
            {{ $event->status }}
        </span>
    </p>
        
    {{-- @if($event->sections->count() > 0)
    <div class="mt-8">
        <h3 class="text-xl font-bold mb-3">Các loại vé</h3>

        <table class="w-full bg-white shadow rounded">
            <thead>
                <tr class="bg-gray-100 border-b">
                    <th class="p-3 text-left">Tên vé</th>
                    <th class="p-3 text-left">Giá</th>
                    <th class="p-3 text-left">Số lượng</th>
                </tr>
            </thead>
            <tbody>
                @foreach($event->seats as $seat)
                <tr class="border-b">
                    <td class="p-3">{{ $seat->section->name }}</td>
                    <td class="p-3">{{ number_format($seat->section->price) }}đ</td>
                    <td class="p-3">{{ $seat->section->stock }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div> 
     @else
    <p class="mt-6 text-gray-600 italic">Sự kiện này chưa có loại vé nào.</p>
    @endif --}}
    <p class="mt-3 text-gray-700">
        <strong>Sức chứa:</strong> {{ $event->capacity }}
    </p>
    

    <div class="mt-6 flex gap-4">
        <a href="{{ route('admin.events.edit', $event->id) }}"
           class="px-4 py-2 bg-yellow-500 text-white rounded shadow hover:bg-yellow-600">Sửa</a>

        <a href="{{ route('admin.events.index') }}"
           class="px-4 py-2 bg-gray-600 text-white rounded shadow hover:bg-gray-700">Quay lại</a>
    </div>

</div>


@endsection
