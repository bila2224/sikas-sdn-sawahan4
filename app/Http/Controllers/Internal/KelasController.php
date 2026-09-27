<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        return view('internal.kelas.index', [
            'kelas' => Kelas::with('waliKelas', 'tahunAjaran')
                        ->withCount('siswa')
                        ->orderBy('tingkat')->orderBy('rombel')->get(),
        ]);
    }

    public function create()
    {
        return view('internal.kelas.form', [
            'daftarGuru'       => Guru::orderBy('nama_lengkap')->get(),
            'daftarTahunAjaran'=> TahunAjaran::orderByDesc('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Kelas::create($data);

        return redirect()->route('portal.kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kelas)
    {
        return view('internal.kelas.form', [
            'kelas'            => $kelas,
            'daftarGuru'       => Guru::orderBy('nama_lengkap')->get(),
            'daftarTahunAjaran'=> TahunAjaran::orderByDesc('nama')->get(),
        ]);
    }

    public function update(Request $request, Kelas $kelas)
    {
        $data = $this->validated($request, $kelas->id);
        $kelas->update($data);

        return redirect()->route('portal.kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {
        if ($kelas->siswa()->exists()) {
            return back()->with('error', 'Kelas tidak bisa dihapus karena masih memiliki siswa. Pindahkan siswa terlebih dahulu.');
        }

        $kelas->delete();

        return redirect()->route('portal.kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'tingkat'         => 'required|integer|min:1|max:6',
            'rombel'          => 'required|string|max:5',
            'wali_kelas_id'   => 'nullable|exists:guru,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
        ]);
    }
}
