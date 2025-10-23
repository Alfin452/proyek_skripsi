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
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            // Menghubungkan lesson ini ke sebuah module.
            // Jika module dihapus, semua lesson di dalamnya juga ikut terhapus (onDelete('cascade')).
            $table->foreignId('module_id')->constrained('modules')->onDelete('cascade');
            $table->string('title'); // Contoh: "Apa itu Algoritma?"
            $table->text('content'); // Isi materi dalam bentuk teks
            $table->string('video_url')->nullable(); // Untuk fitur tambahan (menyimpan link video embed)
            $table->integer('order')->default(0); // Untuk mengurutkan lesson dalam satu bab
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
