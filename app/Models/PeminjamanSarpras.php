<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeminjamanSarpras extends Model
{
    protected $table = 'peminjaman_sarpras';
    protected $fillable = ['sarpras_id', 'guru_id', 'tgl_pinjam', 'tgl_kembali', 'status', 'keterangan'];
    protected $casts = [
        'tgl_pinjam'  => 'date',
        'tgl_kembali' => 'date',
    ];

    public function sarpras()
    {
        return $this->belongsTo(Sarpras::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}
