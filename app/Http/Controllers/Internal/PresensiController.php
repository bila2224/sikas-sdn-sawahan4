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
        $tanggal = $request->filled('tanggal') ? Carbon::parse($request->tanggal) : now();
        $kelasId = $request->integer('kelas_id') ?: null;

        $daftarKelas = Kelas::orderBy('tingkat')->orderBy('rombel')->get();
        $kelasDipilih = $kelasId ? Kelas::find($kelasId) : $daftarKelas->first();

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
            'tahunAjaranAktif' => TahunAjaran::where('status', 'aktif')->first(),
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
        $tanggal = $request->filled('tanggal') ? Carbon::parse($request->tanggal) : now();

        $daftarKelas = Kelas::orderBy('tingkat')->orderBy('rombel')->get();

        $presensiHariIni = Presensi::whereDate('tanggal', $tanggal->toDateString())->get()->groupBy('kelas_id');

        $ringkasanKelas = $daftarKelas->map(function ($k) use ($presensiHariIni) {
            $data = $presensiHariIni->get($k->id, collect());
            return (object) [
                'kelas'        => $k,
                'sudahInput'   => $data->isNotEmpty(),
                'hadir'        => $data->where('status', 'Hadir')->count(),
                'alpa'         => $data->where('status', 'Alpa')->count(),
                'sakit'        => $data->where('status', 'Sakit')->count(),
                'izin'         => $data->where('status', 'Izin')->count(),
            ];
        });

        return view('internal.presensi.rekap', [
            'tanggal'        => $tanggal,
            'ringkasanKelas' => $ringkasanKelas,
            'daftarKelas'    => $daftarKelas,
        ]);
    }

    /**
     * Export rekap absensi ke Excel/CSV — mendukung 3 cakupan (satu kelas,
     * satu tingkat, atau seluruh kelas) dan rentang bulan.
     */
    public function export(Request $request)
    {
        $data = $request->validate([
            'bulan_awal'    => 'required|date_format:Y-m',
            'bulan_akhir'   => 'required|date_format:Y-m|after_or_equal:bulan_awal',
            'cakupan'       => 'required|in:satu_kelas,satu_tingkat,semua_kelas',
            'kelas_id'      => 'required_if:cakupan,satu_kelas|nullable|exists:kelas,id',
            'tingkat'       => 'required_if:cakupan,satu_tingkat|nullable|integer|min:1|max:6',
            'rekap_per_siswa' => 'nullable|boolean',
        ]);

        $tglAwal = Carbon::parse($data['bulan_awal'] . '-01')->startOfMonth();
        $tglAkhir = Carbon::parse($data['bulan_akhir'] . '-01')->endOfMonth();
        $rekapPerSiswa = $request->boolean('rekap_per_siswa');

        $kelasQuery = Kelas::query();
        if ($data['cakupan'] === 'satu_kelas') {
            $kelasQuery->where('id', $data['kelas_id']);
        } elseif ($data['cakupan'] === 'satu_tingkat') {
            $kelasQuery->where('tingkat', $data['tingkat']);
        }
        $daftarKelas = $kelasQuery->orderBy('tingkat')->orderBy('rombel')->get();

        $presensi = Presensi::with('siswa')
            ->whereIn('kelas_id', $daftarKelas->pluck('id'))
            ->whereBetween('tanggal', [$tglAwal->toDateString(), $tglAkhir->toDateString()])
            ->get()
            ->groupBy('kelas_id');

        $namaFile = 'rekap-presensi-' . $tglAwal->format('Ym') . '_sd_' . $tglAkhir->format('Ym') . '.csv';

        return response()->streamDownload(function () use ($daftarKelas, $presensi, $rekapPerSiswa) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            if ($rekapPerSiswa) {
                fputcsv($out, ['Kelas', 'NIS', 'Nama Siswa', 'Hadir', 'Sakit', 'Izin', 'Alpa', 'Total Tercatat'], ';');

                foreach ($daftarKelas as $kelas) {
                    $dataKelas = $presensi->get($kelas->id, collect())->groupBy('siswa_id');
                    foreach ($dataKelas as $siswaId => $items) {
                        $siswa = $items->first()->siswa;
                        fputcsv($out, [
                            $kelas->tingkat . $kelas->rombel,
                            $siswa->nis ?? '-',
                            $siswa->nama_lengkap ?? '-',
                            $items->where('status', 'Hadir')->count(),
                            $items->where('status', 'Sakit')->count(),
                            $items->where('status', 'Izin')->count(),
                            $items->where('status', 'Alpa')->count(),
                            $items->count(),
                        ], ';');
                    }
                }
            } else {
                fputcsv($out, ['Kelas', 'Total Hadir', 'Total Sakit', 'Total Izin', 'Total Alpa'], ';');

                foreach ($daftarKelas as $kelas) {
                    $dataKelas = $presensi->get($kelas->id, collect());
                    fputcsv($out, [
                        $kelas->tingkat . $kelas->rombel,
                        $dataKelas->where('status', 'Hadir')->count(),
                        $dataKelas->where('status', 'Sakit')->count(),
                        $dataKelas->where('status', 'Izin')->count(),
                        $dataKelas->where('status', 'Alpa')->count(),
                    ], ';');
                }
            }

            fclose($out);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
