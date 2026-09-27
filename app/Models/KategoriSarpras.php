<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriSarpras extends Model
{
    protected $table = 'kategori_sarpras';
    protected $fillable = ['nama_kategori'];

    public function sarpras()
    {
        return $this->hasMany(Sarpras::class, 'kategori_id');
    }
}
