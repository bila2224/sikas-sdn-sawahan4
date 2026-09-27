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
        DB::statement("UPDATE prestasi SET foto_bukti_tmp = CASE WHEN foto_bukti IS NOT NULL THEN json_build_array(foto_bukti)::text ELSE NULL END");

        Schema::table('prestasi', function (Blueprint $table) {
            $table->dropColumn('foto_bukti');
        });
        Schema::table('prestasi', function (Blueprint $table) {
            $table->renameColumn('foto_bukti_tmp', 'foto_bukti');
        });

        // tingkat & jenis sebelumnya native enum via Laravel enum() (CHECK constraint di Postgres) —
        // ganti constraint-nya biar sesuai daftar baru
        DB::statement("ALTER TABLE prestasi DROP CONSTRAINT IF EXISTS prestasi_jenis_check");
        DB::statement("ALTER TABLE prestasi ADD CONSTRAINT prestasi_jenis_check CHECK (jenis IN ('Akademik','Non-Akademik','Olahraga'))");

        DB::statement("ALTER TABLE prestasi DROP CONSTRAINT IF EXISTS prestasi_tingkat_check");
        DB::statement("ALTER TABLE prestasi ADD CONSTRAINT prestasi_tingkat_check CHECK (tingkat IN ('Sekolah','Kecamatan','Kota/Kabupaten','Provinsi','Nasional','Internasional'))");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE prestasi DROP CONSTRAINT IF EXISTS prestasi_jenis_check");
        DB::statement("ALTER TABLE prestasi ADD CONSTRAINT prestasi_jenis_check CHECK (jenis IN ('Akademik','Non-Akademik'))");

        DB::statement("ALTER TABLE prestasi DROP CONSTRAINT IF EXISTS prestasi_tingkat_check");
        DB::statement("ALTER TABLE prestasi ADD CONSTRAINT prestasi_tingkat_check CHECK (tingkat IN ('Sekolah','Kecamatan','Kota','Provinsi','Nasional','Internasional'))");

        Schema::table('prestasi', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kelas_id');
            $table->string('foto_bukti')->nullable()->change();
        });
    }
};
