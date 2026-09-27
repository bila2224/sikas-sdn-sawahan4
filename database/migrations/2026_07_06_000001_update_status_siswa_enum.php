<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Postgres tidak bisa ALTER ENUM langsung kalau kolomnya pakai native enum,
        // tapi kolom kita dibuat via Laravel enum() yang di Postgres jadi CHECK constraint
        // pada kolom varchar — jadi kita drop constraint lama, buat constraint baru.
        DB::statement("ALTER TABLE siswa DROP CONSTRAINT IF EXISTS siswa_status_check");
        DB::statement("ALTER TABLE siswa ADD CONSTRAINT siswa_status_check CHECK (status IN ('aktif','mutasi_masuk','mutasi_keluar','lulus','nonaktif'))");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE siswa DROP CONSTRAINT IF EXISTS siswa_status_check");
        DB::statement("ALTER TABLE siswa ADD CONSTRAINT siswa_status_check CHECK (status IN ('aktif','mutasi','lulus','nonaktif'))");
    }
};
