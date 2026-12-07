@extends('layouts.internal')

@section('title', 'Dashboard')

@section('content')
<div class="flex flex-col w-full gap-6">

  <!-- 1. Welcome Hero Banner SDN Sawahan IV/343 (Lentera Sawahan IV) -->
  <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0288d1] via-[#0077b6] to-[#1860a4] p-6 sm:p-8 shadow-md border border-[#0288d1]/30 text-white">
    <!-- Ambient Orbs -->
    <div class="absolute -right-12 -top-12 w-64 h-64 rounded-full bg-[#88d982] opacity-20 blur-3xl pointer-events-none"></div>
    <div class="absolute right-36 -bottom-10 w-48 h-48 rounded-full bg-[#29b6f6] opacity-25 blur-2xl pointer-events-none"></div>

    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
      <div class="flex flex-col gap-2 max-w-2xl">
        <div class="flex flex-wrap items-center gap-2">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-white text-[11px] uppercase tracking-wider font-bold border border-white/20">
            <span class="material-symbols-outlined text-sm">school</span>
            Sistem Akademik & Administrasi Digital
          </span>
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#186a22] text-white text-[11px] uppercase tracking-wider font-bold shadow-xs">
            <span class="material-symbols-outlined text-sm text-[#a3f69c]" style="font-variation-settings: 'FILL' 1;">eco</span>
            Adiwiyata Mandiri
          </span>
        </div>

        <h1 class="text-xl sm:text-2xl md:text-3xl font-extrabold tracking-tight text-white mt-1 flex items-center gap-2">
          <span>Selamat Datang, {{ auth()->user()->nama }}</span>
          <iconify-icon icon="lucide:hand" class="text-[#fde047] text-2xl sm:text-3xl"></iconify-icon>
        </h1>

        <p class="text-xs sm:text-sm text-sky-100 flex flex-wrap items-center gap-2">
          <span class="font-bold text-[#fbc02d]">Motto:</span> 
          “Berbudi, Berbudaya Lingkungan, Berprestasi”
          <span class="inline-block w-1.5 h-1.5 rounded-full bg-[#a3f69c]"></span>
          <span class="text-white/90">
            {{ $tahunAjaran->nama ?? 'TA 2024/2025' }} @if($tahunAjaran) — Semester {{ $tahunAjaran->semester }} @endif
          </span>
        </p>

        <p class="text-xs text-sky-200/90 mt-0.5">
          Login sebagai <strong class="text-white">{{ auth()->user()->role->nama_role }}</strong> &bull; {{ now()->translatedFormat('l, d F Y') }}
        </p>
      </div>

      <div class="flex items-center gap-3 shrink-0">
        <div class="px-4 py-2.5 rounded-xl bg-white/15 backdrop-blur-md text-white border border-white/20 flex flex-col text-right">
          <span class="text-[10px] text-sky-100 uppercase tracking-wider font-bold">Terakhir Diperbarui</span>
          <span class="font-mono text-xs font-bold">{{ now()->format('H:i') }} WIB</span>
        </div>
      </div>
    </div>
  </div>

  <!-- 2. Metric Summary Bento Cards (4-Cols) -->
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
    
    <!-- 1. Total Siswa Aktif (Hero Card dengan Biru Perisai Logo #0288d1 & Aksen Hijau Adiwiyata) -->
    <div class="p-6 rounded-2xl bg-gradient-to-br from-[#0288d1] to-[#00639a] text-white shadow-md flex flex-col justify-between border border-[#0288d1]/40 relative overflow-hidden">
      <div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-[#a3f69c]/20 blur-xl pointer-events-none"></div>
      <div class="flex items-start justify-between relative z-10">
        <div class="flex flex-col">
          <span class="text-xs text-white/80 uppercase tracking-wider font-bold">Total Siswa Aktif</span>
          <span class="text-3xl font-extrabold text-white tracking-tight mt-1">{{ number_format($totalSiswa, 0, ',', '.') }}</span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-white border border-white/25">
          <span class="material-symbols-outlined text-2xl">groups</span>
        </div>
      </div>
      <div class="mt-4 pt-3 flex items-center justify-between bg-black/15 backdrop-blur-sm px-3 py-2 rounded-xl border border-white/10 relative z-10">
        <div class="flex items-center gap-1.5 text-[#a3f69c] text-xs font-bold">
          <span class="material-symbols-outlined text-sm">check_circle</span>
          <span>Status Dapodik Terverifikasi</span>
        </div>
        <span class="text-[11px] text-white/85">{{ $totalKelas }} Rombel</span>
      </div>
    </div>

    <!-- 2. Guru & Tenaga Kependidikan -->
    <div class="p-6 rounded-2xl bg-white border border-[#b9ddf5]/70 shadow-sm flex flex-col justify-between">
      <div class="flex items-start justify-between">
        <div class="flex flex-col">
          <span class="text-xs text-on-surface-variant uppercase tracking-wider font-bold">Tenaga Pendidik</span>
          <span class="text-3xl font-extrabold text-tertiary tracking-tight mt-1">{{ $totalGuru }} <span class="text-base font-semibold text-slate-500">Guru</span></span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-adiwiyata-light border border-adiwiyata-leaf/30 flex items-center justify-center text-tertiary">
          <span class="material-symbols-outlined text-2xl">school</span>
        </div>
      </div>
      <div class="mt-4 pt-3 flex items-center gap-2 bg-surface-container-low px-3 py-2 rounded-xl border border-[#b9ddf5]/40">
        <span class="material-symbols-outlined text-tertiary text-base">eco</span>
        <span class="text-xs text-on-surface-variant truncate">PNS, PPPK & Pembina Adiwiyata</span>
      </div>
    </div>

    <!-- 3. Rombongan Belajar (Kelas Aktif) -->
    <div class="p-6 rounded-2xl bg-white border border-[#b9ddf5]/70 shadow-sm flex flex-col justify-between">
      <div class="flex items-start justify-between">
        <div class="flex flex-col">
          <span class="text-xs text-on-surface-variant uppercase tracking-wider font-bold">Rombongan Belajar</span>
          <span class="text-3xl font-extrabold text-primary tracking-tight mt-1">{{ $totalKelas }} <span class="text-base font-semibold text-slate-500">Kelas</span></span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-surface-card-cyan border border-[#0288d1]/30 flex items-center justify-center text-primary">
          <span class="material-symbols-outlined text-2xl">meeting_room</span>
        </div>
      </div>
      <div class="mt-4 pt-3 flex items-center justify-between bg-surface-container-low px-3 py-2 rounded-xl border border-[#b9ddf5]/40">
        <span class="text-xs text-on-surface-variant font-medium">Tingkat Kelas 1 s/d 6</span>
        <span class="text-[10px] px-2 py-0.5 rounded-full bg-adiwiyata-light text-tertiary border border-adiwiyata-leaf/30 font-bold">Aktif Belajar</span>
      </div>
    </div>

    <!-- 4. Warta Berita & Prestasi -->
    <div class="p-6 rounded-2xl bg-white border border-[#b9ddf5]/70 shadow-sm flex flex-col justify-between">
      <div class="flex items-start justify-between">
        <div class="flex flex-col">
          <span class="text-xs text-on-surface-variant uppercase tracking-wider font-bold">Berita & Informasi Publik</span>
          <span class="text-3xl font-extrabold text-amber-600 tracking-tight mt-1">{{ $totalBerita }} <span class="text-base font-semibold text-slate-500">Artikel</span></span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-600">
          <span class="material-symbols-outlined text-2xl">newspaper</span>
        </div>
      </div>
      <div class="mt-4 pt-3 flex items-center justify-between bg-surface-container-low px-3 py-2 rounded-xl border border-[#b9ddf5]/40">
        <span class="text-xs text-on-surface-variant truncate">Terbit di Web Resmi</span>
        <a href="{{ route('berita.index') }}" target="_blank" class="text-[11px] font-bold text-primary hover:underline flex items-center gap-0.5">
          <span>Lihat</span>
          <span class="material-symbols-outlined text-xs">arrow_forward</span>
        </a>
      </div>
    </div>

  </div>

  <!-- 3. Main Dashboard 2-Columns (8 Cols Left, 4 Cols Right) -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Kolom Kiri: Quick Access Bento (8 Cols) -->
    <div class="lg:col-span-8 flex flex-col gap-6">

      <!-- Quick Access Bento Cards (Modul Terintegrasi) -->
      <div class="p-6 rounded-2xl bg-white border border-[#b9ddf5]/70 shadow-sm flex flex-col gap-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[#0288d1] text-xl">grid_view</span>
            <h2 class="text-base font-bold text-on-surface">Akses Cepat Modul Utama</h2>
          </div>
          <span class="text-xs text-slate-500">Pintasan Tercepat</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
          
          <a href="{{ route('portal.siswa.index') }}" 
             class="flex flex-col items-center text-center p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/60 hover:bg-sky-50 hover:border-primary transition-all group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-white text-primary flex items-center justify-center mb-2 shadow-xs group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-xl">badge</span>
            </div>
            <span class="text-xs font-bold text-on-surface group-hover:text-primary">Data Siswa</span>
            <span class="text-[10px] text-slate-500 mt-0.5">{{ $totalSiswa }} Siswa</span>
          </a>

          <a href="{{ route('portal.presensi-guru.index') }}" 
             class="flex flex-col items-center text-center p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/60 hover:bg-sky-50 hover:border-primary transition-all group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-white text-emerald-600 flex items-center justify-center mb-2 shadow-xs group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-xl">where_to_vote</span>
            </div>
            <span class="text-xs font-bold text-on-surface group-hover:text-emerald-600">Presensi Guru</span>
            <span class="text-[10px] text-slate-500 mt-0.5">GPS Geofence</span>
          </a>

          <a href="{{ route('portal.presensi.index') }}" 
             class="flex flex-col items-center text-center p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/60 hover:bg-sky-50 hover:border-primary transition-all group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-white text-teal-600 flex items-center justify-center mb-2 shadow-xs group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-xl">how_to_reg</span>
            </div>
            <span class="text-xs font-bold text-on-surface group-hover:text-teal-600">Presensi Siswa</span>
            <span class="text-[10px] text-slate-500 mt-0.5">Absensi Harian</span>
          </a>

          <a href="{{ route('portal.guru.index') }}" 
             class="flex flex-col items-center text-center p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/60 hover:bg-sky-50 hover:border-primary transition-all group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-white text-blue-600 flex items-center justify-center mb-2 shadow-xs group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-xl">clinical_notes</span>
            </div>
            <span class="text-xs font-bold text-on-surface group-hover:text-blue-600">Portal Guru</span>
            <span class="text-[10px] text-slate-500 mt-0.5">Izin & Dokumen</span>
          </a>

          <a href="{{ route('portal.sarpras.index') }}" 
             class="flex flex-col items-center text-center p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/60 hover:bg-sky-50 hover:border-primary transition-all group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-white text-amber-600 flex items-center justify-center mb-2 shadow-xs group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-xl">inventory_2</span>
            </div>
            <span class="text-xs font-bold text-on-surface group-hover:text-amber-600">Sarpras</span>
            <span class="text-[10px] text-slate-500 mt-0.5">Inventaris Barang</span>
          </a>

          <a href="{{ route('portal.kenaikan-kelas.start') }}" 
             class="flex flex-col items-center text-center p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/60 hover:bg-sky-50 hover:border-primary transition-all group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-white text-indigo-600 flex items-center justify-center mb-2 shadow-xs group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-xl">upgrade</span>
            </div>
            <span class="text-xs font-bold text-on-surface group-hover:text-indigo-600">Kenaikan Kelas</span>
            <span class="text-[10px] text-slate-500 mt-0.5">Wizard Atomik</span>
          </a>

          <a href="{{ route('portal.ijazah.index') }}" 
             class="flex flex-col items-center text-center p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/60 hover:bg-sky-50 hover:border-primary transition-all group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-white text-purple-600 flex items-center justify-center mb-2 shadow-xs group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-xl">workspace_premium</span>
            </div>
            <span class="text-xs font-bold text-on-surface group-hover:text-purple-600">Ijazah Digital</span>
            <span class="text-[10px] text-slate-500 mt-0.5">Arsip Kelulusan</span>
          </a>

          <a href="{{ route('portal.prestasi.index') }}" 
             class="flex flex-col items-center text-center p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/60 hover:bg-sky-50 hover:border-primary transition-all group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-white text-amber-500 flex items-center justify-center mb-2 shadow-xs group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-xl">military_tech</span>
            </div>
            <span class="text-xs font-bold text-on-surface group-hover:text-amber-500">Prestasi</span>
            <span class="text-[10px] text-slate-500 mt-0.5">Piagam Siswa</span>
          </a>

        </div>
      </div>

    </div>

    <!-- Kolom Kanan: Agenda (4 Cols) -->
    <div class="lg:col-span-4 flex flex-col gap-6">

      <!-- Agenda & Kegiatan Sekolah Mendatang -->
      <div class="p-6 rounded-2xl bg-white border border-[#b9ddf5]/70 shadow-sm flex flex-col gap-4">
        <div class="flex items-center justify-between">
          <h2 class="text-sm font-bold text-on-surface">Agenda & Program Sekolah</h2>
          <span class="material-symbols-outlined text-[#0288d1] text-lg">calendar_month</span>
        </div>

        <div class="flex flex-col gap-3">
          <!-- Agenda 1: Adiwiyata Bersih -->
          <div class="p-3.5 rounded-xl bg-adiwiyata-light/60 border border-adiwiyata-leaf/30 flex items-start gap-3">
            <div class="w-9 h-9 rounded-lg bg-tertiary-container text-white flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-lg">recycling</span>
            </div>
            <div class="flex flex-col gap-0.5">
              <span class="font-bold text-xs text-on-surface">Aksi Adiwiyata & Kompos Mandiri</span>
              <span class="text-[11px] text-on-surface-variant">Jumat Berkah &bull; Perawatan Green House</span>
              <span class="text-[10px] text-tertiary font-bold mt-0.5">Budaya Lingkungan</span>
            </div>
          </div>

          <!-- Agenda 2: Penilaian Tengah Semester / Ujian -->
          <div class="p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/50 flex items-start gap-3">
            <div class="w-9 h-9 rounded-lg bg-[#cee5ff] text-[#0288d1] flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-lg">edit_calendar</span>
            </div>
            <div class="flex flex-col gap-0.5">
              <span class="font-bold text-xs text-on-surface">Sinkronisasi Dapodik & Raport</span>
              <span class="text-[11px] text-on-surface-variant">Verifikasi Nilai dan Kelulusan Kelas 6</span>
              <span class="text-[10px] text-[#0288d1] font-bold mt-0.5">Administrasi Akademik</span>
            </div>
          </div>
        </div>
      </div>

    </div>

  </div>

</div>
@endsection
