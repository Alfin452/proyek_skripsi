@csrf
<div class="space-y-6">
    {{-- Judul Modul --}}
    <div>
        <label for="title" class="block text-sm font-medium text-gray-700">Judul Modul</label>
        <input type="text" name="title" id="title" value="{{ old('title', $module->title ?? '') }}"
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
            placeholder="Contoh: Bab 1 - Pengenalan Algoritma" required>
        @error('title')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Deskripsi --}}
    <div>
        <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi Singkat</label>
        <textarea name="description" id="description" rows="4"
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
            placeholder="Jelaskan secara singkat isi dari modul atau bab ini.">{{ old('description', $module->description ?? '') }}</textarea>
        @error('description')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>