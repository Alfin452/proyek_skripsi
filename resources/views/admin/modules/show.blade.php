@extends('layouts.admin')

@section('header_title')
Detail Modul: {{ $module->title }}
@endsection

@section('content')
<div class="p-4 md:p-6">
    <!-- Card Header -->
    <div class="bg-white p-4 md:p-6 rounded-lg shadow-md mb-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Modul Pembelajaran</p>
                <h1 class="text-2xl font-bold text-gray-800">{{ $module->title }}</h1>
                <p class="text-gray-600 mt-2">{{ $module->description }}</p>
            </div>
            <a href="{{ route('admin.modules.index') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-500 transition">
                &larr; Kembali ke Daftar Modul
            </a>
        </div>
    </div>

    <!-- Card Daftar Materi -->
    <div class="bg-white rounded-lg shadow-md">
        <!-- Header Card -->
        <div class="p-4 md:p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Daftar Materi</h2>
                    <p class="text-sm text-gray-500 mt-1">Kelola semua materi di dalam modul ini.</p>
                </div>
                <a href="{{ route('admin.modules.lessons.create', ['module' => $module->id]) }}"
                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
                    + Tambah Materi Baru
                </a>
            </div>
        </div>

        <!-- PERBAIKAN: Struktur tabel disederhanakan untuk padding yang konsisten -->
        <div class="p-4 md:p-6">
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">
                                Judul Materi
                            </th>
                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($module->lessons as $lesson)
                        <tr>
                            <td
                                class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                                {{ $lesson->title }}
                            </td>
                            <td
                                class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                <div class="flex items-center justify-end gap-x-4">
                                    <a href="{{ route('admin.modules.lessons.show', [$module, $lesson]) }}" class="rounded-md bg-gray-100 px-3 py-1.5 text-sm font-semibold text-gray-800 hover:bg-gray-200 transition">Lihat Aktivitas</a>
                                    <a href="{{ route('admin.modules.lessons.edit', [$module, $lesson]) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                    <button
                                        @click="$dispatch('open-delete-modal', { url: '{{ route('admin.modules.lessons.destroy', [$module, $lesson]) }}', name: '{{ $lesson->title }}' })"
                                        class="text-red-600 hover:text-red-900">Hapus</button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2"
                                class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 text-center">
                                Belum ada materi di dalam modul ini.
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