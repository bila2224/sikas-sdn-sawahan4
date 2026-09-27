@extends('layouts.internal')

@section('title', 'Profil Saya')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Profil Saya</h1>
      <p>Perbarui foto & nomor telepon yang tampil di direktori guru</p>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

@if(! $guru)
  <div class="card" style="text-align:center;padding:40px;color:var(--text-muted)">
    Data kepegawaian Anda belum terhubung. Hubungi admin sekolah.
  </div>
@else
<div class="card">
  <form method="POST" action="{{ route('portal.cms.profil-saya.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px">
      @if($guru->foto)
        <img src="{{ asset('storage/' . $guru->foto) }}" style="width:80px;height:80px;border-radius:50%;object-fit:cover">
      @else
        <div style="width:80px;height:80px;border-radius:50%;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:24px;color:var(--primary)">{{ strtoupper(substr($guru->nama_lengkap,0,1)) }}</div>
      @endif
      <div style="flex:1">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Ganti Foto Profil</label>
        <input type="file" name="foto" accept="image/*" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        @error('foto') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Lengkap</label>
        <input type="text" value="{{ $guru->nama_lengkap }}" disabled
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px;background:#f5f5f5;color:var(--text-muted)">
        <small style="color:var(--text-muted)">Hubungi admin untuk mengubah nama.</small>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jabatan</label>
        <input type="text" value="{{ $guru->jabatan }}" disabled
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px;background:#f5f5f5;color:var(--text-muted)">
      </div>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">No. Telepon</label>
      <input type="text" name="no_telepon" value="{{ old('no_telepon', $guru->no_telepon) }}"
             placeholder="08xxxxxxxxxx"
             style="width:100%;max-width:300px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
    </div>

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan</button>
  </form>
</div>
@endif
@endsection
