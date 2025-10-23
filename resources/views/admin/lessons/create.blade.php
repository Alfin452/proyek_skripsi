@extends('layouts.admin')

@section('header_title', 'Tambah Materi Baru')

@section('content')
<div class="p-4 md:p-6">
    <div class="bg-white p-4 md:p-6 rounded-lg shadow-md">

        {{-- Form untuk membuat materi baru --}}
        <form action="{{ route('admin.modules.lessons.store', $module) }}" method="POST">
            @csrf
            <!-- Header Form -->
            <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Tambah Materi Baru</h1>
                    <p class="text-sm text-gray-500 mt-1">Buat materi baru untuk modul: <span
                            class="font-semibold">{{ $module->title }}</span></p>
                </div>
                <div>
                    <a href="{{ route('admin.modules.show', $module) }}"
                        class="rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-300 transition mr-2">
                        Batal
                    </a>
                    <button type="submit"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition">
                        Simpan Materi
                    </button>
                </div>
            </div>

            <!-- Form Inputs -->
            <div class="space-y-6">
                <div>
                    <label for="title" class="block text-sm font-medium leading-6 text-gray-900">Judul
                        Materi</label>
                    <div class="mt-2">
                        <input type="text" name="title" id="title" required value="{{ old('title') }}"
                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                            placeholder="Contoh: Pengenalan Variabel">
                        @error('title')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="content" class="block text-sm font-medium leading-6 text-gray-900">Konten
                        Materi</label>
                    <div class="mt-2">
                        <textarea name="content" id="content" rows="10" required
                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6"
                            placeholder="Tuliskan isi materi pembelajaran di sini...">{{ old('content') }}</textarea>
                        @error('content')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <p class="mt-3 text-sm leading-6 text-gray-600">Anda dapat menuliskan penjelasan materi, menyisipkan
                        link, atau memberikan instruksi awal kepada siswa di sini.</p>
                </div>
            </div>
        </form>

    </div>
</div>
@endsection