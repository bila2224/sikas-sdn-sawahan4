@extends('layouts.internal')

@section('title', 'Tambah Tahun Ajaran')

@section('content')
<div class="page-header">
  <div class="ph-row"><div><h1>Tambah Tahun Ajaran</h1></div></div>
</div>

<div class="card">
  <form method="POST" action="{{ route('portal.tahun-ajaran.store') }}">
    @csrf

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Ajaran *</label>
        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="2025/2026" required
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        @error('nama') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Semester *</label>
        <select name="semester" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
          <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
        </select>
      </div>
    </div>

    <small style="color:var(--text-muted);display:block;margin-bottom:16px">Tahun ajaran baru akan tersimpan berstatus nonaktif. Aktifkan lewat tombol "Aktifkan" di daftar setelah disimpan.</small>

    <div style="display:flex;gap:10px">
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan</button>
      <a href="{{ route('portal.kelas.index', ['tab' => 'tahun-ajaran']) }}" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    </div>
  </form>
</div>
@endsection
