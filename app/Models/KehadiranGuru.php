<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KehadiranGuru extends Model
{
    protected $table = 'kehadiran_guru';
    protected $fillable = [
        'guru_id', 'tanggal', 'jam_masuk', 'status',
        'latitude', 'longitude', 'jarak_meter', 'keterangan', 'diinput_oleh',
    ];
    protected $casts = ['tanggal' => 'date'];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function penginput()
    {
        return $this->belongsTo(User::class, 'diinput_oleh');
    }
}
