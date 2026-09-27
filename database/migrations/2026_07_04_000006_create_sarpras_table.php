<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sarpras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori_sarpras')->restrictOnDelete();
            $table->string('nama_barang', 150);
            $table->string('merk', 100)->nullable();
            $table->enum('kondisi', ['Bagus', 'Rusak', 'Hilang'])->default('Bagus');
            $table->text('spesifikasi')->nullable();
            $table->string('foto_path')->nullable();
            $table->date('tgl_pengadaan')->nullable();
            $table->unsignedInteger('jumlah_unit')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sarpras');
    }
};
