<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    protected $table = 'prestasi';
    protected $fillable = [
        'siswa_id', 'kelas_id', 'nama_prestasi', 'jenis', 'tingkat', 'penyelenggara',
        'peringkat', 'tanggal', 'tahun_ajaran_id', 'nama_pembimbing', 'keterangan', 'foto_bukti',
    ];
    protected $casts = [
        'tanggal'    => 'date',
        'foto_bukti' => 'array',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    /**
     * Angka tingkat kelas (1-6) diubah jadi angka Romawi buat ditampilkan,
     * sesuai mockup (kolom "Kelas" nampilin "V", "VI", dst).
     */
    public static function keRomawi(int $angka): string
    {
        $romawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
        return $romawi[$angka] ?? (string) $angka;
    }
}
