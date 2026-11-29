<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\DokumenGuru;
use App\Models\Guru;
use App\Models\IzinGuru;
use App\Models\Kelas;
use App\Models\KehadiranGuru;
use App\Models\ModulAjar;
use App\Models\PengaturanSekolah;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * Controller "wadah" untuk Portal Guru bergaya tab (Beranda, Dokumen, Modul Ajar,
 * Kehadiran, Laporan & Izin, Profil) — semua dalam 1 halaman, bukan menu sidebar
 * terpisah. Aksi simpan/upload/absen tetap diproses controller aslinya
 * (DokumenGuruController, PresensiGuruController, IzinGuruController, ModulAjarController)
 * supaya tidak ada logic bisnis yang didobel.
 */
class PortalGuruController extends Controller
{
    private const JENIS_DOKUMEN_WAJIB = ['SKP', 'P3K', 'Kontrak Tahunan'];

    private function guruAktif(): ?Guru
    {
        return auth()->user()->guru;
    }

    /**
     * TAB "Beranda" — ringkasan pribadi guru yang login.
     */
    public function beranda()
    {
        $guru = $this->guruAktif();
        abort_unless($guru, 404, 'Data kepegawaian Anda tidak ditemukan.');

        $tahunAjaranAktif = TahunAjaran::where('status', 'aktif')->first();
        $bulanIni = now();

        $dokumenSaya = DokumenGuru::where('guru_id', $guru->id)->get();
        $wajibUpload = array_merge(self::JENIS_DOKUMEN_WAJIB, ['Perangkat Ajar Sem 1', 'Perangkat Ajar Sem 2']);
        $sudahUpload = $dokumenSaya->pluck('jenis_dokumen')->merge($dokumenSaya->pluck('nama_dokumen'))->filter()->unique();

        $absenHariIni = KehadiranGuru::where('guru_id', $guru->id)->where('tanggal', now()->toDateString())->first();

        $rekapBulanIni = KehadiranGuru::where('guru_id', $guru->id)
            ->whereYear('tanggal', $bulanIni->year)->whereMonth('tanggal', $bulanIni->month)->get();

        $modulAjarSaya = ModulAjar::where('guru_id', $guru->id);

        $kelasWali = Kelas::where('wali_kelas_id', $guru->id)
            ->when($tahunAjaranAktif, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaranAktif->id))
            ->first();

        $statusPresensiSiswaHariIni = null;
        if ($kelasWali) {
            $totalSiswa = \App\Models\Siswa::where('kelas_id', $kelasWali->id)
                ->whereIn('status', ['aktif', 'mutasi_masuk'])->count();

            $presensiSiswa = \App\Models\Presensi::where('kelas_id', $kelasWali->id)
                ->whereDate('tanggal', now()->toDateString())->get();

            $statusPresensiSiswaHariIni = (object) [
                'kelas'        => $kelasWali,
                'totalSiswa'   => $totalSiswa,
                'sudahInput'   => $presensiSiswa->isNotEmpty(),
                'hadir'        => $presensiSiswa->where('status', 'Hadir')->count(),
                'sakit'        => $presensiSiswa->where('status', 'Sakit')->count(),
                'izin'         => $presensiSiswa->where('status', 'Izin')->count(),
                'alpa'         => $presensiSiswa->where('status', 'Alpa')->count(),
            ];
        }

        return view('internal.portal-guru.beranda', [
            'guru'                       => $guru,
            'tahunAjaranAktif'           => $tahunAjaranAktif,
            'absenHariIni'               => $absenHariIni,
            'totalDokumen'               => $dokumenSaya->count(),
            'totalModulAjar'             => $modulAjarSaya->count(),
            'kelasWali'                  => $kelasWali,
            'statusPresensiSiswaHariIni' => $statusPresensiSiswaHariIni,
            'rekapBulanIni'              => [
                'hadir' => $rekapBulanIni->where('status', 'Hadir')->count(),
                'izin'  => $rekapBulanIni->where('status', 'Izin')->count(),
                'sakit' => $rekapBulanIni->where('status', 'Sakit')->count(),
                'alpa'  => $rekapBulanIni->where('status', 'Alpa')->count(),
                'total' => $rekapBulanIni->count(),
            ],
            'dokumenWajibStatus' => collect(self::JENIS_DOKUMEN_WAJIB)->mapWithKeys(fn ($j) => [
                $j => $dokumenSaya->firstWhere('jenis_dokumen', $j) !== null,
            ]),
        ]);
    }

    /**
     * TAB "Dokumen" — daftar & upload dokumen pribadi guru (form submit ke DokumenGuruController::store).
     */
    public function dokumen(Request $request)
    {
        $guru = $this->guruAktif();
        abort_unless($guru, 404, 'Data kepegawaian Anda tidak ditemukan.');

        $query = DokumenGuru::where('guru_id', $guru->id);
        if ($request->filled('jenis_dokumen')) {
            $query->where('jenis_dokumen', $request->jenis_dokumen);
        }

        return view('internal.portal-guru.dokumen', [
            'dokumen'           => $query->latest()->get(),
            'daftarJenis'       => ['SKP', 'P3K', 'SK', 'Kontrak Tahunan', 'Dokumen Lainnya'],
            'daftarTahunAjaran' => TahunAjaran::orderByDesc('nama')->get(),
        ]);
    }

    /**
     * TAB "Modul Ajar" — daftar & upload modul ajar (form submit ke ModulAjarController::store).
     */
    public function modulAjar(Request $request)
    {
        $guru = $this->guruAktif();
        abort_unless($guru, 404, 'Data kepegawaian Anda tidak ditemukan.');

        $query = ModulAjar::where('guru_id', $guru->id)->with('kelas');
        if ($request->filled('mapel')) {
            $query->where('mapel', $request->mapel);
        }

        return view('internal.portal-guru.modul-ajar', [
            'modulAjar'   => $query->latest()->get(),
            'daftarKelas' => Kelas::orderBy('tingkat')->orderBy('rombel')->get(),
            'daftarMapel' => ModulAjar::where('guru_id', $guru->id)->distinct()->pluck('mapel'),
        ]);
    }

    /**
     * TAB "Kehadiran"
     */
    public function kehadiran(Request $request)
    {
        $user = auth()->user();
        $isAdminOrKepsek = in_array($user->role->nama_role, ['Admin', 'Kepala Sekolah']);

        $daftarGuru = $isAdminOrKepsek
            ? Guru::where('aktif', true)->orderBy('nama_lengkap')->get()
            : collect();

        $guru = $this->guruAktif();
        if ($isAdminOrKepsek) {
            if ($request->filled('guru_id')) {
                $guru = Guru::find($request->guru_id) ?: $guru;
            }
            if (! $guru) {
                $guru = $daftarGuru->first();
            }
        }
        abort_unless($guru, 404, 'Data kepegawaian tidak ditemukan.');

        $tahunSekarang = now()->year;
        $bulan = max(1, min(12, $request->integer('bulan') ?: now()->month));
        $tahun = max(2000, min($tahunSekarang, $request->integer('tahun') ?: $tahunSekarang));

        $absenHariIni = KehadiranGuru::where('guru_id', $guru->id)->where('tanggal', now()->toDateString())->first();

        $kehadiranBulan = KehadiranGuru::where('guru_id', $guru->id)
            ->whereYear('tanggal', $tahun)->whereMonth('tanggal', $bulan)->get()->keyBy(fn ($k) => $k->tanggal->format('Y-m-d'));

        $tanggalLaporan = $request->filled('tanggal') ? \Illuminate\Support\Carbon::parse($request->tanggal) : now();
        $kehadiranHariIni = null;
        $rekapGuru = null;
        $izinPending = collect();
        $izinSaya = collect();
        
        if($isAdminOrKepsek){
            $kehadiranHariIni = KehadiranGuru::where('tanggal', $tanggalLaporan -> toDateString())->get()->keyBy('guru_id');
            $kehadiranBulanAll = KehadiranGuru::whereYear('tanggal', $tahun)->whereMonth('tanggal', $bulan)->get()->groupBy('guru_id');
            $rekapGuru = $daftarGuru->map(function($g) use ($kehadiranBulanAll){
                $data = $kehadiranBulanAll->get($g->id, collect());
                $totalHari = $data->count();
                return (object) [
                    'guru' => $g,
                    'hadir' => $data->where('status', 'Hadir')->count(),
                    'izin' => $data->where('status', 'izin')->count(),
                    'alpa' => $data->where('status', 'Alpa')->count(),
                    'persen' => $totalHari > 0 ? round($data->where('status', 'Hadir')->count() / $totalHari * 100) : 0,
                ];
            });
            $izinPending = IzinGuru::with('guru')->where('status_approval', 'menunggu')->latest()->get();
        } else {
            $izinSaya = IzinGuru::where('guru_id', $guru->id)->latest()->get();
        }

        return view('internal.portal-guru.kehadiran', [
            'guru'             => $guru,
            'daftarGuru'       => $daftarGuru,
            'isAdminOrKepsek'  => $isAdminOrKepsek,
            'absenHariIni'     => $absenHariIni,
            'bulan'            => $bulan,
            'tahun'            => $tahun,
            'kehadiranBulan'   => $kehadiranBulan,
            'pengaturan'       => PengaturanSekolah::ambil(),
            'rekap'            => [
                'hadir' => $kehadiranBulan->where('status', 'Hadir')->count(),
                'izin'  => $kehadiranBulan->where('status', 'Izin')->count(),
                'sakit' => $kehadiranBulan->where('status', 'Sakit')->count(),
                'alpa'  => $kehadiranBulan->where('status', 'Alpa')->count(),
            ],
            // Variable Laporan & Izin
            'bisaApprove' => $isAdminOrKepsek,
            'tanggal' => $tanggalLaporan,
            'kehadiranHariIni' => $kehadiranHariIni,
            'rekapGuru' => $rekapGuru,
            'izinPending' => $izinPending,
            'izinSaya' => $izinSaya,
        ]);
    }

    /**
     * TAB "Laporan & Izin"
     */
    public function laporanIzin(Request $request)
    {
        /** $user = auth()->user();
        $bisaApprove = in_array($user->role->nama_role, ['Admin', 'Kepala Sekolah']);
        $tanggal = $request->filled('tanggal') ? Carbon::parse($request->tanggal) : now();

        if ($bisaApprove) {
            $daftarGuru = Guru::where('aktif', true)->orderBy('nama_lengkap')->get();
            $kehadiranHariIni = KehadiranGuru::where('tanggal', $tanggal->toDateString())->get()->keyBy('guru_id');

            $tahunSekarang = now()->year;
            $bulan = max(1, min(12, $request->integer('bulan') ?: now()->month));
            $tahun = max(2000, min($tahunSekarang, $request->integer('tahun') ?: $tahunSekarang));
            $kehadiranBulan = KehadiranGuru::whereYear('tanggal', $tahun)->whereMonth('tanggal', $bulan)->get()->groupBy('guru_id');

            $rekapGuru = $daftarGuru->map(function ($g) use ($kehadiranBulan) {
                $data = $kehadiranBulan->get($g->id, collect());
                $totalHari = $data->count();
                return (object) [
                    'guru' => $g, 'hadir' => $data->where('status', 'Hadir')->count(),
                    'izin' => $data->where('status', 'Izin')->count(), 'alpa' => $data->where('status', 'Alpa')->count(),
                    'persen' => $totalHari > 0 ? round($data->where('status', 'Hadir')->count() / $totalHari * 100) : 0,
                ];
            });

            $izinPending = IzinGuru::with('guru')->where('status_approval', 'menunggu')->latest()->get();

            return view('internal.portal-guru.laporan-izin', [
                'bisaApprove'      => true,
                'tanggal'          => $tanggal,
                'daftarGuru'       => $daftarGuru,
                'kehadiranHariIni' => $kehadiranHariIni,
                'rekapGuru'        => $rekapGuru,
                'izinPending'      => $izinPending,
                'bulan'            => $bulan,
                'tahun'            => $tahun,
            ]);
        }

        $guru = $this->guruAktif();
        abort_unless($guru, 404, 'Data kepegawaian Anda tidak ditemukan.');

        return view('internal.portal-guru.laporan-izin', [
            'bisaApprove' => false,
            'izinSaya'    => IzinGuru::where('guru_id', $guru->id)->latest()->get(),
        ]);
        */

        return redirect()->route('portal.guru.kehadiran');
    }

    /**
     * TAB "Profil" — profil diri + ganti password sendiri.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama'         => 'required|string',
            'password_baru'         => 'required|string|min:6|confirmed',
        ]);

        $user = auth()->user();

        if (! \Illuminate\Support\Facades\Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama tidak sesuai.']);
        }

        $user->update(['password' => \Illuminate\Support\Facades\Hash::make($request->password_baru)]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}
