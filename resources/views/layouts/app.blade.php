<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">  
    <title>TicketBoxX - @yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
              extend: {
                boxShadow: {
                  soft: '0 10px 25px rgba(0,0,0,.08)',
                }
              }
            }
          }
    </script>
    
    @csrf
</head>
<script>
    window.addEventListener('beforeunload', () => {
      if (!{{ auth()->check() ? 'true' : 'false' }}) {
        localStorage.removeItem('selected_seats')
      }
    })
  </script>

<body class="bg-gray-50">

    {{-- HEADER --}}
    <header class="bg-white shadow fixed top-0 left-0 w-full z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            {{-- Logo --}}
            <a href="/" class="flex items-center text-2xl font-bold text-indigo-600">
                TicketBox<span class="text-black">X</span>
            </a>

            {{-- Navigation --}}
            <nav class="flex items-center gap-6 text-gray-600 font-medium">
                <a href="/events" class="hover:text-indigo-600">Sự kiện</a>

                @auth
                    <span class="text-indigo-700 font-semibold">
                        👋 Xin chào, {{ auth()->user()->name }}
                    </span>

                    <form action="/logout" method="POST" onsubmit="handleLogout()">
                        @csrf
                        <button class="px-3 py-1 rounded bg-red-100 text-red-600 hover:bg-red-200">
                            Đăng xuất
                        </button>
                    </form>
                @else
                    <a href="/login" class="hover:text-indigo-600">Đăng nhập</a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- PAGE PADDING to avoid overlay --}}
    <div class="pt-24"></div>

    {{-- CONTENT --}}
    <main class="py-10">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-gray-300 mt-20">
        <div class="max-w-7xl mx-auto px-6 py-10 grid grid-cols-3 gap-10">

            <div>
                <h3 class="font-bold text-white text-lg mb-3">TicketBoxX</h3>
                <p>Nền tảng đặt vé sự kiện nhanh chóng – tiện lợi – an toàn.</p>
            </div>

            <div>
                <h4 class="font-semibold text-white mb-3">Liên kết</h4>
                <ul class="space-y-2">
                    <li><a href="/events" class="hover:text-white">Sự kiện</a></li>
                    <li><a href="/login" class="hover:text-white">Tài khoản</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-semibold text-white mb-3">Hỗ trợ</h4>
                <p>Hotline: 1900-1234</p>
                <p>Email: support@ticketboxx.com</p>
            </div>
        </div>

        <div class="py-4 text-center text-gray-500 text-sm bg-gray-800">
            © {{ date('Y') }} TicketBoxX – All rights reserved.
        </div>
    </footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
        </script>
</body>
</html>
