@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-4">Tạo Template Sơ đồ Ghế</h1>

<form action="{{ route('admin.templates.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label class="block">Tên template</label>
        <input name="name" required class="border p-2 w-1/3"/>
    </div>

    <div class="mb-3">
        <label class="block">Upload CSV (seat_code,area_code,row,col)</label>
        <input type="file" name="file" accept=".csv" required>
        <p class="text-sm text-gray-500 mt-1">VD: A1,VIP,A,1</p>
    </div>

    <button class="px-3 py-2 bg-green-600 text-white rounded">Tạo</button>
</form>
@endsection
