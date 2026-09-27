<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IzinGuru extends Model
{
    protected $table = 'izin_guru';
    protected $fillable = [
        'guru_id', 'jenis_izin', 'tgl_mulai', 'tgl_selesai', 'alasan',
        'file_pendukung', 'status_approval', 'catatan_approval',
        'diproses_oleh', 'tgl_diproses',
    ];
    protected $casts = [
        'tgl_mulai'    => 'date',
        'tgl_selesai'  => 'date',
        'tgl_diproses' => 'datetime',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function prosesor()
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function jumlahHari(): int
    {
        return $this->tgl_mulai->diffInDays($this->tgl_selesai) + 1;
    }
}
