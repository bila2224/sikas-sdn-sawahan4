<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat', function (Blueprint $table) {
            $table->id();
            $table->string('no_surat', 100)->unique();
            $table->string('jenis_surat', 100); // referensi ke nama template
            $table->string('perihal', 200)->nullable();
            $table->date('tgl_surat');
            $table->string('ditujukan', 150)->nullable(); // misal: nama siswa
            $table->json('isi_data')->nullable(); // data dinamis pengisi template
            $table->string('file_cetak')->nullable();
            $table->enum('status', ['draft', 'terbit', 'arsip'])->default('draft');
            $table->foreignId('dibuat_oleh')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat');
    }
};
