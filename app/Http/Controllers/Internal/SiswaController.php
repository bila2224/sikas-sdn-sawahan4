<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\RiwayatKelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::with('kelas', 'waliMurid');

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->q . '%')
                  ->orWhere('nis', 'like', '%' . $request->q . '%')
                  ->orWhere('nisn', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        if ($request->filled('status')) {
            if ($request->status === 'tinggal_kelas') {
                $query->whereHas('riwayatKelas', function ($r) {
                    $r->where('status_naik', 'tinggal')
                      ->whereHas('tahunAjaran', fn ($t) => $t->where('status', 'aktif'));
                });
            } elseif ($request->status === 'aktif') {
                if (! $request->filled('mutasi')) {
                    $query->whereIn('status', ['aktif', 'mutasi_masuk']);
                }
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('mutasi')) {
            $query->where('status', $request->mutasi);
        }

        if ($request->filled('jk')) {
            $query->where('jenis_kelamin', $request->jk);
        }

        // ID siswa yang sedang tinggal kelas di tahun ajaran aktif — dipakai untuk kasih badge tambahan di tabel
        $idSiswaTinggalKelas = RiwayatKelas::where('status_naik', 'tinggal')
            ->whereHas('tahunAjaran', fn ($t) => $t->where('status', 'aktif'))
            ->pluck('siswa_id')->all();

        $totalSiswaAktif = Siswa::whereIn('status', ['aktif', 'mutasi_masuk'])->count();
        $totalKelas = Kelas::count();
        $totalPunyaWa = Siswa::whereIn('status', ['aktif', 'mutasi_masuk'])
            ->whereHas('waliMurid', fn ($w) => $w->whereNotNull('no_wa')->where('no_wa', '!=', ''))
            ->count();
        $totalTinggalKelas = RiwayatKelas::where('status_naik', 'tinggal')
            ->whereHas('tahunAjaran', fn ($t) => $t->where('status', 'aktif'))
            ->count();

        return view('internal.siswa_index', [
            'siswa'             => $query->orderBy('nama_lengkap')->paginate(15)->withQueryString(),
            'daftarKelas'       => Kelas::orderBy('tingkat')->orderBy('rombel')->get(),
            'totalAktif'        => $totalSiswaAktif,
            'siswaBaruTahunIni' => Siswa::whereIn('status', ['aktif', 'mutasi_masuk'])->whereYear('created_at', now()->year)->count(),
            'totalKelas'        => $totalKelas,
            'kelasRentang'      => $this->rentangKelas(),
            'totalPunyaWa'      => $totalPunyaWa,
            'totalBelumWa'      => max($totalSiswaAktif - $totalPunyaWa, 0),
            'totalTinggalKelas' => $totalTinggalKelas,
            'idSiswaTinggalKelas' => $idSiswaTinggalKelas,
        ]);
    }

    /**
     * Tab "Riwayat Kelas" — timeline perpindahan kelas tiap siswa dari tahun ke tahun.
     */
    public function riwayatKelas(Request $request)
    {
        $query = Siswa::with(['riwayatKelas' => function ($r) {
            $r->with('kelas.waliKelas', 'tahunAjaran')->orderByDesc('tahun_ajaran_id');
        }, 'kelas.waliKelas', 'kelas.tahunAjaran']);

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->q . '%')
                  ->orWhere('nis', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        return view('internal.siswa_riwayat_kelas', [
            'siswa'       => $query->orderBy('nama_lengkap')->paginate(10)->withQueryString(),
            'daftarKelas' => Kelas::orderBy('tingkat')->orderBy('rombel')->get(),
        ]);
    }

    private function rentangKelas(): string
    {
        $kelas = Kelas::orderBy('tingkat')->orderBy('rombel')->get();
        if ($kelas->isEmpty()) {
            return '-';
        }

        return 'Kelas ' . $kelas->first()->tingkat . $kelas->first()->rombel . '-' . $kelas->last()->tingkat . $kelas->last()->rombel;
    }

    public function create()
    {
        return view('internal.siswa_form', [
            'daftarKelas' => Kelas::orderBy('tingkat')->orderBy('rombel')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('siswa', 'public');
        }

        $siswa = Siswa::create($data);

        $this->simpanWaliUtama($request, $siswa);

        return redirect()->route('portal.siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa)
    {
        $siswa->load('kelas', 'waliMurid');

        return view('internal.siswa_show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        return view('internal.siswa_form', [
            'siswa'       => $siswa,
            'daftarKelas' => Kelas::orderBy('tingkat')->orderBy('rombel')->get(),
        ]);
    }

    public function update(Request $request, Siswa $siswa)
    {
        $data = $this->validated($request, $siswa->id);

        if ($request->hasFile('foto')) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $data['foto'] = $request->file('foto')->store('siswa', 'public');
        }

        $siswa->update($data);

        $this->simpanWaliUtama($request, $siswa);

        return redirect()->route('portal.siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Simpan/perbarui data wali murid "utama" langsung dari form Tambah/Edit Siswa
     * (sesuai mockup — 1 layar sekali simpan). Wali murid tambahan (lebih dari satu)
     * tetap bisa dikelola lewat halaman Detail Siswa.
     */
    private function simpanWaliUtama(Request $request, Siswa $siswa): void
    {
        // Kalau semua field wali murid dikosongkan, tidak usah bikin/ubah apa-apa
        $adaIsi = collect(['nama_wali', 'nik_wali', 'hubungan', 'no_telp', 'no_wa', 'pekerjaan', 'email'])
            ->contains(fn ($f) => filled($request->input($f)));

        if (! $adaIsi) {
            return;
        }

        $data = $request->validate([
            'nama_wali' => 'nullable|string|max:150',
            'nik_wali'  => 'nullable|string|max:20',
            'hubungan'  => 'nullable|in:Ayah,Ibu,Wali Lain',
            'no_telp'   => ['nullable', 'string', 'max:20', new \App\Rules\NomorHpIndonesia],
            'no_wa'     => ['nullable', 'string', 'max:20', new \App\Rules\NomorHpIndonesia],
            'pekerjaan' => 'nullable|string|max:100',
            'email'     => 'nullable|email|max:100',
        ]);

        $waliUtama = $siswa->waliMurid()->orderBy('id')->first();

        $payload = [
            'nama_wali' => $data['nama_wali'] ?? ($waliUtama->nama_wali ?? '-'),
            'nik'       => $data['nik_wali'] ?? null,
            'hubungan'  => $data['hubungan'] ?? ($waliUtama->hubungan ?? 'Wali Lain'),
            'no_telp'   => $data['no_telp'] ?? null,
            'no_wa'     => $data['no_wa'] ?? null,
            'pekerjaan' => $data['pekerjaan'] ?? null,
            'email'     => $data['email'] ?? null,
        ];

        if ($waliUtama) {
            $waliUtama->update($payload);
        } else {
            $siswa->waliMurid()->create($payload);
        }
    }

    public function destroy(Siswa $siswa)
    {
        if ($siswa->foto) {
            Storage::disk('public')->delete($siswa->foto);
        }
        $siswa->delete();

        return redirect()->route('portal.siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    /**
     * Export daftar siswa (sesuai filter yang lagi aktif) ke CSV.
     */
    public function export(Request $request)
    {
        $query = Siswa::with('kelas', 'waliMurid');

        if ($request->filled('q')) {
            $query->where('nama_lengkap', 'like', '%' . $request->q . '%');
        }
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        if ($request->filled('status')) {
            if ($request->status === 'aktif') {
                $query->whereIn('status', ['aktif', 'mutasi_masuk']);
            } else {
                $query->where('status', $request->status);
            }
        }

        $daftarSiswa = $query->orderBy('nama_lengkap')->get();

        return response()->streamDownload(function () use ($daftarSiswa) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['NIS', 'NISN', 'NIK', 'Nama Lengkap', 'Kelas', 'Jenis Kelamin', 'No. WA Wali', 'Status'], ';');

            foreach ($daftarSiswa as $s) {
                fputcsv($out, [
                    $s->nis,
                    $s->nisn,
                    $s->nik ?? '-',
                    $s->nama_lengkap,
                    $s->kelas ? $s->kelas->tingkat . $s->kelas->rombel : '-',
                    $s->jenis_kelamin,
                    optional($s->waliMurid->first())->no_wa ?? '-',
                    $this->labelStatus($s->status),
                ], ';');
            }
            fclose($out);
        }, 'data-siswa.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public static function labelStatus(string $status): string
    {
        return match ($status) {
            'aktif'          => 'Aktif',
            'mutasi_masuk'   => 'Mutasi Masuk',
            'mutasi_keluar'  => 'Mutasi Keluar',
            'lulus'          => 'Alumni',
            'nonaktif'       => 'Tidak Aktif',
            default          => ucfirst($status),
        };
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'nis'               => 'required|string|max:20|unique:siswa,nis' . ($ignoreId ? ",$ignoreId" : ''),
            'nisn'              => 'required|string|max:20|unique:siswa,nisn' . ($ignoreId ? ",$ignoreId" : ''),
            'nik'               => 'nullable|string|max:20',
            'nama_lengkap'      => 'required|string|max:150',
            'jenis_kelamin'     => 'required|in:L,P',
            'agama'             => 'nullable|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'tempat_lahir'      => 'nullable|string|max:100',
            'tanggal_lahir'     => 'nullable|date',
            'alamat'            => 'nullable|string',
            'kelas_id'          => 'nullable|exists:kelas,id',
            'status'            => 'required|in:aktif,mutasi_masuk,mutasi_keluar,lulus,nonaktif',
            'keterangan_mutasi' => 'nullable|string|max:255',
            'tanggal_mutasi'    => 'nullable|date',
            'sekolah_asal'      => 'nullable|string|max:150',
            'sekolah_tujuan'    => 'nullable|string|max:150',
            'foto'              => 'nullable|image|max:2048',
        ]);

        // 'foto' ditangani terpisah lewat Storage di store()/update(), jangan ikut disimpan sebagai path mentah
        unset($data['foto']);

        $data['is_mutasi'] = in_array($data['status'], ['mutasi_masuk', 'mutasi_keluar']);

        if (! $data['is_mutasi']) {
            // Bukan status mutasi → kosongkan semua field terkait mutasi
            $data['keterangan_mutasi'] = null;
            $data['tanggal_mutasi'] = null;
            $data['sekolah_asal'] = null;
            $data['sekolah_tujuan'] = null;
        } else {
            // Sesuai mockup: Sekolah Asal cuma relevan untuk Mutasi Masuk,
            // Sekolah Tujuan cuma relevan untuk Mutasi Keluar
            if ($data['status'] === 'mutasi_masuk') {
                $data['sekolah_tujuan'] = null;
            } else {
                $data['sekolah_asal'] = null;
            }
        }

        return $data;
    }
}
