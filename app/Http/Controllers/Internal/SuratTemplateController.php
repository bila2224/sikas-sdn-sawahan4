<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Konten;
use Illuminate\Http\Request;
use ZipArchive;

class SuratTemplateController extends Controller
{
    public const TOKEN = [
        '{{nomor_surat}}'   => 'Nomor surat (dibuat otomatis)',
        '{{tanggal_surat}}' => 'Tanggal surat dibuat',
        '{{nama_siswa}}'    => 'Nama lengkap siswa',
        '{{nis}}'           => 'NIS siswa',
        '{{nisn}}'          => 'NISN siswa',
        '{{kelas}}'         => 'Kelas siswa (contoh: 4A)',
        '{{tempat_lahir}}'  => 'Tempat lahir siswa',
        '{{tanggal_lahir}}' => 'Tanggal lahir siswa',
        '{{alamat}}'        => 'Alamat siswa',
        '{{nama_ortu}}'     => 'Nama wali murid (yang pertama tercatat)',
        '{{tahun_ajaran}}'  => 'Tahun ajaran aktif',
        '{{nama_kepsek}}'   => 'Nama Kepala Sekolah',
        '{{nip_kepsek}}'    => 'NIP Kepala Sekolah',
    ];

    /**
     * Daftar kategori surat yang sudah pernah dipakai, dipakai buat kartu filter
     * di halaman index dan dropdown/datalist di form.
     */
    private function daftarKategori()
    {
        return Konten::where('jenis', 'surat_template')
            ->select('kategori')->whereNotNull('kategori')->distinct()
            ->orderBy('kategori')->pluck('kategori');
    }

    public function index(Request $request)
    {
        $query = Konten::where('jenis', 'surat_template');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $semuaTemplate = Konten::where('jenis', 'surat_template')->get();
        $jumlahPerKategori = $semuaTemplate->groupBy('kategori')->map->count();

        return view('internal.surat-template.index', [
            'templates'         => $query->orderBy('judul')->get(),
            'daftarKategori'    => $this->daftarKategori(),
            'jumlahPerKategori' => $jumlahPerKategori,
            'totalSemua'        => $semuaTemplate->count(),
            'kategoriDipilih'   => $request->kategori,
        ]);
    }

    public function create()
    {
        return view('internal.surat-template.form', [
            'token'          => self::TOKEN,
            'daftarKategori' => $this->daftarKategori(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'         => 'required|string|max:150|unique:konten,judul',
            'kategori'      => 'required|string|max:100',
            'ukuran_kertas' => 'nullable|string|in:A4,F4,LETTER,LEGAL',
            'kop_html'      => 'nullable|string',
            'isi'           => 'required|string',
            'file_docx'     => 'nullable|file|mimes:docx|max:5120',
        ]);

        $data['ukuran_kertas'] = $data['ukuran_kertas'] ?? 'A4';

        if ($request->hasFile('file_docx')) {
            $data['isi'] = $this->ekstrakTeksDocx($request->file('file_docx'));

            return redirect()->route('portal.surat-template.create')
                ->withInput(['judul' => $data['judul'], 'kategori' => $data['kategori'], 'ukuran_kertas' => $data['ukuran_kertas'], 'kop_html' => $data['kop_html'] ?? null, 'isi' => $data['isi']])
                ->with('info', 'Isi dokumen Word berhasil diekstrak ke editor di bawah. Cek & sunting dulu, lalu klik "Simpan Template".');
        }

        unset($data['file_docx']);

        Konten::create($data + [
            'jenis'       => 'surat_template',
            'published'   => true,
            'dibuat_oleh' => auth()->id(),
        ]);

        return redirect()->route('portal.surat-template.index')->with('success', 'Template surat berhasil ditambahkan.');
    }

    public function edit(Konten $suratTemplate)
    {
        abort_unless($suratTemplate->jenis === 'surat_template', 404);

        return view('internal.surat-template.form', [
            'template'       => $suratTemplate,
            'token'          => self::TOKEN,
            'daftarKategori' => $this->daftarKategori(),
        ]);
    }

    public function update(Request $request, Konten $suratTemplate)
    {
        abort_unless($suratTemplate->jenis === 'surat_template', 404);

        $data = $request->validate([
            'judul'         => 'required|string|max:150|unique:konten,judul,' . $suratTemplate->id,
            'kategori'      => 'required|string|max:100',
            'ukuran_kertas' => 'nullable|string|in:A4,F4,LETTER,LEGAL',
            'kop_html'      => 'nullable|string',
            'isi'           => 'required|string',
            'file_docx'     => 'nullable|file|mimes:docx|max:5120',
        ]);

        $data['ukuran_kertas'] = $data['ukuran_kertas'] ?? 'A4';

        if ($request->hasFile('file_docx')) {
            $data['isi'] = $this->ekstrakTeksDocx($request->file('file_docx'));

            return redirect()->route('portal.surat-template.edit', $suratTemplate->id)
                ->withInput(['judul' => $data['judul'], 'kategori' => $data['kategori'], 'ukuran_kertas' => $data['ukuran_kertas'], 'kop_html' => $data['kop_html'] ?? null, 'isi' => $data['isi']])
                ->with('info', 'Isi dokumen Word berhasil diekstrak ke editor di bawah. Cek & sunting dulu, lalu klik "Simpan Template".');
        }

        unset($data['file_docx']);
        $suratTemplate->update($data);

        return redirect()->route('portal.surat-template.index')->with('success', 'Template surat berhasil diperbarui.');
    }

    public function destroy(Konten $suratTemplate)
    {
        abort_unless($suratTemplate->jenis === 'surat_template', 404);
        $suratTemplate->delete();

        return redirect()->route('portal.surat-template.index')->with('success', 'Template surat berhasil dihapus.');
    }

    /**
     * Download isi template (masih dengan token {{...}} belum terisi) sebagai file Word.
     */
    public function downloadDocx(Konten $suratTemplate)
    {
        abort_unless($suratTemplate->jenis === 'surat_template', 404);

        $html = '<html><head><meta charset="utf-8"></head><body style="font-family:Calibri,Arial,sans-serif;font-size:12pt">'
              . $suratTemplate->isi . '</body></html>';

        $namaFile = str_replace(['/', '\\'], '-', $suratTemplate->judul) . '.doc';

        return response($html, 200, [
            'Content-Type'        => 'application/vnd.ms-word; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $namaFile . '"',
        ]);
    }

    /**
     * Ekstrak teks polos dari file .docx yang diupload (docx = file zip berisi XML).
     * Tidak butuh package composer tambahan — cukup ZipArchive bawaan PHP.
     */
    private function ekstrakTeksDocx($file): string
    {
        $zip = new ZipArchive;
        if ($zip->open($file->getRealPath()) !== true) {
            return '';
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        if (! $xml) {
            return '';
        }

        // Ganti akhir paragraf (</w:p>) jadi baris baru sebelum tag-nya dibuang,
        // supaya strukturnya gak numpuk jadi satu baris panjang.
        $xml = str_replace('</w:p>', "</w:p>\n", $xml);
        $teksPolos = html_entity_decode(preg_replace('/<[^>]+>/', '', $xml));

        // escape dulu (biar karakter <, >, & dari isi dokumen asli gak dikira tag HTML),
        // baru ubah baris baru jadi <br> — hasilnya string HTML yang aman ditaruh di editor.
        return nl2br(e(trim($teksPolos)));
    }
}
