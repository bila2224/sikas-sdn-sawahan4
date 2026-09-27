<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Konten;
use App\Models\Siswa;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SuratController extends Controller
{
    /**
     * ARSIP — daftar seluruh surat yang pernah dibuat (baik hasil generate
     * dari template, maupun surat lama yang diupload manual).
     */
    public function index(Request $request)
    {
        $query = Surat::query();

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('no_surat', 'like', '%' . $request->q . '%')
                  ->orWhere('perihal', 'like', '%' . $request->q . '%')
                  ->orWhere('ditujukan', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('tgl_awal')) {
            $query->whereDate('tgl_surat', '>=', $request->tgl_awal);
        }
        if ($request->filled('tgl_akhir')) {
            $query->whereDate('tgl_surat', '<=', $request->tgl_akhir);
        }

        return view('internal.surat.index', [
            'surat'          => $query->latest('tgl_surat')->paginate(15)->withQueryString(),
            'daftarKategori' => Konten::where('jenis', 'surat_template')->whereNotNull('kategori')->distinct()->orderBy('kategori')->pluck('kategori'),
        ]);
    }

    /**
     * Upload surat lama (dibuat manual di luar sistem) supaya ikut diarsipkan.
     */
    public function storeUpload(Request $request)
    {
        $data = $request->validate([
            'kategori'   => 'required|string|max:100',
            'no_surat'   => 'required|string|max:100|unique:surat,no_surat',
            'tgl_surat'  => 'required|date',
            'perihal'    => 'required|string|max:200',
            'ditujukan'  => 'nullable|string|max:150',
            'file'       => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $path = $request->file('file')->store('surat-lama', 'public');

        Surat::create([
            'no_surat'    => $data['no_surat'],
            'jenis_surat' => $data['kategori'],
            'kategori'    => $data['kategori'],
            'sumber'      => 'upload',
            'perihal'     => $data['perihal'],
            'tgl_surat'   => $data['tgl_surat'],
            'ditujukan'   => $data['ditujukan'] ?? null,
            'file_upload' => $path,
            'status'      => 'terbit',
            'dibuat_oleh' => auth()->id(),
        ]);

        return redirect()->route('portal.surat.index')->with('success', 'Surat lama berhasil diarsipkan.');
    }

    /**
     * Download berkas surat lama yang diupload manual (bukan hasil generate template).
     */
    public function downloadUpload(Surat $surat)
    {
        abort_unless($surat->file_upload, 404);

        return \Illuminate\Support\Facades\Storage::disk('public')->download($surat->file_upload, $surat->no_surat . '.' . pathinfo($surat->file_upload, PATHINFO_EXTENSION));
    }

    /**
     * Export arsip surat (sesuai filter aktif) ke CSV.
     */
    public function export(Request $request)
    {
        $query = Surat::query();

        if ($request->filled('kategori')) $query->where('kategori', $request->kategori);
        if ($request->filled('tgl_awal')) $query->whereDate('tgl_surat', '>=', $request->tgl_awal);
        if ($request->filled('tgl_akhir')) $query->whereDate('tgl_surat', '<=', $request->tgl_akhir);
        if ($request->filled('q')) {
            $query->where(fn ($q) => $q->where('no_surat', 'like', '%' . $request->q . '%')->orWhere('perihal', 'like', '%' . $request->q . '%'));
        }

        $data = $query->orderByDesc('tgl_surat')->get();

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Nomor Surat', 'Kategori', 'Perihal', 'Ditujukan', 'Tanggal', 'Sumber'], ';');

            foreach ($data as $s) {
                fputcsv($out, [
                    $s->no_surat, $s->kategori, $s->perihal, $s->ditujukan,
                    optional($s->tgl_surat)->format('Y-m-d'),
                    $s->sumber === 'upload' ? 'Upload Manual' : 'Generate Template',
                ], ';');
            }
            fclose($out);
        }, 'arsip-surat.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * TAHAP 1 — pilih template surat yang akan dipakai, atau mulai dari dokumen kosong.
     */
    public function pilihTemplate()
    {
        return view('internal.surat.pilih-template', [
            'templates' => Konten::where('jenis', 'surat_template')->orderBy('judul')->get(),
        ]);
    }

    /**
     * TAHAP 1 (alternatif) — mulai surat dari dokumen kosong, tanpa template.
     * Field-nya lebih sederhana: gak perlu pilih siswa, kategori bebas ketik sendiri.
     */
    public function buatKosongForm()
    {
        return view('internal.surat.buat-kosong', [
            'daftarSiswa'    => Siswa::orderBy('nama_lengkap')->get(),
            'daftarKategori' => Konten::where('jenis', 'surat_template')->whereNotNull('kategori')->distinct()->orderBy('kategori')->pluck('kategori'),
            'noSuratUsulan'  => $this->generateNomorSurat(),
        ]);
    }

    /**
     * TAHAP 2 — form isi data surat. Field "tetap" (nama siswa, NIS, dst) otomatis
     * dari data siswa terpilih; field di luar itu (custom placeholder di template,
     * misal {{nama_lomba}}) otomatis jadi kolom isian tambahan.
     */
    public function buatForm(Konten $template)
    {
        abort_unless($template->jenis === 'surat_template', 404);

        return view('internal.surat.buat', [
            'template'      => $template,
            'daftarSiswa'   => Siswa::orderBy('nama_lengkap')->get(),
            'noSuratUsulan' => $this->generateNomorSurat(),
            'fieldCustom'   => $this->ekstrakTokenCustom($template->isi),
        ]);
    }

    /**
     * Cari semua token {{...}} di isi template, lalu kembalikan yang BUKAN
     * bagian dari token tetap (SuratTemplateController::TOKEN) — inilah yang
     * jadi field custom dinamis di form Buat Surat.
     */
    private function ekstrakTokenCustom(string $isiTemplate): array
    {
        preg_match_all('/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/', $isiTemplate, $matches);
        $semuaToken = array_unique($matches[1] ?? []);

        $tokenTetap = array_map(
            fn ($k) => trim($k, '{} '),
            array_keys(\App\Http\Controllers\Internal\SuratTemplateController::TOKEN)
        );

        return array_values(array_diff($semuaToken, $tokenTetap));
    }

    /**
     * TAHAP 3 — render isi awal (dari token template kalau lewat template, atau
     * kosong kalau mulai dari dokumen kosong), lalu tampilkan di editor rich-text
     * SUPAYA MASIH BISA DIEDIT MANUAL sebelum benar-benar disimpan ke arsip.
     * Sebelumnya isi langsung final & tersimpan begitu token diganti — sekarang
     * ada 1 langkah tambahan buat cek/tulis ulang isi surat dulu.
     */
    public function previewIsi(Request $request)
    {
        $data = $request->validate([
            'template_id' => 'nullable|exists:konten,id',
            'siswa_id'    => 'nullable|exists:siswa,id',
            'kategori'    => 'nullable|string|max:100',
            'no_surat'    => 'required|string|max:100|unique:surat,no_surat',
            'perihal'     => 'required|string|max:200',
            'ditujukan'   => 'nullable|string|max:150',
            'tgl_surat'   => 'required|date',
            'custom'      => 'nullable|array',
            'custom.*'    => 'nullable|string|max:500',
        ]);

        $siswa = ! empty($data['siswa_id']) ? Siswa::with('kelas', 'waliMurid')->find($data['siswa_id']) : null;
        $isiAwal = '';
        $judulSurat = $data['kategori'] ?? 'Surat';
        $kategori = $data['kategori'] ?? null;

        if (! empty($data['template_id'])) {
            $template = Konten::findOrFail($data['template_id']);
            $judulSurat = $template->judul;
            $kategori = $template->kategori;

            $kepalaSekolah = Guru::where('jabatan', 'like', '%Kepala Sekolah%')->first();
            $tahunAjaranAktif = \App\Models\TahunAjaran::where('status', 'aktif')->first();

            $tokenValue = [
                '{{nomor_surat}}'   => $data['no_surat'],
                '{{tanggal_surat}}' => Carbon::parse($data['tgl_surat'])->translatedFormat('d F Y'),
                '{{nama_siswa}}'    => $siswa->nama_lengkap ?? '-',
                '{{nis}}'           => $siswa->nis ?? '-',
                '{{nisn}}'          => $siswa->nisn ?? '-',
                '{{kelas}}'         => $siswa && $siswa->kelas ? $siswa->kelas->tingkat . $siswa->kelas->rombel : '-',
                '{{tempat_lahir}}'  => $siswa->tempat_lahir ?? '-',
                '{{tanggal_lahir}}' => $siswa && $siswa->tanggal_lahir ? $siswa->tanggal_lahir->translatedFormat('d F Y') : '-',
                '{{alamat}}'        => $siswa->alamat ?? '-',
                '{{nama_ortu}}'     => $siswa ? (optional($siswa->waliMurid->first())->nama_wali ?? '-') : '-',
                '{{tahun_ajaran}}'  => $tahunAjaranAktif->nama ?? '-',
                '{{nama_kepsek}}'   => $kepalaSekolah->nama_lengkap ?? '(Nama Kepala Sekolah)',
                '{{nip_kepsek}}'    => $kepalaSekolah->nip ?? '-',
            ];

            foreach ($data['custom'] ?? [] as $namaField => $nilai) {
                $tokenValue['{{' . $namaField . '}}'] = $nilai;
            }

            $isiAwal = strtr($template->isi, $tokenValue);
        }

        return view('internal.surat.edit-isi', [
            'isiAwal'    => $isiAwal,
            'judulSurat' => $judulSurat,
            'suratId'    => null,
            'meta'       => [
                'template_id' => $data['template_id'] ?? null,
                'siswa_id'    => $data['siswa_id'] ?? null,
                'kategori'    => $kategori,
                'no_surat'    => $data['no_surat'],
                'perihal'     => $data['perihal'],
                'ditujukan'   => $data['ditujukan'] ?? optional($siswa)->nama_lengkap,
                'tgl_surat'   => $data['tgl_surat'],
            ],
        ]);
    }

    /**
     * TAHAP 4 — benar-benar simpan ke arsip, sesudah isi dicek/diedit di editor.
     */
    public function simpanArsip(Request $request)
    {
        $data = $request->validate([
            'template_id' => 'nullable|exists:konten,id',
            'siswa_id'    => 'nullable|exists:siswa,id',
            'kategori'    => 'nullable|string|max:100',
            'no_surat'    => 'required|string|max:100|unique:surat,no_surat',
            'perihal'     => 'required|string|max:200',
            'ditujukan'   => 'nullable|string|max:150',
            'tgl_surat'   => 'required|date',
            'isi'         => 'required|string',
        ]);

        $template = ! empty($data['template_id']) ? Konten::find($data['template_id']) : null;

        $surat = Surat::create([
            'no_surat'    => $data['no_surat'],
            'jenis_surat' => $template->judul ?? ($data['kategori'] ?? 'Surat'),
            'kategori'    => $data['kategori'] ?? optional($template)->kategori,
            'sumber'      => 'generate',
            'perihal'     => $data['perihal'],
            'tgl_surat'   => $data['tgl_surat'],
            'ditujukan'   => $data['ditujukan'] ?? null,
            'isi_data'    => [
                'isi_final'   => $data['isi'],
                'template_id' => $data['template_id'] ?? null,
                'siswa_id'    => $data['siswa_id'] ?? null,
            ],
            'status'      => 'terbit',
            'dibuat_oleh' => auth()->id(),
        ]);

        return redirect()->route('portal.surat.cetak', $surat->id)->with('success', 'Surat berhasil dibuat dan diarsipkan.');
    }

    /**
     * Buka lagi isi surat yang SUDAH diarsipkan buat diedit (misal ada salah ketik).
     * Cuma untuk surat hasil generate — surat upload manual gak punya isi HTML.
     */
    public function editIsiForm(Surat $surat)
    {
        abort_if($surat->sumber === 'upload', 404, 'Surat hasil upload manual tidak bisa diedit isinya di sini — upload ulang filenya kalau perlu revisi.');

        return view('internal.surat.edit-isi', [
            'isiAwal'    => $surat->isi_data['isi_final'] ?? '',
            'judulSurat' => $surat->jenis_surat,
            'suratId'    => $surat->id,
            'meta'       => [
                'no_surat'  => $surat->no_surat,
                'perihal'   => $surat->perihal,
                'ditujukan' => $surat->ditujukan,
                'tgl_surat' => optional($surat->tgl_surat)->format('Y-m-d'),
            ],
        ]);
    }

    public function updateIsi(Request $request, Surat $surat)
    {
        abort_if($surat->sumber === 'upload', 404);

        $data = $request->validate(['isi' => 'required|string']);

        $isiData = $surat->isi_data ?? [];
        $isiData['isi_final'] = $data['isi'];
        $surat->update(['isi_data' => $isiData]);

        return redirect()->route('portal.surat.cetak', $surat->id)->with('success', 'Isi surat berhasil diperbarui.');
    }

    /**
     * Tampilan surat siap cetak (print-friendly, tombol cetak = window.print()).
     */
    public function cetak(Surat $surat)
    {
        return view('internal.surat.cetak', ['surat' => $surat]);
    }

    /**
     * Download surat sebagai file Word (.doc) yang bisa dibuka & diedit di Microsoft Word.
     * Memakai trik HTML-in-.doc (didukung Word sejak lama) — tidak butuh package composer tambahan.
     */
    public function downloadWord(Surat $surat)
    {
        $isi = $surat->isi_data['isi_final'] ?? '';

        $html = <<<HTML
        <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">
        <head><meta charset="utf-8">
        <style>
            body { font-family: 'Times New Roman', serif; font-size: 13pt; line-height: 1.6; }
            .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
            .kop h2 { margin: 0; font-size: 15pt; }
            .kop p { margin: 2px 0 0; font-size: 10pt; }
            .judul { text-align: center; margin-bottom: 20px; }
            .judul h3 { margin: 0; text-decoration: underline; font-size: 12pt; }
        </style>
        </head>
        <body>
            <div class="kop">
                <h2>SEKOLAH DASAR NEGERI SAWAHAN 4 SURABAYA</h2>
                <p>Jl. Kedung Anyar VII/58, Kec. Sawahan, Kota Surabaya, Jawa Timur 60252 — Telp. 031-5470382</p>
            </div>
            <div class="judul">
                <h3>{$surat->jenis_surat}</h3>
                <p>Nomor: {$surat->no_surat}</p>
            </div>
            <div>{$isi}</div>
        </body>
        </html>
        HTML;

        $namaFile = str_replace('/', '-', $surat->no_surat) . '.doc';

        return response($html, 200, [
            'Content-Type'        => 'application/vnd.ms-word; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $namaFile . '"',
        ]);
    }

    public function destroy(Surat $surat)
    {
        $surat->delete();

        return redirect()->route('portal.surat.index')->with('success', 'Surat berhasil dihapus dari arsip.');
    }

    private function generateNomorSurat(): string
    {
        $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][now()->month - 1];
        $urutan = Surat::whereYear('tgl_surat', now()->year)->count() + 1;

        return str_pad($urutan, 3, '0', STR_PAD_LEFT) . '/421.2/SDN.SW4-VI/' . $bulanRomawi . '/' . now()->year;
    }
}
