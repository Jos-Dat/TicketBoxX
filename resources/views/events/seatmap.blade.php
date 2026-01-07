@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-6">

    <h1 class="text-2xl font-bold mb-4">{{ $event->title }}</h1>

    {{-- SVG --}}
    <div id="svgContainer" class="border rounded p-4 bg-white" style="height:600px; overflow:auto">
        {!! Storage::disk('public')->get($event->svg_path) !!}
    </div>
    <div class="mt-6 grid grid-cols-3 gap-6">
    
        <div class="col-span-2">
            <h3 class="font-semibold mb-2">Ghế đã chọn</h3>
            <ul id="selectedList" class="space-y-2"></ul>
        </div>
    
        <div class="bg-gray-50 border rounded p-4">
            <h3 class="font-semibold mb-2">Tổng tiền</h3>
            <div id="totalPrice" class="text-2xl font-bold text-green-600">
                0 đ
            </div>
        </div>
    
    </div>

    {{-- Selected seats --}}
    <div class="mt-6">
    
        <button id="payBtn" class="bg-green-600 text-white px-6 py-2 rounded">
            Thanh toán
        </button>
    </div>
    <div id="countdown" class="mt-3 text-red-600 font-semibold hidden">
    </div>

</div>
<script>
    window.AUTH_USER_ID = {{ auth()->id() }};
    window.EVENT_ID = {{ $event->id }};
</script>  

@vite(['resources/js/app.js'])
<script>
  window.addEventListener('load', () => {
      initSeatmap({{ $event->id }});
  });
</script>

@endsection