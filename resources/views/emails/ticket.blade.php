@component('mail::message')
# Vé tham dự {{ $ticket->order->event->title ?? '' }}

Cảm ơn bạn đã đăng ký. Mã vé: **{{ $ticket->qr_code }}**

@if($ticket->pdf_path)
Bạn có thể tải vé đính kèm trong email.
@else
Bạn có thể lưu mã vé và trình bày tại cổng.
@endif

Thanks,<br>
{{ config('app.name') }}
@endcomponent
