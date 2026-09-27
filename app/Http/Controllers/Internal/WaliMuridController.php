<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\WaliMurid;
use Illuminate\Http\Request;

class WaliMuridController extends Controller
{
    /**
     * Wali murid tidak punya login/akun sendiri — murni data pelengkap
     * yang diinput oleh guru/admin sebagai bagian dari data siswa.
     */
    public function store(Request $request, Siswa $siswa)
    {
        $data = $this->validated($request);
        $siswa->waliMurid()->create($data);

        return back()->with('success', 'Data wali murid berhasil ditambahkan.');
    }

    public function update(Request $request, Siswa $siswa, WaliMurid $waliMurid)
    {
        abort_unless($waliMurid->siswa_id === $siswa->id, 404);

        $data = $this->validated($request);
        $waliMurid->update($data);

        return back()->with('success', 'Data wali murid berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa, WaliMurid $waliMurid)
    {
        abort_unless($waliMurid->siswa_id === $siswa->id, 404);

        $waliMurid->delete();

        return back()->with('success', 'Data wali murid berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_wali' => 'required|string|max:150',
            'nik'       => 'nullable|string|max:20',
            'hubungan'  => 'required|in:Ayah,Ibu,Wali Lain',
            'no_telp'   => ['nullable', 'string', 'max:20', new \App\Rules\NomorHpIndonesia],
            'no_wa'     => ['nullable', 'string', 'max:20', new \App\Rules\NomorHpIndonesia],
            'pekerjaan' => 'nullable|string|max:100',
            'email'     => 'nullable|email|max:100',
        ]);
    }
}
