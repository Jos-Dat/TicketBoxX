@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8">

    {{-- Banner --}}
    <img src="{{ $event->banner 
            ? asset('storage/'.$event->banner) 
            : asset('images/default-event.jpg') }}" class="w-full h-85 object-cover rounded-xl mb-6">

    <h1 class="text-3xl font-bold mb-2">{{ $event->title }}</h1>

    <p class="text-gray-600 mb-2">
        📍 {{ $event->location }}
    </p>

    <p class="text-gray-600 mb-4">
        ⏰ {{ $event->start_time->format('d/m/Y H:i') }}
    </p>

    <p class="mb-6">{{ $event->description }}</p>

    {{-- CTA --}}
    <a href="{{ route('events.seatmap', $event->slug) }}"
        class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg">
        🎟 Chọn ghế & mua vé
    </a>

</div>
@endsection