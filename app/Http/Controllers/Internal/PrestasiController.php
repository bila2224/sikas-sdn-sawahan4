<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Prestasi;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PrestasiController extends Controller
{
    private const JENIS = ['Akademik', 'Non-Akademik', 'Olahraga'];
    private const TINGKAT = ['Sekolah', 'Kecamatan', 'Kota/Kabupaten', 'Provinsi', 'Nasional', 'Internasional'];
    private const PERINGKAT = ['Juara 1', 'Juara 2', 'Juara 3', 'Harapan 1', 'Harapan 2', 'Harapan 3', 'Finalis', 'Peserta'];
    private const TINGKAT_KAB_KOTA_KEATAS = ['Kota/Kabupaten', 'Provinsi', 'Nasional', 'Internasional'];

    public function index(Request $request)
    {
        $query = Prestasi::with('siswa', 'kelas', 'tahunAjaran');

        if ($request->filled('q')) {
            $query->where('nama_prestasi', 'like', '%' . $request->q . '%')
                  ->orWhereHas('siswa', fn ($s) => $s->where('nama_lengkap', 'like', '%' . $request->q . '%'));
        }
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }
        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }

        $semua = clone $query;

        return view('internal.prestasi.index', [
            'prestasi'         => $query->latest('tanggal')->get(),
            'daftarKelas'      => Kelas::orderBy('tingkat')->orderBy('rombel')->get(),
            'daftarJenis'      => self::JENIS,
            'daftarTingkat'    => self::TINGKAT,
            'totalPrestasi'    => (clone $semua)->count(),
            'totalAkademik'    => (clone $semua)->where('jenis', 'Akademik')->count(),
            'totalNonAkademik' => (clone $semua)->where('jenis', 'Non-Akademik')->count(),
            'totalKabKotaKeatas'=> (clone $semua)->whereIn('tingkat', self::TINGKAT_KAB_KOTA_KEATAS)->count(),
        ]);
    }

    public function create()
    {
        return view('internal.prestasi.form', [
            'daftarSiswa'      => Siswa::orderBy('nama_lengkap')->get(),
            'daftarKelas'      => Kelas::orderBy('tingkat')->orderBy('rombel')->get(),
            'daftarJenis'      => self::JENIS,
            'daftarTingkat'    => self::TINGKAT,
            'daftarPeringkat'  => self::PERINGKAT,
            'tahunAjaranAktif' => TahunAjaran::where('status', 'aktif')->first(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        unset($data['foto_piala'], $data['foto_sertifikat']);
        $data = array_merge($data, $this->simpanFoto($request));

        Prestasi::create($data);

        return redirect()->route('portal.prestasi.index')->with('success', 'Data prestasi berhasil ditambahkan.');
    }

    public function edit(Prestasi $prestasi)
    {
        return view('internal.prestasi.form', [
            'prestasi'        => $prestasi,
            'daftarSiswa'     => Siswa::orderBy('nama_lengkap')->get(),
            'daftarKelas'     => Kelas::orderBy('tingkat')->orderBy('rombel')->get(),
            'daftarJenis'     => self::JENIS,
            'daftarTingkat'   => self::TINGKAT,
            'daftarPeringkat' => self::PERINGKAT,
        ]);
    }

    public function update(Request $request, Prestasi $prestasi)
    {
        $data = $this->validated($request, wajibFoto: false);
        unset($data['foto_piala'], $data['foto_sertifikat']);
        $data = array_merge($data, $this->simpanFoto($request, $prestasi));

        $prestasi->update($data);

        return redirect()->route('portal.prestasi.index')->with('success', 'Data prestasi berhasil diperbarui.');
    }

    public function destroy(Prestasi $prestasi)
    {
        foreach (['foto_piala', 'foto_sertifikat'] as $field) {
            if ($prestasi->{$field}) {
                Storage::disk('public')->delete($prestasi->{$field});
            }
        }
        $prestasi->delete();

        return redirect()->route('portal.prestasi.index')->with('success', 'Data prestasi berhasil dihapus.');
    }

    /* ================= IMPORT (tetap ada, disesuaikan field baru) ================= */

    public function importForm()
    {
        return view('internal.prestasi.import');
    }

    public function importTemplate()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['nis', 'nama_prestasi', 'jenis', 'tingkat', 'penyelenggara', 'peringkat', 'tanggal (YYYY-MM-DD)', 'keterangan'], ';');
            fputcsv($out, ['2024001', 'Olimpiade Matematika', 'Akademik', 'Kecamatan', 'Dinas Pendidikan', 'Juara 1', '2025-04-20', 'Contoh baris data'], ';');
            fclose($out);
        }, 'template-import-prestasi.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:csv,txt|max:2048']);

        $tahunAjaranAktif = TahunAjaran::where('status', 'aktif')->first();
        if (! $tahunAjaranAktif) {
            return back()->with('error', 'Belum ada tahun ajaran aktif. Aktifkan dulu sebelum import.');
        }

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $header = fgetcsv($handle);
        if (isset($header[0])) {
            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        }

        $berhasil = 0;
        $gagal = [];
        $baris = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $baris++;
            if (count(array_filter($row)) === 0) continue;

            $data = array_combine(array_map('trim', $header), $row);
            $siswa = Siswa::where('nis', trim($data['nis'] ?? ''))->first();

            if (! $siswa) {
                $gagal[] = "Baris {$baris}: NIS '{$data['nis']}' tidak ditemukan.";
                continue;
            }
            if (empty($data['nama_prestasi']) || empty($data['jenis']) || empty($data['tingkat'])) {
                $gagal[] = "Baris {$baris}: nama_prestasi, jenis, dan tingkat wajib diisi.";
                continue;
            }
            if (! in_array($data['jenis'], self::JENIS)) {
                $gagal[] = "Baris {$baris}: jenis '{$data['jenis']}' tidak valid.";
                continue;
            }
            if (! in_array($data['tingkat'], self::TINGKAT)) {
                $gagal[] = "Baris {$baris}: tingkat '{$data['tingkat']}' tidak valid.";
                continue;
            }

            Prestasi::create([
                'siswa_id'        => $siswa->id,
                'kelas_id'        => $siswa->kelas_id,
                'nama_prestasi'   => $data['nama_prestasi'],
                'jenis'           => $data['jenis'],
                'tingkat'         => $data['tingkat'],
                'penyelenggara'   => $data['penyelenggara'] ?? null,
                'peringkat'       => $data['peringkat'] ?? null,
                'tanggal'         => ! empty($data['tanggal (YYYY-MM-DD)'] ?? $data['tanggal'] ?? null)
                                        ? ($data['tanggal (YYYY-MM-DD)'] ?? $data['tanggal']) : null,
                'tahun_ajaran_id' => $tahunAjaranAktif->id,
                'keterangan'      => $data['keterangan'] ?? null,
            ]);

            $berhasil++;
        }
        fclose($handle);

        $pesan = "{$berhasil} data prestasi berhasil diimpor.";
        if (! empty($gagal)) {
            $pesan .= ' ' . count($gagal) . ' baris gagal: ' . implode(' | ', array_slice($gagal, 0, 5));
        }

        return redirect()->route('portal.prestasi.index')->with($berhasil > 0 ? 'success' : 'error', $pesan);
    }

    /* ================= EXPORT (kolom bisa dipilih) ================= */

    public function export(Request $request)
    {
        $kolomDipilih = $request->input('kolom', ['nama_siswa', 'nama_lomba', 'tingkat', 'tahun', 'kelas', 'jenis', 'peringkat']);

        $query = Prestasi::with('siswa', 'kelas');
        if ($request->filled('jenis')) $query->where('jenis', $request->jenis);
        if ($request->filled('tingkat')) $query->where('tingkat', $request->tingkat);
        if ($request->filled('kelas_id')) $query->where('kelas_id', $request->kelas_id);

        $prestasi = $query->orderByDesc('tanggal')->get();

        $labelKolom = [
            'nama_siswa' => 'Nama Siswa', 'nama_lomba' => 'Nama Lomba', 'tingkat' => 'Tingkat', 'tahun' => 'Tahun',
            'keterangan' => 'Keterangan', 'kelas' => 'Kelas', 'jenis' => 'Jenis Prestasi', 'peringkat' => 'Peringkat',
        ];

        return response()->streamDownload(function () use ($prestasi, $kolomDipilih, $labelKolom) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, array_map(fn ($k) => $labelKolom[$k] ?? $k, $kolomDipilih), ';');

            foreach ($prestasi as $p) {
                $row = [];
                foreach ($kolomDipilih as $kolom) {
                    $row[] = match ($kolom) {
                        'nama_siswa'  => $p->siswa->nama_lengkap ?? '-',
                        'nama_lomba'  => $p->nama_prestasi,
                        'tingkat'     => $p->tingkat,
                        'tahun'       => optional($p->tanggal)->format('Y'),
                        'keterangan'  => $p->keterangan,
                        'kelas'       => $p->kelas ? Prestasi::keRomawi($p->kelas->tingkat) : '-',
                        'jenis'       => $p->jenis,
                        'peringkat'   => $p->peringkat,
                        default       => '',
                    };
                }
                fputcsv($out, $row, ';');
            }
            fclose($out);
        }, 'data-prestasi-siswa.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validated(Request $request, bool $wajibFoto = true): array
    {
        return $request->validate([
            'siswa_id'        => 'required|exists:siswa,id',
            'kelas_id'        => 'nullable|exists:kelas,id',
            'nama_prestasi'   => 'required|string|max:200',
            'jenis'           => 'required|in:' . implode(',', self::JENIS),
            'tingkat'         => 'required|in:' . implode(',', self::TINGKAT),
            'penyelenggara'   => 'nullable|string|max:150',
            'peringkat'       => 'required|in:' . implode(',', self::PERINGKAT),
            'tanggal'         => 'nullable|date',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'keterangan'      => 'nullable|string',
            'foto_piala'      => ($wajibFoto ? 'required_without:foto_sertifikat|nullable|' : 'nullable|') . 'image|mimes:jpeg,jpg,png|max:3072',
            'foto_sertifikat' => ($wajibFoto ? 'required_without:foto_piala|nullable|' : 'nullable|') . 'image|mimes:jpeg,jpg,png|max:3072',
        ], [
            'foto_piala.required_without'      => 'Minimal upload salah satu foto (Foto Murid + Piala atau Foto Sertifikat).',
            'foto_sertifikat.required_without' => 'Minimal upload salah satu foto (Foto Murid + Piala atau Foto Sertifikat).',
        ]);
    }

    private function simpanFoto(Request $request, ?Prestasi $prestasi = null): array
    {
        $paths = [];

        foreach (['foto_piala', 'foto_sertifikat'] as $field) {
            if ($request->hasFile($field)) {
                if ($prestasi && $prestasi->{$field}) {
                    Storage::disk('public')->delete($prestasi->{$field});
                }
                $paths[$field] = $request->file($field)->store('prestasi', 'public');
            }
        }

        return $paths;
    }
}
