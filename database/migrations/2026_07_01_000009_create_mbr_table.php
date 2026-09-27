<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mbr', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->restrictOnDelete();
            $table->string('jenis_bantuan', 100)->nullable();
            $table->string('ukuran_baju', 10)->nullable();
            $table->string('ukuran_celana', 10)->nullable();
            $table->string('ukuran_sepatu', 10)->nullable();
            $table->string('ukuran_topi', 10)->nullable();
            $table->string('ukuran_dasi', 10)->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mbr');
    }
};
