<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaliMurid extends Model
{
    protected $table = 'wali_murid';
    protected $fillable = ['siswa_id', 'nama_wali', 'nik', 'hubungan', 'no_telp', 'no_wa', 'pekerjaan', 'email'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
