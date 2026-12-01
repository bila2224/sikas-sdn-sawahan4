<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Konten;
use App\Models\Siswa;
use App\Models\TahunAjaran;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->hasRole('Security')) {
            return redirect()->route('portal.guru.index');
        }
        
        return view('internal.dashboard', [
            'totalSiswa'   => Siswa::whereIn('status', ['aktif', 'mutasi_masuk'])->count(),
            'totalGuru'    => Guru::where('aktif', true)->count(),
            'totalKelas'   => Kelas::count(),
            'totalBerita'  => Konten::where('jenis', 'berita')->where('published', true)->count(),
            'tahunAjaran'  => TahunAjaran::where('status', 'aktif')->first(),
        ]);
    }
}
