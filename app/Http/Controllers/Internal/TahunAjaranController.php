<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TahunAjaranController extends Controller
{
    public function index()
    {
        return view('internal.tahun-ajaran.index', [
            'daftar' => TahunAjaran::orderByDesc('nama')->orderByDesc('semester')->get(),
        ]);
    }

    public function create()
    {
        return view('internal.tahun-ajaran.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'     => 'required|string|max:20',
            'semester' => 'required|in:Ganjil,Genap',
        ]);

        TahunAjaran::create($data + ['status' => 'nonaktif']);

        return redirect()->route('portal.tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function setActive(TahunAjaran $tahunAjaran)
    {
        DB::transaction(function () use ($tahunAjaran) {
            TahunAjaran::where('status', 'aktif')->update(['status' => 'nonaktif']);
            $tahunAjaran->update(['status' => 'aktif']);
        });

        return back()->with('success', "Tahun ajaran {$tahunAjaran->nama} - {$tahunAjaran->semester} diaktifkan.");
    }

    public function destroy(TahunAjaran $tahunAjaran)
    {
        if ($tahunAjaran->status === 'aktif') {
            return back()->with('error', 'Tidak bisa menghapus tahun ajaran yang sedang aktif.');
        }

        if ($tahunAjaran->kelas()->exists()) {
            return back()->with('error', 'Tahun ajaran ini masih memiliki data kelas terkait.');
        }

        $tahunAjaran->delete();

        return redirect()->route('portal.tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil dihapus.');
    }
}
