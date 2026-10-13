<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Badge notifikasi di sidebar (Dokumen Guru & Pengajuan Izin menunggu),
        // otomatis tersedia di semua halaman yang pakai layouts.internal.
        View::composer('layouts.internal', function ($view) {
            if (! auth()->check()) {
                return;
            }

            $isAdmin = auth()->user()->role->nama_role === 'Admin';

            $tahunAjaranAktif = null;
            try {
                $tahunAjaranAktif = \App\Models\TahunAjaran::where('status', 'aktif')->first();
            } catch (\Throwable $e) {
                // Table might not exist during early migration
            }

            $view->with([
                'tahunAjaranAktif' => $tahunAjaranAktif,
                'jumlahDokumenMenunggu' => $isAdmin
                    ? \App\Models\DokumenGuru::where('status_verifikasi', 'menunggu')->count()
                    : 0,
                'jumlahIzinMenunggu' => in_array(auth()->user()->role->nama_role, ['Admin', 'Kepala Sekolah'])
                    ? \App\Models\IzinGuru::where('status_approval', 'menunggu')->count()
                    : 0,
            ]);
        });
    }
}
