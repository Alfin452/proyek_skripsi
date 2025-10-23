@extends('layouts.admin')

@section('content')
<div class="bg-white p-8 rounded-2xl shadow-lg">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Modul</h1>
            <p class="text-sm text-gray-500 mt-1">Anda sedang mengubah detail untuk modul: <span class="font-semibold">{{ $module->title }}</span></p>
        </div>
        <a href="{{ route('admin.modules.index') }}" class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold transition">
            Batal
        </a>
    </div>

    {{-- Form --}}
    <form action="{{ route('admin.modules.update', $module) }}" method="POST">
        @method('PUT')
        @include('admin.modules._form')

        <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end">
            <button type="submit" class="px-6 py-3 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold shadow-md transition">
                Perbarui Modul
            </button>
        </div>
    </form>
</div>
@endsection