<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            // Menghubungkan tugas ini ke sebuah lesson
            $table->foreignId('lesson_id')->constrained('lessons')->onDelete('cascade');
            $table->string('title'); // Judul tugas, contoh: "Rangkuman Bab 1"
            $table->text('instruction'); // Petunjuk pengerjaan tugas
            $table->enum('type', ['text', 'file'])->default('text'); // Jenis pengumpulan: teks atau upload file
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
