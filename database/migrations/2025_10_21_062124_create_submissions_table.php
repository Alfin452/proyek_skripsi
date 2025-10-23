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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tugas yang dikumpulkan
            $table->foreignId('assignment_id')->constrained('assignments')->onDelete('cascade');
            // Menghubungkan ke siswa yang mengumpulkan
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('content')->nullable(); // Untuk jawaban tipe teks
            $table->string('file_path')->nullable(); // Untuk jawaban tipe file (menyimpan lokasi file)
            $table->integer('grade')->nullable(); // Nilai yang diberikan guru (bisa null)
            $table->text('feedback')->nullable(); // Feedback dari guru
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
