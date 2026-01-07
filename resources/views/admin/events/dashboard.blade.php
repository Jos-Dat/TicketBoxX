@extends('layouts.admin')

@section('content')
<div class="p-6 space-y-6">

    <h1 class="text-2xl font-bold">
        🎫 {{ $event->title }}
    </h1>

    {{-- KPI --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Doanh thu</p>
            <p class="text-xl font-bold text-green-600">
                {{ number_format($totalRevenue) }} đ
            </p>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Vé bán</p>
            <p class="text-xl font-bold">
                {{ $totalTickets }}
            </p>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Đã check-in</p>
            <p class="text-xl font-bold text-indigo-600" id="checkin-count">
                {{ $checkedIn }}
            </p>
        </div>
    </div>

    {{-- CHECKIN REALTIME LIST --}}
    <div class="bg-white p-4 rounded shadow">
        <h2 class="font-semibold mb-3">📡 Vé vừa check-in</h2>

        <table class="w-full text-sm">
            <thead>
                <tr class="border-b">
                    <th>Mã vé</th>
                    <th>Ghế</th>
                    <th>Nhân viên</th>
                    <th>Thời gian</th>
                </tr>
            </thead>

            <tbody id="checkin-list">
                @foreach($recentCheckins as $ticket)
                <tr class="border-b">
                    <td>{{ $ticket->qr_code }}</td>
                    <td>{{ optional($ticket->seat)->name ?? '-' }}</td>
                    <td>-</td>
                    <td>{{ $ticket->checked_in_at }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

{{-- REALTIME --}}
<script src="https://cdn.jsdelivr.net/npm/laravel-echo/dist/echo.iife.js"></script>
<script src="https://cdn.jsdelivr.net/npm/pusher-js/dist/web/pusher.min.js"></script>

<script>
    window.Pusher = Pusher;

const eventId = {{ $event->id }};
const checkinCount = document.getElementById('checkin-count');
const list = document.getElementById('checkin-list');

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: '{{ config("broadcasting.connections.pusher.key") }}',
    cluster: '{{ config("broadcasting.connections.pusher.options.cluster") }}',
    forceTLS: true
});

Echo.private(`event.${eventId}`)
.listen('.ticket.checked_in', (e) => {
    checkinCount.innerText = parseInt(checkinCount.innerText) + 1;

    list.insertAdjacentHTML('afterbegin', `
        <tr>
            <td>${e.ticket.qr_code}</td>
            <td>${e.ticket.seat?.name ?? '-'}</td>
            <td>${e.staff.name}</td>
            <td>${new Date().toLocaleTimeString()}</td>
        </tr>
    `);
});
</script>
@endsection