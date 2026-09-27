<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModulAjar extends Model
{
    protected $table = 'modul_ajar';
    protected $fillable = ['guru_id', 'mapel', 'kelas_id', 'semester', 'nama_modul', 'topik_bab', 'file_path', 'file_type'];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}
