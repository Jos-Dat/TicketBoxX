@extends('layouts.app')

@section('content')
<div class="container p-4">
    <h2 class="text-xl font-bold">Đăng ký thành công</h2>

    <p>Mã vé: <strong>{{ $ticket->qr_code }}</strong></p>
    <p>Email: {{ $ticket->user_email }}</p>

    <p>Bạn có thể tải vé PDF khi mình implement generate PDF hoặc chờ email.</p>
</div>
@endsection
