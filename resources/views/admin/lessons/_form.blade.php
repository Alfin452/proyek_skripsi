@csrf
<div class="space-y-6">
    <!-- Judul Materi -->
    <div>
        <label for="title" class="block text-sm font-medium text-gray-700">Judul Materi</label>
        <div class="mt-1">
            <input type="text" name="title" id="title"
                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                value="{{ old('title', $lesson->title ?? '') }}" placeholder="Contoh: Pengenalan Variabel" required>
        </div>
        @error('title')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Konten Materi -->
    <div>
        <label for="content" class="block text-sm font-medium text-gray-700">Isi Konten Materi</label>
        <div class="mt-1">
            <textarea id="content" name="content" rows="10"
                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                placeholder="Jelaskan materi pembelajaran di sini..."
                required>{{ old('content', $lesson->content ?? '') }}</textarea>
        </div>
        @error('content')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>