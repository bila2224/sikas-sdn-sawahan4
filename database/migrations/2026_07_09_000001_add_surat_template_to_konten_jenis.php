<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE konten DROP CONSTRAINT IF EXISTS konten_jenis_check");
            DB::statement("ALTER TABLE konten ADD CONSTRAINT konten_jenis_check CHECK (jenis IN ('beranda', 'profil', 'berita', 'lainnya', 'surat_template'))");
            return;
        }

        Schema::table('konten', function (Blueprint $table) {
            $table->enum('jenis', ['beranda', 'profil', 'berita', 'lainnya', 'surat_template'])->change();
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE konten DROP CONSTRAINT IF EXISTS konten_jenis_check");
            DB::statement("ALTER TABLE konten ADD CONSTRAINT konten_jenis_check CHECK (jenis IN ('beranda', 'profil', 'berita', 'lainnya'))");
            return;
        }

        Schema::table('konten', function (Blueprint $table) {
            $table->enum('jenis', ['beranda', 'profil', 'berita', 'lainnya'])->change();
        });
    }
};
