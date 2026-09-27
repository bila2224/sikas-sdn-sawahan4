<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mbr extends Model
{
    protected $table = 'mbr';
    protected $fillable = [
        'siswa_id', 'tahun_ajaran_id', 'jenis_bantuan',
        'nomor_sepatu', 'jenis_lengan', 'ukuran_atasan',
        'jenis_celana', 'ukuran_celana', 'ukuran_baju_olahraga',
        'topi_diperlukan', 'dasi_diperlukan',
        'status_penyaluran', 'tanggal_penyaluran', 'catatan',
    ];
    protected $casts = [
        'topi_diperlukan'    => 'boolean',
        'dasi_diperlukan'    => 'boolean',
        'tanggal_penyaluran' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    /**
     * Ukuran dianggap lengkap kalau semua kebutuhan wajib (sepatu, atasan, celana,
     * baju olahraga) sudah terisi.
     */
    public function ukuranLengkap(): bool
    {
        return filled($this->nomor_sepatu)
            && filled($this->ukuran_atasan)
            && filled($this->ukuran_celana)
            && filled($this->ukuran_baju_olahraga);
    }
}
