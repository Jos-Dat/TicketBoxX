<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Staff Check-in</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite('resources/css/app.css')
</head>
<body class="bg-black text-white min-h-screen flex flex-col">

    <header class="p-4 text-center border-b border-gray-800">
        <h1 class="text-xl font-bold tracking-wide">🎫 CHECK-IN SYSTEM</h1>
        <p class="text-xs text-gray-400">Staff mode</p>
    </header>

    <main class="flex-1 flex items-center justify-center">
        @yield('content')
    </main>
</body>

@stack('scripts')

</html>