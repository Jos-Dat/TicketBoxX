<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    {{-- NAVBAR --}}
    <nav class="bg-white shadow p-4 flex justify-between">
        <a href="/" class="text-xl font-bold text-blue-600">EventGate</a>

        <div class="flex gap-4">
            @guest
                <a href="/login" class="text-blue-600">Đăng nhập</a>
                <a href="/register" class="text-blue-600">Đăng ký</a>
            @endguest

            @auth
                <span>Xin chào, {{ auth()->user()->name }}</span>
                <form action="/logout" method="POST">
                    @csrf
                    <button class="text-red-600">Đăng xuất</button>
                </form>
            @endauth
        </div>
    </nav>

    <main class="max-w-5xl mx-auto mt-6">
        @yield('content')
    </main>

</body>
</html>
