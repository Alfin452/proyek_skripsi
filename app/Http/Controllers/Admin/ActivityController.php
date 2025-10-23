<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Lesson;
use App\Models\Module;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(Module $module, Lesson $lesson)
    {
        return view('admin.activities.create', compact('module', 'lesson'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Module $module, Lesson $lesson)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'instruction' => 'required|string',
            'kunci_jawaban' => 'required|string', // XML dari Blockly
        ]);

        $lesson->activities()->create($validated);

        return redirect()->route('admin.modules.lessons.show', [$module, $lesson])
            ->with('success', 'Aktivitas berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     * (Biasanya tidak diperlukan untuk admin, lebih ke alur siswa nanti)
     */
    public function show(Module $module, Lesson $lesson, Activity $activity)
    {
        // return view('admin.activities.show', compact('module', 'lesson', 'activity'));
        abort(404); // Kita belum butuh halaman show untuk admin
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Module $module, Lesson $lesson, Activity $activity)
    {
        // Menampilkan form edit, mengirimkan data modul, lesson, dan activity terkait
        return view('admin.activities.edit', compact('module', 'lesson', 'activity'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Module $module, Lesson $lesson, Activity $activity)
    {
        // Validasi data yang masuk dari form edit
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'instruction' => 'required|string',
            'kunci_jawaban' => 'required|string', // XML dari Blockly
        ]);

        // Perbarui data aktivitas
        $activity->update($validated);

        // Redirect kembali ke halaman detail materi dengan pesan sukses
        return redirect()->route('admin.modules.lessons.show', [$module, $lesson])
            ->with('success', 'Aktivitas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Module $module, Lesson $lesson, Activity $activity)
    {
        // Hapus data aktivitas
        $activity->delete();

        // Redirect kembali ke halaman detail materi dengan pesan sukses
        return redirect()->route('admin.modules.lessons.show', [$module, $lesson])
            ->with('success', 'Aktivitas berhasil dihapus.');
    }
}
