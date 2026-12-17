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
        $query = Siswa::with([
            'kelas.waliKelas',
            'kelas.tahunAjaran',
            'waliMurid',
            'riwayatKelas.kelas.waliKelas',
            'riwayatKelas.tahunAjaran',
            'riwayatKelas.pemroses',
        ]);

        [$sort, $dir] = $this->applyFiltersAndSorting($query, $request);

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
        $totalGamis = Siswa::whereIn('status', ['aktif', 'mutasi_masuk'])
            ->where('is_gamis', true)
            ->count();

        $tahunAjaranAktif = \App\Models\TahunAjaran::where('status', 'aktif')->first();
        $daftarKelas = Kelas::with('waliKelas')
            ->when($tahunAjaranAktif, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaranAktif->id))
            ->orderBy('tingkat')->orderBy('rombel')->get();
        $totalKelas = $daftarKelas->count();

        return view('internal.siswa_index', [
            'siswa'               => $query->paginate(15)->withQueryString(),
            'sort'                => $sort,
            'dir'                 => $dir,
            'daftarKelas'         => $daftarKelas,
            'totalAktif'          => $totalSiswaAktif,
            'siswaBaruTahunIni'   => Siswa::whereIn('status', ['aktif', 'mutasi_masuk'])->whereYear('created_at', now()->year)->count(),
            'totalKelas'          => $totalKelas,
            'kelasRentang'        => $this->rentangKelas(),
            'totalPunyaWa'        => $totalPunyaWa,
            'totalBelumWa'        => max($totalSiswaAktif - $totalPunyaWa, 0),
            'totalTinggalKelas'   => $totalTinggalKelas,
            'totalGamis'          => $totalGamis,
            'idSiswaTinggalKelas' => $idSiswaTinggalKelas,
        ]);
    }

    /**
     * Terapkan filter pencarian dan pengurutan ASC/DESC (berdasarkan kelas atau nama) pada query siswa.
     *
     * @return array{0: string, 1: string} [sort, dir]
     */
    private function applyFiltersAndSorting($query, Request $request): array
    {
        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('siswa.nama_lengkap', 'like', '%' . $request->q . '%')
                  ->orWhere('siswa.nis', 'like', '%' . $request->q . '%')
                  ->orWhere('siswa.nisn', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->filled('kelas_id')) {
            $query->where('siswa.kelas_id', $request->kelas_id);
        }

        if ($request->filled('status')) {
            if ($request->status === 'tinggal_kelas') {
                $query->whereHas('riwayatKelas', function ($r) {
                    $r->where('status_naik', 'tinggal')
                      ->whereHas('tahunAjaran', fn ($t) => $t->where('status', 'aktif'));
                });
            } elseif ($request->status === 'aktif') {
                if (! $request->filled('mutasi')) {
                    $query->whereIn('siswa.status', ['aktif', 'mutasi_masuk']);
                }
            } else {
                $query->where('siswa.status', $request->status);
            }
        }

        if ($request->filled('mutasi')) {
            $query->where('siswa.status', $request->mutasi);
        }

        if ($request->filled('gamis')) {
            if ($request->gamis === 'ya') {
                $query->where('siswa.is_gamis', true);
            } elseif ($request->gamis === 'tidak') {
                $query->where(function ($sub) {
                    $sub->where('siswa.is_gamis', false)->orWhereNull('siswa.is_gamis');
                });
            }
        }

        if ($request->filled('jk')) {
            $query->where('siswa.jenis_kelamin', $request->jk);
        }

        $sort = in_array($request->get('sort'), ['nama', 'kelas'], true)
            ? $request->get('sort')
            : 'kelas';
        $dir = $request->get('dir') === 'desc' ? 'desc' : 'asc';

        $query->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id')
              ->select('siswa.*');

        if ($sort === 'nama') {
            $query->orderByRaw('LOWER(siswa.nama_lengkap) ' . $dir)
                  ->orderByRaw('CASE WHEN kelas.tingkat IS NULL THEN 1 ELSE 0 END ASC')
                  ->orderBy('kelas.tingkat', 'asc')
                  ->orderBy('kelas.rombel', 'asc');
        } else {
            // Siswa tanpa kelas ditaruh di bawah agar urutan kelas tetap rapi baik ASC maupun DESC
            $query->orderByRaw('CASE WHEN kelas.tingkat IS NULL THEN 1 ELSE 0 END ASC')
                  ->orderBy('kelas.tingkat', $dir)
                  ->orderBy('kelas.rombel', $dir)
                  ->orderByRaw('LOWER(siswa.nama_lengkap) asc');
        }

        return [$sort, $dir];
    }

    /**
     * Susun payload timeline riwayat kelas untuk pop-up modal pada Daftar Siswa & Detail Siswa.
     */
    public static function riwayatModalData(Siswa $s): array
    {
        $warnaStatus = [
            'aktif'         => ['#e8f8f0', '#1a7a4a'],
            'mutasi_masuk'  => ['#e6f1fb', '#1a5276'],
            'mutasi_keluar' => ['#fef3e2', '#8a5a00'],
            'lulus'         => ['#fde8e8', '#8a1a1a'],
            'nonaktif'      => ['#f1f1f1', '#6b7280'],
        ][$s->status] ?? ['#f1f1f1', '#6b7280'];

        $statusStyles = [
            'naik'    => ['label' => 'Naik Kelas',    'bg' => '#e8f8f0', 'color' => '#1a7a4a', 'dot' => '#16a34a'],
            'tinggal' => ['label' => 'Tinggal Kelas', 'bg' => '#fde8e8', 'color' => '#8a1a1a', 'dot' => '#dc2626'],
            'lulus'   => ['label' => 'Lulus',         'bg' => '#e0f2fe', 'color' => '#0369a1', 'dot' => '#0284c7'],
            'masuk'   => ['label' => 'Mutasi Masuk',  'bg' => '#eef2ff', 'color' => '#3730a3', 'dot' => '#4f46e5'],
        ];

        $riwayatSorted = $s->riwayatKelas->sortByDesc(function ($r) {
            $taNama = $r->tahunAjaran?->nama ?? '';
            $tgl = $r->tgl_proses?->timestamp ?? 0;
            return sprintf('%s-%012d-%010d', $taNama, $tgl, $r->id);
        })->values();

        $timeline = [];
        $sedangAktif = in_array($s->status, ['aktif', 'mutasi_masuk'], true);
        $skipRiwayatId = null;

        if ($sedangAktif && $s->kelas) {
            $tinggalDiKelasAktif = $riwayatSorted->first(fn ($r) =>
                $r->kelas_id === $s->kelas_id
                && $r->tahun_ajaran_id === $s->kelas->tahun_ajaran_id
                && $r->status_naik === 'tinggal'
            );

            if ($tinggalDiKelasAktif) {
                $skipRiwayatId = $tinggalDiKelasAktif->id;
            }

            $taNama = $s->kelas->tahunAjaran?->nama;
            $timeline[] = [
                'periode'     => ($taNama ? "{$taNama} — " : '') . 'Sekarang',
                'kelas'       => 'Kelas ' . $s->kelas->tingkat . $s->kelas->rombel,
                'wali_kelas'  => $s->kelas->waliKelas?->nama_lengkap ?? '-',
                'badge'       => $tinggalDiKelasAktif ? 'Aktif · Tinggal Kelas' : 'Aktif',
                'badge_bg'    => $tinggalDiKelasAktif ? '#fde8e8' : '#e8f8f0',
                'badge_color' => $tinggalDiKelasAktif ? '#8a1a1a' : '#1a7a4a',
                'dot_color'   => $tinggalDiKelasAktif ? '#dc2626' : '#0288d1',
                'meta'        => null,
            ];
        }

        foreach ($riwayatSorted as $r) {
            if ($skipRiwayatId && $r->id === $skipRiwayatId) {
                continue;
            }

            $style = $statusStyles[$r->status_naik] ?? [
                'label' => ucfirst(str_replace('_', ' ', (string) $r->status_naik)),
                'bg'    => '#f1f5f9',
                'color' => '#475569',
                'dot'   => '#64748b',
            ];

            $taLabel = $r->tahunAjaran
                ? trim($r->tahunAjaran->nama . ($r->tahunAjaran->semester ? ' (' . $r->tahunAjaran->semester . ')' : ''))
                : '-';

            $metaParts = [];
            if ($r->tgl_proses) {
                $metaParts[] = 'Diproses ' . $r->tgl_proses->translatedFormat('d M Y');
            }
            if ($r->pemroses?->nama) {
                $metaParts[] = 'oleh ' . $r->pemroses->nama;
            }

            $timeline[] = [
                'periode'     => $taLabel,
                'kelas'       => $r->kelas ? ('Kelas ' . $r->kelas->tingkat . $r->kelas->rombel) : '-',
                'wali_kelas'  => $r->kelas?->waliKelas?->nama_lengkap ?? '-',
                'badge'       => $style['label'],
                'badge_bg'    => $style['bg'],
                'badge_color' => $style['color'],
                'dot_color'   => $style['dot'],
                'meta'        => $metaParts ? implode(' ', $metaParts) : null,
            ];
        }

        if (empty($timeline) && $s->kelas) {
            $taNama = $s->kelas->tahunAjaran?->nama ?? '-';
            $timeline[] = [
                'periode'     => $taNama,
                'kelas'       => 'Kelas ' . $s->kelas->tingkat . $s->kelas->rombel,
                'wali_kelas'  => $s->kelas->waliKelas?->nama_lengkap ?? '-',
                'badge'       => self::labelStatus($s->status),
                'badge_bg'    => $warnaStatus[0],
                'badge_color' => $warnaStatus[1],
                'dot_color'   => $warnaStatus[1],
                'meta'        => null,
            ];
        }

        return [
            'id'             => $s->id,
            'nama_lengkap'   => $s->nama_lengkap,
            'nis'            => $s->nis,
            'nisn'           => $s->nisn,
            'wali_murid'     => optional($s->waliMurid->first())->nama_wali ?? '-',
            'kelas_sekarang' => $s->kelas ? ($s->kelas->tingkat . $s->kelas->rombel) : '-',
            'status_label'   => self::labelStatus($s->status),
            'status_bg'      => $warnaStatus[0],
            'status_color'   => $warnaStatus[1],
            'detail_url'     => route('portal.siswa.show', $s->id),
            'timeline'       => $timeline,
        ];
    }

    private function rentangKelas(): string
    {
        $tahunAjaranAktif = \App\Models\TahunAjaran::where('status', 'aktif')->first();
        $kelas = Kelas::when($tahunAjaranAktif, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaranAktif->id))
            ->orderBy('tingkat')->orderBy('rombel')->get();
        if ($kelas->isEmpty()) {
            return '-';
        }

        return 'Kelas ' . $kelas->first()->tingkat . $kelas->first()->rombel . ' s/d ' . $kelas->last()->tingkat . $kelas->last()->rombel;
    }

    public function create(Request $request)
    {
        $user = auth()->user();
        $guru = $user ? $user->guru : null;
        $tahunAjaranAktif = \App\Models\TahunAjaran::where('status', 'aktif')->first();

        $kelasWaliLogin = null;
        if ($guru && $tahunAjaranAktif) {
            $kelasWaliLogin = Kelas::where('wali_kelas_id', $guru->id)
                ->where('tahun_ajaran_id', $tahunAjaranAktif->id)
                ->first();
        }

        $kelasDipilihId = $request->get('kelas_id') ?? ($kelasWaliLogin ? $kelasWaliLogin->id : null);

        return view('internal.siswa_form', [
            'daftarKelas' => Kelas::when($tahunAjaranAktif, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaranAktif->id))
                ->orderBy('tingkat')->orderBy('rombel')->get(),
            'kelasDipilihId' => $kelasDipilihId,
            'kelasWaliLogin' => $kelasWaliLogin,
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
        $siswa->load([
            'kelas.waliKelas',
            'kelas.tahunAjaran',
            'waliMurid',
            'riwayatKelas.kelas.waliKelas',
            'riwayatKelas.tahunAjaran',
            'riwayatKelas.pemroses',
        ]);

        return view('internal.siswa_show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        $tahunAjaranAktif = \App\Models\TahunAjaran::where('status', 'aktif')->first();
        return view('internal.siswa_form', [
            'siswa'       => $siswa,
            'daftarKelas' => Kelas::when($tahunAjaranAktif, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaranAktif->id))
                ->orderBy('tingkat')->orderBy('rombel')->get(),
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
        $this->applyFiltersAndSorting($query, $request);

        $daftarSiswa = $query->get();

        return response()->streamDownload(function () use ($daftarSiswa) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['NIS', 'NISN', 'NIK', 'Nama Lengkap', 'Kelas', 'Jenis Kelamin', 'No. WA Wali', 'Status', 'Bantuan GAMIS'], ';');

            foreach ($daftarSiswa as $s) {
                $wali = $s->waliMurid->first();
                fputcsv($out, [
                    $s->nis ? "\t" . $s->nis : '-',
                    $s->nisn ? "\t" . $s->nisn : '-',
                    $s->nik ? "\t" . $s->nik : '-',
                    $s->nama_lengkap,
                    $s->kelas ? $s->kelas->tingkat . $s->kelas->rombel : '-',
                    $s->jenis_kelamin,
                    ($wali && $wali->no_wa) ? "\t" . $wali->no_wa : '-',
                    $this->labelStatus($s->status),
                    $s->is_penerima_gamis ? 'Penerima GAMIS' : 'Bukan',
                ], ';');
            }
            fclose($out);
        }, 'data-siswa-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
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
            'is_gamis'          => 'nullable',
            'keterangan_mutasi' => 'nullable|string|max:255',
            'tanggal_mutasi'    => 'nullable|date',
            'sekolah_asal'      => 'nullable|string|max:150',
            'sekolah_tujuan'    => 'nullable|string|max:150',
            'foto'              => 'nullable|image|max:2048',
        ]);

        $data['is_gamis'] = $request->boolean('is_gamis');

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

    /* ================= IMPORT SISWA KOLEKTIF ================= */

    public function importForm(Request $request)
    {
        $tahunAjaranAktif = \App\Models\TahunAjaran::where('status', 'aktif')->first();
        $daftarKelas = Kelas::with('waliKelas')
            ->when($tahunAjaranAktif, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaranAktif->id))
            ->orderBy('tingkat')->orderBy('rombel')->get();

        $guruLogin = auth()->user()->guru;
        $kelasWaliLogin = $guruLogin ? $daftarKelas->firstWhere('wali_kelas_id', $guruLogin->id) : null;
        $kelasDipilihId = $request->integer('kelas_id') ?: ($kelasWaliLogin->id ?? ($daftarKelas->first()->id ?? null));

        return view('internal.siswa_import', [
            'daftarKelas'      => $daftarKelas,
            'tahunAjaranAktif' => $tahunAjaranAktif,
            'kelasWaliLogin'   => $kelasWaliLogin,
            'kelasDipilihId'   => $kelasDipilihId,
        ]);
    }

    public function importTemplate()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM agar rapi di Microsoft Excel

            // Header kolom lengkap sesuai struktur formulir Tambah Siswa
            fputcsv($out, [
                'nama_lengkap',
                'nis',
                'nisn',
                'nik_siswa',
                'tempat_lahir',
                'tanggal_lahir',
                'jenis_kelamin',
                'agama',
                'alamat_lengkap',
                'kelas',
                'status_siswa',
                'bantuan_gamis',
                'nama_wali',
                'nik_wali',
                'hubungan_wali',
                'no_telp_wali',
                'pekerjaan_wali',
                'email_wali',
                'no_wa_wali',
            ], ';');

            // Baris Contoh 1 (Sesuai contoh user: Ahmad Fauzi, Bapak Sucipto)
            fputcsv($out, [
                'Ahmad Fauzi',
                '2024001',
                '0123456789',
                '3578011201180001',
                'Surabaya',
                '2018-05-12',
                'L',
                'Islam',
                'Jl. Contoh No. 12, Sawahan, Surabaya',
                '1A',
                'aktif',
                'Ya',
                'Bapak Sucipto',
                '3578010101700001',
                'Ayah',
                '081234567801',
                'Wiraswasta',
                'sucipto@contoh.com',
                '081234567801',
            ], ';');

            // Baris Contoh 2
            fputcsv($out, [
                'Anindya Kirana Putri',
                '2024002',
                '0123456790',
                '3578015502180002',
                'Surabaya',
                '2018-02-15',
                'P',
                'Islam',
                'Jl. Sawahan Baru I No. 8, Surabaya',
                '1A',
                'aktif',
                'Tidak',
                'Ibu Nurul Hidayati',
                '3578014502750002',
                'Ibu',
                '081334567802',
                'PNS',
                'nurul@contoh.com',
                '081334567802',
            ], ';');

            // Baris Contoh 3
            fputcsv($out, [
                'Christian Alexander',
                '2024003',
                '0123456791',
                '3578012007180003',
                'Surabaya',
                '2018-07-20',
                'L',
                'Kristen',
                'Jl. Simo Sidomulyo No. 45, Surabaya',
                '1A',
                'aktif',
                'Tidak',
                'Bapak Hendrik Alexander',
                '3578012007720003',
                'Ayah',
                '081255678903',
                'Wiraswasta',
                'hendrik@contoh.com',
                '081255678903',
            ], ';');

            fclose($out);
        }, 'template-import-siswa-sdn-sawahan4.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

        public function importStore(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'file'     => 'required|file|max:5120',
        ]);

        $kelasDefault = Kelas::with('waliKelas')->findOrFail($request->kelas_id);
        $tahunAjaranAktif = \App\Models\TahunAjaran::where('status', 'aktif')->first();
        $daftarKelasAktif = Kelas::when($tahunAjaranAktif, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaranAktif->id))->get();

        try {
            $rows = $this->bacaBarisImport($request->file('file'));
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        if (count($rows) < 2) {
            return back()->with('error', 'File kosong atau hanya berisi baris header tanpa data siswa.');
        }

        // 1. Cari otomatis baris header di 10 baris pertama (aman jika Excel punya judul di atas)
        $cleanRowFn = function (array $row): array {
            return array_map(function ($h) {
                $h = strtolower(trim((string) $h));
                $h = str_replace(['*', '.', '(', ')', '/', '\\', ':', '-'], ' ', $h);
                $h = preg_replace('/\s+/', '_', trim($h));
                return trim($h, '_');
            }, $row);
        };

        $headerIndex = 0;
        $cleanHeaders = $cleanRowFn($rows[0]);
        $penandaHeader = ['nama_lengkap', 'nama_siswa', 'nama_peserta_didik', 'nama_murid', 'nama', 'nis', 'nipd', 'nisn'];

        foreach (array_slice($rows, 0, 10, true) as $idx => $r) {
            $kandidat = $cleanRowFn($r);
            if (count(array_intersect($kandidat, $penandaHeader)) > 0) {
                $headerIndex = $idx;
                $cleanHeaders = $kandidat;
                break;
            }
        }
        $rows = array_slice($rows, $headerIndex + 1);

        $berhasil = 0;
        $diperbarui = 0;
        $gagal = [];
        $baris = $headerIndex + 1;

        foreach ($rows as $row) {
            $baris++;
            $nonEmpty = array_filter($row, fn($v) => trim((string) $v) !== '');
            if (empty($nonEmpty)) {
                continue;
            }

            $data = [];
            foreach ($cleanHeaders as $idx => $key) {
                if ($key === '') continue;
                $val = isset($row[$idx]) ? trim((string) $row[$idx]) : '';
                $val = ltrim($val, "'\t");
                $data[$key] = trim($val);
            }

            // Exact match dulu, lalu fallback "contains" dengan pengecualian agar tidak tertukar
            $getVal = function (array $exactKeys, $default = null, array $contains = [], array $exclude = []) use ($data) {
                foreach ($exactKeys as $k) {
                    if (isset($data[$k]) && $data[$k] !== '' && $data[$k] !== '-') {
                        return $data[$k];
                    }
                }
                foreach ($contains as $needle) {
                    foreach ($data as $k => $v) {
                        if ($v === '' || $v === '-') continue;
                        if (! str_contains($k, $needle)) continue;
                        $skip = false;
                        foreach ($exclude as $ex) {
                            if (str_contains($k, $ex)) { $skip = true; break; }
                        }
                        if (! $skip) return $v;
                    }
                }
                return $default;
            };

            try {
                $nama = $getVal(['nama_lengkap', 'nama_siswa', 'nama_peserta_didik', 'peserta_didik', 'nama_murid', 'nama'], null, ['nama'], ['wali', 'ayah', 'ibu', 'ortu', 'sekolah']);
                if (empty($nama)) {
                    $gagal[] = "Baris {$baris}: Nama lengkap siswa kosong.";
                    continue;
                }

                $nis  = $getVal(['nis', 'nipd', 'nomor_induk', 'no_induk', 'nis_siswa']);
                $nisn = $getVal(['nisn', 'nisn_siswa']);
                $nik  = $getVal(['nik_siswa', 'nik'], null, ['nik'], ['wali', 'ayah', 'ibu', 'ortu']);

                $nis  = $nis  ? mb_substr(preg_replace('/\s+/', '', $nis), 0, 20)  : null;
                $nisn = $nisn ? mb_substr(preg_replace('/\s+/', '', $nisn), 0, 20) : null;
                $nik  = $nik  ? mb_substr(preg_replace('/\s+/', '', $nik), 0, 20)  : null;

                $siswaByNis  = $nis  ? Siswa::where('nis', $nis)->first()   : null;
                $siswaByNisn = $nisn ? Siswa::where('nisn', $nisn)->first() : null;

                if ($siswaByNis && $siswaByNisn && $siswaByNis->id !== $siswaByNisn->id) {
                    $gagal[] = "Baris {$baris} ({$nama}): Konflik NIS {$nis} & NISN {$nisn} milik siswa berbeda.";
                    continue;
                }

                $siswaExisting = $siswaByNis ?: $siswaByNisn;
                $isUpdate = (bool) $siswaExisting;

                if (! $nis) {
                    $nis = $siswaExisting ? $siswaExisting->nis : $this->buatKodeUnikSiswa('nis');
                }
                if (! $nisn) {
                    $nisn = $siswaExisting ? $siswaExisting->nisn : $this->buatKodeUnikSiswa('nisn');
                }

                // Tanggal Lahir
                $tglLahir = null;
                $tglRaw = $getVal(['tanggal_lahir', 'tgl_lahir', 'tgl_lhr'], null, ['lahir'], ['tempat', 'tmp', 'tmpt']);
                if (! empty($tglRaw)) {
                    if (is_numeric($tglRaw) && (float) $tglRaw > 20000 && (float) $tglRaw < 60000) {
                        $tglLahir = gmdate('Y-m-d', (int) round(((float) $tglRaw - 25569) * 86400));
                    } else {
                        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d', 'm/d/Y'] as $fmt) {
                            $d = \DateTime::createFromFormat($fmt, $tglRaw);
                            if ($d && $d->format($fmt) === $tglRaw) {
                                $tglLahir = $d->format('Y-m-d');
                                break;
                            }
                        }
                        if (! $tglLahir) {
                            try {
                                $tglLahir = \Illuminate\Support\Carbon::parse(str_replace('/', '-', $tglRaw))->toDateString();
                            } catch (\Throwable $e) {
                                $tglLahir = null;
                            }
                        }
                    }
                }

                $tempatLahir = mb_substr((string) $getVal(['tempat_lahir', 'tmp_lahir', 'tmpt_lahir'], 'Surabaya', ['tempat']), 0, 100);

                $jkRaw = strtoupper((string) $getVal(['jenis_kelamin', 'jk', 'j_k', 'l_p', 'lp', 'kelamin', 'gender'], 'L', ['kelamin']));
                $jk = (str_starts_with($jkRaw, 'P') || str_contains($jkRaw, 'PEREMPUAN') || str_contains($jkRaw, 'WANITA')) ? 'P' : 'L';

                $agamaRaw = ucfirst(strtolower((string) $getVal(['agama'], 'Islam', ['agama'])));
                $agama = in_array($agamaRaw, ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu']) ? $agamaRaw : 'Islam';

                $alamat = $getVal(['alamat_lengkap', 'alamat_siswa', 'alamat_rumah', 'alamat', 'domisili'], null, ['alamat']);

                // Penempatan kelas
                $targetKelasId = $kelasDefault->id;
                $kelasRaw = strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', (string) $getVal(['kelas', 'rombel', 'rombel_saat_ini', 'penempatan_kelas', 'kelas_rombel'], '', ['rombel'])));
                if ($kelasRaw !== '') {
                    $matched = $daftarKelasAktif->first(fn($k) => strtoupper($k->tingkat . $k->rombel) === $kelasRaw);
                    if ($matched) {
                        $targetKelasId = $matched->id;
                    }
                }

                // Status
                $statusRaw = strtolower((string) $getVal(['status_siswa', 'status'], 'aktif'));
                if (str_contains($statusRaw, 'mutasi') && str_contains($statusRaw, 'keluar')) {
                    $status = 'mutasi_keluar'; $isMutasi = true;
                } elseif (str_contains($statusRaw, 'mutasi')) {
                    $status = 'mutasi_masuk'; $isMutasi = true;
                } elseif (str_contains($statusRaw, 'lulus') || str_contains($statusRaw, 'alumni')) {
                    $status = 'lulus'; $isMutasi = false;
                } elseif (str_contains($statusRaw, 'tidak') || str_contains($statusRaw, 'nonaktif') || str_contains($statusRaw, 'non')) {
                    $status = 'nonaktif'; $isMutasi = false;
                } else {
                    $status = 'aktif'; $isMutasi = false;
                }

                $gamisRaw = strtolower((string) $getVal(['bantuan_gamis', 'gamis', 'penerima_gamis', 'status_gamis', 'mbr', 'kip', 'pip'], '', ['gamis']));
                $isGamis = in_array($gamisRaw, ['ya', '1', 'true', 'gamis', 'y', 'penerima', 'penerima gamis']);

                $payloadSiswa = [
                    'nis'           => $nis,
                    'nisn'          => $nisn,
                    'nik'           => $nik ?: ($siswaExisting->nik ?? null),
                    'nama_lengkap'  => mb_substr($nama, 0, 150),
                    'jenis_kelamin' => $jk,
                    'tempat_lahir'  => $tempatLahir,
                    'tanggal_lahir' => $tglLahir,
                    'agama'         => $agama,
                    'alamat'        => $alamat ?: ($siswaExisting->alamat ?? null),
                    'kelas_id'      => $targetKelasId,
                    'status'        => $status,
                    'is_mutasi'     => $isMutasi,
                    'is_gamis'      => ($gamisRaw !== '') ? $isGamis : ($siswaExisting->is_gamis ?? false),
                ];

                if ($siswaExisting) {
                    $siswaExisting->update($payloadSiswa);
                    $siswa = $siswaExisting;
                } else {
                    $siswa = Siswa::create($payloadSiswa);
                }

                // Data Wali Murid
                $namaWali  = $getVal(['nama_wali_murid', 'nama_wali', 'nama_ayah', 'nama_ibu', 'nama_ortu', 'orang_tua']);
                $nikWali   = $getVal(['nik_wali_murid', 'nik_wali', 'nik_ayah', 'nik_ibu', 'nik_ortu']);
                $noTelp    = $getVal(['no_telp_wali', 'no_telepon', 'no_telp', 'telepon', 'telp', 'no_hp', 'hp', 'hp_wali']);
                $noWa      = $getVal(['no_wa_wali', 'no_whatsapp_wali_murid', 'no_whatsapp_wali', 'no_whatsapp', 'no_wa', 'wa', 'no_hp', 'hp']);
                $pekerjaan = $getVal(['pekerjaan_wali', 'pekerjaan_ayah', 'pekerjaan_ibu', 'pekerjaan']);
                $email     = $getVal(['email_wali', 'email']);

                $hubunganRaw = strtolower((string) $getVal(['hubungan_wali', 'hubungan'], 'ayah'));
                $hubungan = (str_contains($hubunganRaw, 'ibu') || str_contains($hubunganRaw, 'mama'))
                    ? 'Ibu'
                    : ((str_contains($hubunganRaw, 'ayah') || str_contains($hubunganRaw, 'bapak')) ? 'Ayah' : 'Wali Lain');

                if ($namaWali || $noWa || $nikWali || $noTelp) {
                    \App\Models\WaliMurid::updateOrCreate(
                        ['siswa_id' => $siswa->id],
                        [
                            'nama_wali' => mb_substr($namaWali ?: ('Wali dari ' . $nama), 0, 150),
                            'nik'       => $nikWali ? mb_substr(preg_replace('/\s+/', '', $nikWali), 0, 20) : null,
                            'hubungan'  => $hubungan,
                            'no_telp'   => $noTelp ? mb_substr($noTelp, 0, 20) : null,
                            'no_wa'     => ($noWa ?: $noTelp) ? mb_substr($noWa ?: $noTelp, 0, 20) : null,
                            'pekerjaan' => $pekerjaan ? mb_substr($pekerjaan, 0, 100) : null,
                            'email'     => $email ? mb_substr($email, 0, 100) : null,
                        ]
                    );
                }

                $isUpdate ? $diperbarui++ : $berhasil++;
            } catch (\Throwable $e) {
                $gagal[] = "Baris {$baris}: " . $e->getMessage();
            }
        }

        if ($berhasil === 0 && $diperbarui === 0) {
            return back()
                ->with('error', 'Tidak ada data siswa yang berhasil diimport. Pastikan nama kolom sesuai template.')
                ->with('import_gagal', $gagal);
        }

        $pesan = "Import selesai! Berhasil menambah {$berhasil} siswa baru";
        if ($diperbarui > 0) $pesan .= " dan memperbarui {$diperbarui} siswa";
        $pesan .= '.';
        if (count($gagal) > 0) $pesan .= ' (' . count($gagal) . ' baris dilewati).';

        return redirect()->route('portal.siswa.index', ['kelas_id' => $kelasDefault->id])
            ->with('success', $pesan)
            ->with('import_gagal', $gagal);
    }
}
