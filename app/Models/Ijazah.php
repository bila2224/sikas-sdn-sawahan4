<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ijazah extends Model
{
    protected $table = 'ijazah';
    protected $fillable = [
        'siswa_id', 'no_ijazah', 'tahun_ajaran_id', 'tgl_terbit', 'file_scan', 'file_type', 'diupload_oleh',
    ];
    protected $casts = ['tgl_terbit' => 'date'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function pengunggah()
    {
        return $this->belongsTo(User::class, 'diupload_oleh');
    }
}
