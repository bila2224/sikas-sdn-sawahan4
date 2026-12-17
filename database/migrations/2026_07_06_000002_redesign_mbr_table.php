<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mbr', function (Blueprint $table) {
            // Hapus kolom lama yang diganti konsepnya
            $table->dropColumn(['ukuran_baju', 'ukuran_topi', 'ukuran_dasi', 'aktif']);

            // Ganti nama biar konsisten sama label mockup
            $table->renameColumn('ukuran_sepatu', 'nomor_sepatu');
        });

        Schema::table('mbr', function (Blueprint $table) {
            $table->string('jenis_lengan', 20)->nullable()->after('nomor_sepatu');
            $table->string('ukuran_atasan', 10)->nullable()->after('jenis_lengan');
            $table->string('jenis_celana', 20)->nullable()->after('ukuran_celana');
            $table->string('ukuran_baju_olahraga', 10)->nullable()->after('jenis_celana');
            $table->boolean('topi_diperlukan')->default(false)->after('ukuran_baju_olahraga');
            $table->boolean('dasi_diperlukan')->default(false)->after('topi_diperlukan');
            $table->enum('status_penyaluran', ['menunggu', 'disalurkan'])->default('menunggu')->after('dasi_diperlukan');
            $table->date('tanggal_penyaluran')->nullable()->after('status_penyaluran');
            $table->text('catatan')->nullable()->after('tanggal_penyaluran');
        });

        // jenis_bantuan sebelumnya teks bebas, sekarang dibatasi MBR/GAMIS
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE mbr ALTER COLUMN jenis_bantuan SET NOT NULL");
            DB::statement("ALTER TABLE mbr ADD CONSTRAINT mbr_jenis_bantuan_check CHECK (jenis_bantuan IN ('MBR','GAMIS'))");
        } else {
            Schema::table('mbr', function (Blueprint $table) {
                $table->enum('jenis_bantuan', ['MBR', 'GAMIS'])->nullable(false)->change();
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE mbr DROP CONSTRAINT IF EXISTS mbr_jenis_bantuan_check");
        } else {
            Schema::table('mbr', function (Blueprint $table) {
                $table->string('jenis_bantuan', 100)->nullable()->change();
            });
        }

        Schema::table('mbr', function (Blueprint $table) {
            $table->dropColumn([
                'jenis_lengan', 'ukuran_atasan', 'jenis_celana', 'ukuran_baju_olahraga',
                'topi_diperlukan', 'dasi_diperlukan', 'status_penyaluran', 'tanggal_penyaluran', 'catatan',
            ]);
            $table->renameColumn('nomor_sepatu', 'ukuran_sepatu');
        });

        Schema::table('mbr', function (Blueprint $table) {
            $table->string('ukuran_baju', 10)->nullable();
            $table->string('ukuran_topi', 10)->nullable();
            $table->string('ukuran_dasi', 10)->nullable();
            $table->boolean('aktif')->default(true);
        });
    }
};
