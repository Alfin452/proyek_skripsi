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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            // Menghubungkan activity ini ke sebuah lesson.
            $table->foreignId('lesson_id')->constrained('lessons')->onDelete('cascade');
            $table->string('title'); // Contoh: "Membuat Looping Sederhana"
            $table->text('instruction'); // Petunjuk pengerjaan soal untuk siswa
            $table->text('initial_blocks')->nullable(); // (Opsional) Blok awal yang sudah ada di workspace
            $table->text('kunci_jawaban'); // Kunci jawaban dalam format XML, JSON, atau teks
            $table->text('hints')->nullable(); // (Fitur Tambahan) Petunjuk dalam format JSON
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
