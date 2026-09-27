<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konten', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis', ['beranda', 'profil', 'berita', 'lainnya']);
            $table->string('judul', 200);
            $table->string('slug', 220)->unique();
            $table->longText('isi')->nullable();
            $table->string('kategori', 50)->nullable(); // untuk berita: Akademik, Prestasi, dst
            $table->string('gambar')->nullable();
            $table->boolean('published')->default(false);
            $table->foreignId('dibuat_oleh')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konten');
    }
};
