@extends('layouts.admin')

@section('title', 'Cập nhật Sự kiện')

@section('content')
<h1 class="text-3xl font-bold mb-6">Chỉnh sửa sự kiện</h1>

<form action="{{ route('admin.events.update', $event->id) }}"  
    method="POST" 
      enctype="multipart/form-data"
      class="bg-white p-6 rounded-xl shadow max-w-3xl">
      @if($event->seats()->count() == 0)
    <div class="alert alert-info mt-3">
        Sự kiện chưa có sơ đồ ghế.
        <a href="{{ route('admin.seats.create', $event->id) }}">Áp sơ đồ ghế ngay</a>
    </div>
@endif


    @csrf
    @method('PUT')
    @include('admin.events.form', ['event' => $event])

</form>
@endsection
