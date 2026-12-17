<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\IzinGuru;
use App\Models\KehadiranGuru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IzinGuruController extends Controller
{
    private const JENIS = ['Sakit', 'Izin Pribadi', 'Cuti', 'Dinas Luar', 'Lainnya'];

    /**
     * Admin/Kepala Sekolah: tinjau semua pengajuan izin dari seluruh guru.
     * Guru Kelas/Guru Sarpras: lihat riwayat pengajuan izin milik sendiri.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $bisaApprove = in_array($user->role->nama_role, ['Admin', 'Kepala Sekolah']);

        $query = IzinGuru::with('guru');

        if (! $bisaApprove) {
            abort_unless($user->guru, 404, 'Data kepegawaian Anda tidak ditemukan.');
            $query->where('guru_id', $user->guru->id);
        } else {
            if ($request->filled('status')) {
                $query->where('status_approval', $request->status);
            }
            if ($request->filled('q')) {
                $query->whereHas('guru', fn ($g) => $g->where('nama_lengkap', 'like', '%' . $request->q . '%'));
            }
        }

        $semua = (clone $query);

        return view('internal.izin-guru.index', [
            'bisaApprove'   => $bisaApprove,
            'izin'          => $query->latest()->paginate(15)->withQueryString(),
            'totalMenunggu' => (clone $semua)->where('status_approval', 'menunggu')->count(),
            'totalDisetujui'=> (clone $semua)->where('status_approval', 'disetujui')->count(),
            'totalDitolak'  => (clone $semua)->where('status_approval', 'ditolak')->count(),
        ]);
    }

    public function create()
    {
        return view('internal.izin-guru.form', ['daftarJenis' => self::JENIS]);
    }

    public function store(Request $request)
    {
        $guru = auth()->user()->guru;
        abort_unless($guru, 404, 'Data kepegawaian Anda tidak ditemukan.');

        $data = $request->validate([
            'jenis_izin'     => 'required|in:' . implode(',', self::JENIS),
            'tgl_mulai'      => 'required|date',
            'tgl_selesai'    => 'required|date|after_or_equal:tgl_mulai',
            'alasan'         => 'required|string|max:1000',
            'file_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:3072',
        ]);

        if ($request->hasFile('file_pendukung')) {
            $data['file_pendukung'] = $request->file('file_pendukung')->store('izin-guru', 'public');
        }

        IzinGuru::create([
            'guru_id'         => $guru->id,
            'jenis_izin'      => $data['jenis_izin'],
            'tgl_mulai'       => $data['tgl_mulai'],
            'tgl_selesai'     => $data['tgl_selesai'],
            'alasan'          => $data['alasan'],
            'file_pendukung'  => $data['file_pendukung'] ?? null,
            'status_approval' => 'menunggu',
        ]);

        $tujuan = $request->boolean('dari_kehadiran')
            ? 'portal.guru.kehadiran'
            : (in_array(auth()->user()->role->nama_role, ['Admin', 'Kepala Sekolah']) ? 'portal.izin-guru.index' : 'portal.guru.kehadiran');

        return redirect()->route($tujuan)->with('success', 'Pengajuan izin berhasil dikirim, menunggu persetujuan Admin/Kepala Sekolah.');
    }

    public function download(IzinGuru $izinGuru)
    {
        $user = auth()->user();
        $bisaApprove = in_array($user->role->nama_role, ['Admin', 'Kepala Sekolah']);

        if (! $bisaApprove) {
            abort_unless($user->guru && $izinGuru->guru_id === $user->guru->id, 403);
        }

        abort_unless($izinGuru->file_pendukung && Storage::disk('public')->exists($izinGuru->file_pendukung), 404, 'Berkas tidak ditemukan.');

        return Storage::disk('public')->download($izinGuru->file_pendukung);
    }

    /**
     * Admin/Kepala Sekolah menyetujui izin — otomatis mengisi presensi guru
     * dengan status "Izin"/"Sakit" untuk setiap tanggal dalam rentang, KECUALI
     * tanggal yang sudah tercatat "Hadir" (guru sudah absen GPS sendiri hari itu).
     */
    public function setujui(IzinGuru $izinGuru)
    {
        abort_unless(in_array(auth()->user()->role->nama_role, ['Admin', 'Kepala Sekolah']), 403);

        $izinGuru->update([
            'status_approval'  => 'disetujui',
            'catatan_approval' => null,
            'diproses_oleh'    => auth()->id(),
            'tgl_diproses'     => now(),
        ]);

        $statusPresensi = $izinGuru->jenis_izin === 'Sakit' ? 'Sakit' : 'Izin';

        $tanggal = $izinGuru->tgl_mulai->copy();
        while ($tanggal->lte($izinGuru->tgl_selesai)) {
            $existing = KehadiranGuru::where('guru_id', $izinGuru->guru_id)
                ->where('tanggal', $tanggal->toDateString())->first();

            if (! $existing || $existing->status !== 'Hadir') {
                KehadiranGuru::updateOrCreate(
                    ['guru_id' => $izinGuru->guru_id, 'tanggal' => $tanggal->toDateString()],
                    [
                        'status'       => $statusPresensi,
                        'keterangan'   => $izinGuru->jenis_izin . ' (izin disetujui)',
                        'diinput_oleh' => auth()->id(),
                    ]
                );
            }

            $tanggal->addDay();
        }

        return back()->with('success', 'Izin disetujui dan presensi guru pada tanggal terkait otomatis diperbarui.');
    }

    public function tolak(Request $request, IzinGuru $izinGuru)
    {
        abort_unless(in_array(auth()->user()->role->nama_role, ['Admin', 'Kepala Sekolah']), 403);

        $data = $request->validate([
            'catatan_approval' => 'required|string|max:255',
        ]);

        $izinGuru->update([
            'status_approval'  => 'ditolak',
            'catatan_approval' => $data['catatan_approval'],
            'diproses_oleh'    => auth()->id(),
            'tgl_diproses'     => now(),
        ]);

        return back()->with('success', 'Pengajuan izin ditolak.');
    }

    public function destroy(IzinGuru $izinGuru)
    {
        $user = auth()->user();
        $bisaApprove = in_array($user->role->nama_role, ['Admin', 'Kepala Sekolah']);

        if (! $bisaApprove) {
            abort_unless($user->guru && $izinGuru->guru_id === $user->guru->id && $izinGuru->status_approval === 'menunggu', 403,
                'Hanya pengajuan berstatus menunggu yang bisa dibatalkan.');
        }

        if ($izinGuru->file_pendukung) {
            Storage::disk('public')->delete($izinGuru->file_pendukung);
        }
        $izinGuru->delete();

        return back()->with('success', 'Pengajuan izin berhasil dihapus.');
    }
}
