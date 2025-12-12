@extends('layouts.app')

@section('content')
<div class="container">

    <h1>{{ $event->title }}</h1>
    <p>{{ $event->description }}</p>

    <h3>Loại vé</h3>

    <form action="{{ route('orders.checkout', $event->id) }}" method="POST">
        @csrf

        @foreach($event->ticketTypes as $type)
            <div class="border p-3 mt-2">
                <strong>{{ $type->name }}</strong> -
                {{ number_format($type->price) }} VND

                <input 
                    type="number" 
                    name="qty[{{ $type->id }}]" 
                    min="0" 
                    max="10" 
                    value="0" 
                    class="border p-2 w-20 ml-3"
                >
            </div>
        @endforeach

        @if($event->has_seatmap)
            <a href="{{ route('events.seatmap',$event->id) }}" class="text-blue-500 underline">
                Chọn sơ đồ ghế (bắt buộc)
            </a>
        @endif

        <button class="bg-blue-600 text-white px-4 py-2 mt-4 rounded">
            Tiếp tục
        </button>
    </form>

</div>
@endsection
