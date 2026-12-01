<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\PeminjamanSarpras;
use App\Models\Sarpras;
use Illuminate\Http\Request;

class PeminjamanSarprasController extends Controller
{
    public function index(Request $request)
    {
        $query = PeminjamanSarpras::with('sarpras', 'guru');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return view('internal.peminjaman-sarpras.index', [
            'peminjaman'     => $query->latest('tgl_pinjam')->paginate(15)->withQueryString(),
            'daftarBarang'   => Sarpras::with('kategori')->where('kondisi', '!=', 'Hilang')->orderBy('nama_barang')->get(),
            'daftarKategori' => \App\Models\KategoriSarpras::orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $guru = auth()->user()->guru;
        abort_unless($guru, 404, 'Data kepegawaian Anda tidak ditemukan.');

        $data = $request->validate([
            'sarpras_id' => 'required|exists:sarpras,id',
            'tgl_pinjam' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        PeminjamanSarpras::create([
            'sarpras_id' => $data['sarpras_id'],
            'guru_id'    => $guru->id,
            'tgl_pinjam' => $data['tgl_pinjam'],
            'keterangan' => $data['keterangan'] ?? null,
            'status'     => 'dipinjam',
        ]);

        return back()->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function kembalikan(PeminjamanSarpras $peminjamanSarpra)
    {
        $peminjamanSarpra->update([
            'status'      => 'dikembalikan',
            'tgl_kembali' => now()->toDateString(),
        ]);

        return back()->with('success', 'Barang berhasil ditandai sebagai dikembalikan.');
    }

    public function destroy(PeminjamanSarpras $peminjamanSarpra)
    {
        $peminjamanSarpra->delete();

        return back()->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
