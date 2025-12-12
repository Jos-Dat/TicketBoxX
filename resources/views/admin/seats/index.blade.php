@extends('layouts.admin')

@section('content')

<h2>Sơ đồ ghế - {{ $event->title }}</h2>

<a href="{{ route('admin.seats.create', $event->id) }}" class="btn btn-primary mb-3">
    + Áp Sơ đồ Ghế
</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Ghế</th>
            <th>Khu vực</th>
            <th>Giá</th>
            <th>Hàng</th>
            <th>Cột</th>
            <th>Trạng thái</th>
        </tr>
    </thead>

    <tbody>
        @foreach($seats as $s)
            <tr>
                <td>{{ $s->seat_code }}</td>
                <td>{{ $s->ticketType->name ?? 'N/A' }}</td>
                <td>{{ number_format($s->ticketType->price ?? 0) }}đ</td>
                <td>{{ $s->row }}</td>
                <td>{{ $s->col }}</td>
                <td>
                    @if($s->status == 'booked')
                        <span class="text-danger">Đã đặt</span>
                    @else
                        <span class="text-success">Trống</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
