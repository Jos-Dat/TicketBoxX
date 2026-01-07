<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
</head>

<body>

    <h2>🎟 Vé tham dự sự kiện</h2>

    <p>Xin chào <strong>{{ $ticket->order->buyer_name }}</strong>,</p>

    <p>Cảm ơn bạn đã mua vé tại <strong>{{ config('app.name') }}</strong>.</p>

    <hr>

    <p><strong>Sự kiện:</strong> {{ $ticket->order->event->title }}</p>
    <p><strong>Thời gian:</strong> {{ $ticket->order->event->start_time->format('d/m/Y H:i') }}</p>
    <p><strong>Địa điểm:</strong> {{ $ticket->order->event->location }}</p>

    <hr>

    <p><strong>Mã vé:</strong> #{{ $ticket->id }}</p>
    <p><strong>Ghế:</strong> {{ optional($ticket->seat)->seat_code ?? 'Vé tự do' }}</p>

    <p>📎 Vé PDF đã được đính kèm trong email.</p>

    <p>
        <a href="{{ config('app.url') }}">Truy cập {{ config('app.name') }}</a>
    </p>

    <p>Trân trọng,<br>{{ config('app.name') }} Team</p>

</body>

</html>