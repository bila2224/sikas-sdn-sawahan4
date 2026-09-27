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
        $query = Mbr::with('siswa.kelas', 'tahunAjaran');

        if ($request->filled('q')) {
            $query->whereHas('siswa', function ($s) use ($request) {
                $s->where('nama_lengkap', 'like', '%' . $request->q . '%')
                  ->orWhere('nis', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', fn ($s) => $s->where('kelas_id', $request->kelas_id));
        }

        if ($request->filled('jenis_bantuan')) {
            $query->where('jenis_bantuan', $request->jenis_bantuan);
        }

        if ($request->filled('status_penyaluran')) {
            $query->where('status_penyaluran', $request->status_penyaluran);
        }

        if ($request->filled('status_ukuran')) {
            $kolomWajib = ['nomor_sepatu', 'ukuran_atasan', 'ukuran_celana', 'ukuran_baju_olahraga'];

            if ($request->status_ukuran === 'lengkap') {
                foreach ($kolomWajib as $kolom) {
                    $query->whereNotNull($kolom)->where($kolom, '!=', '');
                }
            } else {
                $query->where(function ($q) use ($kolomWajib) {
                    foreach ($kolomWajib as $kolom) {
                        $q->orWhereNull($kolom)->orWhere($kolom, '');
                    }
                });
            }
        }

        $tahunAjaranAktif = TahunAjaran::where('status', 'aktif')->first();
        $semua = Mbr::when($tahunAjaranAktif, fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaranAktif->id));

        return view('internal.mbr.index', [
            'mbr'               => $query->latest()->paginate(15)->withQueryString(),
            'daftarKelas'       => \App\Models\Kelas::orderBy('tingkat')->orderBy('rombel')->get(),
            'tahunAjaranAktif'  => $tahunAjaranAktif,
            'totalPenerima'     => (clone $semua)->count(),
            'totalUkuranLengkap'=> (clone $semua)->get()->filter(fn ($m) => $m->ukuranLengkap())->count(),
            'totalDisalurkan'   => (clone $semua)->where('status_penyaluran', 'disalurkan')->count(),
            'totalUkuranKosong' => (clone $semua)->get()->reject(fn ($m) => $m->ukuranLengkap())->count(),
        ]);
    }

    public function create()
    {
        return view('internal.mbr.form', [
            'daftarSiswa'      => Siswa::whereDoesntHave('mbr')->orderBy('nama_lengkap')->get(),
            'tahunAjaranAktif' => TahunAjaran::where('status', 'aktif')->first(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Mbr::create($data);

        return redirect()->route('portal.mbr.index')->with('success', 'Data penerima MBR/GAMIS berhasil ditambahkan.');
    }

    public function edit(Mbr $mbr)
    {
        return view('internal.mbr.form', [
            'mbr'         => $mbr,
            'daftarSiswa' => Siswa::orderBy('nama_lengkap')->get(),
        ]);
    }

    public function update(Request $request, Mbr $mbr)
    {
        $data = $this->validated($request);
        $mbr->update($data);

        return redirect()->route('portal.mbr.index')->with('success', 'Data penerima MBR/GAMIS berhasil diperbarui.');
    }

    public function destroy(Mbr $mbr)
    {
        $mbr->delete();

        return redirect()->route('portal.mbr.index')->with('success', 'Data penerima berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $query = Mbr::with('siswa.kelas');

        if ($request->filled('jenis_bantuan')) {
            $query->where('jenis_bantuan', $request->jenis_bantuan);
        }
        if ($request->filled('status_penyaluran')) {
            $query->where('status_penyaluran', $request->status_penyaluran);
        }

        $data = $query->orderBy('id')->get();

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Nama Siswa', 'NIS', 'Kelas', 'Jenis Bantuan', 'No. Sepatu', 'Jenis Lengan', 'Ukuran Atasan',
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
        }, 'data-mbr-gamis.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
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
