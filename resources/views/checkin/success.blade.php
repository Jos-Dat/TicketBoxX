<div class="min-h-screen flex items-center justify-center bg-green-50">
    <div class="bg-white p-8 rounded-xl shadow text-center">
        <h2 class="text-3xl font-bold text-green-600">✔ Check-in thành công</h2>

        <p class="mt-4 text-lg font-semibold">
            {{ $ticket->order->event->title }}
        </p>

        <p class="text-gray-500">
            {{ $ticket->checked_in_at }}
        </p>
    </div>
</div>