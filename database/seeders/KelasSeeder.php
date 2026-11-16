<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $tahunAjaran = TahunAjaran::where('status', 'aktif')->first();

        if (! $tahunAjaran) {
            return;
        }

        foreach (range(1, 6) as $tingkat) {
            foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $rombel) {
                Kelas::firstOrCreate([
                    'tingkat'         => $tingkat,
                    'rombel'          => $rombel,
                    'tahun_ajaran_id' => $tahunAjaran->id,
                ]);
            }
        }
    }
}
