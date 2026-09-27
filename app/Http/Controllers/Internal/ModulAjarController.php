<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\ModulAjar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ModulAjarController extends Controller
{
    public function store(Request $request)
    {
        $guru = auth()->user()->guru;
        abort_unless($guru, 404, 'Data kepegawaian Anda tidak ditemukan.');

        $data = $request->validate([
            'mapel'      => 'required|string|max:100',
            'kelas_id'   => 'nullable|exists:kelas,id',
            'semester'   => 'nullable|string|max:10',
            'nama_modul' => 'required|string|max:200',
            'topik_bab'  => 'nullable|string|max:200',
            'file'       => 'required|file|mimes:pdf,doc,docx,ppt,pptx|max:20480',
        ]);

        $file = $request->file('file');
        $path = $file->store('modul-ajar', 'public');

        ModulAjar::create([
            'guru_id'    => $guru->id,
            'mapel'      => $data['mapel'],
            'kelas_id'   => $data['kelas_id'] ?? null,
            'semester'   => $data['semester'] ?? null,
            'nama_modul' => $data['nama_modul'],
            'topik_bab'  => $data['topik_bab'] ?? null,
            'file_path'  => $path,
            'file_type'  => strtolower($file->getClientOriginalExtension()),
        ]);

        return redirect()->route('portal.guru.modul-ajar')->with('success', 'Modul ajar berhasil diunggah.');
    }

    public function download(ModulAjar $modulAjar)
    {
        $guru = auth()->user()->guru;
        abort_unless($guru && $modulAjar->guru_id === $guru->id, 403);
        abort_unless(Storage::disk('public')->exists($modulAjar->file_path), 404);

        return Storage::disk('public')->download($modulAjar->file_path, $modulAjar->nama_modul . '.' . $modulAjar->file_type);
    }

    public function destroy(ModulAjar $modulAjar)
    {
        $guru = auth()->user()->guru;
        abort_unless($guru && $modulAjar->guru_id === $guru->id, 403);

        Storage::disk('public')->delete($modulAjar->file_path);
        $modulAjar->delete();

        return redirect()->route('portal.guru.modul-ajar')->with('success', 'Modul ajar berhasil dihapus.');
    }
}
