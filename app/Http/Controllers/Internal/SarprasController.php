<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\KategoriSarpras;
use App\Models\Sarpras;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SarprasController extends Controller
{
    public function index(Request $request)
    {
        $query = Sarpras::with('kategori');

        if ($request->filled('q')) {
            $query->where('nama_barang', 'like', '%' . $request->q . '%')
                  ->orWhere('merk', 'like', '%' . $request->q . '%');
        }
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        $semua = (clone $query);

        return view('internal.sarpras.index', [
            'sarpras'        => $query->orderByDesc('created_at')->paginate(15)->withQueryString(),
            'daftarKategori' => KategoriSarpras::orderBy('nama_kategori')->get(),
            'totalBarang'    => (clone $semua)->count(),
            'totalKategori'  => KategoriSarpras::count(),
            'totalRusak'     => (clone $semua)->where('kondisi', 'Rusak')->count(),
            'totalHilang'    => (clone $semua)->where('kondisi', 'Hilang')->count(),
        ]);
    }

    public function create()
    {
        return view('internal.sarpras.form', [
            'daftarKategori' => KategoriSarpras::orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(Request $request)
    {
        if ($request->kategori_id === 'baru') {
            $request->validate(['kategori_baru' => 'required|string|max:100']);
            $kategori = \App\Models\KategoriSarpras::firstOrCreate([
                'nama_kategori' => trim($request->kategori_baru)
            ]);
            $kategoriId = $kategori->id;
        } else {
            $request->validate(['kategori_id' => 'required|exists:kategori_sarpras,id']);
            $kategoriId = $request->kategori_id;
        }
    
        $data = $request->validate([
            'nama_barang'   => 'required|string|max:150',
            'merk'          => 'nullable|string|max:100',
            'kondisi'       => 'required|in:Bagus,Rusak,Hilang',
            'spesifikasi'   => 'nullable|string',
            'tgl_pengadaan' => 'nullable|date',
            'jumlah_unit'   => 'required|integer|min:1',
            'foto'          => 'nullable|image|max:2048',
        ]);
    
        $data['kategori_id'] = $kategoriId;
        $data['foto_path']   = $this->simpanFoto($request);
    
        Sarpras::create($data);
    
        return redirect()->route('portal.sarpras.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(Sarpras $sarpra)
    {
        $sarpra->load('kategori', 'peminjaman.guru');

        return view('internal.sarpras.show', ['sarpras' => $sarpra]);
    }

    public function edit(Sarpras $sarpra)
    {
        return view('internal.sarpras.form', [
            'sarpras'        => $sarpra,
            'daftarKategori' => KategoriSarpras::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(Request $request, Sarpras $sarpra)
    {
        $data = $this->validated($request);

        if ($request->hasFile('foto')) {
            $data['foto_path'] = $this->simpanFoto($request);
            if ($sarpra->foto_path) {
                Storage::disk('public')->delete($sarpra->foto_path);
            }
        }

        $sarpra->update($data);

        return redirect()->route('portal.sarpras.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Sarpras $sarpra)
    {
        if ($sarpra->sedangDipinjam()) {
            return back()->with('error', 'Barang tidak bisa dihapus karena sedang dipinjam.');
        }

        if ($sarpra->foto_path) {
            Storage::disk('public')->delete($sarpra->foto_path);
        }
        $sarpra->delete();

        return redirect()->route('portal.sarpras.index')->with('success', 'Barang berhasil dihapus.');
    }

    /* ================= IMPORT ================= */

    public function importForm()
    {
        return view('internal.sarpras.import');
    }

    public function importTemplate()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['kategori', 'nama_barang', 'merk', 'kondisi (Bagus/Rusak/Hilang)', 'spesifikasi', 'tgl_pengadaan (YYYY-MM-DD)', 'jumlah_unit'], ';');
            fputcsv($out, ['Elektronik', 'Proyektor', 'Epson', 'Bagus', 'Proyektor ruang kelas', '2024-07-01', '2'], ';');
            fclose($out);
        }, 'template-import-sarpras.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:csv,txt|max:2048']);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $header = fgetcsv($handle);
        if (isset($header[0])) {
            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        }

        $berhasil = 0;
        $gagal = [];
        $baris = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $baris++;
            if (count(array_filter($row)) === 0) continue;

            $data = array_combine(array_map('trim', $header), $row);

            if (empty($data['nama_barang']) || empty($data['kategori'])) {
                $gagal[] = "Baris {$baris}: kategori dan nama_barang wajib diisi.";
                continue;
            }

            $kondisi = $data['kondisi (Bagus/Rusak/Hilang)'] ?? $data['kondisi'] ?? 'Bagus';
            if (! in_array($kondisi, ['Bagus', 'Rusak', 'Hilang'])) {
                $gagal[] = "Baris {$baris}: kondisi '{$kondisi}' tidak valid.";
                continue;
            }

            $kategori = KategoriSarpras::firstOrCreate(['nama_kategori' => trim($data['kategori'])]);

            Sarpras::create([
                'kategori_id'   => $kategori->id,
                'nama_barang'   => $data['nama_barang'],
                'merk'          => $data['merk'] ?? null,
                'kondisi'       => $kondisi,
                'spesifikasi'   => $data['spesifikasi'] ?? null,
                'tgl_pengadaan' => ! empty($data['tgl_pengadaan (YYYY-MM-DD)'] ?? $data['tgl_pengadaan'] ?? null)
                                    ? ($data['tgl_pengadaan (YYYY-MM-DD)'] ?? $data['tgl_pengadaan']) : null,
                'jumlah_unit'   => $data['jumlah_unit'] ?? 1,
            ]);

            $berhasil++;
        }
        fclose($handle);

        $pesan = "{$berhasil} barang berhasil diimpor.";
        if (! empty($gagal)) {
            $pesan .= ' ' . count($gagal) . ' baris gagal: ' . implode(' | ', array_slice($gagal, 0, 5));
        }

        return redirect()->route('portal.sarpras.index')->with($berhasil > 0 ? 'success' : 'error', $pesan);
    }

    /* ================= EXPORT ================= */

    public function exportForm()
    {
        return view('internal.sarpras.export', [
            'daftarKategori' => KategoriSarpras::orderBy('nama_kategori')->get(),
        ]);
    }

    public function export(Request $request)
    {
        $query = Sarpras::with('kategori');

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }
        if ($request->filled('kondisi') && is_array($request->kondisi)) {
            $query->whereIn('kondisi', $request->kondisi);
        }
        if ($request->filled('tahun_pengadaan')) {
            $query->whereYear('tgl_pengadaan', $request->tahun_pengadaan);
        }

        $barang = $query->orderBy('nama_barang')->get();

        return response()->streamDownload(function () use ($barang) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kategori', 'Nama Barang', 'Merk', 'Kondisi', 'Spesifikasi', 'Tgl Pengadaan', 'Jumlah Unit'], ';');

            foreach ($barang as $b) {
                fputcsv($out, [
                    $b->kategori->nama_kategori ?? '-',
                    $b->nama_barang,
                    $b->merk,
                    $b->kondisi,
                    $b->spesifikasi,
                    optional($b->tgl_pengadaan)->format('Y-m-d'),
                    $b->jumlah_unit,
                ], ';');
            }
            fclose($out);
        }, 'data-sarpras.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'kategori_input'=> 'required|string|max:100', // Menerima pilihan existing atau ketikan baru
            'nama_barang'   => 'required|string|max:150',
            'merk'          => 'nullable|string|max:100',
            'kondisi'       => 'required|in:Bagus,Rusak,Hilang',
            'spesifikasi'   => 'nullable|string',
            'tgl_pengadaan' => 'nullable|date',
            'jumlah_unit'   => 'required|integer|min:1',
            'foto'          => 'nullable|image|max:2048',
        ]);
    }

    private function simpanFoto(Request $request): ?string
    {
        if (! $request->hasFile('foto')) {
            return null;
        }
        return $request->file('foto')->store('sarpras', 'public');
    }
}
