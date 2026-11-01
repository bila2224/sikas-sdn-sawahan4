<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Konten extends Model
{
    protected $table = 'konten';
    protected $fillable = [
        'jenis', 'judul', 'slug', 'isi', 'kategori', 'gambar', 'published', 'dibuat_oleh', 'ukuran_kertas', 'kop_html',
    ];
    protected $casts = ['published' => 'boolean'];

    protected static function booted()
    {
        static::creating(function (Konten $konten) {
            if (empty($konten->slug)) {
                $base = Str::slug($konten->judul);
                $slug = $base;
                $i = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $konten->slug = $slug;
            }
        });
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
