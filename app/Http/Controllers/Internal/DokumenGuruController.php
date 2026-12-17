<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\DokumenGuru;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenGuruController extends Controller
{
    private const JENIS = ['SKP', 'P3K', 'SK', 'Kontrak Tahunan', 'Dokumen Lainnya'];

    /**
     * Admin/Kepala Sekolah: lihat & verifikasi dokumen SEMUA guru.
     * Guru Kelas/Guru Sarpras: lihat & kelola dokumen milik SENDIRI saja.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $user->role->nama_role === 'Admin';

        $query = DokumenGuru::with('guru', 'tahunAjaran');

        if (! $isAdmin) {
            abort_unless($user->guru, 404, 'Data kepegawaian Anda tidak ditemukan.');
            $query->where('guru_id', $user->guru->id);
        } else {
            if ($request->filled('guru_id')) {
                $query->where('guru_id', $request->guru_id);
            }
            if ($request->filled('q')) {
                $query->whereHas('guru', fn ($g) => $g->where('nama_lengkap', 'like', '%' . $request->q . '%'));
            }
        }

        if ($request->filled('jenis_dokumen')) {
            $query->where('jenis_dokumen', $request->jenis_dokumen);
        }

        if ($request->filled('status')) {
            $query->where('status_verifikasi', $request->status);
        }

        $semua = (clone $query);

        return view('internal.dokumen-guru.index', [
            'isAdmin'        => $isAdmin,
            'dokumen'        => $query->latest()->paginate(15)->withQueryString(),
            'daftarJenis'    => self::JENIS,
            'daftarGuru'     => $isAdmin ? \App\Models\Guru::orderBy('nama_lengkap')->get() : collect(),
            'totalMenunggu'  => (clone $semua)->where('status_verifikasi', 'menunggu')->count(),
            'totalTerverifikasi' => (clone $semua)->where('status_verifikasi', 'terverifikasi')->count(),
            'totalDitolak'   => (clone $semua)->where('status_verifikasi', 'ditolak')->count(),
        ]);
    }

    public function create()
    {
        return view('internal.dokumen-guru.form', [
            'daftarJenis'       => self::JENIS,
            'daftarTahunAjaran' => TahunAjaran::orderByDesc('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $guru = auth()->user()->guru;
        abort_unless($guru, 404, 'Data kepegawaian Anda tidak ditemukan.');

        $data = $request->validate([
            'jenis_dokumen'   => 'required|in:' . implode(',', self::JENIS),
            'nama_dokumen'    => 'nullable|string|max:150',
            'tahun_ajaran_id' => 'nullable|exists:tahun_ajaran,id',
            'file'            => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        $file = $request->file('file');
        $path = $file->store('dokumen-guru', 'public');

        DokumenGuru::create([
            'guru_id'         => $guru->id,
            'jenis_dokumen'   => $data['jenis_dokumen'],
            'nama_dokumen'    => $data['nama_dokumen'] ?? null,
            'tahun_ajaran_id' => $data['tahun_ajaran_id'] ?? null,
            'file_path'       => $path,
            'file_type'       => strtolower($file->getClientOriginalExtension()),
            'status_verifikasi' => 'menunggu',
        ]);

        $tujuan = auth()->user()->role->nama_role === 'Admin' ? 'portal.dokumen-guru.index' : 'portal.guru.dokumen';

        return redirect()->route($tujuan)->with('success', 'Dokumen berhasil diunggah, menunggu verifikasi admin.');
    }

    public function download(DokumenGuru $dokumenGuru)
    {
        $user = auth()->user();
        $isAdmin = $user->role->nama_role === 'Admin';

        if (! $isAdmin) {
            abort_unless($user->guru && $dokumenGuru->guru_id === $user->guru->id, 403);
        }

        abort_unless(Storage::disk('public')->exists($dokumenGuru->file_path), 404, 'Berkas tidak ditemukan.');

        $namaFile = $dokumenGuru->jenis_dokumen . ' - ' . ($dokumenGuru->guru->nama_lengkap ?? '') . '.' . $dokumenGuru->file_type;

        return Storage::disk('public')->download($dokumenGuru->file_path, $namaFile);
    }

    /**
     * Admin: verifikasi dokumen (setujui).
     */
    public function verifikasi(DokumenGuru $dokumenGuru)
    {
        abort_unless(auth()->user()->role->nama_role === 'Admin', 403);

        $dokumenGuru->update([
            'status_verifikasi'  => 'terverifikasi',
            'catatan_verifikasi' => null,
            'diverifikasi_oleh'  => auth()->id(),
            'tgl_verifikasi'     => now(),
        ]);

        return back()->with('success', 'Dokumen berhasil diverifikasi.');
    }

    /**
     * Admin: tolak dokumen dengan catatan alasan.
     */
    public function tolak(Request $request, DokumenGuru $dokumenGuru)
    {
        abort_unless(auth()->user()->role->nama_role === 'Admin', 403);

        $data = $request->validate([
            'catatan_verifikasi' => 'required|string|max:255',
        ]);

        $dokumenGuru->update([
            'status_verifikasi'  => 'ditolak',
            'catatan_verifikasi' => $data['catatan_verifikasi'],
            'diverifikasi_oleh'  => auth()->id(),
            'tgl_verifikasi'     => now(),
        ]);

        return back()->with('success', 'Dokumen ditolak, guru akan melihat catatannya.');
    }

    public function destroy(DokumenGuru $dokumenGuru)
    {
        $user = auth()->user();
        $isAdmin = $user->role->nama_role === 'Admin';

        if (! $isAdmin) {
            abort_unless($user->guru && $dokumenGuru->guru_id === $user->guru->id, 403);
        }

        if ($dokumenGuru->file_path) {
            Storage::disk('public')->delete($dokumenGuru->file_path);
        }
        $dokumenGuru->delete();

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }
}
