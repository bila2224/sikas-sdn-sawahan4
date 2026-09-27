<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\PengaturanSekolah;
use Illuminate\Http\Request;

class PengaturanSekolahController extends Controller
{
    public function edit()
    {
        return view('internal.pengaturan-sekolah.edit', [
            'pengaturan' => PengaturanSekolah::ambil(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'latitude'     => 'required|numeric|between:-90,90',
            'longitude'    => 'required|numeric|between:-180,180',
            'radius_meter' => 'required|integer|min:10|max:2000',
        ]);

        PengaturanSekolah::ambil()->update($data);

        return back()->with('success', 'Titik lokasi sekolah berhasil diperbarui.');
    }
}
