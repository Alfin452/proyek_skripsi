<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (Auth::user()->role === 'guru') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('admin.modules.index');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// GRUP ROUTE KHUSUS GURU (ADMIN PANEL)
Route::middleware(['auth', 'verified', 'guru'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('modules', ModuleController::class);

    // PERBAIKAN: Menghapus array yang salah dari ->scoped()
    Route::resource('modules.lessons', LessonController::class)->scoped();
    Route::resource('modules.lessons.activities', ActivityController::class)->scoped();
});

require __DIR__ . '/auth.php';
