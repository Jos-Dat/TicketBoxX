<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex">

    {{-- SIDEBAR --}}
    <aside class="w-64 bg-gray-900 text-gray-200 min-h-screen shadow-xl">
        <div class="p-6 text-2xl font-bold tracking-wide">
            Event Admin
        </div>

        <nav class="mt-6 space-y-1">

            <a href="{{ route('admin.dashboard') }}"
               class="block px-6 py-3 hover:bg-gray-700 {{ request()->is('admin/dashboard') ? 'bg-gray-800' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('admin.events.index') }}"
               class="block px-6 py-3 hover:bg-gray-700 {{ request()->is('admin/events*') ? 'bg-gray-800' : '' }}">
                Quản lý Sự kiện
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="block px-6 py-3 hover:bg-gray-700 {{ request()->is('admin/users*') ? 'bg-gray-800' : '' }}">
                Quản lý Người dùng
            </a>

            <a href="{{ route('admin.settings') }}"
               class="block px-6 py-3 hover:bg-gray-700 {{ request()->is('admin/settings') ? 'bg-gray-800' : '' }}">
                Cài đặt
            </a>
            <li>
    <a href="#" 
       class="flex items-center px-4 py-2 text-red-600 hover:bg-red-100 rounded">
        <form action="{{ route('logout') }}" method="POST" class="w-full">
            @csrf
            <button type="submit" class="w-full text-left flex items-center gap-2">
                <i class="fa-solid fa-right-from-bracket"></i> 
                Logout
            </button>
        </form>
    </a>
</li>

        </nav>
    </aside>


    {{-- MAIN CONTENT --}}
    <main class="flex-1 p-10">

        {{-- FLASH MESSAGES --}}
        @if (session('success'))
            <div class="p-4 mb-5 bg-green-200 text-green-800 rounded shadow">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

</div>

</body>
</html>
