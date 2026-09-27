@extends('layouts.internal')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Selamat Datang, {{ auth()->user()->nama }} 👋</h1>
      <p>{{ now()->translatedFormat('l, d F Y') }} — Login sebagai <strong>{{ auth()->user()->role->nama_role }}</strong></p>
    </div>
    <div class="ph-tag">📅 {{ $tahunAjaran->nama ?? 'Tahun Ajaran belum diatur' }} @if($tahunAjaran) — Semester {{ $tahunAjaran->semester }} @endif</div>
  </div>
</div>

<div class="stats-grid">
  <div class="stat-card">
    <div class="sc-icon" style="background:#e6f1fb;">🎓</div>
    <div>
      <div class="sc-val">{{ $totalSiswa }}</div>
      <div class="sc-lbl">Siswa Aktif</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#faeeda;">👩‍🏫</div>
    <div>
      <div class="sc-val">{{ $totalGuru }}</div>
      <div class="sc-lbl">Guru Terdaftar</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#e8f8f0;">🏫</div>
    <div>
      <div class="sc-val">{{ $totalKelas }}</div>
      <div class="sc-lbl">Kelas Aktif</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fde8e8;">📰</div>
    <div>
      <div class="sc-val">{{ $totalBerita }}</div>
      <div class="sc-lbl">Berita Terbit</div>
    </div>
  </div>
</div>

<div class="grid-1">
  <div class="card">
    <div class="card-header"><h3>⚡ Akses Cepat</h3></div>
    <div class="quick-grid">
      <a class="quick-btn" href="{{ route('portal.siswa.index') }}">
        <div class="qb-icon">🎓</div>
        <span class="qb-label">Data Siswa</span>
      </a>
      <a class="quick-btn" href="{{ route('portal.presensi.index') }}">
        <div class="qb-icon">📋</div>
        <span class="qb-label">Presensi Siswa</span>
      </a>
      <a class="quick-btn" href="{{ auth()->user()->role->nama_role === 'Admin' ? route('portal.dokumen-guru.index') : route('portal.guru.dokumen') }}">
        <div class="qb-icon">📁</div>
        <span class="qb-label">{{ auth()->user()->role->nama_role === 'Admin' ? 'Verifikasi Dokumen Guru' : 'Dokumen Saya' }}</span>
      </a>
      <a class="quick-btn" href="{{ route('portal.guru.index') }}">
        <div class="qb-icon">👩‍🏫</div>
        <span class="qb-label">Portal Guru</span>
      </a>
      <a class="quick-btn" href="{{ route('portal.sarpras.index') }}">
        <div class="qb-icon">🏗️</div>
        <span class="qb-label">Sarpras</span>
      </a>

      @if(auth()->user()->role->nama_role === 'Admin')
        <a class="quick-btn" href="{{ route('portal.users.index') }}">
          <div class="qb-icon">👥</div>
          <span class="qb-label">Kelola Pengguna</span>
        </a>
        <a class="quick-btn" href="{{ route('portal.cms.beranda.edit') }}">
          <div class="qb-icon">🌐</div>
          <span class="qb-label">CMS Website</span>
        </a>
        <a class="quick-btn" href="{{ route('portal.cms.guru.index') }}">
          <div class="qb-icon">🧑‍🏫</div>
          <span class="qb-label">Kelola Tenaga Pendidik</span>
        </a>
        <a class="quick-btn" href="{{ route('portal.cms.berita.index') }}">
          <div class="qb-icon">📰</div>
          <span class="qb-label">Kelola Berita</span>
        </a>
      @endif

      @if(auth()->user()->role->nama_role === 'Kepala Sekolah')
        <div class="quick-btn" style="opacity:.6;cursor:default">
          <div class="qb-icon">📊</div>
          <span class="qb-label">Monitoring (khusus lihat)</span>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
