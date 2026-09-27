<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenGuru extends Model
{
    protected $table = 'dokumen_guru';
    protected $fillable = [
        'guru_id', 'jenis_dokumen', 'nama_dokumen', 'tahun_ajaran_id',
        'file_path', 'file_type', 'status_verifikasi', 'catatan_verifikasi',
        'diverifikasi_oleh', 'tgl_verifikasi',
    ];
    protected $casts = [
        'tgl_verifikasi' => 'datetime',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
