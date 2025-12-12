@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-4">Template Sơ đồ Ghế</h1>

<a href="{{ route('admin.templates.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded">Tạo template mới</a>

<table class="w-full mt-4 bg-white">
    <thead class="bg-gray-100"><tr><th class="p-2">#</th><th>Name</th><th>Seats</th><th></th></tr></thead>
    <tbody>
        @foreach($templates as $t)
            <tr class="border-b">
                <td class="p-2">{{ $t->id }}</td>
                <td class="p-2">{{ $t->name }}</td>
                <td class="p-2">{{ $t->seats()->count() }}</td>
                <td class="p-2">
                    <a href="{{ route('admin.templates.show', $t->id) }}" class="px-2 py-1 bg-indigo-500 text-white rounded">Xem</a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
