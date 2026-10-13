<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop existing constraint in PostgreSQL and add updated check with 'surat_template'
        DB::statement("ALTER TABLE konten DROP CONSTRAINT IF EXISTS konten_jenis_check");
        DB::statement("ALTER TABLE konten ADD CONSTRAINT konten_jenis_check CHECK (jenis IN ('beranda', 'profil', 'berita', 'lainnya', 'surat_template'))");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE konten DROP CONSTRAINT IF EXISTS konten_jenis_check");
        DB::statement("ALTER TABLE konten ADD CONSTRAINT konten_jenis_check CHECK (jenis IN ('beranda', 'profil', 'berita', 'lainnya'))");
    }
};
