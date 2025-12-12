<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans; }
        .wrap {
            width: 520px;
            padding: 20px;
            border: 2px solid #6366F1;
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            color: #4F46E5;
        }
        .info p { margin: 4px 0; }
        .qr { text-align: center; margin-top: 20px; }
        img { width: 160px; }
    </style>
</head>
<body>

<div class="wrap">
    <div class="title">{{ $event->title }}</div>

    <div class="info">
        <p><strong>Họ tên:</strong> {{ $ticket->user_name }}</p>
        <p><strong>Email:</strong> {{ $ticket->user_email }}</p>
        <strong>Mã vé:</strong> {{ $ticket->qr_code }} <br>
        @if($ticket->seat)
        <strong>Vị trí:</strong> {{ $ticket->seat->seat_code }} <br>
        @endif
        <p><strong>Thời gian:</strong> {{ $event->start_time }}</p>
        <p><strong>Địa điểm:</strong> {{ $event->location }}</p>
    </div>

    <div class="qr">
        <img src="data:image/png;base64,{{ $qr }}">
        <p>Mã QR để check-in</p>
    </div>
</div>

</body>
</html>
