<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans;
            background: #f3f4f6;
        }

        .ticket {
            width: 700px;
            margin: auto;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
        }

        .header {
            background: #6366f1;
            color: white;
            padding: 20px;
        }

        .section {
            padding: 20px;
        }

        .seat {
            padding: 6px 12px;
            background: #eef2ff;
            border-radius: 999px;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            padding: 12px;
        }
    </style>
</head>

<body>
    <div class="ticket">

        <div class="header">
            <h2>{{ $ticket->order->event->title }}</h2>
            <p>Mã vé: #{{ $ticket->id }}</p>
        </div>

        <div class="section">
            <p><strong>Người mua:</strong> {{ $ticket->order->buyer_name }}</p>
            <p><strong>Email:</strong> {{ $ticket->order->buyer_email }}</p>
            <p><strong>Thời gian:</strong> {{ $ticket->order->event->start_time }}</p>
            <p><strong>Địa điểm:</strong> {{ $ticket->order->event->location }}</p>
        </div>

        <div class="section">
            <strong>Ghế:</strong>
            <span class="seat">
                {{ optional($ticket->seat)->seat_code ?? 'Vé tự do' }}
            </span>
        </div>

        <div class="section">
            <strong>Tổng tiền đơn hàng:</strong>
            {{ number_format($ticket->order->total_amount) }}đ
        </div>

        <div style="margin-top:20px; text-align:center;">
            <img src="data:image/svg+xml;base64,{{ $qrSvg }}" width="200" height="200" />
        </div>
             
        <div class="footer">
            Vé điện tử – vui lòng xuất trình khi check-in
        </div>
    </div>
</body>

</html>