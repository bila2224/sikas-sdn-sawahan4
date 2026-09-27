@extends('layouts.internal')

@section('title', 'CMS - Beranda')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Kelola Beranda</h1>
      <p>Ubah teks hero yang tampil di halaman depan website sekolah</p>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div class="card">
  <form method="POST" action="{{ route('portal.cms.beranda.update') }}">
    @csrf
    @method('PUT')

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Badge Kecil (di atas judul)</label>
      <input type="text" name="hero_badge" value="{{ old('hero_badge', $hero_badge ?: '🏫 SDN Sawahan 4 — Akreditasi A · NPSN 20553954') }}"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      @error('hero_badge') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Judul Utama (Hero)</label>
      <input type="text" name="hero_judul" value="{{ old('hero_judul', $hero_judul ?: 'Sekolah Berprestasi Kebanggaan Kota Surabaya') }}"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      @error('hero_judul') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Deskripsi Singkat</label>
      <textarea name="hero_deskripsi" rows="3" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">{{ old('hero_deskripsi', $hero_deskripsi ?: 'SD Negeri Sawahan 4 berdiri sejak 1970, mendidik lebih dari 1.000 siswa dengan tenaga pengajar profesional di Kec. Sawahan, Surabaya.') }}</textarea>
      @error('hero_deskripsi') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      <small style="color:var(--text-muted)">Catatan: jumlah siswa & guru di hero dihitung otomatis dari data sistem, tidak perlu diketik manual.</small>
    </div>

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan Perubahan</button>
  </form>
</div>
@endsection
