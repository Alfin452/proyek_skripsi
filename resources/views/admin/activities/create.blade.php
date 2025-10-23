@extends('layouts.admin')

@section('header_title', 'Tambah Aktivitas Baru')

@section('content')
<div class="p-4 md:p-6">
    <form action="{{ route('admin.modules.lessons.activities.store', [$module, $lesson]) }}" method="POST"
        id="activity-form">
        @csrf
        <div class="bg-white p-4 md:p-6 rounded-lg shadow-md">
            <!-- Header -->
            <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Tambah Aktivitas Interaktif</h1>
                    <p class="text-sm text-gray-500 mt-1">Buat soal baru untuk materi: <span class="font-semibold">{{ $lesson->title }}</span></p>
                </div>
                <div>
                    <a href="{{ route('admin.modules.lessons.show', [$module, $lesson]) }}"
                        class="rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-300 transition mr-2">
                        Batal
                    </a>
                    <button type="submit"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
                        Simpan Aktivitas
                    </button>
                </div>
            </div>

            {{-- Memanggil form partial, dengan variabel $activity di-set null --}}
            @include('admin.activities._form', ['activity' => null])

        </div>
    </form>
</div>
@endsection