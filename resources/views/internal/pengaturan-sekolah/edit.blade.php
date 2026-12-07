@extends('layouts.internal')

@section('title', 'Pengaturan Lokasi Sekolah')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Pengaturan Lokasi Sekolah</h1>
      <p>Titik koordinat & radius ini dipakai untuk validasi presensi GPS guru</p>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div class="card" style="max-width:480px">
  <form method="POST" action="{{ route('portal.pengaturan-sekolah.update') }}">
    @csrf @method('PUT')

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Latitude *</label>
        <input type="text" name="latitude" value="{{ old('latitude', $pengaturan->latitude) }}" required
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('latitude') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Longitude *</label>
        <input type="text" name="longitude" value="{{ old('longitude', $pengaturan->longitude) }}" required
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('longitude') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Radius Toleransi (meter) *</label>
      <input type="number" name="radius_meter" value="{{ old('radius_meter', $pengaturan->radius_meter) }}" required min="10" max="2000"
             style="width:100%;max-width:180px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      @error('radius_meter') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      <small style="color:var(--text-muted);display:block;margin-top:6px">Guru di luar radius ini akan gagal presensi GPS.</small>
    </div>

    <div style="background:var(--primary-light);padding:12px 16px;border-radius:8px;font-size:12px;color:var(--text-muted);margin-bottom:20px;display:flex;align-items:flex-start;gap:8px">
      <iconify-icon icon="lucide:lightbulb" style="color:#f59e0b;font-size:16px;margin-top:1px"></iconify-icon>
      <span>Cara dapat koordinat: buka Google Maps → cari lokasi sekolah → klik kanan titiknya → salin angka yang muncul (format: latitude, longitude).</span>
    </div>

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan</button>
  </form>
</div>
@endsection
