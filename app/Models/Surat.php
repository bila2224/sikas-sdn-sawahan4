<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    protected $table = 'surat';
    protected $fillable = [
        'no_surat', 'jenis_surat', 'kategori', 'sumber', 'perihal', 'tgl_surat', 'ditujukan',
        'isi_data', 'file_cetak', 'file_upload', 'status', 'dibuat_oleh',
    ];
    protected $casts = [
        'tgl_surat' => 'date',
        'isi_data' => 'array',
    ];

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
