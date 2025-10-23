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
        Schema::create('user_progress', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke siswa yang mengerjakan
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Menghubungkan ke soal (activity) yang dikerjakan
            $table->foreignId('activity_id')->constrained('activities')->onDelete('cascade');
            $table->integer('score')->default(0); // Nilai yang didapat siswa
            $table->boolean('is_correct')->default(false); // Status jawaban, benar atau salah
            $table->text('user_answer')->nullable(); // (Opsional) Menyimpan jawaban blok dari siswa
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_progress');
    }
};
