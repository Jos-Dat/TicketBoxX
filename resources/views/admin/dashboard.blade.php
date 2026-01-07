@extends('layouts.admin')

@section('content')
<div class="p-6 space-y-6">

    {{-- HEADER --}}
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">📊 Dashboard</h1>

        <form method="GET" class="flex items-center gap-2">
            <input type="date" name="from" value="{{ $from->format('Y-m-d') }}" class="border rounded px-3 py-1">
            <input type="date" name="to" value="{{ $to->format('Y-m-d') }}" class="border rounded px-3 py-1">
            <button class="bg-blue-600 text-white px-4 py-1 rounded">
                Lọc
            </button>
        </form>
    </div>

    {{-- KPI --}}
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Sự kiện</p>
            <p class="text-2xl font-bold">{{ $totalEvents }}</p>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Đơn hàng</p>
            <p class="text-2xl font-bold">{{ $totalOrders }}</p>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Doanh thu</p>
            <p class="text-2xl font-bold text-green-600">
                {{ number_format($totalRevenue) }} đ
            </p>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Vé bán</p>
            <p class="text-2xl font-bold">{{ $totalTickets }}</p>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Check-in</p>
            <p class="text-2xl font-bold text-indigo-600" id="checkin-count">
                {{ $totalCheckins }}
            </p>
        </div>
    </div>

    {{-- CHART --}}
    <div class="bg-white p-3 rounded shadow">
        <h2 class="font-semibold mb-4">📈 Doanh thu & đơn hàng</h2>
        <canvas id="chart" height="100"></canvas>
    </div>

    {{-- TOP EVENTS --}}
    <div class="bg-white p-6 rounded shadow">
        <h2 class="font-semibold mb-4">🔥 Top sự kiện</h2>

        <table class="w-full text-sm">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-2">Sự kiện</th>
                    <th class="text-right py-2">Doanh thu</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $event)
                <tr class="border-b">
                    <td class="py-2">
                        <a href="{{ route('admin.events.dashboard', $event->id) }}" class="text-blue-600 hover:underline font-medium">
                            {{ $event->title }}
                        </a>
                    </td>                    
                    <td class="py-2 text-right font-semibold">
                        {{ number_format($event->revenue) }} đ
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

{{-- CHART.JS --}}
<div class = "p"> 
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($labels),
        datasets: [
            {
                label: 'Doanh thu',
                data: @json($revenueData),
                borderColor: '#22c55e',
                tension: 0.4
            },
            {
                label: 'Đơn hàng',
                data: @json($ordersData),
                borderColor: '#3b82f6',
                tension: 0.4
            }
        ]
    }
});
</script>
</div>

{{-- REALTIME CHECK-IN --}}
<script src="https://cdn.jsdelivr.net/npm/laravel-echo/dist/echo.iife.js"></script>
<script src="https://cdn.jsdelivr.net/npm/pusher-js/dist/web/pusher.min.js"></script>

@endsection