@extends('layouts.admin')

@section('header_title', 'Edit Aktivitas')

@section('content')
<div class="p-4 md:p-6">
    <form
        action="{{ route('admin.modules.lessons.activities.update', [$module, $lesson, $activity]) }}"
        method="POST" id="activity-form">
        @csrf
        @method('PUT') {{-- Gunakan method PUT untuk update --}}
        <div class="bg-white p-4 md:p-6 rounded-lg shadow-md">
            <!-- Header -->
            <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Edit Aktivitas Interaktif</h1>
                    <p class="text-sm text-gray-500 mt-1">Anda sedang mengubah aktivitas: <span
                            class="font-semibold">{{ $activity->title }}</span></p>
                </div>
                <div>
                    {{-- Link kembali ke halaman detail materi --}}
                    <a href="{{ route('admin.modules.lessons.show', [$module, $lesson]) }}"
                        class="rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-300 transition mr-2">
                        Batal
                    </a>
                    <button type="submit"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
                        Perbarui Aktivitas
                    </button>
                </div>
            </div>
            {{-- Memanggil form partial, mengirimkan data $activity yang akan diedit --}}
            @include('admin.activities._form', ['activity' => $activity])
        </div>
    </form>
</div>
@endsection