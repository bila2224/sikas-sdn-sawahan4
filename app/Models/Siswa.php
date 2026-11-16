<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $fillable = [
        'nis', 'nisn', 'nik', 'nama_lengkap', 'jenis_kelamin', 'agama', 'tempat_lahir', 'tanggal_lahir',
        'alamat', 'kelas_id', 'status', 'is_gamis', 'is_mutasi', 'keterangan_mutasi',
        'tanggal_mutasi', 'sekolah_asal', 'sekolah_tujuan', 'foto',
    ];
    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_mutasi' => 'date',
        'is_mutasi' => 'boolean',
        'is_gamis' => 'boolean',
    ];

    public function getIsPenerimaGamisAttribute(): bool
    {
        if ($this->is_gamis) {
            return true;
        }

        if ($this->relationLoaded('mbr') && $this->mbr->isNotEmpty()) {
            return true;
        }

        return false;
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function waliMurid()
    {
        return $this->hasMany(WaliMurid::class);
    }

    public function presensi()
    {
        return $this->hasMany(Presensi::class);
    }

    public function mbr()
    {
        return $this->hasMany(Mbr::class);
    }

    public function prestasi()
    {
        return $this->hasMany(Prestasi::class);
    }

    public function riwayatKelas()
    {
        return $this->hasMany(RiwayatKelas::class);
    }

    public function ijazah()
    {
        return $this->hasOne(Ijazah::class);
    }

    public function alumni()
    {
        return $this->hasOne(Alumni::class);
    }
}
