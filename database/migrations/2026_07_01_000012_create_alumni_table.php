<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->unique()->constrained('siswa')->cascadeOnDelete();
            $table->year('angkatan');
            $table->string('cita_cita', 150)->nullable();
            $table->string('sekolah_lanjut', 150)->nullable();
            $table->string('foto')->nullable();
            $table->boolean('tampil_publik')->default(false); // butuh verifikasi admin dulu
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni');
    }
};
