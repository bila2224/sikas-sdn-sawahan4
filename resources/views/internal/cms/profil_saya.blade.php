@extends('layouts.internal')

@section('title', 'Profil Saya')

@section('content')

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif
@if($errors->any())
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px">{{ $errors->first() }}</div>
@endif

<div class="page-header">
  <div class="ph-row"><div><h1 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:user-circle" style="color:var(--primary)"></iconify-icon> Profil Saya</h1><p>Kelola informasi pribadi dan password</p></div></div>
</div>

@if(! $guru)
  <div class="card" style="text-align:center;padding:40px;color:var(--text-muted)">Data kepegawaian Anda belum terhubung. Hubungi admin sekolah.</div>
@else
  <div class="card" style="background:var(--primary-deep);color:#fff;display:flex;align-items:center;gap:16px">
    @if($guru->foto)
      <img src="{{ asset('storage/' . $guru->foto) }}" style="width:64px;height:64px;border-radius:50%;object-fit:cover">
    @else
      <div style="width:64px;height:64px;border-radius:50%;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:700">{{ strtoupper(substr($guru->nama_lengkap,0,1)) }}</div>
    @endif
    <div>
      <div style="font-weight:800;font-size:16px">{{ $guru->nama_lengkap }}</div>
      <small>NIP: {{ $guru->nip ?: '-' }} · {{ $guru->jabatan }}</small>
    </div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
    <div class="card">
      <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:pencil" style="color:var(--primary)"></iconify-icon> Update Foto & Kontak</h3></div>
      <form method="POST" action="{{ route('portal.cms.profil-saya.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div style="margin-bottom:14px">
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Foto Profil</label>
          <input type="file" name="foto" accept="image/*" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        </div>
        <div style="margin-bottom:16px">
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">No. Telepon</label>
          <input type="text" name="no_telepon" value="{{ old('no_telepon', $guru->no_telepon) }}" placeholder="08xxxxxxxxxx" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-family:inherit;font-size:13px">
        </div>
        <button type="submit" style="background:var(--primary-deep);color:#fff;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px"><iconify-icon icon="lucide:save"></iconify-icon> Simpan Perubahan</button>
      </form>
    </div>

    <div class="card">
      <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:lock" style="color:var(--primary)"></iconify-icon> Ganti Password</h3></div>
      <form method="POST" action="{{ route('portal.cms.profil-saya.password') }}">
        @csrf
        <div style="margin-bottom:12px">
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Password Lama</label>
          <input type="password" name="password_lama" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
          @error('password_lama')<small style="color:var(--danger)">{{ $message }}</small>@enderror
        </div>
        <div style="margin-bottom:12px">
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Password Baru</label>
          <input type="password" name="password_baru" required minlength="6" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
        </div>
        <div style="margin-bottom:16px">
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Konfirmasi Password Baru</label>
          <input type="password" name="password_baru_confirmation" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
        </div>
        <button type="submit" style="background:var(--primary-deep);color:#fff;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px"><iconify-icon icon="lucide:lock"></iconify-icon> Update Password</button>
      </form>
    </div>
  </div>
@endif
@endsection
