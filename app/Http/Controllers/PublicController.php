<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Guru;
use App\Models\Konten;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $hero = Konten::where('jenis', 'beranda')->whereIn('kategori', ['hero_badge', 'hero_judul', 'hero_deskripsi'])
                    ->get()->keyBy('kategori');
        $profilDeskripsi = Konten::where('jenis', 'profil')->where('kategori', 'profil_deskripsi')->first();
        $profilVisi = Konten::where('jenis', 'profil')->where('kategori', 'profil_visi')->first();
        $profilMisiRaw = Konten::where('jenis', 'profil')->where('kategori', 'profil_misi')->first();

        $misiDefault = [
            'Meningkatkan kompetensi peserta didik sesuai standar kompetensi lulusan dan berkarakter profil pelajar Pancasila.',
            'Meningkatkan kompetensi SDM sesuai era revolusi industri.',
            'Mempererat kerja sama dengan dunia usaha untuk meningkatkan daya saing.',
            'Melaksanakan manajemen sekolah yang adaptif, akuntabel, dan transparan.',
            'Mewujudkan sekolah yang menyenangkan dan berwawasan lingkungan.',
        ];

        return view('public.home', [
            'totalSiswa'    => Siswa::whereIn('status', ['aktif', 'mutasi_masuk'])->count(),
            'totalGuru'     => Guru::where('aktif', true)->count(),
            'heroBadge'     => $hero['hero_badge']->isi ?? '🏫 SDN Sawahan 4 — Akreditasi A · NPSN 20553954',
            'heroJudul'     => $hero['hero_judul']->isi ?? 'Sekolah Berprestasi Kebanggaan Kota Surabaya',
            'heroDeskripsi' => $hero['hero_deskripsi']->isi ?? 'SD Negeri Sawahan 4 berdiri sejak 1970, mendidik ribuan siswa dengan tenaga pengajar profesional di Kec. Sawahan, Surabaya.',
            'profil'        => (object) ['isi' => $profilDeskripsi->isi ?? null],
            'visi'          => $profilVisi->isi ?? 'Terwujudnya peserta didik SDN Sawahan 4 yang berkarakter, berprestasi, dan berwawasan lingkungan',
            'misi'          => $profilMisiRaw ? array_filter(explode("\n", str_replace("\r", '', $profilMisiRaw->isi))) : $misiDefault,
            'beritaTerbaru' => Konten::where('jenis', 'berita')->where('published', true)
                                ->latest()->limit(4)->get(),
            'alumniTerbaru' => Alumni::where('tampil_publik', true)->with('siswa.ijazah')
                                ->orderByDesc('angkatan')->latest()->limit(8)->get(),
        ]);
    }

    /**
     * Ubah berbagai format link YouTube (watch?v=, youtu.be/, sudah embed) jadi
     * satu bentuk embed URL yang aman dipakai di <iframe>.
     */
    private function ubahKeEmbedYoutube(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/))([a-zA-Z0-9_-]{6,})/', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }

        return null; // format tidak dikenali, jangan render iframe sembarangan
    }

    public function profil()
    {
        $deskripsi = Konten::where('jenis', 'profil')->where('kategori', 'profil_deskripsi')->first();
        $visi = Konten::where('jenis', 'profil')->where('kategori', 'profil_visi')->first();
        $misiRaw = Konten::where('jenis', 'profil')->where('kategori', 'profil_misi')->first();
        $profilVideo = Konten::where('jenis', 'profil')->where('kategori', 'profil_video_url')->first();

        $misiDefault = [
            'Meningkatkan kompetensi peserta didik sesuai standar kompetensi lulusan dan berkarakter profil pelajar Pancasila.',
            'Meningkatkan kompetensi SDM sesuai era revolusi industri.',
            'Mempererat kerja sama dengan dunia usaha untuk meningkatkan daya saing.',
            'Melaksanakan manajemen sekolah yang adaptif, akuntabel, dan transparan.',
            'Mewujudkan sekolah yang menyenangkan dan berwawasan lingkungan.',
        ];

        return view('public.profil', [
            'profil'        => (object) ['isi' => $deskripsi->isi ?? null],
            'visi'          => $visi->isi ?? 'Terwujudnya peserta didik SDN Sawahan 4 yang berkarakter, berprestasi, dan berwawasan lingkungan',
            'misi'          => $misiRaw ? array_filter(explode("\n", str_replace("\r", '', $misiRaw->isi))) : $misiDefault,
            'videoEmbedUrl' => $this->ubahKeEmbedYoutube($profilVideo->isi ?? null),
        ]);
    }

    public function guruIndex(Request $request)
    {
        $query = Guru::where('aktif', true)->where('tampil_di_website', true);

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->q . '%')
                  ->orWhere('nip', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status_kepegawaian', $request->status);
        }

        return view('public.guru_index', [
            'guru' => $query->orderBy('nama_lengkap')->paginate(8)->withQueryString(),
        ]);
    }

    public function beritaIndex(Request $request)
    {
        $query = Konten::where('jenis', 'berita')->where('published', true);

        if ($request->filled('q')) {
            $query->where('judul', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $kategoriCounts = Konten::where('jenis', 'berita')->where('published', true)
            ->selectRaw('kategori, count(*) as jumlah')
            ->groupBy('kategori')->pluck('jumlah', 'kategori');

        return view('public.berita_index', [
            'berita'         => $query->latest()->paginate(4)->withQueryString(),
            'kategoriCounts' => $kategoriCounts,
        ]);
    }

    public function beritaShow(string $slug)
    {
        $berita = Konten::where('jenis', 'berita')->where('slug', $slug)
                    ->where('published', true)->firstOrFail();

        return view('public.berita_show', ['berita' => $berita]);
    }

    public function alumniIndex(Request $request)
    {
        $query = Alumni::where('tampil_publik', true)->with('siswa.ijazah');

        if ($request->filled('q')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->q . '%')
                  ->orWhere('nisn', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->filled('angkatan')) {
            $query->where('angkatan', $request->angkatan);
        }

        return view('public.alumni_index', [
            'alumni'         => $query->latest()->paginate(6)->withQueryString(),
            'daftarAngkatan' => Alumni::select('angkatan')->distinct()->orderByDesc('angkatan')->pluck('angkatan'),
        ]);
    }

    public function ijazahPreview(Alumni $alumni)
    {
        abort_unless($alumni->tampil_publik, 404, 'Data alumni tidak dipublikasikan.');
        $ijazah = optional($alumni->siswa)->ijazah;
        abort_unless($ijazah && \Illuminate\Support\Facades\Storage::disk('public')->exists($ijazah->file_scan), 404, 'Berkas pindaian ijazah tidak ditemukan.');

        $mime = match ($ijazah->file_type) {
            'pdf'         => 'application/pdf',
            'jpg', 'jpeg' => 'image/jpeg',
            'png'         => 'image/png',
            default       => 'application/octet-stream',
        };

        return response(\Illuminate\Support\Facades\Storage::disk('public')->get($ijazah->file_scan), 200, [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'inline; filename="ijazah-' . ($alumni->siswa->nis ?? $alumni->id) . '.' . $ijazah->file_type . '"',
        ]);
    }
}
