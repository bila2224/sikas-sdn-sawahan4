@extends('layouts.internal')

@section('title', 'Kenaikan Kelas Selesai')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Proses Selesai ✅</h1>
      <p>Tahap 4 dari 4 — Kenaikan kelas berhasil diproses</p>
    </div>
  </div>
</div>

<div class="card" style="max-width:520px;text-align:center;padding:40px 24px">
  <div style="font-size:48px;margin-bottom:16px">🎉</div>
  <h3 style="margin-bottom:20px">Ringkasan Hasil Proses</h3>

  <div style="display:flex;gap:8px;margin-bottom:24px">
    <div style="flex:1;background:#e8f8f0;border-radius:8px;padding:16px;text-align:center">
      <div style="font-size:26px;font-weight:800;color:#1a7a4a">{{ $ringkasan['naik'] }}</div>
      <div style="font-size:11px;color:#3a8a5a">Siswa Naik Kelas</div>
    </div>
    <div style="flex:1;background:#fde8e8;border-radius:8px;padding:16px;text-align:center">
      <div style="font-size:26px;font-weight:800;color:#8a1a1a">{{ $ringkasan['tinggal'] }}</div>
      <div style="font-size:11px;color:#a05050">Siswa Tinggal Kelas</div>
    </div>
    <div style="flex:1;background:#e6f1fb;border-radius:8px;padding:16px;text-align:center">
      <div style="font-size:26px;font-weight:800;color:#1a5276">{{ $ringkasan['lulus'] }}</div>
      <div style="font-size:11px;color:#3a6a8a">Lulus → Alumni</div>
    </div>
  </div>

  @if($ringkasan['lulus'] > 0)
    <p style="font-size:13px;color:var(--text-muted);margin-bottom:20px">
      {{ $ringkasan['lulus'] }} siswa sudah tercatat sebagai alumni dan langsung tampil di
      <a href="{{ route('alumni.index') }}" target="_blank">halaman publik Alumni</a>.
      Lengkapi cita-cita & sekolah lanjutan mereka di <a href="{{ route('portal.cms.alumni.index') }}">Kelola Alumni</a>.
    </p>
  @endif

  <div style="display:flex;gap:10px;justify-content:center">
    <a href="{{ route('portal.siswa.index') }}" style="background:var(--primary);color:#fff;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700;text-decoration:none">Lihat Data Siswa</a>
    <a href="{{ route('portal.dashboard') }}" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700;text-decoration:none">Kembali ke Dashboard</a>
  </div>
</div>
@endsection
