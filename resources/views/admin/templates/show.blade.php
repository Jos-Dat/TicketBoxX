@extends('layouts.admin')

@section('content')
<h1>Template: {{ $template->name }}</h1>

{{-- form apply to event --}}
<form method="POST" action="{{ route('admin.templates.apply', ['template'=>$template->id, 'event'=>$someEventId ?? '']) }}">
    @csrf
    <p>Chọn event để áp template:</p>

    <select name="event_id" id="event_id" class="border p-2">
        @foreach(\App\Models\Event::orderBy('start_time')->get() as $ev)
            <option value="{{ $ev->id }}">{{ $ev->title }} - {{ $ev->start_time->format('d/m/Y') }}</option>
        @endforeach
    </select>

    <h3 class="mt-3">Nhập giá cho từng khu vực (area_code)</h3>

    @php
        $areas = $template->seats->pluck('area_code')->unique()->values()->all();
    @endphp

    @foreach($areas as $area)
        <label class="block mt-2">{{ $area }} Price (VNĐ)</label>
        <input name="area_prices[{{ $area }}]" class="border p-2" placeholder="100000" required>
    @endforeach

    <button class="mt-4 bg-green-600 text-white px-4 py-2 rounded">Áp Template cho Event</button>
</form>

<hr>
<h3 class="mt-6">Danh sách ghế mẫu</h3>
<table class="w-full mt-2 bg-white">
    <thead class="bg-gray-100"><tr><th>Seat</th><th>Area</th><th>Row</th><th>Col</th></tr></thead>
    <tbody>
        @foreach($template->seats as $s)
            <tr><td class="p-1">{{ $s->seat_code }}</td><td>{{ $s->area_code }}</td><td>{{ $s->row }}</td><td>{{ $s->col }}</td></tr>
        @endforeach
    </tbody>
</table>
@endsection
