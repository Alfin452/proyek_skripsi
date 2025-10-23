@extends('layouts.admin')

@section('header_title')
Detail Materi: {{ $lesson->title }}
@endsection

@section('content')
<div class="p-4 md:p-6">
    <!-- Card Header Materi -->
    <div class="bg-white p-4 md:p-6 rounded-lg shadow-md mb-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Materi dari Modul: <a
                        href="{{ route('admin.modules.show', $module) }}"
                        class="text-indigo-500 hover:underline">{{ $module->title }}</a></p>
                <h1 class="text-2xl font-bold text-gray-800">{{ $lesson->title }}</h1>
                {{-- Menampilkan konten materi --}}
                <div class="prose prose-sm max-w-none text-gray-600 mt-4">
                    {!! nl2br(e($lesson->content)) !!}
                </div>
            </div>
            <a href="{{ route('admin.modules.show', $module) }}"
                class="text-sm font-medium text-gray-600 hover:text-indigo-500 transition self-start whitespace-nowrap">
                &larr; Kembali ke Daftar Materi
            </a>
        </div>
    </div>

    <!-- Card Daftar Aktivitas -->
    <div class="bg-white rounded-lg shadow-md">
        <!-- Header Card Aktivitas -->
        <div class="p-4 md:p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Daftar Aktivitas Interaktif</h2>
                    <p class="text-sm text-gray-500 mt-1">Kelola semua soal interaktif (Blockly) di dalam materi ini.
                    </p>
                </div>
                <a href="{{ route('admin.modules.lessons.activities.create', [$module, $lesson]) }}"
                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
                    + Tambah Aktivitas Baru
                </a>
            </div>
        </div>

        <!-- Tabel Daftar Aktivitas -->
        <div class="p-0"> {{-- Hapus padding di sini agar tabel menempel --}}
            <div class="overflow-hidden shadow-none ring-0 sm:rounded-lg"> {{-- Hapus shadow dan ring --}}
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">
                                Judul Aktivitas
                            </th>
                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        {{-- Loop data aktivitas --}}
                        @forelse ($lesson->activities as $activity)
                        <tr>
                            <td
                                class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                                {{ $activity->title }}
                            </td>
                            <td
                                class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                <div class="flex items-center justify-end gap-x-4">
                                    {{-- Link ke halaman edit aktivitas --}}
                                    <a href="{{ route('admin.modules.lessons.activities.edit', [$module, $lesson, $activity]) }}"
                                        class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                    {{-- Tombol Hapus --}}
                                    <button
                                        @click="$dispatch('open-delete-modal', { url: '{{ route('admin.modules.lessons.activities.destroy', [$module, $lesson, $activity]) }}', name: '{{ $activity->title }}' })"
                                        class="text-red-600 hover:text-red-900">Hapus</button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2"
                                class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 text-center">
                                Belum ada aktivitas di dalam materi ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection