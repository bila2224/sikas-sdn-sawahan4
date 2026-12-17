<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prestasi', function (Blueprint $table) {
            $table->foreignId('kelas_id')->nullable()->after('siswa_id')->constrained('kelas')->nullOnDelete();
            $table->text('foto_bukti_tmp')->nullable();
        });

        // pindahkan foto lama (kalau ada) ke kolom baru dalam bentuk array JSON,
        // baru hapus kolom lama & rename yang baru
        DB::table('prestasi')
            ->whereNotNull('foto_bukti')
            ->orderBy('id')
            ->get(['id', 'foto_bukti'])
            ->each(function ($row) {
                DB::table('prestasi')
                    ->where('id', $row->id)
                    ->update(['foto_bukti_tmp' => json_encode([$row->foto_bukti])]);
            });

        Schema::table('prestasi', function (Blueprint $table) {
            $table->dropColumn('foto_bukti');
        });
        Schema::table('prestasi', function (Blueprint $table) {
            $table->renameColumn('foto_bukti_tmp', 'foto_bukti');
        });

        // tingkat & jenis sebelumnya native enum via Laravel enum() (CHECK constraint di Postgres) —
        // ganti constraint-nya biar sesuai daftar baru
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE prestasi DROP CONSTRAINT IF EXISTS prestasi_jenis_check");
            DB::statement("ALTER TABLE prestasi ADD CONSTRAINT prestasi_jenis_check CHECK (jenis IN ('Akademik','Non-Akademik','Olahraga'))");

            DB::statement("ALTER TABLE prestasi DROP CONSTRAINT IF EXISTS prestasi_tingkat_check");
            DB::statement("ALTER TABLE prestasi ADD CONSTRAINT prestasi_tingkat_check CHECK (tingkat IN ('Sekolah','Kecamatan','Kota/Kabupaten','Provinsi','Nasional','Internasional'))");
        } else {
            Schema::table('prestasi', function (Blueprint $table) {
                $table->enum('jenis', ['Akademik', 'Non-Akademik', 'Olahraga'])->change();
                $table->enum('tingkat', ['Sekolah', 'Kecamatan', 'Kota/Kabupaten', 'Provinsi', 'Nasional', 'Internasional'])->change();
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE prestasi DROP CONSTRAINT IF EXISTS prestasi_jenis_check");
            DB::statement("ALTER TABLE prestasi ADD CONSTRAINT prestasi_jenis_check CHECK (jenis IN ('Akademik','Non-Akademik'))");

            DB::statement("ALTER TABLE prestasi DROP CONSTRAINT IF EXISTS prestasi_tingkat_check");
            DB::statement("ALTER TABLE prestasi ADD CONSTRAINT prestasi_tingkat_check CHECK (tingkat IN ('Sekolah','Kecamatan','Kota','Provinsi','Nasional','Internasional'))");
        } else {
            Schema::table('prestasi', function (Blueprint $table) {
                $table->enum('jenis', ['Akademik', 'Non-Akademik'])->change();
                $table->enum('tingkat', ['Sekolah', 'Kecamatan', 'Kota', 'Provinsi', 'Nasional', 'Internasional'])->change();
            });
        }

        Schema::table('prestasi', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kelas_id');
            $table->string('foto_bukti')->nullable()->change();
        });
    }
};
