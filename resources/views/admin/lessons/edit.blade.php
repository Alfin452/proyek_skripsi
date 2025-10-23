@extends('layouts.admin')

@section('header_title', 'Edit Materi')

@section('content')
<div class="p-4 md:p-6">
    <div class="bg-white rounded-lg shadow-md">
        <!-- Header Card -->
        <div class="p-4 md:p-6 border-b border-gray-200">
            <h1 class="text-2xl font-bold text-gray-800">Edit Materi</h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui detail untuk materi dalam modul <span
                    class="font-semibold">{{ $module->title }}</span>.</p>
        </div>

        <!-- Form -->
        <div class="p-4 md:p-6">
            <form action="{{ route('admin.modules.lessons.update', [$module, $lesson]) }}" method="POST">
                @method('PUT')

                @include('admin.lessons._form')

                <!-- Tombol Aksi -->
                <div class="mt-6 flex items-center justify-end gap-x-4">
                    <a href="{{ route('admin.modules.show', $module) }}"
                        class="rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-300 transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">
                        Perbarui Materi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection