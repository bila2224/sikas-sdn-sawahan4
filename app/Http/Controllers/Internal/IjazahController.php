<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Ijazah;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class IjazahController extends Controller
{
    /**
     * Daftar siswa kelas 6 (masih aktif ATAU sudah lulus di angkatan terkait)
     * beserta status pindaian ijazah, difilter per angkatan (tahun ajaran) & rombel kelas.
     */
    public function index(Request $request)
    {
        $daftarTahunAjaran = TahunAjaran::orderByDesc('nama')->get();
        $tahunAjaranAktif = $daftarTahunAjaran->firstWhere('status', 'aktif') ?? $daftarTahunAjaran->first();
        $tahunAjaranId = $request->integer('angkatan') ?: optional($tahunAjaranAktif)->id;
        $tahunAjaranTerpilih = $daftarTahunAjaran->firstWhere('id', $tahunAjaranId);
        $angkatanTahun = $tahunAjaranTerpilih ? (int) substr($tahunAjaranTerpilih->nama, -4) : null;

        $daftarRombel = $tahunAjaranTerpilih
            ? Kelas::where('tahun_ajaran_id', $tahunAjaranTerpilih->id)->where('tingkat', 6)->orderBy('rombel')->pluck('rombel')
            : collect();

        $query = Siswa::with('ijazah', 'alumni', 'kelas')
            ->where(function ($q) use ($tahunAjaranTerpilih, $angkatanTahun) {
                $q->when($tahunAjaranTerpilih, function ($q2) use ($tahunAjaranTerpilih) {
                    $q2->whereHas('kelas', fn ($k) => $k->where('tingkat', 6)->where('tahun_ajaran_id', $tahunAjaranTerpilih->id));
                });
                $q->when($angkatanTahun, function ($q2) use ($angkatanTahun) {
                    $q2->orWhere(function ($q3) use ($angkatanTahun) {
                        $q3->where('status', 'lulus')->whereHas('alumni', fn ($a) => $a->where('angkatan', $angkatanTahun));
                    });
                });
            });

        if ($request->filled('kelas') && $request->kelas !== 'semua') {
            // Filter rombel spesifik hanya berlaku untuk siswa yang masih punya kelas aktif
            $query->whereHas('kelas', fn ($k) => $k->where('tingkat', 6)->where('rombel', $request->kelas));
        }

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->q . '%')
                  ->orWhere('nisn', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'sudah') {
                $query->whereHas('ijazah');
            } elseif ($request->status === 'belum') {
                $query->whereDoesntHave('ijazah');
            }
        }

        $semua = clone $query;

        return view('internal.ijazah.index', [
            'siswaLulus'         => $query->orderBy('nama_lengkap')->paginate(20)->withQueryString(),
            'daftarTahunAjaran'  => $daftarTahunAjaran,
            'tahunAjaranTerpilih'=> $tahunAjaranTerpilih,
            'daftarRombel'       => $daftarRombel,
            'totalLulus'         => (clone $semua)->count(),
            'totalSudahScan'     => (clone $semua)->whereHas('ijazah')->count(),
            'totalBelumScan'     => (clone $semua)->whereDoesntHave('ijazah')->count(),
        ]);
    }

    public function uploadForm(Siswa $siswa)
    {
        return view('internal.ijazah.upload', [
            'siswa'            => $siswa->load('ijazah'),
            'daftarTahunAjaran'=> TahunAjaran::orderByDesc('nama')->get(),
        ]);
    }

    public function uploadStore(Request $request, Siswa $siswa)
    {
        $data = $request->validate([
            'no_ijazah'       => 'nullable|string|max:100',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'tgl_terbit'      => 'nullable|date',
            'file_scan'       => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $file = $request->file('file_scan');
        $path = $file->store('ijazah', 'public');

        $ijazahLama = $siswa->ijazah;
        if ($ijazahLama && $ijazahLama->file_scan) {
            Storage::disk('public')->delete($ijazahLama->file_scan);
        }

        Ijazah::updateOrCreate(
            ['siswa_id' => $siswa->id],
            [
                'no_ijazah'      => $data['no_ijazah'] ?? null,
                'tahun_ajaran_id'=> $data['tahun_ajaran_id'],
                'tgl_terbit'     => $data['tgl_terbit'] ?? null,
                'file_scan'      => $path,
                'file_type'      => strtolower($file->getClientOriginalExtension()),
                'diupload_oleh'  => auth()->id(),
            ]
        );

        return redirect()->route('portal.ijazah.index')->with('success', "Scan ijazah {$siswa->nama_lengkap} berhasil diunggah.");
    }

    /**
     * Preview file di tab baru (Content-Disposition: inline) — mirip fitur
     * "Lihat" di Google Drive, tanpa harus download dulu. PDF & gambar bisa
     * langsung tampil di browser.
     */
    public function preview(Ijazah $ijazah)
    {
        abort_unless(Storage::disk('public')->exists($ijazah->file_scan), 404, 'Berkas tidak ditemukan.');

        $mime = match ($ijazah->file_type) {
            'pdf'         => 'application/pdf',
            'jpg', 'jpeg' => 'image/jpeg',
            'png'         => 'image/png',
            default       => 'application/octet-stream',
        };

        return response(Storage::disk('public')->get($ijazah->file_scan), 200, [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'inline; filename="ijazah-' . $ijazah->siswa_id . '.' . $ijazah->file_type . '"',
        ]);
    }

    public function download(Ijazah $ijazah)
    {
        abort_unless(Storage::disk('public')->exists($ijazah->file_scan), 404, 'Berkas tidak ditemukan.');

        $namaUnduh = 'Ijazah - ' . ($ijazah->siswa->nama_lengkap ?? $ijazah->id) . '.' . $ijazah->file_type;

        return Storage::disk('public')->download($ijazah->file_scan, $namaUnduh);
    }

    /**
     * Download semua berkas ijazah (sesuai filter yang aktif) sebagai satu file ZIP.
     */
    public function downloadZip(Request $request)
    {
        // pakai ulang logika filter yang sama seperti index(), tapi ambil semua tanpa paginasi
        $daftarTahunAjaran = TahunAjaran::orderByDesc('nama')->get();
        $tahunAjaranId = $request->integer('angkatan') ?: optional($daftarTahunAjaran->firstWhere('status', 'aktif'))->id;
        $tahunAjaranTerpilih = $daftarTahunAjaran->firstWhere('id', $tahunAjaranId);
        $angkatanTahun = $tahunAjaranTerpilih ? (int) substr($tahunAjaranTerpilih->nama, -4) : null;

        $query = Siswa::with('ijazah')->whereHas('ijazah')
            ->where(function ($q) use ($tahunAjaranTerpilih, $angkatanTahun) {
                $q->when($tahunAjaranTerpilih, fn ($q2) => $q2->whereHas('kelas', fn ($k) => $k->where('tingkat', 6)->where('tahun_ajaran_id', $tahunAjaranTerpilih->id)));
                $q->when($angkatanTahun, fn ($q2) => $q2->orWhere(fn ($q3) => $q3->where('status', 'lulus')->whereHas('alumni', fn ($a) => $a->where('angkatan', $angkatanTahun))));
            });

        if ($request->filled('kelas') && $request->kelas !== 'semua') {
            $query->whereHas('kelas', fn ($k) => $k->where('rombel', $request->kelas));
        }

        $daftarSiswa = $query->get();

        abort_if($daftarSiswa->isEmpty(), 404, 'Tidak ada berkas ijazah untuk diunduh pada filter ini.');

        $namaZip = 'ijazah-' . ($tahunAjaranTerpilih->nama ?? 'semua') . '.zip';
        $pathZipSementara = storage_path('app/private/' . $namaZip);

        $zip = new ZipArchive;
        $zip->open($pathZipSementara, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        foreach ($daftarSiswa as $s) {
            if ($s->ijazah && Storage::disk('public')->exists($s->ijazah->file_scan)) {
                $namaFile = $s->nama_lengkap . ' - ' . $s->nis . '.' . $s->ijazah->file_type;
                $zip->addFromString($namaFile, Storage::disk('public')->get($s->ijazah->file_scan));
            }
        }
        $zip->close();

        return response()->download($pathZipSementara)->deleteFileAfterSend(true);
    }

    public function destroy(Ijazah $ijazah)
    {
        if ($ijazah->file_scan) {
            Storage::disk('public')->delete($ijazah->file_scan);
        }
        $namaSiswa = $ijazah->siswa->nama_lengkap ?? '-';
        $ijazah->delete();

        return redirect()->route('portal.ijazah.index')->with('success', "Scan ijazah {$namaSiswa} berhasil dihapus. Silakan unggah ulang jika diperlukan.");
    }
}
