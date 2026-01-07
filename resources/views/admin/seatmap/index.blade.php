@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-4">Quản lý Seat Map - {{ $event->title }}</h1>

@if(session('success'))<div class="p-2 bg-green-100 mb-2">{{ session('success') }}</div>@endif

<div class="mb-4">
    @if($event->svg_path)
    <p>SVG: <a href="{{ asset('storage/'.$event->svg_path) }}" target="_blank">Xem file</a></p>
    <form method="POST" action="{{ route('admin.seatmap.parse', $event->id) }}">
        @csrf
        <button class="px-3 py-2 bg-indigo-600 text-white rounded">Tạo ghế từ SVG (Parse)</button>
    </form>
    @else
    <p class="text-red-500">Chưa upload SVG. <a href="{{ route('admin.seatmap.uploadForm', $event->id) }}">Upload</a>
    </p>
    @endif
    @if($sections->count())
    <h3 class="text-lg font-bold mb-4">Giá theo khu vực</h3>
    
    @foreach($sections as $section)
    <form method="POST" action="{{ route('admin.seatmap.updateSectionPrice', [
              'event' => $event->id,
              'section' => $section->id
          ]) }}" class="flex items-center gap-4 mb-3">
        @csrf
    
        <div class="w-40 font-semibold">
            {{ $section->name }}
        </div>
    
        <input type="number" name="price" value="{{ $section->price }}" class="border px-3 py-1 rounded w-32" min="0">
    
        <button class="bg-indigo-600 text-white px-4 py-1 rounded">
            Cập nhật
        </button>
    </form>
    @endforeach
    @else
    <p class="text-gray-500">Chưa có section nào (hãy parse SVG)</p>
    @endif
</div>

<h3 class="text-lg font-semibold mt-6">Danh sách ghế</h3>
<table class="w-full bg-white mt-2">
    <thead class="text-left bg-gray-100 border-b">
        <tr>
            <th>SeatId</th>
            <th>Section</th>
            <th>Price</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($seats as $seat)
        <tr class="border-b">
            <td class="p-2">{{ $seat->seat_code }}</td>
            <td class="p-2">{{ $seat->section->name ?? '-' }}</td>
            <td class="p-2">{{ number_format($seat->price) }}</td>
            <td class="p-2">{{ $seat->status }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection