<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    protected $table = 'alumni';
    protected $fillable = [
        'siswa_id', 'angkatan', 'jalur_masuk', 'cita_cita', 'sekolah_lanjut', 'foto', 'tampil_publik',
    ];
    protected $casts = ['tampil_publik' => 'boolean'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
