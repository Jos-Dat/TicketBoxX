@extends('layouts.admin')
@section('title', 'Thêm User')

@section('content')

<h1 class="text-3xl font-bold mb-5">Thêm Người dùng</h1>

<div class="bg-white p-6 rounded shadow">
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <div class="mb-4">
            <label class="font-semibold">Tên</label>
            <input type="text" name="name" class="w-full px-3 py-2 border rounded" required>
        </div>

        <div class="mb-4">
            <label class="font-semibold">Email</label>
            <input type="email" name="email" class="w-full px-3 py-2 border rounded" required>
        </div>

        <div class="mb-4">
            <label class="font-semibold">Mật khẩu</label>
            <input type="password" name="password" class="w-full px-3 py-2 border rounded" required>
        </div>

        <div class="mb-4">
            <label class="font-semibold">Role</label>
            <select name="role" class="w-full px-3 py-2 border rounded">
                <option value="user">User</option>
                <option value="staff">Staff</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Lưu
        </button>
    </form>
</div>

@endsection
