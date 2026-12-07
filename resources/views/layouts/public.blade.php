<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'SDN Sawahan IV/343 Surabaya - Sekolah Adiwiyata Berprestasi')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
    <!-- Iconify Web Component (https://icones.js.org/) -->
    <script src="https://code.iconify.design/iconify-icon/2.3.0/iconify-icon.min.js"></script>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "primary": "#0288d1",
              "primary-dark": "#01579b",
              "primary-cyan": "#00a3ff",
              "on-secondary-container": "#00457c",
              "surface-container-lowest": "#ffffff",
              "surface-tint": "#0288d1",
              "secondary-fixed-dim": "#a3c9ff",
              "surface-card-cyan": "#f0f8fd",
              "outline": "#707882",
              "tertiary": "#16a34a",
              "on-error": "#ffffff",
              "adiwiyata-light": "#e8f5e9",
              "surface-ice-tint": "#eef6fc",
              "on-secondary": "#ffffff",
              "on-primary": "#ffffff",
              "surface-ice-soft": "#ebf5fb",
              "on-primary-fixed-variant": "#004a75",
              "outline-variant": "#bfc7d2",
              "on-tertiary": "#ffffff",
              "on-secondary-fixed-variant": "#004882",
              "on-primary-container": "#fdfcff",
              "on-surface": "#071d31",
              "primary-container": "#007abc",
              "tertiary-container": "#15803d",
              "accent-student-scarlet": "#e53935",
              "shield-sky-vibrant": "#0091ea",
              "on-tertiary-fixed-variant": "#005312",
              "secondary-container": "#7ab3fd",
              "surface-variant": "#d2e4ff",
              "inverse-primary": "#96ccff",
              "background": "#f8faff",
              "secondary": "#1860a4",
              "surface-container": "#e5eeff",
              "border-ice-subtle": "#b9ddf5",
              "on-tertiary-fixed": "#002204",
              "inverse-surface": "#1f3247",
              "primary-fixed-dim": "#96ccff",
              "primary-fixed": "#cee5ff",
              "on-error-container": "#93000a",
              "error": "#ba1a1a",
              "tertiary-fixed-dim": "#88d982",
              "surface-bright": "#f8f9ff",
              "accent-star-gold": "#facc15",
              "surface": "#f8f9ff",
              "on-surface-variant": "#3f4851",
              "tertiary-fixed": "#a3f69c",
              "surface-dim": "#c8dcf8",
              "secondary-fixed": "#d3e4ff",
              "on-tertiary-container": "#f7fff1",
              "on-background": "#071d31",
              "error-container": "#ffdad6",
              "surface-container-highest": "#d2e4ff",
              "surface-ice-light": "#e1f0fa",
              "on-primary-fixed": "#001d32",
              "surface-container-low": "#eef4ff",
              "inverse-on-surface": "#eaf1ff",
              "adiwiyata-leaf": "#22c55e",
              "border-ice-medium": "#8ec6ee",
              "on-secondary-fixed": "#001c38",
              "surface-container-high": "#dbe9ff",
              "shield-sky-bright": "#29b6f6"
            },
            fontFamily: {
              sans: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif'],
              display: ['"Plus Jakarta Sans"', 'sans-serif'],
              mono: ['"JetBrains Mono"', 'monospace']
            }
          }
        }
      };
    </script>
    <style>
      body {
        font-family: 'Plus Jakarta Sans', sans-serif;
      }
      .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
      }
      iconify-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        vertical-align: -0.15em;
        flex-shrink: 0;
      }
    </style>
    @stack('styles')
</head>
<body class="bg-background text-on-surface antialiased selection:bg-shield-sky-vibrant selection:text-white flex flex-col min-h-screen">

    <!-- BEGIN: MainNavbar -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-sm border-b border-border-ice-subtle">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
          
          <!-- School Identity & Brand Logo -->
          <a class="flex items-center gap-3.5 group" href="{{ route('home') }}">
            <img alt="Logo SDN Sawahan IV/343 Surabaya" class="h-12 w-12 sm:h-14 sm:w-14 object-contain drop-shadow-sm group-hover:scale-105 transition-transform duration-300" 
                 src="{{ asset('images/logo-sekolah.png') }}"
                 onerror="this.src='{{ asset('images/logo-sekolah.jpg') }}'"/>
            <div class="flex flex-col">
              <span class="text-base sm:text-lg font-extrabold text-on-surface tracking-tight leading-snug group-hover:text-primary transition-colors">
                SDN SAWAHAN IV/343
              </span>
              <span class="text-[11px] sm:text-xs text-on-surface-variant font-medium">
                Kota Surabaya • Berbudi, Berbudaya Lingkungan, Berprestasi
              </span>
            </div>
          </a>

          <!-- Desktop Navigation Links (Beranda, Profil [Submenu], Berita, Alumni) -->
          <nav class="hidden lg:flex items-center gap-2 xl:gap-3 bg-surface-container-low/70 p-1.5 rounded-2xl border border-border-ice-subtle/60 shadow-2xs">
            <!-- 1. Beranda -->
            <a class="px-4 py-2 rounded-xl text-sm font-semibold transition-all inline-flex items-center justify-center {{ request()->routeIs('home') ? 'bg-primary text-white font-bold shadow-sm shadow-primary/30' : 'text-on-surface hover:text-primary hover:bg-white' }}" 
               href="{{ route('home') }}">Beranda</a>

            <!-- 2. Profil with Submenu (Profil & Sejarah, Visi & Misi, Guru & Tenaga Pendidik) -->
            <div class="relative group" id="desktopProfilDropdown">
              <a href="{{ route('profil') }}"
                 class="px-4 py-2 rounded-xl text-sm font-semibold transition-all inline-flex items-center justify-center gap-1.5 {{ request()->routeIs('profil', 'guru.index') ? 'bg-primary text-white font-bold shadow-sm shadow-primary/30' : 'text-on-surface hover:text-primary hover:bg-white' }}">
                <span>Profil</span>
                <span class="material-symbols-outlined text-[18px] transition-transform duration-200 group-hover:rotate-180">expand_more</span>
              </a>

              <!-- Submenu Panel Centered Under Profil Tab -->
              <div class="absolute left-1/2 -translate-x-1/2 top-full pt-2.5 w-72 transition-all duration-200 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 z-50">
                <div class="bg-white rounded-2xl shadow-xl shadow-sky-950/10 border border-border-ice-subtle p-2 space-y-1 backdrop-blur-md">
                  
                  <!-- Profil & Sejarah -->
                  <a href="{{ route('profil') }}" 
                     class="flex items-center gap-3 p-2.5 rounded-xl transition-all {{ request()->routeIs('profil') ? 'bg-surface-ice-soft text-primary font-bold' : 'text-on-surface hover:bg-surface-ice-soft hover:text-primary' }}">
                    <div class="w-9 h-9 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
                      <span class="material-symbols-outlined text-lg">apartment</span>
                    </div>
                    <div class="flex flex-col">
                      <span class="text-xs font-bold leading-snug">Profil &amp; Sejarah</span>
                      <span class="text-[11px] text-slate-500 font-normal">Identitas Dapodik &amp; Sejarah</span>
                    </div>
                  </a>

                  <!-- Visi & Misi -->
                  <a href="{{ route('profil') }}#visi-misi" 
                     class="flex items-center gap-3 p-2.5 rounded-xl transition-all text-on-surface hover:bg-surface-ice-soft hover:text-primary">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-tertiary flex items-center justify-center shrink-0">
                      <span class="material-symbols-outlined text-lg">flag</span>
                    </div>
                    <div class="flex flex-col">
                      <span class="text-xs font-bold leading-snug">Visi &amp; Misi</span>
                      <span class="text-[11px] text-slate-500 font-normal">Arah tujuan &amp; nilai Adiwiyata</span>
                    </div>
                  </a>

                  <!-- Guru & Tenaga Pendidik -->
                  <a href="{{ route('guru.index') }}" 
                     class="flex items-center gap-3 p-2.5 rounded-xl transition-all {{ request()->routeIs('guru.index') ? 'bg-surface-ice-soft text-primary font-bold' : 'text-on-surface hover:bg-surface-ice-soft hover:text-primary' }}">
                    <div class="w-9 h-9 rounded-lg bg-sky-50 text-primary flex items-center justify-center shrink-0">
                      <span class="material-symbols-outlined text-lg">groups</span>
                    </div>
                    <div class="flex flex-col">
                      <span class="text-xs font-bold leading-snug">Guru &amp; Tenaga Pendidik</span>
                      <span class="text-[11px] text-slate-500 font-normal">Dewan guru &amp; staf sekolah</span>
                    </div>
                  </a>

                </div>
              </div>
            </div>

            <!-- 3. Berita -->
            <a class="px-4 py-2 rounded-xl text-sm font-semibold transition-all inline-flex items-center justify-center {{ request()->routeIs('berita.*') ? 'bg-primary text-white font-bold shadow-sm shadow-primary/30' : 'text-on-surface hover:text-primary hover:bg-white' }}" 
               href="{{ route('berita.index') }}">Berita</a>

            <!-- 4. Alumni -->
            <a class="px-4 py-2 rounded-xl text-sm font-semibold transition-all inline-flex items-center justify-center {{ request()->routeIs('alumni.*') ? 'bg-primary text-white font-bold shadow-sm shadow-primary/30' : 'text-on-surface hover:text-primary hover:bg-white' }}" 
               href="{{ route('alumni.index') }}">Alumni</a>
          </nav>

          <!-- Portal / Login Action Buttons -->
          <div class="hidden sm:flex items-center gap-3">
            @auth
              <div class="flex items-center gap-2">
                <a href="{{ route('portal.dashboard') }}" class="inline-flex items-center gap-2 bg-surface-ice-soft hover:bg-surface-ice-light border border-border-ice-subtle text-primary text-xs font-bold px-4 py-2 rounded-full transition-all">
                  <span class="material-symbols-outlined text-[16px]">dashboard</span>
                  <span>{{ auth()->user()->nama }} ({{ auth()->user()->role->nama_role }})</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                  @csrf
                  <button type="submit" title="Keluar" class="w-9 h-9 rounded-full bg-red-50 text-accent-student-scarlet hover:bg-red-100 flex items-center justify-center transition-all border border-red-200">
                    <span class="material-symbols-outlined text-[18px]">logout</span>
                  </button>
                </form>
              </div>
            @else
              <a class="inline-flex items-center gap-2 bg-gradient-to-r from-primary to-shield-sky-vibrant hover:from-primary-dark hover:to-primary text-white text-xs font-bold px-5 py-2.5 rounded-full shadow-md shadow-primary/25 hover:shadow-lg transition-all transform active:scale-95" 
                 href="{{ route('login') }}">
                <span class="material-symbols-outlined text-[16px] text-accent-star-gold">lock</span>
                <span>LOGIN</span>
              </a>
            @endauth
          </div>

          <!-- Mobile Menu Toggle Button -->
          <button aria-label="Toggle Menu" onclick="toggleMobileMenu()" class="lg:hidden p-2 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container focus:outline-none" type="button">
            <span class="material-symbols-outlined text-2xl">menu</span>
          </button>
        </div>
      </div>

      <!-- Mobile Navigation Drawer -->
      <div id="mobileMenu" class="hidden lg:hidden border-t border-border-ice-subtle bg-white px-4 pt-3 pb-5 space-y-2">
        <!-- 1. Beranda -->
        <a class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('home') ? 'bg-primary text-white font-bold' : 'text-on-surface hover:bg-surface-ice-soft' }}" 
           href="{{ route('home') }}">Beranda</a>

        <!-- 2. Profil with Accordion Submenu -->
        <div class="rounded-xl overflow-hidden {{ request()->routeIs('profil', 'guru.index') ? 'bg-surface-ice-soft/80' : '' }}">
          <button type="button" 
                  onclick="toggleMobileProfilSubmenu()"
                  class="w-full flex items-center justify-between px-3 py-2 text-sm font-semibold {{ request()->routeIs('profil', 'guru.index') ? 'text-primary font-bold' : 'text-on-surface hover:bg-surface-ice-soft' }}">
            <span class="flex items-center gap-2">
              <span class="material-symbols-outlined text-lg">apartment</span>
              <span>Profil</span>
            </span>
            <span id="mobileProfilChevron" class="material-symbols-outlined text-lg transition-transform duration-200 {{ request()->routeIs('profil', 'guru.index') ? 'rotate-180' : '' }}">expand_more</span>
          </button>
          
          <div id="mobileProfilSubmenu" class="{{ request()->routeIs('profil', 'guru.index') ? '' : 'hidden' }} pl-6 pr-2 pb-2 space-y-1 border-l-2 border-primary/30 ml-4 my-1">
            <a class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium {{ request()->routeIs('profil') ? 'text-primary font-bold bg-white' : 'text-slate-600 hover:text-primary' }}" 
               href="{{ route('profil') }}">
              <span class="material-symbols-outlined text-base">info</span>
              <span>Profil &amp; Sejarah</span>
            </a>
            <a class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-primary" 
               href="{{ route('profil') }}#visi-misi">
              <span class="material-symbols-outlined text-base">flag</span>
              <span>Visi &amp; Misi</span>
            </a>
            <a class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-medium {{ request()->routeIs('guru.index') ? 'text-primary font-bold bg-white' : 'text-slate-600 hover:text-primary' }}" 
               href="{{ route('guru.index') }}">
              <span class="material-symbols-outlined text-base">groups</span>
              <span>Guru &amp; Tenaga Pendidik</span>
            </a>
          </div>
        </div>

        <!-- 3. Berita -->
        <a class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('berita.*') ? 'bg-primary text-white font-bold' : 'text-on-surface hover:bg-surface-ice-soft' }}" 
           href="{{ route('berita.index') }}">Berita</a>

        <!-- 4. Alumni -->
        <a class="block px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('alumni.*') ? 'bg-primary text-white font-bold' : 'text-on-surface hover:bg-surface-ice-soft' }}" 
           href="{{ route('alumni.index') }}">Alumni</a>
        
        <div class="pt-3 border-t border-slate-100">
          @auth
            <a class="flex items-center gap-2 px-3 py-2 text-primary font-bold text-sm bg-surface-ice-soft rounded-lg mb-2" href="{{ route('portal.dashboard') }}">
              <span class="material-symbols-outlined text-[18px]">dashboard</span>
              Dashboard SIKAS ({{ auth()->user()->nama }})
            </a>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="w-full text-left px-3 py-2 text-accent-student-scarlet font-semibold text-sm hover:bg-red-50 rounded-lg flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">logout</span> Keluar
              </button>
            </form>
          @else
            <a class="flex items-center justify-center gap-2 w-full py-2.5 bg-primary text-white font-bold text-sm rounded-xl shadow-md" href="{{ route('login') }}">
              <span class="material-symbols-outlined text-[18px] text-accent-star-gold">lock</span>
              Masuk Portal SIKAS
            </a>
          @endauth
        </div>
      </div>
    </header>
    <!-- END: MainNavbar -->

    <!-- Main Content Slot -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- BEGIN: Footer -->
    <footer class="bg-slate-900 text-surface-container-highest py-14 sm:py-16 border-t-2 border-primary">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">
          
          <!-- Identity Column -->
          <div class="lg:col-span-5 space-y-4">
            <div class="flex items-center gap-3.5">
              <img alt="Logo SDN Sawahan IV Surabaya" class="h-14 w-14 object-contain" 
                   src="{{ asset('images/logo-sekolah.png') }}"
                   onerror="this.src='{{ asset('images/logo-sekolah.jpg') }}'"/>
              <div>
                <h3 class="text-lg font-extrabold text-white tracking-tight">SDN SAWAHAN IV/343 SURABAYA</h3>
                <div class="flex items-center gap-2 flex-wrap mt-0.5">
                  <span class="text-xs text-shield-sky-bright font-semibold">Sekolah Berbudaya Lingkungan &amp; Adiwiyata</span>
                  <span class="text-slate-600">|</span>
                  <span class="text-[11px] text-accent-star-gold font-bold">NPSN: 20553954</span>
                  <span class="text-slate-600">|</span>
                  <span class="text-[11px] text-emerald-400 font-bold">Akreditasi A</span>
                </div>
              </div>
            </div>
            <p class="text-xs text-slate-300 leading-relaxed max-w-md">
              SD Negeri Sawahan 4 berlokasi di Jl. Kedung Anyar VII/58, Kec. Sawahan, Kota Surabaya 60252, Jawa Timur. Berdiri sejak tahun 1970, telah mencetak ribuan generasi berkarakter Profil Pelajar Pancasila dan berprestasi unggul dengan Akreditasi A.
            </p>
            <div class="space-y-1.5 text-xs text-slate-300">
              <p class="flex items-center gap-2">
                <span class="material-symbols-outlined text-shield-sky-bright text-[16px]">call</span>
                <span>(031) 5470382</span>
              </p>
              <p class="flex items-center gap-2">
                <span class="material-symbols-outlined text-shield-sky-bright text-[16px]">mail</span>
                <span>sdnsawahan4@gmail.com</span>
              </p>
              <p class="flex items-center gap-2">
                <span class="material-symbols-outlined text-shield-sky-bright text-[16px]">schedule</span>
                <span>Senin – Jumat: 07.00 – 15.00 WIB</span>
              </p>
            </div>
            <!-- Social Media Icons -->
            <div class="flex items-center gap-3 pt-2">
              <a href="https://www.facebook.com/sdnsawahan4" target="_blank" rel="noopener noreferrer" title="Facebook SDN Sawahan IV/343 Surabaya" 
                 class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-[#1877f2] text-slate-300 hover:text-white flex items-center justify-center transition-all shadow-sm hover:scale-105 active:scale-95">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                </svg>
              </a>
              <a href="http://www.youtube.com/@sawahan4channel927" target="_blank" rel="noopener noreferrer" title="YouTube Sawahan 4 Channel" 
                 class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-[#ff0000] text-slate-300 hover:text-white flex items-center justify-center transition-all shadow-sm hover:scale-105 active:scale-95">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                </svg>
              </a>
              <a href="https://www.instagram.com/sdnsawahan4surabaya" target="_blank" rel="noopener noreferrer" title="Instagram SDN Sawahan IV/343 Surabaya" 
                 class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-gradient-to-tr hover:from-[#f58529] hover:via-[#dd2a7b] hover:to-[#8134af] text-slate-300 hover:text-white flex items-center justify-center transition-all shadow-sm hover:scale-105 active:scale-95">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                </svg>
              </a>
              <a href="https://www.tiktok.com/@sdnsawahan4surabaya?is_from_webapp=1&sender_device=pc" target="_blank" rel="noopener noreferrer" title="TikTok SDN Sawahan IV/343 Surabaya"
                 class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-black hover:ring-1 hover:ring-white/25 text-slate-300 hover:text-white flex items-center justify-center transition-all shadow-sm hover:scale-105 active:scale-95">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                </svg>
              </a>
            </div>
          </div>

          <!-- Quick Navigation Links -->
          <div class="lg:col-span-3 space-y-3">
            <h4 class="text-sm font-bold text-white uppercase tracking-wider border-b border-primary/30 pb-2">Navigasi Utama</h4>
            <ul class="space-y-2 text-xs text-slate-300">
              <li><a class="hover:text-shield-sky-bright transition-colors flex items-center gap-1.5" href="{{ route('home') }}"><span class="text-primary font-bold">›</span> Beranda</a></li>
              <li><a class="hover:text-shield-sky-bright transition-colors flex items-center gap-1.5" href="{{ route('profil') }}"><span class="text-primary font-bold">›</span> Profil &amp; Visi Misi</a></li>
              <li><a class="hover:text-shield-sky-bright transition-colors flex items-center gap-1.5" href="{{ route('guru.index') }}"><span class="text-primary font-bold">›</span> Direktori Guru &amp; Tendik</a></li>
              <li><a class="hover:text-shield-sky-bright transition-colors flex items-center gap-1.5" href="{{ route('berita.index') }}"><span class="text-primary font-bold">›</span> Warta Berita &amp; Agenda</a></li>
              <li><a class="hover:text-shield-sky-bright transition-colors flex items-center gap-1.5" href="{{ route('alumni.index') }}"><span class="text-primary font-bold">›</span> Data Tracer Alumni</a></li>
              <li><a class="hover:text-shield-sky-bright transition-colors flex items-center gap-1.5" href="{{ route('login') }}"><span class="text-accent-star-gold font-bold">›</span> Portal Masuk SIKAS</a></li>
            </ul>
          </div>

          <!-- Google Maps Column -->
          <div class="lg:col-span-4 space-y-3">
            <h4 class="text-sm font-bold text-white uppercase tracking-wider border-b border-primary/30 pb-2 flex items-center gap-1.5">
              <span class="material-symbols-outlined text-shield-sky-bright text-[18px]">location_on</span>
              Lokasi Sekolah
            </h4>
            
            <!-- Clickable Map Preview Card -->
            <a href="https://www.google.com/maps/place/SDN+Sawahan+IV/@-7.2649787,112.7219289,17z/data=!3m1!4b1!4m6!3m5!1s0x2dd7f95703db2727:0x2eb20755d908c16d!8m2!3d-7.2649787!4d112.7245038!16s%2Fg%2F1hm4mkzlc?entry=ttu" 
               target="_blank" rel="noopener noreferrer" title="Buka Denah SDN Sawahan IV di Google Maps"
               class="block relative rounded-xl overflow-hidden border border-slate-700 hover:border-primary shadow-md group transition-all">
              <iframe src="https://maps.google.com/maps?q=-7.2649787,112.7245038&hl=id&z=17&output=embed"
                      width="100%" height="160" style="border:0;display:block;pointer-events:none;" loading="lazy"></iframe>
              <div class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/30 transition-colors flex items-center justify-center">
                <span class="opacity-0 group-hover:opacity-100 transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 px-3.5 py-1.5 rounded-lg bg-slate-900/90 text-white text-xs font-bold shadow-xl flex items-center gap-1.5 border border-white/20">
                  <span class="material-symbols-outlined text-[15px] text-shield-sky-bright">open_in_new</span>
                  <span>Buka di Google Maps</span>
                </span>
              </div>
            </a>
          </div>

        </div>
      </div>
    </footer>
    <!-- END: Footer -->

    <script>
      function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('hidden');
      }

      function toggleMobileProfilSubmenu() {
        const submenu = document.getElementById('mobileProfilSubmenu');
        const chevron = document.getElementById('mobileProfilChevron');
        if (submenu) {
          submenu.classList.toggle('hidden');
        }
        if (chevron) {
          chevron.classList.toggle('rotate-180');
        }
      }
    </script>
    @stack('scripts')
</body>
</html>
