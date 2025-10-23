@extends('layouts.admin')

@section('header_title', 'Manajemen Modul')

@section('content')
<div class="p-4 md:p-6">
    <div class="bg-white rounded-lg shadow-md">
        <!-- Header Card -->
        <div class="p-4 md:p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Manajemen Modul</h1>
                    <p class="text-sm text-gray-500 mt-1">Kelola semua bab materi pembelajaran di sini.</p>
                </div>
                <a href="{{ route('admin.modules.create') }}"
                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
                    + Tambah Modul Baru
                </a>
            </div>
        </div>

        <!-- Tabel Daftar Modul -->
        <div class="p-4 md:p-6">
            <div class="flow-root">
                <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                            <table class="min-w-full divide-y divide-gray-300">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col"
                                            class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">
                                            Judul Modul</th>
                                        <th scope="col"
                                            class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Deskripsi
                                        </th>
                                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                            <span class="sr-only">Actions</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @forelse ($modules as $module)
                                    <tr>
                                        <td
                                            class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                                            {{ $module->title }}
                                        </td>
                                        <td class="whitespace-normal px-3 py-4 text-sm text-gray-500">
                                            {{ Str::limit($module->description, 70) }}
                                        </td>
                                        <td
                                            class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <div class="flex items-center justify-end gap-x-4">
                                                {{-- INI BAGIAN YANG DIPERBAIKI --}}
                                                <a href="{{ route('admin.modules.show', $module) }}"
                                                    class="rounded-md bg-gray-100 px-3 py-1.5 text-sm font-semibold text-gray-800 hover:bg-gray-200 transition">Lihat
                                                    Materi</a>
                                                <a href="{{ route('admin.modules.edit', $module) }}"
                                                    class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                                <button
                                                    @click="$dispatch('open-delete-modal', { url: '{{ route('admin.modules.destroy', $module) }}', name: '{{ $module->title }}' })"
                                                    class="text-red-600 hover:text-red-900">Hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3"
                                            class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 text-center">
                                            Belum ada modul yang dibuat. Silakan tambahkan modul baru.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection