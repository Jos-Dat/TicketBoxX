@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-4">Upload SVG Seat Map - {{ $event->title }}</h1>

@if(session('success'))<div class="p-2 bg-green-100 mb-2">{{ session('success') }}</div>@endif
@if(session('error'))<div class="p-2 bg-red-100 mb-2">{{ session('error') }}</div>@endif

<form action="{{ route('admin.seatmap.upload', $event->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label class="block mb-1">Upload file SVG:</label>
        <input type="file" name="svg" accept=".svg">
    </div>  
    <button class="px-4 py-2 bg-blue-600 text-white rounded">Upload</button>
</form>
@endsection