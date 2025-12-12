@extends('layouts.admin')

@section('content')
<div class="p-6">

    {{-- Filter ngày --}}
    <form class="mb-6 flex gap-4" method="GET">
        <div>
            <label>Từ ngày</label>
            <input type="date" name="from_date" value="{{ request('from_date', $from->format('d/m/Y')) }}"
                   class="border rounded px-2 py-1">
        </div>
        <div>
            <label>Đến ngày</label>
            <input type="date" name="to_date" value="{{ request('to_date', $to->format('d/m/Y')) }}"
                   class="border rounded px-2 py-1">
        </div>
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Lọc</button>
    </form>

    {{-- Cards --}}
    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="bg-white shadow p-4 rounded">
            <p class="text-gray-500">Tổng doanh thu</p>
            <h2 class="text-2xl font-bold">{{ number_format($totalRevenue) }}đ</h2>
        </div>

        <div class="bg-white shadow p-4 rounded">
            <p class="text-gray-500">Tổng đơn</p>
            <h2 class="text-2xl font-bold">{{ $totalOrders }}</h2>
        </div>

        <div class="bg-white shadow p-4 rounded">
            <p class="text-gray-500">Vé đã bán</p>
            <h2 class="text-2xl font-bold">{{ $totalTickets }}</h2>
        </div>

        <div class="bg-white shadow p-4 rounded">
            <p class="text-gray-500">Check-in</p>
            <h2 class="text-2xl font-bold">{{ $totalCheckin }}</h2>
        </div>
    </div>

    {{--Top events --}}
    <div class="bg-white p-4 shadow rounded mb-6">
        <h3 class="font-bold text-xl mb-3">Top Sự Kiện</h3>
        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th class="text-left p-2">Tên sự kiện</th>
                    <th class="text-left p-2">Số đơn</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($topEvents as $ev)
                <tr class="border-b">
                    <td class="p-2">{{ $ev->name }}</td>
                    <td class="p-2">{{ $ev->orders_count }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Chart --}}
    <div class="bg-white p-4 shadow rounded">
        <h3 class="font-bold text-xl mb-3">Biểu đồ doanh thu</h3>

        <canvas id="revenueChart" height="100"></canvas>
    </div>
</div>

{{-- ChartJS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    let ctx = document.getElementById('revenueChart').getContext('2d');

    let chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartData->pluck('date')),
            datasets: [{
                label: 'Doanh thu',
                data: @json($chartData->pluck('total')),
                tension: 0.3
            }]
        }
    });

    // Realtime (10s)
    setInterval(() => {
        location.reload();
    }, 10000);
</script>

@endsection
