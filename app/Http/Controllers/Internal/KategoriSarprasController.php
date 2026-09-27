<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\KategoriSarpras;
use Illuminate\Http\Request;

class KategoriSarprasController extends Controller
{
    public function index()
    {
        return view('internal.kategori-sarpras.index', [
            'kategori' => KategoriSarpras::withCount('sarpras')->orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_sarpras,nama_kategori',
        ]);

        KategoriSarpras::create($data);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, KategoriSarpras $kategoriSarpra)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_sarpras,nama_kategori,' . $kategoriSarpra->id,
        ]);

        $kategoriSarpra->update($data);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriSarpras $kategoriSarpra)
    {
        if ($kategoriSarpra->sarpras()->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih dipakai barang.');
        }

        $kategoriSarpra->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
