<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TahunAjaranController extends Controller
{
    public function index()
    {
        return redirect()->route('portal.kelas.index', ['tab' => 'tahun-ajaran']);
    }

    public function create()
    {
        return redirect()->route('portal.kelas.index', ['tab' => 'tahun-ajaran', 'tambah_ta' => 1]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'nama' => trim((string) $request->input('nama', '')),
        ]);

        $data = $request->validate([
            'nama'     => 'required|string|max:20',
            'semester' => [
                'required',
                'in:Ganjil,Genap',
                Rule::unique('tahun_ajaran', 'semester')
                    ->where(fn ($q) => $q->where('nama', $request->input('nama'))),
            ],
        ], [
            'semester.unique' => 'Tahun ajaran dan semester tersebut sudah terdaftar.',
        ]);

        TahunAjaran::create($data + ['status' => 'nonaktif']);

        return redirect()
            ->route('portal.kelas.index', ['tab' => 'tahun-ajaran'])
            ->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function setActive(TahunAjaran $tahunAjaran)
    {
        DB::transaction(function () use ($tahunAjaran) {
            TahunAjaran::where('status', 'aktif')->update(['status' => 'nonaktif']);
            $tahunAjaran->update(['status' => 'aktif']);
        });

        return redirect()
            ->route('portal.kelas.index', ['tab' => 'tahun-ajaran'])
            ->with('success', "Tahun ajaran {$tahunAjaran->nama} - {$tahunAjaran->semester} diaktifkan.");
    }

    public function destroy(TahunAjaran $tahunAjaran)
    {
        if ($tahunAjaran->status === 'aktif') {
            return redirect()
                ->route('portal.kelas.index', ['tab' => 'tahun-ajaran'])
                ->with('error', 'Tidak bisa menghapus tahun ajaran yang sedang aktif.');
        }

        if ($tahunAjaran->kelas()->exists()) {
            return redirect()
                ->route('portal.kelas.index', ['tab' => 'tahun-ajaran'])
                ->with('error', 'Tahun ajaran ini masih memiliki data kelas terkait.');
        }

        $tahunAjaran->delete();

        return redirect()
            ->route('portal.kelas.index', ['tab' => 'tahun-ajaran'])
            ->with('success', 'Tahun ajaran berhasil dihapus.');
    }
}
