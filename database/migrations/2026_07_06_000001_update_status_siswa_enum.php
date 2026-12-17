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
            DB::statement("ALTER TABLE siswa DROP CONSTRAINT IF EXISTS siswa_status_check");
            DB::statement("ALTER TABLE siswa ADD CONSTRAINT siswa_status_check CHECK (status IN ('aktif','mutasi_masuk','mutasi_keluar','lulus','nonaktif'))");
            return;
        }

        Schema::table('siswa', function (Blueprint $table) {
            $table->enum('status', ['aktif', 'mutasi_masuk', 'mutasi_keluar', 'lulus', 'nonaktif'])
                ->default('aktif')
                ->change();
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE siswa DROP CONSTRAINT IF EXISTS siswa_status_check");
            DB::statement("ALTER TABLE siswa ADD CONSTRAINT siswa_status_check CHECK (status IN ('aktif','mutasi','lulus','nonaktif'))");
            return;
        }

        Schema::table('siswa', function (Blueprint $table) {
            $table->enum('status', ['aktif', 'lulus', 'mutasi', 'nonaktif'])
                ->default('aktif')
                ->change();
        });
    }
};
