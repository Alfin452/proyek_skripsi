<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Module;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(Module $module)
    {
        // Menampilkan view form untuk membuat lesson baru,
        // sambil mengirimkan data modul terkait.
        return view('admin.lessons.create', compact('module'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Module $module)
    {
        // Validasi input dari form
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // Membuat lesson baru yang terasosiasi dengan modul
        $module->lessons()->create($validated);

        // Redirect kembali ke halaman detail modul dengan pesan sukses
        return redirect()->route('admin.modules.show', $module)
            ->with('success', 'Materi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Module $module, Lesson $lesson)
    {
        // PERBAIKAN: Eager load relasi activities agar bisa diakses di view
        $lesson->load('activities');

        // Menampilkan halaman detail materi, yang berisi daftar aktivitas
        return view('admin.lessons.show', compact('module', 'lesson'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Module $module, Lesson $lesson)
    {
        // Menampilkan form untuk mengedit materi yang sudah ada
        return view('admin.lessons.edit', compact('module', 'lesson'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Module $module, Lesson $lesson)
    {
        // Validasi input dari form edit
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // Perbarui data materi
        $lesson->update($validated);

        // Redirect kembali ke halaman detail modul dengan pesan sukses
        return redirect()->route('admin.modules.show', $module)
            ->with('success', 'Materi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Module $module, Lesson $lesson)
    {
        // Hapus data materi
        $lesson->delete();

        // Redirect kembali ke halaman detail modul dengan pesan sukses
        return redirect()->route('admin.modules.show', $module)
            ->with('success', 'Materi berhasil dihapus.');
    }
}
