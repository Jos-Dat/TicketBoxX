@extends('layouts.admin')

@section('title', 'Tạo Sự kiện')

@section('content')
<h1 class="text-3xl font-bold mb-6">Tạo Sự kiện</h1>

<form action="{{ route('admin.events.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded-xl shadow max-w-3xl">

    @csrf
    @include('admin.events.form')

</form>
@endsection
