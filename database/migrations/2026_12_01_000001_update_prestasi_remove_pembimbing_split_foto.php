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
            $table->string('foto_piala')->nullable()->after('keterangan');
            $table->string('foto_sertifikat')->nullable()->after('foto_piala');
        });

        // Migrasikan foto lama (jika ada) ke kolom foto_sertifikat / foto_piala sebelum foto_bukti dihapus
        DB::table('prestasi')
            ->whereNotNull('foto_bukti')
            ->orderBy('id')
            ->get(['id', 'foto_bukti'])
            ->each(function ($row) {
                $decoded = json_decode($row->foto_bukti, true);
                $sertifikat = null;
                $piala = null;

                if (is_array($decoded)) {
                    $sertifikat = $decoded[0] ?? null;
                    $piala = $decoded[1] ?? null;
                } elseif (is_string($row->foto_bukti) && $row->foto_bukti !== '') {
                    $sertifikat = $row->foto_bukti;
                }

                DB::table('prestasi')
                    ->where('id', $row->id)
                    ->update([
                        'foto_sertifikat' => $sertifikat,
                        'foto_piala'      => $piala,
                    ]);
            });

        Schema::table('prestasi', function (Blueprint $table) {
            $table->dropColumn(['nama_pembimbing', 'foto_bukti']);
        });
    }

    public function down(): void
    {
        Schema::table('prestasi', function (Blueprint $table) {
            $table->string('nama_pembimbing', 150)->nullable()->after('tahun_ajaran_id');
            $table->text('foto_bukti')->nullable()->after('keterangan');
        });

        DB::table('prestasi')
            ->orderBy('id')
            ->get(['id', 'foto_sertifikat', 'foto_piala'])
            ->each(function ($row) {
                $fotos = array_values(array_filter([$row->foto_sertifikat, $row->foto_piala]));
                if (! empty($fotos)) {
                    DB::table('prestasi')
                        ->where('id', $row->id)
                        ->update(['foto_bukti' => json_encode($fotos)]);
                }
            });

        Schema::table('prestasi', function (Blueprint $table) {
            $table->dropColumn(['foto_piala', 'foto_sertifikat']);
        });
    }
};
