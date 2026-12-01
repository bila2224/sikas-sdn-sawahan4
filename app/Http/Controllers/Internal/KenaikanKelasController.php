<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\Kelas;
use App\Models\RiwayatKelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KenaikanKelasController extends Controller
{
    private const TEKS_KONFIRMASI = 'PROSES KENAIKAN KELAS';

    /**
     * TAHAP 1 — Verifikasi Data: pilih tahun ajaran asal (yang akan ditutup)
     * dan tahun ajaran tujuan (tempat siswa yang naik/tinggal akan ditempatkan).
     */
    public function start()
    {
        $tahunAjaranAsal = TahunAjaran::where('status', 'aktif')->first();
        $pilihanTujuan = TahunAjaran::when($tahunAjaranAsal, fn ($q) => $q->where('id', '!=', $tahunAjaranAsal->id))
                            ->orderByDesc('nama')->get();

        return view('internal.kenaikan-kelas.start', [
            'tahunAjaranAsal' => $tahunAjaranAsal,
            'pilihanTujuan'   => $pilihanTujuan,
        ]);
    }

    /**
     * TAHAP 2 — Tandai siswa per kelas: Naik Kelas (default) atau Tinggal Kelas (sesuai KKTP).
     */
    public function verifikasi(Request $request)
    {
        if ($request->isMethod('get')) {
            $asalId = $request->query('tahun_ajaran_asal_id', session('kenaikan_ta_asal_id'));
            $tujuanId = $request->query('tahun_ajaran_tujuan_id', session('kenaikan_ta_tujuan_id'));

            if (! $asalId || ! $tujuanId) {
                return redirect()->route('portal.kenaikan-kelas.start')
                    ->with('warning', 'Silakan pilih tahun ajaran asal dan tujuan terlebih dahulu.');
            }

            $data = [
                'tahun_ajaran_asal_id'   => $asalId,
                'tahun_ajaran_tujuan_id' => $tujuanId,
            ];
        } else {
            $data = $request->validate([
                'tahun_ajaran_asal_id'   => 'required|exists:tahun_ajaran,id',
                'tahun_ajaran_tujuan_id' => 'required|exists:tahun_ajaran,id|different:tahun_ajaran_asal_id',
            ]);

            session([
                'kenaikan_ta_asal_id'   => $data['tahun_ajaran_asal_id'],
                'kenaikan_ta_tujuan_id' => $data['tahun_ajaran_tujuan_id'],
            ]);
        }

        $tahunAjaranAsal = TahunAjaran::find($data['tahun_ajaran_asal_id']);
        $tahunAjaranTujuan = TahunAjaran::find($data['tahun_ajaran_tujuan_id']);

        if (! $tahunAjaranAsal || ! $tahunAjaranTujuan) {
            return redirect()->route('portal.kenaikan-kelas.start')
                ->with('warning', 'Data tahun ajaran tidak valid atau belum dipilih.');
        }

        $kelasAsal = Kelas::with(['siswa' => function ($q) {
                $q->whereIn('status', ['aktif', 'mutasi_masuk'])->orderBy('nama_lengkap');
            }])
            ->where('tahun_ajaran_id', $data['tahun_ajaran_asal_id'])
            ->orderBy('tingkat')->orderBy('rombel')
            ->get();

        $keputusanLama = session('kenaikan_keputusan', []);

        return view('internal.kenaikan-kelas.verifikasi', [
            'tahunAjaranAsal'     => $tahunAjaranAsal,
            'tahunAjaranTujuan'   => $tahunAjaranTujuan,
            'tahunAjaranAsalId'   => $data['tahun_ajaran_asal_id'],
            'tahunAjaranTujuanId' => $data['tahun_ajaran_tujuan_id'],
            'kelasAsal'           => $kelasAsal,
            'keputusanLama'       => $keputusanLama,
        ]);
    }

    /**
     * TAHAP 3 — Ringkasan konfirmasi sebelum diproses (butuh ketik ulang teks konfirmasi).
     */
    public function konfirmasi(Request $request)
    {
        if ($request->isMethod('get')) {
            $asalId = session('kenaikan_ta_asal_id');
            $tujuanId = session('kenaikan_ta_tujuan_id');
            $keputusan = session('kenaikan_keputusan');

            if (! $asalId || ! $tujuanId || ! $keputusan) {
                return redirect()->route('portal.kenaikan-kelas.verifikasi')
                    ->with('warning', 'Silakan verifikasi keputusan kenaikan kelas terlebih dahulu.');
            }

            $data = [
                'tahun_ajaran_asal_id'   => $asalId,
                'tahun_ajaran_tujuan_id' => $tujuanId,
                'keputusan'              => $keputusan,
            ];
        } else {
            $data = $request->validate([
                'tahun_ajaran_asal_id'   => 'required|exists:tahun_ajaran,id',
                'tahun_ajaran_tujuan_id' => 'required|exists:tahun_ajaran,id',
                'keputusan'              => 'required|array',
                'keputusan.*'            => 'required|in:naik,tinggal',
            ]);

            session([
                'kenaikan_ta_asal_id'   => $data['tahun_ajaran_asal_id'],
                'kenaikan_ta_tujuan_id' => $data['tahun_ajaran_tujuan_id'],
                'kenaikan_keputusan'    => $data['keputusan'],
            ]);
        }

        $tahunAjaranAsal = TahunAjaran::find($data['tahun_ajaran_asal_id']);
        $tahunAjaranTujuan = TahunAjaran::find($data['tahun_ajaran_tujuan_id']);

        if (! $tahunAjaranAsal || ! $tahunAjaranTujuan) {
            return redirect()->route('portal.kenaikan-kelas.start')
                ->with('warning', 'Data tahun ajaran tidak valid.');
        }

        $siswaList = Siswa::with('kelas')->whereIn('id', array_keys($data['keputusan']))->get()->keyBy('id');

        $jumlahNaik = 0;
        $jumlahTinggal = 0;
        $jumlahLulus = 0;

        foreach ($data['keputusan'] as $siswaId => $keputusan) {
            $siswa = $siswaList->get($siswaId);
            if (! $siswa || ! $siswa->kelas) continue;

            if ($keputusan === 'tinggal') {
                $jumlahTinggal++;
            } elseif ($siswa->kelas->tingkat >= 6) {
                $jumlahLulus++;
            } else {
                $jumlahNaik++;
            }
        }

        return view('internal.kenaikan-kelas.konfirmasi', [
            'tahunAjaranAsal'   => $tahunAjaranAsal,
            'tahunAjaranTujuan' => $tahunAjaranTujuan,
            'keputusan'         => $data['keputusan'],
            'jumlahNaik'        => $jumlahNaik,
            'jumlahTinggal'     => $jumlahTinggal,
            'jumlahLulus'       => $jumlahLulus,
            'totalSiswa'        => count($data['keputusan']),
            'teksKonfirmasi'    => self::TEKS_KONFIRMASI,
        ]);
    }

    /**
     * TAHAP 4 — Eksekusi proses (tidak dapat dibatalkan):
     * - Siswa naik (tingkat < 6) dipindah ke kelas tingkat+1 di tahun ajaran tujuan.
     * - Siswa tinggal tetap di tingkat yang sama, tapi kelasnya di tahun ajaran tujuan.
     * - Siswa kelas 6 yang naik dinyatakan LULUS dan otomatis dibuatkan data Alumni
     *   yang langsung tampil di halaman publik.
     */
    public function proses(Request $request)
    {
        $data = $request->validate([
            'tahun_ajaran_asal_id'   => 'required|exists:tahun_ajaran,id',
            'tahun_ajaran_tujuan_id' => 'required|exists:tahun_ajaran,id',
            'keputusan'              => 'required|array',
            'teks_konfirmasi'        => 'required|in:' . self::TEKS_KONFIRMASI,
        ]);

        $tahunAjaranTujuan = TahunAjaran::findOrFail($data['tahun_ajaran_tujuan_id']);
        $tahunAjaranAsalId = $data['tahun_ajaran_asal_id'];

        $ringkasan = ['naik' => 0, 'tinggal' => 0, 'lulus' => 0];

        DB::transaction(function () use ($data, $tahunAjaranTujuan, $tahunAjaranAsalId, &$ringkasan) {
            foreach ($data['keputusan'] as $siswaId => $keputusan) {
                $siswa = Siswa::with('kelas')->find($siswaId);
                if (! $siswa || ! $siswa->kelas) continue;

                $kelasAsal = $siswa->kelas;
                // Abaikan jika siswa sudah tidak berada di tahun ajaran asal (mis. double-submit)
                if ((int) $kelasAsal->tahun_ajaran_id !== (int) $tahunAjaranAsalId) {
                    continue;
                }

                if ($keputusan === 'tinggal') {
                    $kelasTujuan = $this->cariAtauBuatKelas($kelasAsal->tingkat, $kelasAsal->rombel, $tahunAjaranTujuan->id, $kelasAsal->wali_kelas_id);
                    $siswa->update([
                        'kelas_id' => $kelasTujuan->id,
                        'status'   => 'aktif',
                    ]);

                    $this->catatRiwayatKelas($siswa->id, $kelasAsal->id, $tahunAjaranAsalId, 'tinggal');
                    $ringkasan['tinggal']++;
                } elseif ($kelasAsal->tingkat >= 6) {
                    // Lulus -> otomatis jadi alumni, tetap simpan kelas kelulusannya agar tercatat di Data Siswa
                    $siswa->update(['status' => 'lulus', 'kelas_id' => $kelasAsal->id]);

                    Alumni::firstOrCreate(
                        ['siswa_id' => $siswa->id],
                        [
                            'angkatan'      => (int) substr($tahunAjaranTujuan->nama, 0, 4),
                            'tampil_publik' => true,
                        ]
                    );

                    $this->catatRiwayatKelas($siswa->id, $kelasAsal->id, $tahunAjaranAsalId, 'lulus');
                    $ringkasan['lulus']++;
                } else {
                    $kelasTujuan = $this->cariAtauBuatKelas($kelasAsal->tingkat + 1, $kelasAsal->rombel, $tahunAjaranTujuan->id, null);
                    $siswa->update([
                        'kelas_id' => $kelasTujuan->id,
                        'status'   => 'aktif',
                    ]);

                    $this->catatRiwayatKelas($siswa->id, $kelasAsal->id, $tahunAjaranAsalId, 'naik');
                    $ringkasan['naik']++;
                }
            }
        });

        session()->forget(['kenaikan_ta_asal_id', 'kenaikan_ta_tujuan_id', 'kenaikan_keputusan']);

        return redirect()->route('portal.kenaikan-kelas.selesai')->with('ringkasan', $ringkasan);
    }

    public function selesai()
    {
        $ringkasan = session('ringkasan');

        if (! $ringkasan) {
            return redirect()->route('portal.kenaikan-kelas.start');
        }

        return view('internal.kenaikan-kelas.selesai', ['ringkasan' => $ringkasan]);
    }

    private function catatRiwayatKelas(int $siswaId, int $kelasId, int $tahunAjaranId, string $statusNaik): void
    {
        RiwayatKelas::updateOrCreate(
            [
                'siswa_id'        => $siswaId,
                'tahun_ajaran_id' => $tahunAjaranId,
            ],
            [
                'kelas_id'      => $kelasId,
                'status_naik'   => $statusNaik,
                'tgl_proses'    => now(),
                'diproses_oleh' => auth()->id(),
            ]
        );
    }

    private function cariAtauBuatKelas(int $tingkat, string $rombel, int $tahunAjaranId, ?int $waliKelasId): Kelas
    {
        return Kelas::firstOrCreate(
            ['tingkat' => $tingkat, 'rombel' => $rombel, 'tahun_ajaran_id' => $tahunAjaranId],
            ['wali_kelas_id' => $waliKelasId]
        );
    }
}
