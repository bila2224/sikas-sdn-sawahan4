<?php $__env->startSection('title', 'Dashboard Kas & Administrasi'); ?>

<?php $__env->startSection('content'); ?>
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
            Buku Kas & Administrasi Digital
          </span>
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#186a22] text-white text-[11px] uppercase tracking-wider font-bold shadow-xs">
            <span class="material-symbols-outlined text-sm text-[#a3f69c]" style="font-variation-settings: 'FILL' 1;">eco</span>
            Adiwiyata Mandiri
          </span>
        </div>

        <h1 class="text-xl sm:text-2xl md:text-3xl font-extrabold tracking-tight text-white mt-1">
          Selamat Datang, <?php echo e(auth()->user()->nama); ?> 👋
        </h1>

        <p class="text-xs sm:text-sm text-sky-100 flex flex-wrap items-center gap-2">
          <span class="font-bold text-[#fbc02d]">Motto:</span> 
          “Berbudi, Berbudaya Lingkungan, Berprestasi”
          <span class="inline-block w-1.5 h-1.5 rounded-full bg-[#a3f69c]"></span>
          <span class="text-white/90">
            <?php echo e($tahunAjaran->nama ?? 'TA 2024/2025'); ?> <?php if($tahunAjaran): ?> — Semester <?php echo e($tahunAjaran->semester); ?> <?php endif; ?>
          </span>
        </p>

        <p class="text-xs text-sky-200/90 mt-0.5">
          Login sebagai <strong class="text-white"><?php echo e(auth()->user()->role->nama_role); ?></strong> &bull; <?php echo e(now()->translatedFormat('l, d F Y')); ?>

        </p>
      </div>

      <div class="flex items-center gap-3 shrink-0">
        <div class="px-4 py-2.5 rounded-xl bg-white/15 backdrop-blur-md text-white border border-white/20 flex flex-col text-right">
          <span class="text-[10px] text-sky-100 uppercase tracking-wider font-bold">Terakhir Diperbarui</span>
          <span class="font-mono text-xs font-bold"><?php echo e(now()->format('H:i')); ?> WIB</span>
        </div>
        <a href="<?php echo e(route('portal.presensi.index')); ?>" 
           class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-[#0288d1] text-xs sm:text-sm font-bold shadow-md hover:bg-sky-50 transition-all">
          <span class="material-symbols-outlined text-base">how_to_reg</span>
          <span>Presensi Siswa</span>
        </a>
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
          <span class="text-3xl font-extrabold text-white tracking-tight mt-1"><?php echo e(number_format($totalSiswa, 0, ',', '.')); ?></span>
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
        <span class="text-[11px] text-white/85"><?php echo e($totalKelas); ?> Rombel</span>
      </div>
    </div>

    <!-- 2. Guru & Tenaga Kependidikan -->
    <div class="p-6 rounded-2xl bg-white border border-[#b9ddf5]/70 shadow-sm flex flex-col justify-between">
      <div class="flex items-start justify-between">
        <div class="flex flex-col">
          <span class="text-xs text-on-surface-variant uppercase tracking-wider font-bold">Tenaga Pendidik</span>
          <span class="text-3xl font-extrabold text-tertiary tracking-tight mt-1"><?php echo e($totalGuru); ?> <span class="text-base font-semibold text-slate-500">Guru</span></span>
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
          <span class="text-3xl font-extrabold text-primary tracking-tight mt-1"><?php echo e($totalKelas); ?> <span class="text-base font-semibold text-slate-500">Kelas</span></span>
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
          <span class="text-3xl font-extrabold text-amber-600 tracking-tight mt-1"><?php echo e($totalBerita); ?> <span class="text-base font-semibold text-slate-500">Artikel</span></span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-600">
          <span class="material-symbols-outlined text-2xl">newspaper</span>
        </div>
      </div>
      <div class="mt-4 pt-3 flex items-center justify-between bg-surface-container-low px-3 py-2 rounded-xl border border-[#b9ddf5]/40">
        <span class="text-xs text-on-surface-variant truncate">Terbit di Web Resmi</span>
        <a href="<?php echo e(route('berita.index')); ?>" target="_blank" class="text-[11px] font-bold text-primary hover:underline flex items-center gap-0.5">
          <span>Lihat</span>
          <span class="material-symbols-outlined text-xs">arrow_forward</span>
        </a>
      </div>
    </div>

  </div>

  <!-- 3. Main Dashboard 2-Columns (8 Cols Left, 4 Cols Right) -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Kolom Kiri: Visualisasi Grafik & Quick Access Bento (8 Cols) -->
    <div class="lg:col-span-8 flex flex-col gap-6">

      <!-- Arus Kas & Statistik Semester (Stitch Visualisasi Inline) -->
      <div class="p-6 rounded-2xl bg-white border border-[#b9ddf5]/70 shadow-sm flex flex-col gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div class="flex flex-col">
            <div class="flex items-center gap-2">
              <span class="w-3 h-3 rounded-full bg-[#0288d1] ring-2 ring-[#0288d1]/20"></span>
              <h2 class="text-base font-bold text-on-surface">Tren Arus Kas & Partisipasi Sekolah</h2>
            </div>
            <p class="text-xs text-on-surface-variant mt-0.5">Statistik Pemasukan, Realisasi Kas Kelas & Program Adiwiyata Semester Berjalan</p>
          </div>
          <div class="flex items-center gap-4">
            <div class="flex items-center gap-2">
              <span class="w-3 h-3 rounded-full bg-[#0288d1]"></span>
              <span class="text-xs text-on-surface-variant font-medium">Pemasukan Kas</span>
            </div>
            <div class="flex items-center gap-2">
              <span class="w-3 h-3 rounded-full bg-red-600"></span>
              <span class="text-xs text-on-surface-variant font-medium">Pengeluaran</span>
            </div>
            <span class="text-xs px-2.5 py-1 rounded-lg bg-[#eef4ff] text-[#0288d1] font-bold border border-[#b9ddf5]">6 Bulan</span>
          </div>
        </div>

        <!-- Inline SVG Visualization (Biru Perisai #0288d1 & Aksen Adiwiyata) -->
        <div class="w-full h-56 relative flex items-end">
          <svg class="w-full h-full overflow-visible" fill="none" preserveaspectratio="none" viewbox="0 0 700 200">
            <!-- Grid Lines -->
            <line stroke="#d2e4ff" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="700" y1="20" y2="20"></line>
            <line stroke="#d2e4ff" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="700" y1="80" y2="80"></line>
            <line stroke="#d2e4ff" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="700" y1="140" y2="140"></line>
            <!-- Pemasukan Bars / Gradient Area -->
            <path d="M 50 160 L 160 110 L 270 130 L 380 70 L 490 85 L 600 40 L 600 190 L 50 190 Z" fill="url(#pemasukanGrad)" opacity="0.3"></path>
            <path d="M 50 160 L 160 110 L 270 130 L 380 70 L 490 85 L 600 40" stroke="#0288d1" stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5"></path>
            <!-- Pengeluaran Line -->
            <path d="M 50 175 L 160 145 L 270 150 L 380 110 L 490 120 L 600 95" stroke="#ba1a1a" stroke-dasharray="6 4" stroke-linecap="round" stroke-width="2.5"></path>
            <!-- Dots Pemasukan -->
            <circle cx="50" cy="160" fill="#0288d1" r="5"></circle>
            <circle cx="160" cy="110" fill="#0288d1" r="5"></circle>
            <circle cx="270" cy="130" fill="#0288d1" r="5"></circle>
            <circle cx="380" cy="70" fill="#0288d1" r="6" stroke="#ffffff" stroke-width="2.5"></circle>
            <circle cx="490" cy="85" fill="#0288d1" r="5"></circle>
            <circle cx="600" cy="40" fill="#0288d1" r="6.5" stroke="#ffffff" stroke-width="2.5"></circle>
            <!-- Dots Pengeluaran -->
            <circle cx="50" cy="175" fill="#ba1a1a" r="3.5"></circle>
            <circle cx="160" cy="145" fill="#ba1a1a" r="3.5"></circle>
            <circle cx="270" cy="150" fill="#ba1a1a" r="3.5"></circle>
            <circle cx="380" cy="110" fill="#ba1a1a" r="3.5"></circle>
            <circle cx="490" cy="120" fill="#ba1a1a" r="3.5"></circle>
            <circle cx="600" cy="95" fill="#ba1a1a" r="4" stroke="#ffffff" stroke-width="1.5"></circle>
            <defs>
              <lineargradient id="pemasukanGrad" x1="0" x2="0" y1="0" y2="1">
                <stop offset="0%" stop-color="#0288d1" stop-opacity="0.7"></stop>
                <stop offset="60%" stop-color="#29b6f6" stop-opacity="0.3"></stop>
                <stop offset="100%" stop-color="#eef4ff" stop-opacity="0.0"></stop>
              </lineargradient>
            </defs>
          </svg>
        </div>

        <!-- Month Labels -->
        <div class="flex justify-between px-6 pt-1 text-xs text-on-surface-variant font-bold">
          <span>Okt</span>
          <span>Nov</span>
          <span>Des</span>
          <span>Jan</span>
          <span>Feb</span>
          <span class="text-[#0288d1]">Mar (Berjalan)</span>
        </div>

        <!-- Highlight Banner Adiwiyata & BOS -->
        <div class="p-4 rounded-xl bg-adiwiyata-light/70 border border-adiwiyata-leaf/30 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-tertiary-container text-white flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-xl">energy_savings_leaf</span>
            </div>
            <div class="flex flex-col">
              <span class="text-xs sm:text-sm font-bold text-on-surface">Alokasi Program Adiwiyata Terpadu</span>
              <span class="text-xs text-on-surface-variant">Bank sampah siswa, kebun hidroponik & pemilahan organik terealisasi 82%</span>
            </div>
          </div>
          <span class="font-mono text-xs text-tertiary font-bold shrink-0 bg-white px-3 py-1.5 rounded-lg border border-adiwiyata-leaf/30">
            Realisasi Rp 3.450.000
          </span>
        </div>
      </div>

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
          
          <a href="<?php echo e(route('portal.siswa.index')); ?>" 
             class="flex flex-col items-center text-center p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/60 hover:bg-sky-50 hover:border-primary transition-all group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-white text-primary flex items-center justify-center mb-2 shadow-xs group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-xl">badge</span>
            </div>
            <span class="text-xs font-bold text-on-surface group-hover:text-primary">Data Siswa</span>
            <span class="text-[10px] text-slate-500 mt-0.5"><?php echo e($totalSiswa); ?> Siswa</span>
          </a>

          <a href="<?php echo e(route('portal.presensi.index')); ?>" 
             class="flex flex-col items-center text-center p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/60 hover:bg-sky-50 hover:border-primary transition-all group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-white text-emerald-600 flex items-center justify-center mb-2 shadow-xs group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-xl">how_to_reg</span>
            </div>
            <span class="text-xs font-bold text-on-surface group-hover:text-emerald-600">Presensi</span>
            <span class="text-[10px] text-slate-500 mt-0.5">GPS Geofence</span>
          </a>

          <a href="<?php echo e(route('portal.guru.index')); ?>" 
             class="flex flex-col items-center text-center p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/60 hover:bg-sky-50 hover:border-primary transition-all group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-white text-blue-600 flex items-center justify-center mb-2 shadow-xs group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-xl">clinical_notes</span>
            </div>
            <span class="text-xs font-bold text-on-surface group-hover:text-blue-600">Portal Guru</span>
            <span class="text-[10px] text-slate-500 mt-0.5">Izin & Dokumen</span>
          </a>

          <a href="<?php echo e(route('portal.sarpras.index')); ?>" 
             class="flex flex-col items-center text-center p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/60 hover:bg-sky-50 hover:border-primary transition-all group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-white text-amber-600 flex items-center justify-center mb-2 shadow-xs group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-xl">inventory_2</span>
            </div>
            <span class="text-xs font-bold text-on-surface group-hover:text-amber-600">Sarpras</span>
            <span class="text-[10px] text-slate-500 mt-0.5">Inventaris Barang</span>
          </a>

          <a href="<?php echo e(route('portal.kenaikan-kelas.start')); ?>" 
             class="flex flex-col items-center text-center p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/60 hover:bg-sky-50 hover:border-primary transition-all group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-white text-indigo-600 flex items-center justify-center mb-2 shadow-xs group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-xl">upgrade</span>
            </div>
            <span class="text-xs font-bold text-on-surface group-hover:text-indigo-600">Kenaikan Kelas</span>
            <span class="text-[10px] text-slate-500 mt-0.5">Wizard Atomik</span>
          </a>

          <a href="<?php echo e(route('portal.ijazah.index')); ?>" 
             class="flex flex-col items-center text-center p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/60 hover:bg-sky-50 hover:border-primary transition-all group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-white text-purple-600 flex items-center justify-center mb-2 shadow-xs group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-xl">workspace_premium</span>
            </div>
            <span class="text-xs font-bold text-on-surface group-hover:text-purple-600">Ijazah Digital</span>
            <span class="text-[10px] text-slate-500 mt-0.5">Arsip Kelulusan</span>
          </a>

          <a href="<?php echo e(route('portal.mbr.index')); ?>" 
             class="flex flex-col items-center text-center p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/60 hover:bg-sky-50 hover:border-primary transition-all group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-white text-rose-600 flex items-center justify-center mb-2 shadow-xs group-hover:scale-105 transition-transform">
              <span class="material-symbols-outlined text-xl">card_giftcard</span>
            </div>
            <span class="text-xs font-bold text-on-surface group-hover:text-rose-600">Data GAMIS</span>
            <span class="text-[10px] text-slate-500 mt-0.5">Seragam & Sepatu</span>
          </a>

          <a href="<?php echo e(route('portal.prestasi.index')); ?>" 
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

    <!-- Kolom Kanan: Aksi Cepat, Ketercapaian Kas Kelas & Agenda (4 Cols) -->
    <div class="lg:col-span-4 flex flex-col gap-6">

      <!-- Aksi Cepat Kas & Administrasi -->
      <div class="p-6 rounded-2xl bg-white border border-[#b9ddf5]/70 shadow-sm flex flex-col gap-4">
        <h2 class="text-sm font-bold text-on-surface">Aksi Cepat Kas & Administrasi</h2>
        <div class="grid grid-cols-2 gap-3">
          
          <?php if(auth()->user()->role->nama_role === 'Admin'): ?>
          <a href="<?php echo e(route('portal.siswa.create')); ?>" 
             class="flex flex-col items-center justify-center gap-2 p-3.5 rounded-xl bg-[#0288d1] text-white shadow-[0_4px_12px_rgba(2,136,209,0.25)] hover:bg-[#0077b6] transition-all text-center group cursor-pointer">
            <span class="material-symbols-outlined text-2xl group-hover:scale-110 transition-transform">person_add</span>
            <span class="font-bold text-xs">Tambah Siswa</span>
          </a>
          <?php else: ?>
          <a href="<?php echo e(route('portal.siswa.index')); ?>" 
             class="flex flex-col items-center justify-center gap-2 p-3.5 rounded-xl bg-[#0288d1] text-white shadow-[0_4px_12px_rgba(2,136,209,0.25)] hover:bg-[#0077b6] transition-all text-center group cursor-pointer">
            <span class="material-symbols-outlined text-2xl group-hover:scale-110 transition-transform">badge</span>
            <span class="font-bold text-xs">Data Siswa</span>
          </a>
          <?php endif; ?>

          <a href="<?php echo e(route('portal.presensi.index')); ?>" 
             class="flex flex-col items-center justify-center gap-2 p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/70 text-[#0288d1] hover:bg-sky-50 transition-colors text-center cursor-pointer">
            <span class="material-symbols-outlined text-2xl">check_box</span>
            <span class="font-bold text-xs">Input Presensi</span>
          </a>

          <?php if(auth()->user()->role->nama_role === 'Admin'): ?>
          <a href="<?php echo e(route('portal.surat.index')); ?>" 
             class="flex flex-col items-center justify-center gap-2 p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/70 text-on-surface-variant hover:bg-slate-100 transition-colors text-center cursor-pointer">
            <span class="material-symbols-outlined text-2xl">mail</span>
            <span class="font-bold text-xs">Arsip Surat</span>
          </a>
          <?php else: ?>
          <a href="<?php echo e(route('portal.presensi.rekap')); ?>" 
             class="flex flex-col items-center justify-center gap-2 p-3.5 rounded-xl bg-surface-container-low border border-[#b9ddf5]/70 text-on-surface-variant hover:bg-slate-100 transition-colors text-center cursor-pointer">
            <span class="material-symbols-outlined text-2xl">summarize</span>
            <span class="font-bold text-xs">Rekap Presensi</span>
          </a>
          <?php endif; ?>

          <?php if(auth()->user()->role->nama_role === 'Admin'): ?>
          <a href="<?php echo e(route('portal.cms.berita.create')); ?>" 
             class="flex flex-col items-center justify-center gap-2 p-3.5 rounded-xl bg-adiwiyata-light/60 border border-adiwiyata-leaf/30 text-tertiary hover:bg-adiwiyata-light transition-colors text-center cursor-pointer">
            <span class="material-symbols-outlined text-2xl">edit_note</span>
            <span class="font-bold text-xs">Tulis Berita</span>
          </a>
          <?php else: ?>
          <a href="<?php echo e(route('portal.guru.index')); ?>" 
             class="flex flex-col items-center justify-center gap-2 p-3.5 rounded-xl bg-adiwiyata-light/60 border border-adiwiyata-leaf/30 text-tertiary hover:bg-adiwiyata-light transition-colors text-center cursor-pointer">
            <span class="material-symbols-outlined text-2xl">clinical_notes</span>
            <span class="font-bold text-xs">Portal Guru</span>
          </a>
          <?php endif; ?>

        </div>
      </div>

      <!-- Ketercapaian Kas & Presensi Rombel (Kelas 1 s/d 6) -->
      <div class="p-6 rounded-2xl bg-white border border-[#b9ddf5]/70 shadow-sm flex flex-col gap-4">
        <div class="flex items-center justify-between">
          <div class="flex flex-col">
            <h2 class="text-sm font-bold text-on-surface">Ketercapaian Kas & Presensi</h2>
            <span class="text-[11px] text-on-surface-variant">Rata-rata per tingkat kelas</span>
          </div>
          <span class="text-[10px] px-2 py-0.5 rounded-md bg-[#cee5ff] text-[#0288d1] font-bold border border-[#b9ddf5]">Kelas 1-6</span>
        </div>

        <div class="flex flex-col gap-3.5">
          <!-- Kelas 1 -->
          <div class="flex flex-col gap-1">
            <div class="flex justify-between items-center text-xs">
              <span class="font-bold text-on-surface">Tingkat Kelas 1</span>
              <span class="font-mono text-on-surface-variant font-bold">96% <span class="text-tertiary font-semibold">(Tertib)</span></span>
            </div>
            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
              <div class="h-full rounded-full bg-[#0288d1]" style="width: 96%"></div>
            </div>
          </div>

          <!-- Kelas 2 -->
          <div class="flex flex-col gap-1">
            <div class="flex justify-between items-center text-xs">
              <span class="font-bold text-on-surface">Tingkat Kelas 2</span>
              <span class="font-mono text-on-surface-variant font-bold">92% <span class="text-tertiary font-semibold">(Tertib)</span></span>
            </div>
            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
              <div class="h-full rounded-full bg-[#0288d1]" style="width: 92%"></div>
            </div>
          </div>

          <!-- Kelas 3 -->
          <div class="flex flex-col gap-1">
            <div class="flex justify-between items-center text-xs">
              <span class="font-bold text-on-surface">Tingkat Kelas 3</span>
              <span class="font-mono text-on-surface-variant font-bold">95% <span class="text-tertiary font-semibold">(Tertib)</span></span>
            </div>
            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
              <div class="h-full rounded-full bg-[#0288d1]" style="width: 95%"></div>
            </div>
          </div>

          <!-- Kelas 4 -->
          <div class="flex flex-col gap-1">
            <div class="flex justify-between items-center text-xs">
              <span class="font-bold text-on-surface">Tingkat Kelas 4</span>
              <span class="font-mono text-on-surface-variant font-bold">89% <span class="text-sky-600 font-semibold">(Baik)</span></span>
            </div>
            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
              <div class="h-full rounded-full bg-sky-500" style="width: 89%"></div>
            </div>
          </div>

          <!-- Kelas 5 (Aksen Hijau Adiwiyata) -->
          <div class="flex flex-col gap-1">
            <div class="flex justify-between items-center text-xs">
              <span class="font-bold text-on-surface">Tingkat Kelas 5 (Adiwiyata)</span>
              <span class="font-mono text-on-surface-variant font-bold">98% <span class="text-tertiary font-semibold">(Sangat Baik)</span></span>
            </div>
            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
              <div class="h-full rounded-full bg-tertiary" style="width: 98%"></div>
            </div>
          </div>

          <!-- Kelas 6 -->
          <div class="flex flex-col gap-1">
            <div class="flex justify-between items-center text-xs">
              <span class="font-bold text-on-surface">Tingkat Kelas 6</span>
              <span class="font-mono text-on-surface-variant font-bold">91% <span class="text-sky-600 font-semibold">(Persiapan Kelulusan)</span></span>
            </div>
            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
              <div class="h-full rounded-full bg-sky-500" style="width: 91%"></div>
            </div>
          </div>
        </div>
      </div>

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
<?php $__env->stopSection(); ?>

<<<<<<<< HEAD:storage/framework/views/388af4c24e37ccf21466e36c50cae9d1.php
<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/dashboard.blade.php ENDPATH**/ ?>
========
<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views/internal/dashboard.blade.php ENDPATH**/ ?>
>>>>>>>> 9239363adfe16a8eeae464fe9639e33e192a9a52:storage/framework/views/283d5ebcb9570b749e2384197d9f9423.php
