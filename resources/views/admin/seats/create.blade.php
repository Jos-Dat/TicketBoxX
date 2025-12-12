@extends('layouts.admin')

@section('content')
<h2>Áp sơ đồ ghế cho sự kiện: {{ $event->title }}</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form method="POST" action="{{ route('admin.templates.apply', [$template->id ?? 0, $event->id]) }}">
    @csrf

    {{-- Chọn template --}}
    <div class="mb-3">
        <label>Chọn mẫu sơ đồ:</label>
        <select id="template-select" class="form-select" required>
            <option value="">-- Chọn Template --</option>
            @foreach(\App\Models\SeatMapTemplate::all() as $t)
                <option value="{{ $t->id }}">{{ $t->name }}</option>
            @endforeach
        </select>
    </div>

    {{-- Giá theo khu vực xuất hiện dynamicaly khi chọn template --}}
    <div id="area-prices"></div>

    <button class="btn btn-success mt-3">Áp Template</button>
</form>

<script>
document.getElementById('template-select').addEventListener('change', function () {

    const templateId = this.value;
    const eventId = "{{ $event->id }}";

    if (!templateId) return;

    // Load khu vực có trong template
    fetch(`/admin/templates/${templateId}/areas`)
        .then(r => r.json())
        .then(data => {
            let html = '<h4>Nhập giá cho từng khu vực</h4>';

            data.areas.forEach(area => {
                html += `
                    <div class="mb-3">
                        <label>Giá khu vực ${area}</label>
                        <input type="number" name="area_prices[${area}]" class="form-control" required>
                    </div>
                `;
            });

            document.getElementById('area-prices').innerHTML = html;

            // Update action URL apply template
            document.querySelector('form').action =
                `/admin/templates/${templateId}/apply/${eventId}`;
        });
});
</script>

@endsection
