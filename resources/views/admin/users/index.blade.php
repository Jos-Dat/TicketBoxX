@extends('layouts.admin')

@section('title', 'Quản lý người dùng')

@section('content')

<h1 class="text-3xl font-bold mb-6">Quản lý người dùng</h1>

<div class="bg-white p-6 rounded-xl shadow">

    {{-- SEARCH --}}
    <form method="GET" class="mb-4">
        <input 
            type="text" 
            name="search" 
            placeholder="Tìm tên hoặc email..."
            class="border px-4 py-2 rounded w-72"
            value="{{ request('search') }}"
        >
        <button class="px-4 py-2 bg-blue-600 text-white rounded">Tìm</button>
    </form>

    {{-- TABLE --}}
    <table class="w-full border rounded-xl overflow-hidden">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">ID</th>
                <th class="p-3 text-left">Tên</th>
                <th class="p-3 text-left">Email</th>
                <th class="p-3 text-left">Role</th>
                <th class="p-3 text-left">Ngày tạo</th>
                <th class="p-3 text-right">Hành động</th>
            </tr>
        </thead>

        <tbody>
        @foreach($users as $user)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3">{{ $user->id }}</td>
                <td class="p-3 font-medium">{{ $user->name }}</td>
                <td class="p-3">{{ $user->email }}</td>
                <td class="p-3">
                    <span class="px-3 py-1 rounded text-white
                        {{ $user->role == 'admin' ? 'bg-purple-600' : ($user->role == 'staff' ? 'bg-blue-600' : 'bg-gray-600') }}">
                        {{ $user->role }}
                    </span>
                </td>
                <td class="p-3">{{ $user->created_at->format('d/m/Y') }}</td>

                <td class="p-3 text-right space-x-2">

                    {{-- CHANGE ROLE --}}
                    <form action="{{ route('admin.users.updateRole', $user->id) }}" 
                          method="POST" class="inline-block">
                        @csrf
                        @method('PUT')
                        <select name="role" 
                                onchange="this.form.submit()" 
                                class="border px-2 py-1 rounded text-sm">
                            <option value="user"   {{ $user->role=='user'?'selected':'' }}>User</option>
                            <option value="staff"  {{ $user->role=='staff'?'selected':'' }}>Staff</option>
                            <option value="admin"  {{ $user->role=='admin'?'selected':'' }}>Admin</option>
                        </select>
                    </form>

                    <a href="{{ route('admin.users.create') }}"
                    class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-800">
                        Thêm User
                    </a>
                    <a href="{{ route('admin.users.edit', $user->id) }}"
                    class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                        Edit
                    </a>


                    {{-- DELETE --}}
                    <form action="{{ route('admin.users.destroy', $user->id) }}" 
                          method="POST" 
                          class="inline-block"
                          onsubmit="return confirm('Xóa user này?')">
                        @csrf
                        @method('DELETE')
                        <button class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">Xóa</button>
                    </form>

                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $users->links() }}
    </div>

</div>

@endsection
