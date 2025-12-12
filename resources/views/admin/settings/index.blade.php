@extends('layouts.admin')

@section('title', 'Cài đặt hệ thống')

@section('content')
<h1 class="text-3xl font-bold mb-6">Cài đặt hệ thống</h1>

@if(session('success'))
    <div class="bg-green-500 text-white p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('admin.settings') }}" method="POST" class="bg-white p-6 rounded-xl shadow max-w-3xl">
    @csrf

    {{-- Tên hệ thống --}}
    <div class="mb-4">
        <label class="font-medium">Tên hệ thống</label>
        <input type="text" name="site_name" class="input mt-1"
               value="{{ $settings['site_name'] }}">
    </div>

    {{-- Email hỗ trợ --}}
    <div class="mb-4">
        <label class="font-medium">Email hỗ trợ</label>
        <input type="email" name="support_email" class="input mt-1"
               value="{{ $settings['support_email'] }}">
    </div>

    {{-- Trạng thái mặc định của sự kiện --}}
    <div class="mb-4">
        <label class="font-medium">Trạng thái mặc định của sự kiện</label>
        <select name="default_event_status" class="input mt-1">
            <option value="draft" {{ $settings['default_event_status']=='draft'?'selected':'' }}>Nháp</option>
            <option value="published" {{ $settings['default_event_status']=='published'?'selected':'' }}>Công khai</option>
        </select>
    </div>

    {{-- Đơn vị tiền --}}
    <div class="mb-4">
        <label class="font-medium">Đơn vị tiền</label>
        <select name="default_currency" class="input mt-1">
            <option value="VND" {{ $settings['default_currency']=='VND'?'selected':'' }}>VND</option>
            <option value="USD" {{ $settings['default_currency']=='USD'?'selected':'' }}>USD</option>
        </select>
    </div>

    {{-- Timezone --}}
    <div class="mb-4">
        <label class="font-medium">Múi giờ</label>
        <input type="text" name="timezone" class="input mt-1"
               value="{{ $settings['timezone'] }}">
    </div>

    {{-- Bảo trì --}}
    <div class="mb-4">
        <label class="font-medium">Chế độ bảo trì</label>
        <select name="maintenance_mode" class="input mt-1">
            <option value="off" {{ $settings['maintenance_mode']=='off'?'selected':'' }}>Tắt</option>
            <option value="on" {{ $settings['maintenance_mode']=='on'?'selected':'' }}>Bật</option>
        </select>
    </div>

    {{-- Gửi email --}}
    <div class="mb-4">
        <label class="font-medium">Gửi email thông báo</label>
        <select name="enable_email_notifications" class="input mt-1">
            <option value="1" {{ $settings['enable_email_notifications']=='1'?'selected':'' }}>Bật</option>
            <option value="0" {{ $settings['enable_email_notifications']=='0'?'selected':'' }}>Tắt</option>
        </select>
    </div>

    <button class="px-4 py-2 bg-blue-600 text-white rounded shadow">
        Lưu cài đặt
    </button>
</form>
@endsection
