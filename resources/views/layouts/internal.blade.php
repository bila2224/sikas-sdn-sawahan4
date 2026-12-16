<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'Dashboard') — SIKAS SDN Sawahan IV/343 Surabaya</title>

    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "primary": "#0288d1",
              "primary-container": "#007abc",
              "primary-dark": "#01579b",
              "primary-cyan": "#00a3ff",
              "secondary": "#1860a4",
              "secondary-container": "#7ab3fd",
              "secondary-fixed": "#d3e4ff",
              "tertiary": "#16a34a",
              "tertiary-container": "#15803d",
              "adiwiyata-leaf": "#4caf50",
              "adiwiyata-light": "#e8f5e9",
              "surface-card-cyan": "#f0f8fd",
              "surface-container-lowest": "#ffffff",
              "surface-container-low": "#eef4ff",
              "surface-container": "#e5eeff",
              "surface-container-high": "#dbe9ff",
              "surface-ice-soft": "#ebf5fb",
              "surface-ice-tint": "#eef6fc",
              "border-ice-subtle": "#b9ddf5",
              "border-ice-medium": "#8ec6ee",
              "on-surface": "#071d31",
              "on-surface-variant": "#3f4851",
              "outline": "#707882",
              "outline-variant": "#bfc7d2",
              "error": "#ba1a1a",
              "error-container": "#ffdad6",
              "on-error-container": "#93000a",
              "primary-fixed": "#cee5ff",
              "on-primary-fixed": "#001d32"
            },
            fontFamily: {
              sans: ["Plus Jakarta Sans", "sans-serif"],
              mono: ["JetBrains Mono", "monospace"]
            }
          }
        }
      }
    </script>

    <!-- Legacy / Modular Stylesheet (Updated to Lentera Sawahan IV tokens) -->
    <link rel="stylesheet" href="{{ asset('css/internal.css') }}"/>

    <style>
      @layer base {
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
      }
      /* Custom scrollbar for sidebar */
      .sidebar-scroll::-webkit-scrollbar {
        width: 4px;
      }
      .sidebar-scroll::-webkit-scrollbar-track {
        background: transparent;
      }
      .sidebar-scroll::-webkit-scrollbar-thumb {
        background: #b9ddf5;
        border-radius: 4px;
      }
      .sidebar-scroll::-webkit-scrollbar-thumb:hover {
        background: #0288d1;
      }
    </style>
</head>
<body class="bg-[#eef4ff] font-sans text-on-surface antialiased min-h-screen">

  @php
    $isAdminSidebar = auth()->user()->role->nama_role === 'Admin';
    $isKepsekSidebar = auth()->user()->role->nama_role === 'Kepala Sekolah';
    $isGuruBiasaSidebar = auth()->user()->role->nama_role === 'Guru Kelas';
    $isGuruSarprasSidebar = auth()->user()->role->nama_role === 'Guru Sarpras';
    $isSecuritySidebar = auth()->user()->role->nama_role === 'Security';

    // Active status for navigation groups
    $aktifCms = request()->routeIs('portal.cms.beranda.*', 'portal.cms.profil.*', 'portal.cms.guru.*', 'portal.cms.berita.*', 'portal.cms.alumni.*');
    $aktifAkademik = request()->routeIs('portal.siswa.*', 'portal.presensi.*', 'portal.kenaikan-kelas.*', 'portal.ijazah.*', 'portal.prestasi.*');
    $aktifGuru = request()->routeIs('portal.guru.*', 'portal.dokumen-guru.*', 'portal.izin-guru.*');
    $aktifSarpras = request()->routeIs('portal.sarpras.*', 'portal.kategori-sarpras.*', 'portal.peminjaman-sarpras.*');
    $aktifPengaturan = request()->routeIs('portal.kelas.*', 'portal.tahun-ajaran.*', 'portal.pengaturan-sekolah.*');
    $aktifSurat = request()->routeIs('portal.surat-template.*', 'portal.surat.*');
    $aktifAdministrasi = request()->routeIs('portal.users.*');

    $totalNotif = ($jumlahDokumenMenunggu ?? 0) + ($jumlahIzinMenunggu ?? 0);
  @endphp

  <!-- Mobile Overlay Backdrop -->
  <div id="sidebarBackdrop" 
       class="fixed inset-0 bg-slate-900/40 z-40 backdrop-blur-xs hidden transition-opacity lg:hidden"
       onclick="closeSidebar()"></div>

  <!-- SIDEBAR NAVIGATION (Lentera Sawahan IV) -->
  <aside id="sidebarDrawer"
         class="fixed left-0 top-0 h-full w-72 bg-[#eef4ff]/95 backdrop-blur-md border-r border-[#b9ddf5]/70 shadow-[0_1px_12px_rgba(2,136,209,0.06)] z-50 flex flex-col justify-between transition-transform duration-300 -translate-x-full lg:translate-x-0">
    
    <div class="flex flex-col h-full overflow-hidden">
      
      <!-- School Logo & App Brand Header -->
      <div class="h-20 flex items-center justify-between px-6 bg-surface-container-low/80 border-b border-[#b9ddf5]/60 shrink-0">
        <a href="{{ route('portal.dashboard') }}" class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center p-1 border border-[#b9ddf5]/70 overflow-hidden shrink-0">
            <img alt="Logo SDN Sawahan IV/343 Surabaya" 
                 class="w-full h-full object-contain" 
                 src="{{ asset('images/logo-sekolah.jpg') }}"
                 onerror="this.onerror=null; this.src='{{ asset('images/logo-sekolah.png') }}';"/>
          </div>
          <div class="flex flex-col">
            <span class="font-extrabold text-base text-[#0288d1] tracking-tight leading-tight">SIKAS</span>
            <span class="text-[11px] text-on-surface-variant font-bold uppercase tracking-wider">SDN Sawahan IV/343</span>
          </div>
        </a>
        <button type="button" 
                class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:bg-slate-200 transition-colors" 
                onclick="closeSidebar()" 
                title="Tutup Menu">
          <span class="material-symbols-outlined text-lg">close</span>
        </button>
      </div>

      <!-- Adiwiyata Badge Pill -->
      <div class="px-5 py-3 shrink-0">
        <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-adiwiyata-light border border-adiwiyata-leaf/30 text-tertiary text-xs shadow-2xs font-semibold">
          <span class="material-symbols-outlined text-base text-adiwiyata-leaf" style="font-variation-settings: 'FILL' 1;">eco</span>
          <span>Sekolah Adiwiyata Surabaya</span>
        </div>
      </div>

      <!-- Navigation Links (Scrollable Container) -->
      <nav class="flex-1 overflow-y-auto px-4 space-y-1.5 sidebar-scroll pb-6">
        
        <!-- Home / Dashboard Kas (Disembunyikan untuk Security) -->
        @if(!$isSecuritySidebar)
        <a href="{{ route('portal.dashboard') }}" 
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all font-semibold text-sm {{ request()->routeIs('portal.dashboard') ? 'bg-[#0288d1] text-white shadow-[0_4px_12px_rgba(2,136,209,0.3)]' : 'text-on-surface-variant hover:bg-surface-container-high/60 hover:text-primary' }}">
          <span class="material-symbols-outlined text-xl {{ request()->routeIs('portal.dashboard') ? 'text-white' : 'text-[#0288d1]' }}">dashboard</span>
          <span>Dashboard</span>
        </a>
        @endif

        <!-- CMS WEBSITE (Admin Only) -->
        @if($isAdminSidebar)
        <div class="accordion-group">
          <button type="button" 
                  onclick="toggleAccordion('accCms')"
                  class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ $aktifCms ? 'bg-sky-100/70 text-primary' : 'text-on-surface-variant hover:bg-surface-container-high/60 hover:text-primary' }}">
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-xl text-sky-600">language</span>
              <span>CMS Website</span>
            </div>
            <span id="icon-accCms" class="material-symbols-outlined text-base transition-transform duration-200 {{ $aktifCms ? 'rotate-90' : '' }}">chevron_right</span>
          </button>
          <div id="content-accCms" class="pl-8 pr-1 mt-1 space-y-1 {{ $aktifCms ? '' : 'hidden' }}">
            <a href="{{ route('portal.cms.beranda.edit') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.cms.beranda.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">home_pin</span>
              <span>Kelola Beranda</span>
            </a>
            <a href="{{ route('portal.cms.profil.edit') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.cms.profil.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">apartment</span>
              <span>Kelola Profil</span>
            </a>
            <a href="{{ route('portal.cms.guru.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.cms.guru.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">group</span>
              <span>Tenaga Pendidik</span>
            </a>
            <a href="{{ route('portal.cms.berita.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.cms.berita.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">newspaper</span>
              <span>Kelola Berita</span>
            </a>
            <a href="{{ route('portal.cms.alumni.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.cms.alumni.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">school</span>
              <span>Tracer Alumni</span>
            </a>
          </div>
        </div>
        @endif

        <!-- DATA SISWA & AKADEMIK (Admin & Guru Kelas) -->
        @if($isAdminSidebar || $isGuruBiasaSidebar)
        <div class="accordion-group">
          <button type="button" 
                  onclick="toggleAccordion('accAkademik')"
                  class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ $aktifAkademik ? 'bg-sky-100/70 text-primary' : 'text-on-surface-variant hover:bg-surface-container-high/60 hover:text-primary' }}">
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-xl text-sky-600">groups</span>
              <span>Data Siswa</span>
            </div>
            <span id="icon-accAkademik" class="material-symbols-outlined text-base transition-transform duration-200 {{ $aktifAkademik ? 'rotate-90' : '' }}">chevron_right</span>
          </button>
          <div id="content-accAkademik" class="pl-8 pr-1 mt-1 space-y-1 {{ $aktifAkademik ? '' : 'hidden' }}">
            <a href="{{ route('portal.siswa.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.siswa.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">badge</span>
              <span>Daftar Siswa</span>
            </a>
            <a href="{{ route('portal.presensi.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.presensi.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">how_to_reg</span>
              <span>Presensi Siswa</span>
            </a>
            <a href="{{ route('portal.kenaikan-kelas.start') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.kenaikan-kelas.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">upgrade</span>
              <span>Kenaikan Kelas</span>
            </a>
            <a href="{{ route('portal.ijazah.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.ijazah.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">workspace_premium</span>
              <span>Ijazah Digital</span>
            </a>
            <a href="{{ route('portal.prestasi.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.prestasi.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">military_tech</span>
              <span>Prestasi Siswa</span>
            </a>
          </div>
        </div>
        @endif

        <!-- PORTAL GURU (Admin, Guru Kelas, Kepsek) -->
        @if($isAdminSidebar || $isGuruBiasaSidebar || $isKepsekSidebar || $isSecuritySidebar)
        <a href="{{ route('portal.guru.index') }}" 
           class="flex items-center justify-between px-4 py-2.5 rounded-xl transition-all font-semibold text-sm {{ $aktifGuru ? 'bg-[#0288d1] text-white shadow-[0_4px_12px_rgba(2,136,209,0.3)]' : 'text-on-surface-variant hover:bg-surface-container-high/60 hover:text-primary' }}">
          <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-xl {{ $aktifGuru ? 'text-white' : 'text-emerald-600' }}">clinical_notes</span>
            <span>Portal Guru</span>
          </div>
          @if($totalNotif > 0)
            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $aktifGuru ? 'bg-white text-primary' : 'bg-red-500 text-white animate-pulse' }}">
              {{ $totalNotif }}
            </span>
          @endif
        </a>
        @endif

        <!-- SARANA PRASARANA (Admin & Guru Sarpras) -->
        @if($isAdminSidebar || $isGuruSarprasSidebar)
        <div class="accordion-group">
          <button type="button" 
                  onclick="toggleAccordion('accSarpras')"
                  class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ $aktifSarpras ? 'bg-sky-100/70 text-primary' : 'text-on-surface-variant hover:bg-surface-container-high/60 hover:text-primary' }}">
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-xl text-sky-600">inventory_2</span>
              <span>Sarana Prasarana</span>
            </div>
            <span id="icon-accSarpras" class="material-symbols-outlined text-base transition-transform duration-200 {{ $aktifSarpras ? 'rotate-90' : '' }}">chevron_right</span>
          </button>
          <div id="content-accSarpras" class="pl-8 pr-1 mt-1 space-y-1 {{ $aktifSarpras ? '' : 'hidden' }}">
            <a href="{{ route('portal.sarpras.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.sarpras.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">warehouse</span>
              <span>Inventaris Barang</span>
            </a>
            <a href="{{ route('portal.kategori-sarpras.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.kategori-sarpras.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">category</span>
              <span>Kategori Sarpras</span>
            </a>
            <a href="{{ route('portal.peminjaman-sarpras.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.peminjaman-sarpras.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">swap_horizontal_circle</span>
              <span>Peminjaman</span>
            </a>
          </div>
        </div>
        @endif

        <!-- PENGATURAN AKADEMIK (Admin Only) -->
        @if($isAdminSidebar)
        <div class="accordion-group">
          <button type="button" 
                  onclick="toggleAccordion('accPengaturan')"
                  class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ $aktifPengaturan ? 'bg-sky-100/70 text-primary' : 'text-on-surface-variant hover:bg-surface-container-high/60 hover:text-primary' }}">
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-xl text-sky-600">tune</span>
              <span>Pengaturan Sekolah</span>
            </div>
            <span id="icon-accPengaturan" class="material-symbols-outlined text-base transition-transform duration-200 {{ $aktifPengaturan ? 'rotate-90' : '' }}">chevron_right</span>
          </button>
          <div id="content-accPengaturan" class="pl-8 pr-1 mt-1 space-y-1 {{ $aktifPengaturan ? '' : 'hidden' }}">
            <a href="{{ route('portal.kelas.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.kelas.*', 'portal.tahun-ajaran.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">meeting_room</span>
              <span>Kelas & Tahun Ajaran</span>
            </a>
            <a href="{{ route('portal.pengaturan-sekolah.edit') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.pengaturan-sekolah.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">location_on</span>
              <span>Radius GPS Presensi</span>
            </a>
          </div>
        </div>
        @endif

        <!-- SURAT-MENYURAT (Admin Only) -->
        @if($isAdminSidebar)
        <div class="accordion-group">
          <button type="button" 
                  onclick="toggleAccordion('accSurat')"
                  class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ $aktifSurat ? 'bg-sky-100/70 text-primary' : 'text-on-surface-variant hover:bg-surface-container-high/60 hover:text-primary' }}">
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-xl text-sky-600">mail</span>
              <span>Surat-Menyurat</span>
            </div>
            <span id="icon-accSurat" class="material-symbols-outlined text-base transition-transform duration-200 {{ $aktifSurat ? 'rotate-90' : '' }}">chevron_right</span>
          </button>
          <div id="content-accSurat" class="pl-8 pr-1 mt-1 space-y-1 {{ $aktifSurat ? '' : 'hidden' }}">
            <a href="{{ route('portal.surat-template.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.surat-template.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">description</span>
              <span>Template Surat</span>
            </a>
            <a href="{{ route('portal.surat.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.surat.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">mark_email_read</span>
              <span>Arsip Surat Keluar</span>
            </a>
          </div>
        </div>
        @endif

        <!-- ADMINISTRASI PENGGUNA (Admin Only) -->
        @if($isAdminSidebar)
        <div class="accordion-group">
          <button type="button" 
                  onclick="toggleAccordion('accAdmin')"
                  class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ $aktifAdministrasi ? 'bg-sky-100/70 text-primary' : 'text-on-surface-variant hover:bg-surface-container-high/60 hover:text-primary' }}">
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-xl text-sky-600">admin_panel_settings</span>
              <span>Administrasi</span>
            </div>
            <span id="icon-accAdmin" class="material-symbols-outlined text-base transition-transform duration-200 {{ $aktifAdministrasi ? 'rotate-90' : '' }}">chevron_right</span>
          </button>
          <div id="content-accAdmin" class="pl-8 pr-1 mt-1 space-y-1 {{ $aktifAdministrasi ? '' : 'hidden' }}">
            <a href="{{ route('portal.users.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium {{ request()->routeIs('portal.users.*') ? 'bg-primary text-white font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-sky-50' }}">
              <span class="material-symbols-outlined text-base">manage_accounts</span>
              <span>Kelola Pengguna</span>
            </a>
          </div>
        </div>
        @endif
      </nav>
    </div>
  </aside>

  <!-- MAIN APP CONTAINER -->
  <div class="lg:pl-72 flex flex-col min-h-screen w-full overflow-x-hidden">
    
    <!-- TOPBAR HEADER (Lentera Sawahan IV) -->
    <header class="fixed top-0 left-0 right-0 lg:left-72 h-20 bg-[#eef4ff]/90 backdrop-blur-xl border-b border-[#b9ddf5]/70 shadow-[0_1px_10px_rgba(2,136,209,0.05)] z-30 flex items-center justify-between gap-2 px-3 sm:px-6 md:px-8">
      
      <!-- Left: Mobile Toggle & School Title -->
      <div class="flex items-center gap-2 sm:gap-4 min-w-0 flex-1">
        
        <!-- Hamburger Menu Toggle (Mobile) -->
        <button type="button" 
                class="lg:hidden shrink-0 w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white border border-[#b9ddf5] flex items-center justify-center text-primary shadow-xs hover:bg-sky-50 transition-colors"
                onclick="toggleSidebar()"
                aria-label="Toggle menu">
          <span class="material-symbols-outlined text-2xl">menu</span>
        </button>

        <div class="flex flex-col min-w-0 flex-1">
          <span class="font-extrabold text-xs sm:text-sm md:text-base text-[#071d31] tracking-tight truncate">
            SDN SAWAHAN IV/343 SURABAYA
          </span>
          <div class="flex items-center gap-2 min-w-0">
            <span class="text-[11px] text-on-surface-variant hidden sm:inline truncate">
              Sistem Informasi Akademik & Administrasi Sekolah
            </span>
            <span class="w-1.5 h-1.5 rounded-full bg-outline-variant hidden sm:inline shrink-0"></span>
            <span class="text-[10px] sm:text-[11px] px-2 py-0.5 rounded-full bg-surface-container-high text-[#0288d1] font-bold border border-[#b9ddf5] truncate max-w-full inline-block">
              TA {{ $tahunAjaranAktif->nama ?? '2024/2025' }} Semester {{ $tahunAjaranAktif->semester ?? 'Genap' }}
            </span>
          </div>
        </div>

      </div>

      <!-- Right: Actions & User Capsule -->
      <div class="flex items-center gap-1.5 sm:gap-4 shrink-0">
        
        <!-- Link Website Publik -->
        <a href="{{ route('home') }}" 
           target="_blank"
           class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/80 hover:bg-white text-primary text-xs font-semibold border border-[#b9ddf5] transition-all shadow-2xs"
           title="Buka Website Publik Sekolah di Tab Baru">
          <span class="material-symbols-outlined text-sm">open_in_new</span>
          <span>Web Sekolah</span>
        </a>

        <!-- Notification Bell -->
        <div class="relative">
          <a href="{{ $isAdminSidebar ? route('portal.dokumen-guru.index') : route('portal.guru.dokumen') }}" 
             class="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high hover:text-[#0288d1] transition-colors relative bg-surface-container-lowest border border-[#b9ddf5]" 
             title="Notifikasi Dokumen / Izin">
            <span class="material-symbols-outlined text-xl">notifications</span>
            @if($totalNotif > 0)
              <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 rounded-full bg-red-600 ring-2 ring-white"></span>
            @endif
          </a>
        </div>

        <div class="h-8 w-px bg-outline-variant/40 hidden sm:block"></div>

        <!-- User Profile Dropdown -->
        <div class="relative" id="userMenuWrap">
          <button type="button" onclick="toggleUserMenu(event)"
                  class="flex items-center gap-2 sm:gap-3 pl-1 pr-2 py-1 rounded-2xl hover:bg-white/70 transition-colors cursor-pointer">
            <div class="hidden sm:flex flex-col text-right">
              <span class="font-bold text-xs sm:text-sm text-on-surface truncate max-w-[140px]">{{ auth()->user()->nama }}</span>
              <span class="text-[11px] text-tertiary font-semibold flex items-center gap-1 justify-end">
                <span class="w-1.5 h-1.5 rounded-full bg-adiwiyata-leaf"></span>
                {{ auth()->user()->role->nama_role }}
              </span>
            </div>
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#0288d1] text-white flex items-center justify-center shadow-xs font-bold text-sm uppercase ring-2 ring-sky-200">
              {{ strtoupper(substr(auth()->user()->nama, 0, 2)) }}
            </div>
            <span id="userMenuArrow" class="material-symbols-outlined text-base text-slate-500 transition-transform">expand_more</span>
          </button>

          <div id="userMenu"
               class="hidden absolute right-0 mt-2 w-60 bg-white border border-[#b9ddf5] rounded-2xl shadow-xl overflow-hidden z-50">
            <div class="px-4 py-3 bg-[#eef4ff] border-b border-[#b9ddf5]/60">
              <div class="font-bold text-sm text-on-surface truncate">{{ auth()->user()->nama }}</div>
              <div class="text-[11px] text-tertiary font-semibold">{{ auth()->user()->role->nama_role }}</div>
            </div>
            <a href="{{ route('portal.cms.profil-saya.edit') }}"
               class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-on-surface-variant hover:bg-sky-50 hover:text-primary transition-colors">
              <span class="material-symbols-outlined text-xl text-sky-600">account_circle</span>
              <span>Profil Saya</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari Portal SIKAS?')">
              @csrf
              <button type="submit"
                      class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 transition-colors border-t border-slate-100 cursor-pointer">
                <span class="material-symbols-outlined text-xl">logout</span>
                <span>Keluar</span>
              </button>
            </form>
          </div>
        </div>

      </div>

    </header>

    <!-- CONTENT WRAPPER -->
    <main class="w-full max-w-full overflow-x-hidden pt-24 px-3 sm:px-6 md:px-8 pb-12 flex-1">
      @yield('content')
    </main>

    <!-- FOOTER NOTE -->
    <footer class="px-8 py-4 border-t border-[#b9ddf5]/60 text-center text-xs text-slate-500 bg-[#eef4ff]">
      &copy; {{ date('Y') }} SIKAS SDN Sawahan IV/343 Surabaya &bull; Lentera Sawahan IV Design System &bull; Terhubung dengan BKU Pemkot Surabaya
    </footer>

  </div>

  <!-- SCRIPTS -->
  <script>
    function toggleSidebar() {
      const drawer = document.getElementById('sidebarDrawer');
      const backdrop = document.getElementById('sidebarBackdrop');
      const isClosed = drawer.classList.contains('-translate-x-full');
      if (isClosed) {
        drawer.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
      } else {
        drawer.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
      }
    }

    function closeSidebar() {
      const drawer = document.getElementById('sidebarDrawer');
      const backdrop = document.getElementById('sidebarBackdrop');
      drawer.classList.add('-translate-x-full');
      backdrop.classList.add('hidden');
    }

    function toggleAccordion(id) {
      const content = document.getElementById('content-' + id);
      const icon = document.getElementById('icon-' + id);
      if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        if (icon) icon.classList.add('rotate-90');
      } else {
        content.classList.add('hidden');
        if (icon) icon.classList.remove('rotate-90');
      }
    }

    function toggleUserMenu(e) {
      e.stopPropagation();
      document.getElementById('userMenu').classList.toggle('hidden');
      document.getElementById('userMenuArrow').classList.toggle('rotate-180');
    }
    document.addEventListener('click', function (e) {
      if (!e.target.closest('#userMenuWrap')) {
        document.getElementById('userMenu').classList.add('hidden');
        document.getElementById('userMenuArrow').classList.remove('rotate-180');
      }
    });
        // Otomatis bungkus semua tabel internal agar bisa di-swipe kiri-kanan di HP tanpa offside
    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('main table.mini-table').forEach(function (tbl) {
        if (!tbl.closest('.table-responsive') && !tbl.closest('.overflow-x-auto')) {
          const wrap = document.createElement('div');
          wrap.className = 'table-responsive';
          tbl.parentNode.insertBefore(wrap, tbl);
          wrap.appendChild(tbl);
        }
      });
    });
  </script>

  @stack('scripts')
</body>
</html>
