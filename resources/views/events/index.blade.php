@extends('layouts.app')
@section('title', 'Sự kiện')

@section('content')

<div class="max-w-6xl mx-auto">

  {{-- Banner --}}
    <div class="relative w-full max-w-6xl mx-auto mb-6 h-[220px] md:h-[300px] rounded-xl overflow-hidden shadow-lg">
    
        {{-- Video --}}
        <video class="absolute inset-0 w-full h-full object-cover" autoplay muted loop playsinline>
            <source src="{{ asset('storage/video/Events Company Video Teaser.mp4') }}" type="video/mp4">
            Trình duyệt của bạn không hỗ trợ video.
        </video>
    
       {{-- Overlay gradient --}}
        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/20 to-transparent">
            </div>
    
        {{-- Nội dung (tuỳ chọn) --}}
        <div class="relative z-10 flex items-center h-full px-6 md:px-10">
            <div class="text-white max-w-xl">
                <h1 class="text-2xl md:text-4xl font-bold mb-2">
                    Sự kiện nổi bật
                </h1>
                <p class="text-sm md:text-base text-white/90">
                    Khám phá các sự kiện âm nhạc, giải trí và hội nghị hàng đầu
                </p>
            </div>
        </div>
    
    </div>    

    {{-- Tìm kiếm --}}
    <form method="GET" class="mb-10 bg-white shadow p-6 rounded-xl flex gap-4 items-center">

        <input type="text" name="search"
               placeholder="Tìm kiếm sự kiện, ca sĩ, địa điểm..."
               class="border px-4 py-2 rounded w-1/2"
               value="{{ request('search') }}">

        <input type="date" name="date"
               class="border px-4 py-2 rounded"
               value="{{ request('date') }}">

        <select name="location" class="border px-8 py-2 rounded">
            <option value="">Tất cả địa điểm </option>
            <option value="HCM, Hồ Chí Minh">TP. HCM</option>
            <option value="HN, Hà Nội">Hà Nội</option>
            <option value="DN, Đà Nẵng">Đà Nẵng</option>
        </select>

        <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
            Tìm kiếm
        </button>
    </form>

    {{-- Danh sách sự kiện --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">

        @foreach ($events as $event)
        <a href="{{ route('events.show', $event->slug) }}"
           class="bg-white rounded-xl shadow hover:shadow-2xl transition overflow-hidden">

            <div class="relative">
                <img src="{{ asset('storage/' . $event->banner) }}"
                     class="w-full h-48 object-cover">

                {{-- Tag status --}}
                <span class="absolute top-2 left-2 bg-indigo-600 text-white px-3 py-1 text-sm rounded">
                    {{ $event->status == 'published' ? 'Mở bán' : 'Sắp diễn ra' }}
                </span>
            </div>

            <div class="p-4">
                <h2 class="font-bold text-xl mb-1 line-clamp-1">{{ $event->title }}</h2>
                <p class="text-gray-500 text-sm mb-2">{{ $event->location }}</p>

                <p class="text-gray-700 text-sm font-medium">
                    📅 {{ $event->start_time->format('d/m/Y H:i') }}
                </p>
            </div>

        </a>
        @endforeach

    </div>

    {{-- Pagination --}}
    <div class="mt-10">
        {{ $events->links() }}
    </div>

</div>

@endsection
