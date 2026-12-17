<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\KehadiranGuru;
use App\Models\PengaturanSekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PresensiGuruController extends Controller
{
    /**
     * Guru: lihat status absen hari ini + riwayat kehadiran sendiri.
     * Admin: lihat rekap kehadiran seluruh guru per tanggal, bisa input manual.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $user->role->nama_role === 'Admin';
        $tanggal = $request->filled('tanggal') ? Carbon::parse($request->tanggal) : now();

        if ($isAdmin) {
            $daftarGuru = Guru::where('aktif', true)->orderBy('nama_lengkap')->get();
            $kehadiranHariIni = KehadiranGuru::where('tanggal', $tanggal->toDateString())->get()->keyBy('guru_id');

            return view('internal.presensi-guru.index', [
                'isAdmin'           => true,
                'tanggal'           => $tanggal,
                'daftarGuru'        => $daftarGuru,
                'kehadiranHariIni'  => $kehadiranHariIni,
                'pengaturan'        => PengaturanSekolah::ambil(),
            ]);
        }

        abort_unless($user->guru, 404, 'Data kepegawaian Anda tidak ditemukan.');

        $absenHariIni = KehadiranGuru::where('guru_id', $user->guru->id)
            ->where('tanggal', now()->toDateString())->first();

        $riwayat = KehadiranGuru::where('guru_id', $user->guru->id)
            ->orderByDesc('tanggal')->limit(30)->get();

        return view('internal.presensi-guru.index', [
            'isAdmin'      => false,
            'absenHariIni' => $absenHariIni,
            'riwayat'      => $riwayat,
            'pengaturan'   => PengaturanSekolah::ambil(),
        ]);
    }

    /**
     * Guru absen mandiri: terima koordinat GPS dari browser, validasi radius
     * ke titik sekolah. Dalam radius -> tercatat Hadir. Di luar radius -> ditolak.
     */
    public function absen(Request $request)
    {
        $user = auth()->user();
        abort_unless($user->guru, 404, 'Data kepegawaian Anda tidak ditemukan.');

        $data = $request->validate([
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        if (KehadiranGuru::where('guru_id', $user->guru->id)->where('tanggal', now()->toDateString())->exists()) {
            return response()->json(['sukses' => false, 'pesan' => 'Anda sudah tercatat hadir hari ini.'], 422);
        }

        $pengaturan = PengaturanSekolah::ambil();
        $jarak = $pengaturan->jarakDari($data['latitude'], $data['longitude']);

        if ($jarak > $pengaturan->radius_meter) {
            return response()->json([
                'sukses' => false,
                'pesan'  => 'Gagal Absen: Di luar zona sekolah.',
                'jarak'  => $jarak,
                'radius' => $pengaturan->radius_meter,
            ], 422);
        }

        KehadiranGuru::create([
            'guru_id'    => $user->guru->id,
            'tanggal'    => now()->toDateString(),
            'jam_masuk'  => now()->format('H:i:s'),
            'status'     => 'Hadir',
            'latitude'   => $data['latitude'],
            'longitude'  => $data['longitude'],
            'jarak_meter'=> $jarak,
        ]);

        return response()->json([
            'sukses' => true,
            'pesan'  => 'Presensi berhasil dicatat.',
            'jarak'  => $jarak,
            'jam'    => now()->format('H:i'),
        ]);
    }

    /**
     * Admin: input/ubah presensi guru tertentu untuk hari berjalan (kalau guru lupa absen sendiri).
     */
    public function manualStore(Request $request)
    {
        abort_unless(in_array(auth()->user()->role->nama_role, ['Admin', 'Kepala Sekolah']), 403);

        $data = $request->validate([
            'guru_id'    => 'required|exists:guru,id',
            'tanggal'    => 'required|date',
            'status'     => 'required|in:Hadir,Izin,Sakit,Alpa',
            'keterangan' => 'nullable|string|max:255',
        ]);

        KehadiranGuru::updateOrCreate(
            ['guru_id' => $data['guru_id'], 'tanggal' => $data['tanggal']],
            [
                'status'       => $data['status'],
                'keterangan'   => $data['keterangan'] ?? null,
                'jam_masuk'    => $data['status'] === 'Hadir' ? now()->format('H:i:s') : null,
                'diinput_oleh' => auth()->id(),
            ]
        );

        return back()->with('success', 'Presensi guru berhasil dicatat.');
    }

    /**
     * Rekap bulanan kehadiran semua guru (khusus Admin/Kepala Sekolah).
     */
    public function rekap(Request $request)
    {
        abort_unless(in_array(auth()->user()->role->nama_role, ['Admin', 'Kepala Sekolah']), 403);

        $tahunSekarang = now()->year;
        $bulan = max(1, min(12, $request->integer('bulan') ?: now()->month));
        $tahun = max(2000, min($tahunSekarang, $request->integer('tahun') ?: $tahunSekarang));

        $guru = Guru::where('aktif', true)->orderBy('nama_lengkap')->get();

        $kehadiranBulanIni = KehadiranGuru::whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)->get()->groupBy('guru_id');

        $rekap = $guru->map(function ($g) use ($kehadiranBulanIni) {
            $data = $kehadiranBulanIni->get($g->id, collect());
            return (object) [
                'guru'  => $g,
                'hadir' => $data->where('status', 'Hadir')->count(),
                'izin'  => $data->where('status', 'Izin')->count(),
                'sakit' => $data->where('status', 'Sakit')->count(),
                'alpa'  => $data->where('status', 'Alpa')->count(),
            ];
        });

        return view('internal.presensi-guru.rekap', [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'rekap' => $rekap,
        ]);
    }
}
