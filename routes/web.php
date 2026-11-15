<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Internal\CmsController;
use App\Http\Controllers\Internal\DashboardController;
use App\Http\Controllers\Internal\DokumenGuruController;
use App\Http\Controllers\Internal\IjazahController;
use App\Http\Controllers\Internal\IzinGuruController;
use App\Http\Controllers\Internal\KategoriSarprasController;
use App\Http\Controllers\Internal\KelasController;
use App\Http\Controllers\Internal\PeminjamanSarprasController;
use App\Http\Controllers\Internal\KenaikanKelasController;
use App\Http\Controllers\Internal\MbrController;
use App\Http\Controllers\Internal\ModulAjarController;
use App\Http\Controllers\Internal\PengaturanSekolahController;
use App\Http\Controllers\Internal\PortalGuruController;
use App\Http\Controllers\Internal\PresensiController;
use App\Http\Controllers\Internal\PresensiGuruController;
use App\Http\Controllers\Internal\PrestasiController;
use App\Http\Controllers\Internal\SarprasController;
use App\Http\Controllers\Internal\SiswaController;
use App\Http\Controllers\Internal\SuratController;
use App\Http\Controllers\Internal\SuratTemplateController;
use App\Http\Controllers\Internal\TahunAjaranController;
use App\Http\Controllers\Internal\UserController;
use App\Http\Controllers\Internal\WaliMuridController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PORTAL EKSTERNAL (publik, tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profil'])->name('profil');
Route::get('/guru', [PublicController::class, 'guruIndex'])->name('guru.index');
Route::get('/berita', [PublicController::class, 'beritaIndex'])->name('berita.index');
Route::get('/berita/{slug}', [PublicController::class, 'beritaShow'])->name('berita.show');
Route::get('/alumni', [PublicController::class, 'alumniIndex'])->name('alumni.index');
Route::get('/alumni/{alumni}/ijazah', [PublicController::class, 'ijazahPreview'])->name('alumni.ijazah.preview');

/*
|--------------------------------------------------------------------------
| AUTENTIKASI
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| PORTAL INTERNAL (wajib login: Admin, Guru, Kepala Sekolah)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('portal')->name('portal.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:Admin,Guru Biasa')->group(function () {
        Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
        Route::get('/siswa/riwayat-kelas', [SiswaController::class, 'riwayatKelas'])->name('siswa.riwayat-kelas');
        Route::get('/siswa/export', [SiswaController::class, 'export'])->name('siswa.export');
        Route::get('/siswa/import/form', [SiswaController::class, 'importForm'])->name('siswa.import.form');
        Route::get('/siswa/import/template', [SiswaController::class, 'importTemplate'])->name('siswa.import.template');
        Route::post('/siswa/import', [SiswaController::class, 'importStore'])->name('siswa.import.store');
        Route::get('/siswa/tambah', [SiswaController::class, 'create'])->name('siswa.create');
        Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
        Route::get('/siswa/{siswa}', [SiswaController::class, 'show'])->name('siswa.show');
        Route::get('/siswa/{siswa}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
        Route::put('/siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update');
        Route::delete('/siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

        // Wali Murid — tanpa login sendiri, murni data pelengkap yang diinput lewat Data Siswa
        Route::post('/siswa/{siswa}/wali-murid', [WaliMuridController::class, 'store'])->name('siswa.wali-murid.store');
        Route::put('/siswa/{siswa}/wali-murid/{waliMurid}', [WaliMuridController::class, 'update'])->name('siswa.wali-murid.update');
        Route::delete('/siswa/{siswa}/wali-murid/{waliMurid}', [WaliMuridController::class, 'destroy'])->name('siswa.wali-murid.destroy');
    });

    // Portal Guru — sekarang 1 halaman ber-tab (Beranda, Dokumen, Modul Ajar, Kehadiran, Laporan & Izin, Profil)
    // Diakses Admin, Guru Biasa (portal miliknya sendiri), dan Kepala Sekolah (buat approve izin/monitoring)
    Route::middleware('role:Admin,Guru Biasa,Kepala Sekolah')->group(function () {
        Route::get('/guru', [PortalGuruController::class, 'beranda'])->name('guru.index');
        Route::get('/guru/dokumen', [PortalGuruController::class, 'dokumen'])->name('guru.dokumen');
        Route::get('/guru/modul-ajar', [PortalGuruController::class, 'modulAjar'])->name('guru.modul-ajar');
        Route::post('/guru/modul-ajar', [ModulAjarController::class, 'store'])->name('guru.modul-ajar.store');
        Route::get('/guru/modul-ajar/{modulAjar}/download', [ModulAjarController::class, 'download'])->name('guru.modul-ajar.download');
        Route::delete('/guru/modul-ajar/{modulAjar}', [ModulAjarController::class, 'destroy'])->name('guru.modul-ajar.destroy');
        Route::get('/guru/kehadiran', [PortalGuruController::class, 'kehadiran'])->name('guru.kehadiran');
        Route::get('/guru/laporan-izin', [PortalGuruController::class, 'laporanIzin'])->name('guru.laporan-izin');
        Route::get('/guru/profil', [PortalGuruController::class, 'profil'])->name('guru.profil');
        Route::patch('/guru/profil/password', [PortalGuruController::class, 'updatePassword'])->name('guru.profil.password');
    });

    Route::middleware('role:Admin,Guru Sarpras')->group(function () {
        Route::get('/sarpras', [SarprasController::class, 'index'])->name('sarpras.index');
    });

    /*
    |----------------------------------------------------------------
    | SARANA PRASARANA (Admin & Guru Sarpras kelola master data;
    | peminjaman bisa dicatat siapa saja yang login)
    |----------------------------------------------------------------
    */
    Route::middleware('role:Admin,Guru Sarpras')->prefix('sarpras')->name('sarpras.')->group(function () {
        Route::get('/tambah', [SarprasController::class, 'create'])->name('create');
        Route::post('/', [SarprasController::class, 'store'])->name('store');
        Route::get('/{sarpra}/edit', [SarprasController::class, 'edit'])->name('edit');
        Route::put('/{sarpra}', [SarprasController::class, 'update'])->name('update');
        Route::delete('/{sarpra}', [SarprasController::class, 'destroy'])->name('destroy');
        Route::get('/import/form', [SarprasController::class, 'importForm'])->name('import.form');
        Route::get('/import/template', [SarprasController::class, 'importTemplate'])->name('import.template');
        Route::post('/import', [SarprasController::class, 'import'])->name('import');
        Route::get('/export/form', [SarprasController::class, 'exportForm'])->name('export.form');
        Route::get('/export/unduh', [SarprasController::class, 'export'])->name('export');
    });

    // /sarpras/{sarpra} detail — HANYA Admin & Guru Sarpras (sebelumnya sempat terbuka untuk semua role yang login)
    Route::middleware('role:Admin,Guru Sarpras')->get('/sarpras/{sarpra}', [SarprasController::class, 'show'])->name('sarpras.show');

    Route::middleware('role:Admin,Guru Sarpras')->prefix('kategori-sarpras')->name('kategori-sarpras.')->group(function () {
        Route::get('/', [KategoriSarprasController::class, 'index'])->name('index');
        Route::post('/', [KategoriSarprasController::class, 'store'])->name('store');
        Route::put('/{kategoriSarpra}', [KategoriSarprasController::class, 'update'])->name('update');
        Route::delete('/{kategoriSarpra}', [KategoriSarprasController::class, 'destroy'])->name('destroy');
    });

    Route::middleware('role:Admin,Guru Sarpras')->prefix('peminjaman-sarpras')->name('peminjaman-sarpras.')->group(function () {
        Route::get('/', [PeminjamanSarprasController::class, 'index'])->name('index');
        Route::post('/', [PeminjamanSarprasController::class, 'store'])->name('store');
        Route::patch('/{peminjamanSarpra}/kembalikan', [PeminjamanSarprasController::class, 'kembalikan'])->name('kembalikan');
        Route::delete('/{peminjamanSarpra}', [PeminjamanSarprasController::class, 'destroy'])->name('destroy');
    });

    /*
    |----------------------------------------------------------------
    | PRESENSI GURU + VALIDASI GPS
    |----------------------------------------------------------------
    */
    Route::middleware('role:Admin,Guru Biasa,Kepala Sekolah')->prefix('presensi-guru')->name('presensi-guru.')->group(function () {
        Route::get('/', [PresensiGuruController::class, 'index'])->name('index');
        Route::post('/absen', [PresensiGuruController::class, 'absen'])->name('absen');
        Route::post('/manual', [PresensiGuruController::class, 'manualStore'])->name('manual');
        Route::get('/rekap', [PresensiGuruController::class, 'rekap'])->name('rekap');
    });

    Route::middleware('role:Admin')->group(function () {
        Route::get('/pengaturan-sekolah', [PengaturanSekolahController::class, 'edit'])->name('pengaturan-sekolah.edit');
        Route::put('/pengaturan-sekolah', [PengaturanSekolahController::class, 'update'])->name('pengaturan-sekolah.update');
    });

    /*
    |----------------------------------------------------------------
    | PENGAJUAN IZIN GURU (disetujui Admin atau Kepala Sekolah)
    |----------------------------------------------------------------
    */
    Route::middleware('role:Admin,Guru Biasa,Kepala Sekolah')->prefix('izin-guru')->name('izin-guru.')->group(function () {
        Route::get('/', [IzinGuruController::class, 'index'])->name('index');
        Route::get('/ajukan', [IzinGuruController::class, 'create'])->name('create');
        Route::post('/', [IzinGuruController::class, 'store'])->name('store');
        Route::get('/{izinGuru}/download', [IzinGuruController::class, 'download'])->name('download');
        Route::patch('/{izinGuru}/setujui', [IzinGuruController::class, 'setujui'])->name('setujui');
        Route::patch('/{izinGuru}/tolak', [IzinGuruController::class, 'tolak'])->name('tolak');
        Route::delete('/{izinGuru}', [IzinGuruController::class, 'destroy'])->name('destroy');
    });

    /*
    |----------------------------------------------------------------
    | DOKUMEN GURU
    |----------------------------------------------------------------
    */
    Route::middleware('role:Admin,Guru Biasa,Kepala Sekolah')->prefix('dokumen-guru')->name('dokumen-guru.')->group(function () {
        Route::get('/', [DokumenGuruController::class, 'index'])->name('index');
        Route::get('/unggah', [DokumenGuruController::class, 'create'])->name('create');
        Route::post('/', [DokumenGuruController::class, 'store'])->name('store');
        Route::get('/{dokumenGuru}/download', [DokumenGuruController::class, 'download'])->name('download');
        Route::patch('/{dokumenGuru}/verifikasi', [DokumenGuruController::class, 'verifikasi'])->name('verifikasi');
        Route::patch('/{dokumenGuru}/tolak', [DokumenGuruController::class, 'tolak'])->name('tolak');
        Route::delete('/{dokumenGuru}', [DokumenGuruController::class, 'destroy'])->name('destroy');
    });

    /*
    |----------------------------------------------------------------
    | SURAT-MENYURAT (khusus Admin, sesuai proposal)
    |----------------------------------------------------------------
    */
    Route::middleware('role:Admin')->group(function () {
        Route::prefix('template-surat')->name('surat-template.')->group(function () {
            Route::get('/', [SuratTemplateController::class, 'index'])->name('index');
            Route::get('/tambah', [SuratTemplateController::class, 'create'])->name('create');
            Route::post('/', [SuratTemplateController::class, 'store'])->name('store');
            Route::get('/{suratTemplate}/edit', [SuratTemplateController::class, 'edit'])->name('edit');
            Route::put('/{suratTemplate}', [SuratTemplateController::class, 'update'])->name('update');
            Route::delete('/{suratTemplate}', [SuratTemplateController::class, 'destroy'])->name('destroy');
            Route::get('/{suratTemplate}/download', [SuratTemplateController::class, 'downloadDocx'])->name('download');
        });

        Route::prefix('surat')->name('surat.')->group(function () {
            Route::get('/', [SuratController::class, 'index'])->name('index');
            Route::get('/export', [SuratController::class, 'export'])->name('export');
            Route::get('/buat', [SuratController::class, 'pilihTemplate'])->name('pilih-template');
            Route::get('/buat/kosong', [SuratController::class, 'buatKosongForm'])->name('buat-kosong');
            Route::get('/buat/{template}', [SuratController::class, 'buatForm'])->name('buat');
            Route::post('/preview', [SuratController::class, 'previewIsi'])->name('preview');
            Route::post('/simpan', [SuratController::class, 'simpanArsip'])->name('simpan');
            Route::post('/upload-lama', [SuratController::class, 'storeUpload'])->name('upload-lama');
            Route::get('/{surat}/cetak', [SuratController::class, 'cetak'])->name('cetak');
            Route::get('/{surat}/edit-isi', [SuratController::class, 'editIsiForm'])->name('edit-isi');
            Route::put('/{surat}/edit-isi', [SuratController::class, 'updateIsi'])->name('update-isi');
            Route::get('/{surat}/download-word', [SuratController::class, 'downloadWord'])->name('download-word');
            Route::get('/{surat}/download-upload', [SuratController::class, 'downloadUpload'])->name('download-upload');
            Route::delete('/{surat}', [SuratController::class, 'destroy'])->name('destroy');
        });
    });

    /*
    |----------------------------------------------------------------
    | IJAZAH DIGITAL
    |----------------------------------------------------------------
    */
    Route::middleware('role:Admin,Guru Biasa')->prefix('ijazah')->name('ijazah.')->group(function () {
        Route::get('/', [IjazahController::class, 'index'])->name('index');
        Route::get('/download-zip', [IjazahController::class, 'downloadZip'])->name('download-zip');
        Route::get('/{siswa}/unggah', [IjazahController::class, 'uploadForm'])->name('upload.form');
        Route::post('/{siswa}/unggah', [IjazahController::class, 'uploadStore'])->name('upload.store');
        Route::get('/berkas/{ijazah}/preview', [IjazahController::class, 'preview'])->name('preview');
        Route::get('/berkas/{ijazah}/download', [IjazahController::class, 'download'])->name('download');
        Route::delete('/berkas/{ijazah}', [IjazahController::class, 'destroy'])->name('destroy');
    });

    /*
    |----------------------------------------------------------------
    | PROSES KENAIKAN KELAS (4 tahap)
    |----------------------------------------------------------------
    */
    Route::middleware('role:Admin,Guru Biasa')->prefix('kenaikan-kelas')->name('kenaikan-kelas.')->group(function () {
        Route::get('/', [KenaikanKelasController::class, 'start'])->name('start');
        Route::match(['GET', 'POST'], '/verifikasi', [KenaikanKelasController::class, 'verifikasi'])->name('verifikasi');
        Route::match(['GET', 'POST'], '/konfirmasi', [KenaikanKelasController::class, 'konfirmasi'])->name('konfirmasi');
        Route::post('/proses', [KenaikanKelasController::class, 'proses'])->name('proses');
        Route::get('/selesai', [KenaikanKelasController::class, 'selesai'])->name('selesai');
    });

    /*
    |----------------------------------------------------------------
    | DATA MBR & ATRIBUT SEKOLAH
    |----------------------------------------------------------------
    */
    Route::middleware('role:Admin,Guru Biasa')->prefix('mbr')->name('mbr.')->group(function () {
        Route::get('/', [MbrController::class, 'index'])->name('index');
        Route::get('/export', [MbrController::class, 'export'])->name('export');
        Route::get('/tambah', [MbrController::class, 'create'])->name('create');
        Route::post('/', [MbrController::class, 'store'])->name('store');
        Route::get('/{mbr}/edit', [MbrController::class, 'edit'])->name('edit');
        Route::put('/{mbr}', [MbrController::class, 'update'])->name('update');
        Route::delete('/{mbr}', [MbrController::class, 'destroy'])->name('destroy');
    });

    /*
    |----------------------------------------------------------------
    | PRESTASI SISWA
    |----------------------------------------------------------------
    */
    Route::middleware('role:Admin,Guru Biasa')->prefix('prestasi')->name('prestasi.')->group(function () {
        Route::get('/', [PrestasiController::class, 'index'])->name('index');
        Route::get('/tambah', [PrestasiController::class, 'create'])->name('create');
        Route::post('/', [PrestasiController::class, 'store'])->name('store');
        Route::get('/{prestasi}/edit', [PrestasiController::class, 'edit'])->name('edit');
        Route::put('/{prestasi}', [PrestasiController::class, 'update'])->name('update');
        Route::delete('/{prestasi}', [PrestasiController::class, 'destroy'])->name('destroy');
        Route::get('/import/form', [PrestasiController::class, 'importForm'])->name('import.form');
        Route::get('/import/template', [PrestasiController::class, 'importTemplate'])->name('import.template');
        Route::post('/import', [PrestasiController::class, 'import'])->name('import');
        Route::get('/export/unduh', [PrestasiController::class, 'export'])->name('export');
    });

    /*
    |----------------------------------------------------------------
    | PRESENSI SISWA (Admin & Guru boleh input; export tersedia untuk semua)
    |----------------------------------------------------------------
    */
    Route::middleware('role:Admin,Guru Biasa')->prefix('presensi')->name('presensi.')->group(function () {
        Route::get('/', [PresensiController::class, 'index'])->name('index');
        Route::post('/', [PresensiController::class, 'store'])->name('store');
        Route::get('/rekap', [PresensiController::class, 'rekap'])->name('rekap');
        Route::get('/export', [PresensiController::class, 'export'])->name('export');
    });

    /*
    |----------------------------------------------------------------
    | KELOLA KELAS & TAHUN AJARAN (khusus Admin)
    |----------------------------------------------------------------
    */
    Route::middleware('role:Admin')->group(function () {
        Route::prefix('kelas')->name('kelas.')->group(function () {
            Route::get('/', [KelasController::class, 'index'])->name('index');
            Route::get('/tambah', [KelasController::class, 'create'])->name('create');
            Route::post('/', [KelasController::class, 'store'])->name('store');
            Route::get('/{kelas}/edit', [KelasController::class, 'edit'])->name('edit');
            Route::put('/{kelas}', [KelasController::class, 'update'])->name('update');
            Route::delete('/{kelas}', [KelasController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('tahun-ajaran')->name('tahun-ajaran.')->group(function () {
            Route::get('/', [TahunAjaranController::class, 'index'])->name('index');
            Route::get('/tambah', [TahunAjaranController::class, 'create'])->name('create');
            Route::post('/', [TahunAjaranController::class, 'store'])->name('store');
            Route::patch('/{tahunAjaran}/aktifkan', [TahunAjaranController::class, 'setActive'])->name('aktifkan');
            Route::delete('/{tahunAjaran}', [TahunAjaranController::class, 'destroy'])->name('destroy');
        });
    });

    /*
    |----------------------------------------------------------------
    | CMS WEBSITE — 100% khusus Admin (revisi: Guru tidak akses CMS sama sekali)
    |----------------------------------------------------------------
    */
    Route::middleware('role:Admin')->prefix('cms')->name('cms.')->group(function () {
        Route::get('/beranda', [CmsController::class, 'berandaEdit'])->name('beranda.edit');
        Route::put('/beranda', [CmsController::class, 'berandaUpdate'])->name('beranda.update');

        Route::get('/profil', [CmsController::class, 'profilEdit'])->name('profil.edit');
        Route::put('/profil', [CmsController::class, 'profilUpdate'])->name('profil.update');

        Route::get('/berita', [CmsController::class, 'beritaIndex'])->name('berita.index');
        Route::get('/berita/tambah', [CmsController::class, 'beritaCreate'])->name('berita.create');
        Route::post('/berita', [CmsController::class, 'beritaStore'])->name('berita.store');
        Route::get('/berita/{berita}/edit', [CmsController::class, 'beritaEdit'])->name('berita.edit');
        Route::put('/berita/{berita}', [CmsController::class, 'beritaUpdate'])->name('berita.update');
        Route::delete('/berita/{berita}', [CmsController::class, 'beritaDestroy'])->name('berita.destroy');
        Route::patch('/berita/{berita}/toggle', [CmsController::class, 'beritaTogglePublish'])->name('berita.toggle');

        Route::get('/alumni', [CmsController::class, 'alumniIndex'])->name('alumni.index');
        Route::get('/alumni/tambah', [CmsController::class, 'alumniCreate'])->name('alumni.create');
        Route::post('/alumni', [CmsController::class, 'alumniStore'])->name('alumni.store');
        Route::get('/alumni/{alumnus}/edit', [CmsController::class, 'alumniEdit'])->name('alumni.edit');
        Route::put('/alumni/{alumnus}', [CmsController::class, 'alumniUpdate'])->name('alumni.update');
        Route::delete('/alumni/{alumnus}', [CmsController::class, 'alumniDestroy'])->name('alumni.destroy');
        Route::patch('/alumni/{alumnus}/toggle', [CmsController::class, 'alumniTogglePublish'])->name('alumni.toggle');

        // Data Guru & Tenaga Pendidik
        Route::get('/guru', [CmsController::class, 'guruIndex'])->name('guru.index');
        Route::get('/guru/tambah', [CmsController::class, 'guruCreate'])->name('guru.create');
        Route::post('/guru', [CmsController::class, 'guruStore'])->name('guru.store');
        Route::get('/guru/{guru}/edit', [CmsController::class, 'guruEdit'])->name('guru.edit');
        Route::put('/guru/{guru}', [CmsController::class, 'guruUpdate'])->name('guru.update');
    });

    // Profil Saya — self-service, semua role bisa ubah foto & telepon sendiri (bukan bagian CMS Website)
    Route::get('/profil-saya', [CmsController::class, 'profilSayaEdit'])->name('cms.profil-saya.edit');
    Route::put('/profil-saya', [CmsController::class, 'profilSayaUpdate'])->name('cms.profil-saya.update');

    /*
    |----------------------------------------------------------------
    | KELOLA USER & ROLE (khusus Admin)
    |----------------------------------------------------------------
    */
    Route::middleware('role:Admin')->prefix('pengguna')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/tambah', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::patch('/{user}/toggle', [UserController::class, 'toggleActive'])->name('toggle');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });
});
