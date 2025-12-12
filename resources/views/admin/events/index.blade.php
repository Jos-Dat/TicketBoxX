@extends('layouts.admin')
@section('title', 'Sự kiện')

@section('content')

<h1 class="text-3xl font-bold mb-6">Quản lý Sự kiện</h1>

{{-- SEARCH --}}
<form method="GET" class="mb-5">
    <div class="flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Tìm kiếm sự kiện..."
                    class="p-3 border rounded-lg flex-1">
                    <select name="status" class="border p-2 rounded">
                        <option value="">Tất cả</option>
                        <option value="draft" {{ request('status')=='draft'?'selected':'' }}>Nháp</option>
                        <option value="published" {{ request('status')=='published'?'selected':'' }}>Công khai</option>
                    </select>
        <button class="px-4 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
            Tìm kiếm
        </button>

    </div>
    
</form>

{{-- CREATE BUTTON --}}
<a href="{{ route('admin.events.create') }}"
    class="inline-block mb-5 px-5 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg shadow">
    + Tạo sự kiện mới
</a>


{{-- EVENTS TABLE --}}
<div class="bg-white p-6 rounded-lg shadow">
    <table class="w-full">
        <thead>
            <tr class="border-b text-left text-gray-700">
                <th class="pb-3">Tên sự kiện</th>
                <th class="pb-3">Ngày bắt đầu</th>
                <th class="pb-3">Trạng thái</th>
                <th class="pb-3"></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($events as $event)
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-3">
                        <a href="{{ route('admin.events.show', $event->id) }}"
                            class="text-blue-600 hover:underline font-semibold">
                            {{ $event->title }}
                        </a>
                    </td>
                    <td>{{ $event->start_time }}</td>
                    <td>
                        <span class="px-3 py-1 rounded text-white
                            {{ $event->status == 'published' ? 'bg-green-600' : 'bg-gray-500' }}">
                            {{ $event->status }}
                        </span>
                    </td>
                    
                    <td class="text-right">

                        <a href="{{ route('admin.tickettypes.index', $event->id) }}"
                        class="px-3 py-1 bg-purple-600 hover:bg-purple-700 text-white rounded mr-2">Loại vé</a>

                        <a href="{{ route('admin.events.edit', $event->id) }}"
                            class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded mr-2">
                            Sửa
                        </a>
                        <a href="{{ route('admin.seats.index', $event->id) }}" class="btn btn-primary btn-sm">Seat Map</a>

                        


                        <form action="{{ route('admin.events.destroy', $event) }}"
                              method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Xóa sự kiện?')"
                                class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded">
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $events->links() }}
    </div>
</div>

@endsection
