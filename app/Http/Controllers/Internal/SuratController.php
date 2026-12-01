<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Konten;
use App\Models\Siswa;
use App\Models\Surat;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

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

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tgl_awal')) {
            $query->whereDate('tgl_surat', '>=', $request->tgl_awal);
        }
        if ($request->filled('tgl_akhir')) {
            $query->whereDate('tgl_surat', '<=', $request->tgl_akhir);
        }

        $daftarKategori = Konten::where('jenis', 'surat_template')->whereNotNull('kategori')->pluck('kategori')
            ->merge(Surat::whereNotNull('kategori')->pluck('kategori'))
            ->unique()->filter()->values()->sort();

        return view('internal.surat.index', [
            'surat'          => $query->latest('tgl_surat')->latest('id')->paginate(15)->withQueryString(),
            'daftarKategori' => $daftarKategori,
            'noSuratUsulan'  => $this->generateNomorSurat(),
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

        return Storage::disk('public')->download($surat->file_upload, $surat->no_surat . '.' . pathinfo($surat->file_upload, PATHINFO_EXTENSION));
    }

    /**
     * Export arsip surat (sesuai filter aktif) ke CSV.
     */
    public function export(Request $request)
    {
        $query = Surat::query();

        if ($request->filled('kategori')) $query->where('kategori', $request->kategori);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('tgl_awal')) $query->whereDate('tgl_surat', '>=', $request->tgl_awal);
        if ($request->filled('tgl_akhir')) $query->whereDate('tgl_surat', '<=', $request->tgl_akhir);
        if ($request->filled('q')) {
            $query->where(fn ($q) => $q->where('no_surat', 'like', '%' . $request->q . '%')->orWhere('perihal', 'like', '%' . $request->q . '%'));
        }

        $data = $query->orderByDesc('tgl_surat')->get();

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Nomor Surat', 'Kategori', 'Perihal', 'Ditujukan', 'Tanggal', 'Sumber', 'Status'], ';');

            foreach ($data as $s) {
                fputcsv($out, [
                    $s->no_surat, $s->kategori, $s->perihal, $s->ditujukan,
                    optional($s->tgl_surat)->format('Y-m-d'),
                    $s->sumber === 'upload' ? 'Upload Manual' : 'Generate Template',
                    ucfirst($s->status),
                ], ';');
            }
            fclose($out);
        }, 'arsip-surat.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * TAHAP 1 — pilih template surat yang akan dipakai (Tampilan Pembuatan Naskah).
     */
    public function pilihTemplate(Request $request)
    {
        $query = Konten::where('jenis', 'surat_template');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $semuaTemplate = Konten::where('jenis', 'surat_template')->get();
        $daftarKategori = $semuaTemplate->pluck('kategori')->filter()->unique()->sort()->values();
        $jumlahPerKategori = $semuaTemplate->groupBy('kategori')->map->count();

        return view('internal.surat.pilih-template', [
            'templates'         => $query->orderBy('kategori')->orderBy('judul')->get(),
            'daftarKategori'    => $daftarKategori,
            'jumlahPerKategori' => $jumlahPerKategori,
            'totalSemua'        => $semuaTemplate->count(),
            'kategoriDipilih'   => $request->kategori,
        ]);
    }

    /**
     * TAHAP 1 (alternatif) — mulai surat dari dokumen kosong, tanpa template.
     */
    public function buatKosongForm()
    {
        $virtualTemplate = new Konten([
            'id'       => null,
            'judul'    => 'Dokumen Kosong',
            'kategori' => 'Surat Dinas',
            'isi'      => '<p>Ketik isi surat atau naskah dinas di sini...</p>'
                . '<table style="width: 100%; margin-top: 36px; border-collapse: collapse;">'
                . '<tr><td style="width: 50%;"></td><td style="width: 50%; text-align: center; vertical-align: top;">'
                . '<p style="margin-bottom: 6px;">Surabaya, {{tanggal_surat}}</p>'
                . '<p style="margin-bottom: 4px;">Kepala Sekolah,</p>'
                . '{{ttd_kepsek}}'
                . '<p style="font-weight: 700; text-decoration: underline; margin-bottom: 2px;">{{nama_kepsek}}</p>'
                . '<p style="font-size: 10pt; color: #333;">NIP. {{nip_kepsek}}</p>'
                . '</td></tr></table>',
        ]);

        return $this->renderEditorView($virtualTemplate, null);
    }

    /**
     * TAHAP 2 & 3 — Form Naskah & Live WYSIWYG Document Editor (All-in-One E-Office).
     */
    public function buatForm(Konten $template)
    {
        abort_unless($template->jenis === 'surat_template', 404);

        return $this->renderEditorView($template, null);
    }

    /**
     * Buka lagi isi surat yang SUDAH diarsipkan buat diedit di Editor Naskah yang sama.
     */
    public function editIsiForm(Surat $surat)
    {
        abort_if($surat->sumber === 'upload', 404, 'Surat hasil upload manual tidak bisa diedit isinya di sini.');

        $templateId = $surat->isi_data['template_id'] ?? null;
        $template = $templateId ? Konten::find($templateId) : null;

        if (! $template) {
            $template = new Konten([
                'id'       => null,
                'judul'    => $surat->jenis_surat,
                'kategori' => $surat->kategori,
                'isi'      => $surat->isi_data['isi_final'] ?? '',
            ]);
        }

        return $this->renderEditorView($template, $surat);
    }

    /**
     * Helper merender view Editor Naskah Terpadu
     */
    private function renderEditorView(Konten $template, ?Surat $surat = null)
    {
        $kepalaSekolah = Guru::where('jabatan', 'like', '%Kepala Sekolah%')->first();
        $tahunAjaranAktif = TahunAjaran::where('status', 'aktif')->first();
        $daftarGuru = Guru::where('aktif', true)->orderBy('nama_lengkap')->get();
        $daftarSiswa = Siswa::with(['kelas', 'waliMurid'])->orderBy('nama_lengkap')->get();
        $noSuratUsulan = $surat ? $surat->no_surat : $this->generateNomorSurat();

        if (! $surat && $template->isi) {
            $tglSekarang = \Carbon\Carbon::now()->translatedFormat('d F Y');
            $namaKepsek = $kepalaSekolah->nama_lengkap ?? 'Dian Nurtjahjaning Pantjawati, M.Pd';
            $nipKepsek = $kepalaSekolah->nip ?? '196704021987032005';
            $tahunAjaran = $tahunAjaranAktif->tahun ?? (date('Y') . '/' . (date('Y') + 1));

            $ttdKepsekHtml = '<img src="/images/ttd-stempel-kepsek.png" alt="TTD dan Stempel Kepala Sekolah" height="72" style="height: 72px; width: auto; display: block; margin: 4px auto;">';

            $template->isi = str_replace([
                '{{nomor_surat}}',
                '{{tanggal_surat}}',
                '{{nama_kepsek}}',
                '{{nip_kepsek}}',
                '{{tahun_ajaran}}',
                '{{ttd_kepsek}}',
            ], [
                $noSuratUsulan,
                $tglSekarang,
                $namaKepsek,
                $nipKepsek,
                $tahunAjaran,
                $ttdKepsekHtml,
            ], $template->isi);
        }

        return view('internal.surat.buat', [
            'template'         => $template,
            'surat'            => $surat,
            'daftarSiswa'      => $daftarSiswa,
            'daftarGuru'       => $daftarGuru,
            'kepalaSekolah'    => $kepalaSekolah,
            'tahunAjaranAktif' => $tahunAjaranAktif,
            'noSuratUsulan'    => $noSuratUsulan,
            'fieldCustom'      => $this->ekstrakTokenCustom($template->isi ?? ''),
        ]);
    }

    /**
     * Cari semua token {{...}} di isi template yang bukan token baku.
     */
    private function ekstrakTokenCustom(string $isiTemplate): array
    {
        preg_match_all('/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/', $isiTemplate, $matches);
        $semuaToken = array_unique($matches[1] ?? []);

        $tokenTetap = array_map(
            fn ($k) => trim($k, '{} '),
            array_keys(SuratTemplateController::TOKEN)
        );

        return array_values(array_diff($semuaToken, $tokenTetap));
    }

    /**
     * Simpan naskah baru ke arsip (bisa draft atau terbit).
     */
    public function simpanArsip(Request $request)
    {
        $data = $request->validate([
            'template_id'      => 'nullable|exists:konten,id',
            'kategori'         => 'nullable|string|max:100',
            'no_surat'         => 'required|string|max:100|unique:surat,no_surat',
            'perihal'          => 'required|string|max:200',
            'ditujukan'        => 'nullable|string|max:150',
            'tgl_surat'        => 'required|date',
            'isi'              => 'required|string',
            'status'           => 'nullable|in:draft,terbit,arsip',
            'pihak_pertama'    => 'nullable|string|max:255',
            'pihak_kedua'      => 'nullable|string|max:255',
            'tembusan'         => 'nullable|string|max:500',
            'konseptor'        => 'nullable|string|max:255',
            'kode_klasifikasi' => 'nullable|string|max:100',
            'lampiran'         => 'nullable|string|max:255',
            'siswa_id'         => 'nullable|exists:siswa,id',
            'ukuran_kertas'    => 'nullable|string|in:A4,F4,LETTER,LEGAL',
            'kop_html'         => 'nullable|string',
            'tampilkan_kop'    => 'nullable',
        ]);

        $template = ! empty($data['template_id']) ? Konten::find($data['template_id']) : null;
        $status = $data['status'] ?? 'terbit';

        $surat = Surat::create([
            'no_surat'    => $data['no_surat'],
            'jenis_surat' => $template->judul ?? ($data['perihal'] ?? 'Surat'),
            'kategori'    => $data['kategori'] ?? optional($template)->kategori ?? 'Surat Dinas',
            'sumber'      => 'generate',
            'perihal'     => $data['perihal'],
            'tgl_surat'   => $data['tgl_surat'],
            'ditujukan'   => $data['ditujukan'] ?? ($data['pihak_kedua'] ?? null),
            'isi_data'    => [
                'isi_final'         => $data['isi'],
                'template_id'       => $data['template_id'] ?? null,
                'siswa_id'          => $data['siswa_id'] ?? null,
                'pihak_pertama'     => $data['pihak_pertama'] ?? null,
                'pihak_kedua'       => $data['pihak_kedua'] ?? null,
                'tembusan'          => $data['tembusan'] ?? null,
                'konseptor'         => $data['konseptor'] ?? null,
                'kode_klasifikasi'  => $data['kode_klasifikasi'] ?? null,
                'lampiran'          => $data['lampiran'] ?? null,
                'ukuran_kertas'     => $data['ukuran_kertas'] ?? ($template->ukuran_kertas ?? 'A4'),
                'kop_html'          => $data['kop_html'] ?? ($template->kop_html ?? null),
                'tampilkan_kop'     => $request->has('tampilkan_kop') ? filter_var($request->input('tampilkan_kop'), FILTER_VALIDATE_BOOLEAN) : true,
            ],
            'status'      => $status,
            'dibuat_oleh' => auth()->id(),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success'   => true,
                'message'   => $status === 'draft' ? 'Naskah berhasil disimpan sebagai Draft.' : 'Naskah berhasil diterbitkan ke Arsip.',
                'id'        => $surat->id,
                'cetak_url' => route('portal.surat.cetak', $surat->id),
                'index_url' => route('portal.surat.index'),
            ]);
        }

        return redirect()->route('portal.surat.cetak', $surat->id)->with('success', 'Naskah berhasil dibuat dan disimpan.');
    }

    /**
     * Perbarui naskah yang sudah tersimpan.
     */
    public function updateIsi(Request $request, Surat $surat)
    {
        abort_if($surat->sumber === 'upload', 404);

        $data = $request->validate([
            'isi'              => 'required|string',
            'no_surat'         => 'nullable|string|max:100|unique:surat,no_surat,' . $surat->id,
            'perihal'          => 'nullable|string|max:200',
            'tgl_surat'        => 'nullable|date',
            'ditujukan'        => 'nullable|string|max:150',
            'status'           => 'nullable|in:draft,terbit,arsip',
            'pihak_pertama'    => 'nullable|string|max:255',
            'pihak_kedua'      => 'nullable|string|max:255',
            'tembusan'         => 'nullable|string|max:500',
            'konseptor'        => 'nullable|string|max:255',
            'kode_klasifikasi' => 'nullable|string|max:100',
            'lampiran'         => 'nullable|string|max:255',
            'ukuran_kertas'    => 'nullable|string|in:A4,F4,LETTER,LEGAL',
            'kop_html'         => 'nullable|string',
            'tampilkan_kop'    => 'nullable',
        ]);

        $isiData = $surat->isi_data ?? [];
        $isiData['isi_final'] = $data['isi'];
        if (isset($data['pihak_pertama'])) $isiData['pihak_pertama'] = $data['pihak_pertama'];
        if (isset($data['pihak_kedua'])) $isiData['pihak_kedua'] = $data['pihak_kedua'];
        if (isset($data['tembusan'])) $isiData['tembusan'] = $data['tembusan'];
        if (isset($data['konseptor'])) $isiData['konseptor'] = $data['konseptor'];
        if (isset($data['kode_klasifikasi'])) $isiData['kode_klasifikasi'] = $data['kode_klasifikasi'];
        if (isset($data['lampiran'])) $isiData['lampiran'] = $data['lampiran'];
        if (isset($data['ukuran_kertas'])) $isiData['ukuran_kertas'] = $data['ukuran_kertas'];
        if ($request->has('kop_html')) $isiData['kop_html'] = $data['kop_html'];
        if ($request->has('tampilkan_kop')) $isiData['tampilkan_kop'] = filter_var($request->input('tampilkan_kop'), FILTER_VALIDATE_BOOLEAN);

        $updatePayload = ['isi_data' => $isiData];
        if (! empty($data['no_surat'])) $updatePayload['no_surat'] = $data['no_surat'];
        if (! empty($data['perihal'])) $updatePayload['perihal'] = $data['perihal'];
        if (! empty($data['tgl_surat'])) $updatePayload['tgl_surat'] = $data['tgl_surat'];
        if (isset($data['ditujukan'])) $updatePayload['ditujukan'] = $data['ditujukan'];
        if (! empty($data['status'])) $updatePayload['status'] = $data['status'];

        $surat->update($updatePayload);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success'   => true,
                'message'   => 'Naskah berhasil diperbarui.',
                'id'        => $surat->id,
                'cetak_url' => route('portal.surat.cetak', $surat->id),
                'index_url' => route('portal.surat.index'),
            ]);
        }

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
     * Download surat sebagai file Word (.doc) yang bisa dibuka & diedit di Microsoft Word (Dinamis).
     */
    public function downloadWord(Surat $surat)
    {
        $isi = str_replace('src="/images/', 'src="' . url('/images') . '/', $surat->isi_data['isi_final'] ?? '');
        $ukuranKertas = strtoupper($surat->isi_data['ukuran_kertas'] ?? 'A4');
        $tampilkanKop = $surat->isi_data['tampilkan_kop'] ?? true;
        $kopHtml = $surat->isi_data['kop_html'] ?? null;

        // Dimensi halaman Word standar
        $wordPageSize = match ($ukuranKertas) {
            'F4'     => '21.5cm 33.0cm',
            'LETTER' => '21.59cm 27.94cm',
            'LEGAL'  => '21.59cm 35.56cm',
            default  => '21.0cm 29.7cm',
        };

        // Render Kop Surat Dinamis jika diaktifkan
        $kopBagian = '';
        if ($tampilkanKop) {
            $logoKiriUrl = url('/images/kop-logo-surabaya.png');
            $logoKananUrl = url('/images/kop-logo-sekolah.png');

            if (! empty(trim($kopHtml))) {
                $kopProcessed = str_replace('src="/images/', 'src="' . url('/images') . '/', $kopHtml);
                $kopBagian = '<div class="kop-area" style="margin-bottom: 20px;">' . $kopProcessed . '</div>';
            } else {
                $kopBagian = <<<KOP
                <div class="kop-area" style="margin-bottom: 20px;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="width: 85px; text-align: center; vertical-align: middle;">
                                <img src="{$logoKiriUrl}" height="78" alt="Logo Surabaya" style="height: 78px; width: auto; display:block; margin: 0 auto;">
                            </td>
                            <td style="text-align: center; vertical-align: middle; padding: 0 8px;">
                                <div style="font-size: 13pt; font-weight: bold; text-transform: uppercase;">PEMERINTAH KOTA SURABAYA</div>
                                <div style="font-size: 13pt; font-weight: bold; text-transform: uppercase;">DINAS PENDIDIKAN</div>
                                <div style="font-size: 15pt; font-weight: bold; text-transform: uppercase; color: #0288d1;">SEKOLAH DASAR NEGERI SAWAHAN IV/343</div>
                                <div style="font-size: 9.5pt; font-family: Arial, sans-serif; margin-top: 3px;">JL. Kedung Anyar VII / 58 Telp. ( 031 ) 547 0382 SURABAYA 60251</div>
                                <div style="font-size: 9.5pt; font-family: Arial, sans-serif;">Email: sdn_sawahan4@yahoo.co.id &bull; Website: sdnsawahan4sby.sch.id</div>
                            </td>
                            <td style="width: 85px; text-align: center; vertical-align: middle;">
                                <img src="{$logoKananUrl}" height="78" alt="Logo SDN Sawahan IV/343" style="height: 78px; width: auto; display:block; margin: 0 auto;">
                            </td>
                        </tr>
                    </table>
                    <div style="height: 2px; background: #000; margin-top: 6px;"></div>
                    <div style="height: 1px; background: #000; margin-top: 2px;"></div>
                </div>
KOP;
            }
        }

        $html = <<<HTML
        <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">
        <head>
            <meta charset="utf-8">
            <title>{$surat->no_surat}</title>
            <style>
                @page Section1 {
                    size: {$wordPageSize};
                    margin: 2.0cm 2.0cm 2.0cm 2.0cm;
                    mso-header-margin: 36pt;
                    mso-footer-margin: 36pt;
                }
                div.Section1 {
                    page: Section1;
                }
                body {
                    font-family: 'Times New Roman', serif;
                    font-size: 12pt;
                    line-height: 1.6;
                    color: #000;
                }
                table {
                    border-collapse: collapse;
                }
            </style>
        </head>
        <body>
            <div class="Section1">
                {$kopBagian}
                <div class="isi-naskah">
                    {$isi}
                </div>
            </div>
        </body>
        </html>
        HTML;

        $namaFile = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $surat->no_surat) . '.doc';

        return response($html, 200, [
            'Content-Type'        => 'application/vnd.ms-word; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $namaFile . '"',
        ]);
    }

    public function destroy(Surat $surat)
    {
        if ($surat->file_upload) {
            Storage::disk('public')->delete($surat->file_upload);
        }
        $surat->delete();

        return redirect()->route('portal.surat.index')->with('success', 'Surat berhasil dihapus dari arsip.');
    }

    private function generateNomorSurat(): string
    {
        $tahun = now()->year;
        $prefix = '400.3.11.1/';
        $suffix = '/436.7.1.2.11.385/' . $tahun;

        $maxUrutan = 0;
        $nomorAda = Surat::where('no_surat', 'like', $prefix . '%' . $suffix)->pluck('no_surat');

        foreach ($nomorAda as $no) {
            if (preg_match('/^' . preg_quote($prefix, '/') . '(\d+)' . preg_quote($suffix, '/') . '$/', $no, $m)) {
                $angka = (int) $m[1];
                if ($angka > $maxUrutan) {
                    $maxUrutan = $angka;
                }
            }
        }

        $urutan = $maxUrutan + 1;

        do {
            $nomor = $prefix . str_pad($urutan, 3, '0', STR_PAD_LEFT) . $suffix;
            $urutan++;
        } while (Surat::where('no_surat', $nomor)->exists());

        return $nomor;
    }
}
