<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sarpras extends Model
{
    protected $table = 'sarpras';
    protected $fillable = [
        'kategori_id', 'nama_barang', 'merk', 'kondisi', 'spesifikasi',
        'foto_path', 'tgl_pengadaan', 'jumlah_unit',
    ];
    protected $casts = ['tgl_pengadaan' => 'date'];

    public function kategori()
    {
        return $this->belongsTo(KategoriSarpras::class, 'kategori_id');
    }

    public function peminjaman()
    {
        return $this->hasMany(PeminjamanSarpras::class);
    }

    public function sedangDipinjam(): bool
    {
        return $this->peminjaman()->where('status', 'dipinjam')->exists();
    }
}
