@extends('layouts.app')

@section('content')
<style>
    /* style đơn giản, responsive */
    #seat-map { display: flex; flex-direction: column; gap: 8px; }
    .seat-row { display: flex; gap: 8px; align-items: center; }
    .seat {
        width: 56px;
        height: 44px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: 1px solid #d1d5db;
        background: #f3f4f6;
        user-select: none;
        font-weight: 600;
    }
    .seat.selected { background: #06b6d4; color: white; border-color: #0891b2; }
    .seat.locked { background: #f97316; color: white; cursor: not-allowed; }
    .seat.booked { background: #ef4444; color: white; cursor: not-allowed; }
    .seat .small { display:block; font-size:11px; font-weight:400; color:#111827; margin-top:2px; }
    .screen { margin: 12px 0; padding: 8px; text-align:center; background: linear-gradient(90deg,#e6f7ff,#f0f9ff); border-radius:6px; color:#0f172a; font-weight:700; }
    @media(max-width:768px) {
        .seat { width:44px; height:34px; font-size:12px; }
    }
</style>

<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-3">{{ $event->title }} — Chọn ghế</h1>

    <div class="screen">Màn hình / Sân khấu</div>

    <div id="seat-map" class="mt-4">
        @foreach ($rows as $row => $seats)
            <div class="seat-row">
                <div class="w-8 text-sm font-semibold">{{ $row }}</div>
                @foreach ($seats as $seat)
                    @php
                        // lấy giá an toàn
                        $price = optional($seat->ticketType)->price ?? $seat->price;
                    @endphp
                    <div
                        class="seat {{ $seat->status }}"
                        data-id="{{ $seat->id }}"
                        data-code="{{ $seat->seat_code }}"
                        data-price="{{ $price ?? '' }}"
                        title="{{ $seat->seat_code }} - {{ $price ? number_format($price).'đ' : 'Không có giá' }}">
                        <div>{{ $seat->seat_code }}</div>
                        @if($price)
                            <span class="small">{{ number_format($price) }}đ</span>
                        @endif
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>

    <div class="mt-6 bg-white p-4 rounded shadow-sm">
        <div class="mb-2">Ghế đã chọn: <span id="selectedCount">0</span></div>
        <div class="mb-2">Tổng: <strong id="totalPrice">0đ</strong></div>

        <form id="checkoutForm" action="{{ route('orders.checkout', $event->id) }}" method="POST">
            @csrf
            <input type="hidden" name="seat_ids" id="seat_ids" value="">
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Thanh toán</button>
        </form>
    </div>
</div>

<script>
(function(){
    const seats = document.querySelectorAll('.seat');
    let selected = [];
    function updateSummary(){
        document.getElementById('selectedCount').innerText = selected.length;
        let total = selected.reduce((s,it) => s + (parseFloat(it.price || 0) || 0), 0);
        document.getElementById('totalPrice').innerText = new Intl.NumberFormat('vi-VN').format(total) + 'đ';
        document.getElementById('seat_ids').value = JSON.stringify(selected.map(s=>s.id));
    }

    seats.forEach(el => {
        const status = el.classList.contains('booked') ? 'booked' : (el.classList.contains('locked') ? 'locked' : 'free');
        if(status !== 'free') {
            // disable click for booked/locked
            return;
        }
        el.addEventListener('click', () => {
            const id = el.dataset.id;
            const price = el.dataset.price ? parseFloat(el.dataset.price) : 0;
            const index = selected.findIndex(x => x.id == id);
            if(index >= 0){
                // unselect
                selected.splice(index,1);
                el.classList.remove('selected');
            } else {
                selected.push({ id: id, code: el.dataset.code, price: price });
                el.classList.add('selected');
            }
            updateSummary();
        });
    });

    // prevent form submit without seats
    document.getElementById('checkoutForm').addEventListener('submit', function(e){
        if(selected.length === 0){
            e.preventDefault();
            alert('Vui lòng chọn ít nhất 1 ghế trước khi thanh toán.');
        }
    });

})();
</script>
@endsection
