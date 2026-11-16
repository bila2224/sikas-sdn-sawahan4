<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Presensi;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PresensiController extends Controller
{
    /**
     * TAB "Input Presensi" — pilih kelas (dropdown) + tanggal, tandai status
     * tiap siswa (Hadir/Sakit/Izin/Alpa), dengan tombol Semua Hadir & Reset.
     */
    public function index(Request $request)
    {
        $tahunAjaranAktif = TahunAjaran::where('status', 'aktif')->first();
        $tanggal = $request->filled('tanggal') ? Carbon::parse($request->tanggal) : now();
        $kelasId = $request->integer('kelas_id') ?: null;

        $daftarKelas = Kelas::with('waliKelas')
            ->when($tahunAjaranAktif, fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaranAktif->id))
            ->orderBy('tingkat')
            ->orderBy('rombel')
            ->get();

        $guruLogin = auth()->user()->guru;
        $kelasWaliLogin = null;
        if ($guruLogin) {
            $kelasWaliLogin = $daftarKelas->firstWhere('wali_kelas_id', $guruLogin->id);
        }

        if ($kelasId) {
            $kelasDipilih = $daftarKelas->firstWhere('id', $kelasId) ?: Kelas::with('waliKelas')->find($kelasId);
        } elseif ($kelasWaliLogin) {
            $kelasDipilih = $kelasWaliLogin;
        } else {
            $kelasDipilih = $daftarKelas->first();
        }

        $siswa = collect();
        $presensiHariIni = collect();

        if ($kelasDipilih) {
            $siswa = Siswa::where('kelas_id', $kelasDipilih->id)
                        ->whereIn('status', ['aktif', 'mutasi_masuk'])
                        ->orderBy('nama_lengkap')->get();

            $presensiHariIni = Presensi::where('kelas_id', $kelasDipilih->id)
                        ->whereDate('tanggal', $tanggal->toDateString())
                        ->get()->keyBy('siswa_id');
        }

        return view('internal.presensi.index', [
            'daftarKelas'      => $daftarKelas,
            'kelasDipilih'     => $kelasDipilih,
            'tanggal'          => $tanggal,
            'siswa'            => $siswa,
            'presensiHariIni'  => $presensiHariIni,
            'tahunAjaranAktif' => $tahunAjaranAktif,
            'kelasWaliLogin'   => $kelasWaliLogin,
            'guruLogin'        => $guruLogin,
        ]);
    }

    /**
     * Simpan/perbarui presensi satu kelas untuk satu tanggal sekaligus (bulk upsert).
     * Siswa yang checkbox-nya TIDAK dicentang otomatis dianggap "Alpa" kalau
     * belum pernah ada catatan hari itu.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kelas_id'              => 'required|exists:kelas,id',
            'tanggal'               => 'required|date',
            'tahun_ajaran_id'       => 'required|exists:tahun_ajaran,id',
            'presensi'              => 'required|array',
            'presensi.*.siswa_id'   => 'required|exists:siswa,id',
            'presensi.*.status'     => 'required|in:Hadir,Sakit,Izin,Alpa',
            'presensi.*.keterangan' => 'nullable|string|max:255',
        ]);

        foreach ($data['presensi'] as $item) {
            Presensi::updateOrCreate(
                ['siswa_id' => $item['siswa_id'], 'tanggal' => $data['tanggal']],
                [
                    'kelas_id'        => $data['kelas_id'],
                    'tahun_ajaran_id' => $data['tahun_ajaran_id'],
                    'status'          => $item['status'],
                    'keterangan'      => $item['keterangan'] ?? null,
                    'dicatat_oleh'    => auth()->id(),
                ]
            );
        }

        return redirect()->route('portal.presensi.index', [
            'kelas_id' => $data['kelas_id'],
            'tanggal'  => $data['tanggal'],
        ])->with('success', 'Presensi tanggal ' . Carbon::parse($data['tanggal'])->translatedFormat('d F Y') . ' berhasil disimpan.');
    }

    /**
     * TAB "Rekap & Export" — grid semua kelas, nunjukin status "sudah diinput"
     * atau "belum diinput" untuk tanggal terpilih, plus tombol buka modal export.
     */
    public function rekap(Request $request)
    {
        $tahunAjaranAktif = TahunAjaran::where('status', 'aktif')->first();
        $tanggal = $request->filled('tanggal') ? Carbon::parse($request->tanggal) : now();

        $daftarKelas = Kelas::with('waliKelas')
            ->when($tahunAjaranAktif, fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaranAktif->id))
            ->orderBy('tingkat')->orderBy('rombel')->get();

        $presensiHariIni = Presensi::whereDate('tanggal', $tanggal->toDateString())
            ->whereIn('kelas_id', $daftarKelas->pluck('id'))
            ->get()->groupBy('kelas_id');

        $ringkasanKelas = $daftarKelas->map(function ($k) use ($presensiHariIni) {
            $data = $presensiHariIni->get($k->id, collect());
            return (object) [
                'kelas'        => $k,
                'sudahInput'   => $data->isNotEmpty(),
                'hadir'        => $data->where('status', 'Hadir')->count(),
                'alpa'         => $data->where('status', 'Alpa')->count(),
                'sakit'        => $data->where('status', 'Sakit')->count(),
                'izin'         => $data->where('status', 'Izin')->count(),
                'total'        => $data->count(),
            ];
        });

        // Rekap Siswa Tidak Masuk Hari Ini (Sakit, Izin, Alpha)
        $siswaTidakMasuk = Presensi::with(['siswa.waliMurid', 'kelas.waliKelas', 'pencatat'])
            ->whereDate('tanggal', $tanggal->toDateString())
            ->whereIn('status', ['Sakit', 'Izin', 'Alpa'])
            ->whereIn('kelas_id', $daftarKelas->pluck('id'))
            ->orderBy('kelas_id')
            ->orderBy('status')
            ->get();

        $totalTidakMasuk = $siswaTidakMasuk->count();
        $totalSakit = $siswaTidakMasuk->where('status', 'Sakit')->count();
        $totalIzin = $siswaTidakMasuk->where('status', 'Izin')->count();
        $totalAlpa = $siswaTidakMasuk->where('status', 'Alpa')->count();

        $guruLogin = auth()->user()->guru;
        $kelasWaliLogin = $guruLogin ? $daftarKelas->firstWhere('wali_kelas_id', $guruLogin->id) : null;

        return view('internal.presensi.rekap', [
            'tanggal'          => $tanggal,
            'ringkasanKelas'   => $ringkasanKelas,
            'daftarKelas'      => $daftarKelas,
            'tahunAjaranAktif' => $tahunAjaranAktif,
            'kelasWaliLogin'   => $kelasWaliLogin,
            'guruLogin'        => $guruLogin,
            'siswaTidakMasuk'  => $siswaTidakMasuk,
            'totalTidakMasuk'  => $totalTidakMasuk,
            'totalSakit'       => $totalSakit,
            'totalIzin'        => $totalIzin,
            'totalAlpa'        => $totalAlpa,
        ]);
    }

    /**
     * Export rekap absensi ke Spreadsheet (Excel/CSV) — mendukung 1–12 bulan,
     * pilihan rombel kelas yang diinginkan, dan format laporan lengkap.
     */
    public function export(Request $request)
    {
        $data = $request->validate([
            'bulan_awal'      => 'required|date_format:Y-m',
            'bulan_akhir'     => 'required|date_format:Y-m|after_or_equal:bulan_awal',
            'cakupan'         => 'required|in:satu_kelas,satu_tingkat,semua_kelas',
            'kelas_id'        => 'required_if:cakupan,satu_kelas|nullable|exists:kelas,id',
            'tingkat'         => 'required_if:cakupan,satu_tingkat|nullable|integer|min:1|max:6',
            'jenis_laporan'   => 'nullable|in:rekap_kehadiran,riwayat_tidak_masuk,rekap_per_kelas',
            'rekap_per_siswa' => 'nullable|boolean',
        ]);

        $tahunAjaranAktif = TahunAjaran::where('status', 'aktif')->first();
        $tglAwal = Carbon::parse($data['bulan_awal'] . '-01')->startOfMonth();
        $tglAkhir = Carbon::parse($data['bulan_akhir'] . '-01')->endOfMonth();
        $jenisLaporan = $data['jenis_laporan'] ?? ($request->boolean('rekap_per_siswa', true) ? 'rekap_kehadiran' : 'rekap_per_kelas');

        $kelasQuery = Kelas::with('waliKelas');
        if ($tahunAjaranAktif) {
            $kelasQuery->where('tahun_ajaran_id', $tahunAjaranAktif->id);
        }
        if ($data['cakupan'] === 'satu_kelas') {
            $kelasQuery->where('id', $data['kelas_id']);
        } elseif ($data['cakupan'] === 'satu_tingkat') {
            $kelasQuery->where('tingkat', $data['tingkat']);
        }
        $daftarKelas = $kelasQuery->orderBy('tingkat')->orderBy('rombel')->get();

        $labelKelas = match ($data['cakupan']) {
            'satu_kelas' => 'Kelas-' . ($daftarKelas->first() ? $daftarKelas->first()->tingkat . $daftarKelas->first()->rombel : 'Tertentu'),
            'satu_tingkat' => 'Tingkat-' . $data['tingkat'],
            default => 'Semua-Kelas',
        };

        // ================= LAPORAN 1: RIWAYAT SISWA TIDAK MASUK (SAKIT / IZIN / ALPA) =================
        if ($jenisLaporan === 'riwayat_tidak_masuk') {
            $presensiTidakMasuk = Presensi::with(['siswa.waliMurid', 'kelas.waliKelas', 'pencatat'])
                ->whereIn('kelas_id', $daftarKelas->pluck('id'))
                ->whereBetween('tanggal', [$tglAwal->toDateString(), $tglAkhir->toDateString()])
                ->whereIn('status', ['Sakit', 'Izin', 'Alpa'])
                ->orderBy('tanggal')
                ->orderBy('kelas_id')
                ->get();

            $namaFile = 'daftar-siswa-tidak-masuk-' . $labelKelas . '-' . $tglAwal->format('Ym') . '_sd_' . $tglAkhir->format('Ym') . '.csv';

            return response()->streamDownload(function () use ($presensiTidakMasuk) {
                $out = fopen('php://output', 'w');
                fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM

                fputcsv($out, [
                    'No',
                    'Tanggal',
                    'Kelas',
                    'NIS',
                    'NISN',
                    'Nama Siswa',
                    'Jenis Kelamin',
                    'Status Ketidakhadiran',
                    'Keterangan / Alasan',
                    'Nama Orang Tua / Wali',
                    'No. WhatsApp Wali',
                    'Guru Pencatat',
                ], ';');

                foreach ($presensiTidakMasuk as $idx => $p) {
                    $s = $p->siswa;
                    $wali = $s ? $s->waliMurid->first() : null;
                    fputcsv($out, [
                        $idx + 1,
                        $p->tanggal ? $p->tanggal->format('d/m/Y') : '-',
                        $p->kelas ? $p->kelas->tingkat . $p->kelas->rombel : '-',
                        $s ? $s->nis : '-',
                        $s ? $s->nisn : '-',
                        $s ? $s->nama_lengkap : '-',
                        $s ? ($s->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan') : '-',
                        $p->status,
                        $p->keterangan ?: '-',
                        $wali ? $wali->nama_wali : '-',
                        $wali ? $wali->no_wa : '-',
                        $p->pencatat ? $p->pencatat->nama : '-',
                    ], ';');
                }

                fclose($out);
            }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        // ================= LAPORAN 2: REKAPITULASI KEHADIRAN SISWA =================
        if ($jenisLaporan === 'rekap_kehadiran') {
            $presensi = Presensi::with(['siswa.waliMurid'])
                ->whereIn('kelas_id', $daftarKelas->pluck('id'))
                ->whereBetween('tanggal', [$tglAwal->toDateString(), $tglAkhir->toDateString()])
                ->get()
                ->groupBy('kelas_id');

            $namaFile = 'rekap-kehadiran-siswa-' . $labelKelas . '-' . $tglAwal->format('Ym') . '_sd_' . $tglAkhir->format('Ym') . '.csv';

            return response()->streamDownload(function () use ($daftarKelas, $presensi) {
                $out = fopen('php://output', 'w');
                fwrite($out, "\xEF\xBB\xBF");

                fputcsv($out, [
                    'No',
                    'Kelas',
                    'NIS',
                    'NISN',
                    'Nama Siswa',
                    'Jenis Kelamin',
                    'Hadir (H)',
                    'Sakit (S)',
                    'Izin (I)',
                    'Alpa (A)',
                    'Total Hari Tercatat',
                    '% Kehadiran',
                    'Nama Wali',
                    'No. WhatsApp Wali',
                ], ';');

                $no = 1;
                foreach ($daftarKelas as $kelas) {
                    $dataKelas = $presensi->get($kelas->id, collect())->groupBy('siswa_id');
                    foreach ($dataKelas as $siswaId => $items) {
                        $siswa = $items->first()->siswa;
                        if (! $siswa) continue;

                        $hadir = $items->where('status', 'Hadir')->count();
                        $sakit = $items->where('status', 'Sakit')->count();
                        $izin = $items->where('status', 'Izin')->count();
                        $alpa = $items->where('status', 'Alpa')->count();
                        $total = $items->count();
                        $persen = $total > 0 ? round(($hadir / $total) * 100, 1) . '%' : '0%';

                        $wali = $siswa->waliMurid->first();

                        fputcsv($out, [
                            $no++,
                            $kelas->tingkat . $kelas->rombel,
                            $siswa->nis ?? '-',
                            $siswa->nisn ?? '-',
                            $siswa->nama_lengkap ?? '-',
                            $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                            $hadir,
                            $sakit,
                            $izin,
                            $alpa,
                            $total,
                            $persen,
                            $wali ? $wali->nama_wali : '-',
                            $wali ? $wali->no_wa : '-',
                        ], ';');
                    }
                }

                fclose($out);
            }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        // ================= LAPORAN 3: REKAP RINGKAS PER KELAS =================
        $presensi = Presensi::whereIn('kelas_id', $daftarKelas->pluck('id'))
            ->whereBetween('tanggal', [$tglAwal->toDateString(), $tglAkhir->toDateString()])
            ->get()
            ->groupBy('kelas_id');

        $namaFile = 'rekap-ringkas-per-kelas-' . $labelKelas . '-' . $tglAwal->format('Ym') . '_sd_' . $tglAkhir->format('Ym') . '.csv';

        return response()->streamDownload(function () use ($daftarKelas, $presensi) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['Kelas', 'Wali Kelas', 'Total Hadir', 'Total Sakit', 'Total Izin', 'Total Alpa', 'Total Presensi Tercatat', '% Rata-rata Kehadiran'], ';');

            foreach ($daftarKelas as $kelas) {
                $dataKelas = $presensi->get($kelas->id, collect());
                $hadir = $dataKelas->where('status', 'Hadir')->count();
                $sakit = $dataKelas->where('status', 'Sakit')->count();
                $izin = $dataKelas->where('status', 'Izin')->count();
                $alpa = $dataKelas->where('status', 'Alpa')->count();
                $total = $dataKelas->count();
                $persen = $total > 0 ? round(($hadir / $total) * 100, 1) . '%' : '0%';

                fputcsv($out, [
                    'Kelas ' . $kelas->tingkat . $kelas->rombel,
                    $kelas->waliKelas ? $kelas->waliKelas->nama_lengkap : '-',
                    $hadir,
                    $sakit,
                    $izin,
                    $alpa,
                    $total,
                    $persen,
                ], ';');
            }

            fclose($out);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
