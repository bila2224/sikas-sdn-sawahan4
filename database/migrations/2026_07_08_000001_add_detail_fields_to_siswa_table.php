<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Field tambahan biar form Tambah/Edit Siswa sesuai mockup:
     * - nik & agama: data pribadi siswa yang belum ada sebelumnya
     * - tanggal_mutasi, sekolah_asal, sekolah_tujuan: field terstruktur untuk kasus
     *   mutasi masuk/keluar (sebelumnya cuma ada 1 kolom teks bebas keterangan_mutasi)
     */
    public function up(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->string('nik', 20)->nullable()->after('nisn');
            $table->string('agama', 20)->nullable()->after('jenis_kelamin');
            $table->date('tanggal_mutasi')->nullable()->after('keterangan_mutasi');
            $table->string('sekolah_asal', 150)->nullable()->after('tanggal_mutasi');
            $table->string('sekolah_tujuan', 150)->nullable()->after('sekolah_asal');
        });
    }

    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->dropColumn(['nik', 'agama', 'tanggal_mutasi', 'sekolah_asal', 'sekolah_tujuan']);
        });
    }
};
