<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Mbr;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class MbrController extends Controller
{
    public function index(Request $request)
    {
        $tahunAjaranAktif = TahunAjaran::where('status', 'aktif')->first();

        // 1. Sinkronisasi Otomatis: Pastikan seluruh siswa yang tercatat sebagai penerima GAMIS
        // otomatis muncul di Data GAMIS pada tahun ajaran aktif.
        if ($tahunAjaranAktif) {
            $gamisTanpaMbr = Siswa::where('is_gamis', true)
                ->whereIn('status', ['aktif', 'mutasi_masuk'])
                ->whereDoesntHave('mbr', fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaranAktif->id))
                ->get();

            foreach ($gamisTanpaMbr as $gs) {
                Mbr::firstOrCreate(
                    [
                        'siswa_id'        => $gs->id,
                        'tahun_ajaran_id' => $tahunAjaranAktif->id,
                    ],
                    [
                        'jenis_bantuan'     => 'GAMIS',
                        'status_penyaluran' => 'menunggu',
                    ]
                );
            }
        }

        // 2. Query data GAMIS yang diurutkan rapi berdasarkan kelas siswa (1A s/d 6F) lalu nama siswa
        $query = Mbr::with('siswa.kelas', 'tahunAjaran')
            ->when($tahunAjaranAktif, fn ($q) => $q->where('mbr.tahun_ajaran_id', $tahunAjaranAktif->id))
            ->join('siswa', 'mbr.siswa_id', '=', 'siswa.id')
            ->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->select('mbr.*')
            ->orderBy('kelas.tingkat')
            ->orderBy('kelas.rombel')
            ->orderBy('siswa.nama_lengkap');

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('siswa.nama_lengkap', 'like', '%' . $request->q . '%')
                  ->orWhere('siswa.nis', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->filled('kelas_id')) {
            $query->where('siswa.kelas_id', $request->kelas_id);
        }

        if ($request->filled('jenis_bantuan')) {
            $query->where('mbr.jenis_bantuan', $request->jenis_bantuan);
        }

        if ($request->filled('status_penyaluran')) {
            $query->where('mbr.status_penyaluran', $request->status_penyaluran);
        }

        if ($request->filled('status_ukuran')) {
            $kolomWajib = ['nomor_sepatu', 'ukuran_atasan', 'ukuran_celana', 'ukuran_baju_olahraga'];

            if ($request->status_ukuran === 'lengkap') {
                foreach ($kolomWajib as $kolom) {
                    $query->whereNotNull('mbr.' . $kolom)->where('mbr.' . $kolom, '!=', '');
                }
            } else {
                $query->where(function ($q) use ($kolomWajib) {
                    foreach ($kolomWajib as $kolom) {
                        $q->orWhereNull('mbr.' . $kolom)->orWhere('mbr.' . $kolom, '');
                    }
                });
            }
        }

        $semua = Mbr::when($tahunAjaranAktif, fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaranAktif->id));

        $daftarKelas = \App\Models\Kelas::when($tahunAjaranAktif, fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaranAktif->id))
            ->orderBy('tingkat')->orderBy('rombel')->get();

        return view('internal.mbr.index', [
            'mbr'               => $query->paginate(15)->withQueryString(),
            'daftarKelas'       => $daftarKelas,
            'tahunAjaranAktif'  => $tahunAjaranAktif,
            'totalPenerima'     => (clone $semua)->count(),
            'totalUkuranLengkap'=> (clone $semua)->get()->filter(fn ($m) => $m->ukuranLengkap())->count(),
            'totalDisalurkan'   => (clone $semua)->where('status_penyaluran', 'disalurkan')->count(),
            'totalUkuranKosong' => (clone $semua)->get()->reject(fn ($m) => $m->ukuranLengkap())->count(),
        ]);
    }

    public function create()
    {
        $tahunAjaranAktif = TahunAjaran::where('status', 'aktif')->first();

        $daftarSiswa = Siswa::whereIn('status', ['aktif', 'mutasi_masuk'])
            ->when($tahunAjaranAktif, function ($q) use ($tahunAjaranAktif) {
                $q->whereDoesntHave('mbr', fn ($m) => $m->where('tahun_ajaran_id', $tahunAjaranAktif->id));
            })
            ->with('kelas')
            ->orderBy('nama_lengkap')
            ->get();

        return view('internal.mbr.form', [
            'daftarSiswa'      => $daftarSiswa,
            'tahunAjaranAktif' => $tahunAjaranAktif,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $mbr = Mbr::create($data);

        // Pastikan status siswa sinkron sebagai penerima GAMIS
        $mbr->siswa()->update(['is_gamis' => true]);

        return redirect()->route('portal.mbr.index')->with('success', 'Data penerima bantuan GAMIS berhasil ditambahkan.');
    }

    public function edit(Mbr $mbr)
    {
        return view('internal.mbr.form', [
            'mbr'         => $mbr->load('siswa.kelas'),
            'daftarSiswa' => Siswa::whereIn('status', ['aktif', 'mutasi_masuk'])->with('kelas')->orderBy('nama_lengkap')->get(),
        ]);
    }

    public function update(Request $request, Mbr $mbr)
    {
        $data = $this->validated($request);
        $mbr->update($data);

        // Pastikan status siswa sinkron sebagai penerima GAMIS
        $mbr->siswa()->update(['is_gamis' => true]);

        return redirect()->route('portal.mbr.index')->with('success', 'Data penerima bantuan GAMIS berhasil diperbarui.');
    }

    public function destroy(Mbr $mbr)
    {
        $siswa = $mbr->siswa;
        $mbr->delete();

        if ($siswa) {
            $masihAdaMbr = Mbr::where('siswa_id', $siswa->id)->exists();
            if (! $masihAdaMbr) {
                $siswa->update(['is_gamis' => false]);
            }
        }

        return redirect()->route('portal.mbr.index')->with('success', 'Data penerima bantuan GAMIS berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $tahunAjaranAktif = TahunAjaran::where('status', 'aktif')->first();

        $query = Mbr::with('siswa.kelas')
            ->when($tahunAjaranAktif, fn ($q) => $q->where('mbr.tahun_ajaran_id', $tahunAjaranAktif->id))
            ->join('siswa', 'mbr.siswa_id', '=', 'siswa.id')
            ->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->select('mbr.*')
            ->orderBy('kelas.tingkat')
            ->orderBy('kelas.rombel')
            ->orderBy('siswa.nama_lengkap');

        if ($request->filled('kelas_id')) {
            $query->where('siswa.kelas_id', $request->kelas_id);
        }
        if ($request->filled('jenis_bantuan')) {
            $query->where('mbr.jenis_bantuan', $request->jenis_bantuan);
        }
        if ($request->filled('status_penyaluran')) {
            $query->where('mbr.status_penyaluran', $request->status_penyaluran);
        }

        $data = $query->get();

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Nama Siswa', 'NIS', 'Kelas', 'Kategori Bantuan', 'No. Sepatu', 'Jenis Lengan', 'Ukuran Atasan',
                'Jenis Celana', 'Ukuran Celana', 'Ukuran Baju Olahraga', 'Topi', 'Dasi', 'Status Penyaluran', 'Tgl Penyaluran', 'Catatan',
            ], ';');

            foreach ($data as $m) {
                fputcsv($out, [
                    $m->siswa->nama_lengkap ?? '-',
                    $m->siswa->nis ?? '-',
                    $m->siswa->kelas ? $m->siswa->kelas->tingkat . $m->siswa->kelas->rombel : '-',
                    $m->jenis_bantuan,
                    $m->nomor_sepatu,
                    $m->jenis_lengan,
                    $m->ukuran_atasan,
                    $m->jenis_celana,
                    $m->ukuran_celana,
                    $m->ukuran_baju_olahraga,
                    $m->topi_diperlukan ? 'Perlu' : 'Tidak Perlu',
                    $m->dasi_diperlukan ? 'Perlu' : 'Tidak Perlu',
                    $m->status_penyaluran,
                    optional($m->tanggal_penyaluran)->format('Y-m-d'),
                    $m->catatan,
                ], ';');
            }
            fclose($out);
        }, 'data-siswa-gamis.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'siswa_id'             => 'required|exists:siswa,id',
            'jenis_bantuan'        => 'required|in:MBR,GAMIS',
            'tahun_ajaran_id'      => 'required|exists:tahun_ajaran,id',
            'nomor_sepatu'         => 'nullable|string|max:10',
            'jenis_lengan'         => 'nullable|in:Lengan Panjang,Lengan Pendek',
            'ukuran_atasan'        => 'nullable|string|max:10',
            'jenis_celana'         => 'nullable|in:Celana Panjang,Celana Pendek',
            'ukuran_celana'        => 'nullable|string|max:10',
            'ukuran_baju_olahraga' => 'nullable|string|max:10',
            'topi_diperlukan'      => 'nullable|boolean',
            'dasi_diperlukan'      => 'nullable|boolean',
            'status_penyaluran'    => 'required|in:menunggu,disalurkan',
            'tanggal_penyaluran'   => 'nullable|date',
            'catatan'              => 'nullable|string',
        ]);

        $data['topi_diperlukan'] = $request->boolean('topi_diperlukan');
        $data['dasi_diperlukan'] = $request->boolean('dasi_diperlukan');

        return $data;
    }
}
