@extends('layouts.admin')
@section('title', isset($event) && $event->id ? 'Cập nhật sự kiện' : 'Tạo sự kiện')

@section('content')

<form method="POST"
    action="{{ isset($event) && $event->id ? route('admin.events.update', $event) : route('admin.events.store') }}"
    enctype="multipart/form-data">
    @csrf
    @if(isset($event) && $event->id)
    @method('PUT')
    @endif


    @if ($errors->any())
    <div class="p-4 mb-5 bg-red-200 text-red-800 rounded-lg shadow">
        <ul class="list-disc pl-6">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="grid grid-cols-2 gap-6">

        {{-- LEFT --}}
        <div class="space-y-4">
            <div>
                <label class="font-semibold">Tên sự kiện</label>
                <input type="text" name="title" value="{{ old('title', $event->title ?? '') }}"
                    class="w-full p-3 border rounded-lg" required>
            </div>

            <div>
                <label class="font-semibold">Mô tả</label>
                <textarea name="description" rows="5"
                    class="w-full p-3 border rounded-lg">{{ old('description', $event->description ?? '') }}</textarea>
            </div>

            <div>
                <label class="font-semibold">Địa điểm</label>
                <input type="text" name="location" value="{{ old('location', $event->location ?? '') }}"
                    class="w-full p-3 border rounded-lg" required>
            </div>

            <div>
                <label class="font-semibold">Trạng thái</label>
                <select name="status" class="w-full p-3 border rounded-lg">
                    <option value="draft" {{ old('status', $event->status ?? '') === 'draft' ? 'selected' : '' }}>Nháp
                    </option>
                    <option value="published" {{ old('status', $event->status ?? '') === 'published' ? 'selected' : ''
                        }}>Công khai</option>
                </select>
            </div>

            <div>
                <label class="font-semibold">Banner</label>
                <input type="file" name="banner" class="w-full p-2 border rounded">
                @if(isset($event) && $event->banner)
                <img src="/storage/{{ $event->banner }}" class="w-56 rounded-lg mt-3 shadow">
                @endif
            </div>
        </div>

        {{-- RIGHT --}}
        <div class="space-y-4">
            <div>
                <label class="font-semibold">Bắt đầu</label>
                <input type="datetime-local" name="start_time"
                    value="{{ old('start_time', isset($event->start_time) ? $event->start_time->format('Y-m-d\\TH:i') : '') }}"
                    class="w-full p-3 border rounded-lg" required>
            </div>

            <div>
                <label class="font-semibold">Kết thúc</label>
                <input type="datetime-local" name="end_time"
                    value="{{ old('end_time', isset($event->end_time) ? $event->end_time->format('Y-m-d\\TH:i') : '') }}"
                    class="w-full p-3 border rounded-lg" required>
            </div>

            <div>
                <label class="font-semibold">Sức chứa</label>
                <input type="number" name="capacity" value="{{ old('capacity', $event->capacity ?? '') }}"
                    class="w-full p-3 border rounded-lg" required>
            </div>
        </div>
    </div>

    <div class="mt-6">
        <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-lg">
            {{ isset($event) && $event->id ? 'Cập nhật Sự kiện' : 'Tạo Sự kiện' }}
        </button>
    </div>

</form>

@endsection