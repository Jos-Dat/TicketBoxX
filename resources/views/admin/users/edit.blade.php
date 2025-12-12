@extends('layouts.admin')
@section('title', 'Sửa User')

@section('content')

<h1 class="text-3xl font-bold mb-5">Sửa Người dùng</h1>

<div class="bg-white p-6 rounded shadow">
    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="font-semibold">Tên</label>
            <input type="text" name="name" class="w-full px-3 py-2 border rounded"
                   value="{{ $user->name }}" required>
        </div>

        <div class="mb-4">
            <label class="font-semibold">Email</label>
            <input type="email" name="email" class="w-full px-3 py-2 border rounded"
                   value="{{ $user->email }}" required>
        </div>

        <div class="mb-4">
            <label class="font-semibold">Mật khẩu mới (nếu đổi)</label>
            <input type="password" name="password" class="w-full px-3 py-2 border rounded">
        </div>

        <div class="mb-4">
            <label class="font-semibold">Role</label>
            <select name="role" class="w-full px-3 py-2 border rounded">
                <option value="user"  {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                <option value="staff" {{ $user->role == 'staff' ? 'selected' : '' }}>Staff</option>
                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
            Cập nhật
        </button>
    </form>
</div>

@endsection
