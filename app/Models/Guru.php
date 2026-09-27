<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';
    protected $fillable = [
        'user_id', 'nip', 'nama_lengkap', 'jabatan', 'status_kepegawaian', 'mapel', 'no_telepon', 'foto', 'tampil_di_website', 'aktif',
    ];
    protected $casts = ['aktif' => 'boolean', 'tampil_di_website' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kelasWali()
    {
        return $this->hasMany(Kelas::class, 'wali_kelas_id');
    }

    public function dokumen()
    {
        return $this->hasMany(DokumenGuru::class);
    }

    public function kehadiran()
    {
        return $this->hasMany(KehadiranGuru::class);
    }

    public function izin()
    {
        return $this->hasMany(IzinGuru::class);
    }

    public function peminjamanSarpras()
    {
        return $this->hasMany(PeminjamanSarpras::class);
    }
}
