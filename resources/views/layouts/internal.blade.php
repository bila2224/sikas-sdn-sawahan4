<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard') — SDN Sawahan 4</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/internal.css') }}">
</head>
<body>

  <nav class="topnav">
    <div class="tn-left">
      <button class="tn-sidebar-toggle" onclick="toggleSidebar()" id="sb-toggle">
        <span></span><span></span><span></span>
      </button>
      <div class="tn-logo"><img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo" style="width:100%;height:100%;object-fit:contain;border-radius:8px"></div>
      <div class="tn-title">
        <p>SDN Sawahan 4</p>
        <small>Sistem Informasi Internal</small>
      </div>
    </div>
    <div class="tn-right">
      <div class="tn-user">
        <div class="tn-avatar">{{ strtoupper(substr(auth()->user()->nama,0,2)) }}</div>
        <div class="tn-user-info">
          <p>{{ auth()->user()->nama }}</p>
          <small>{{ auth()->user()->role->nama_role }}</small>
        </div>
      </div>
    </div>
  </nav>

  @php
    $isAdminSidebar = auth()->user()->role->nama_role === 'Admin';
    $isKepsekSidebar = auth()->user()->role->nama_role === 'Kepala Sekolah';
    $isGuruBiasaSidebar = auth()->user()->role->nama_role === 'Guru Biasa';
    $isGuruSarprasSidebar = auth()->user()->role->nama_role === 'Guru Sarpras';

    // Tiap grup accordion: apakah salah satu link di dalamnya sedang aktif?
    $aktifCms = request()->routeIs('portal.cms.beranda.*', 'portal.cms.profil.*', 'portal.cms.guru.*', 'portal.cms.berita.*', 'portal.cms.alumni.*');
    $aktifAkademik = request()->routeIs('portal.siswa.*', 'portal.presensi.*', 'portal.kenaikan-kelas.*', 'portal.ijazah.*', 'portal.mbr.*', 'portal.prestasi.*');
    $aktifGuru = request()->routeIs('portal.guru.*');
    $aktifSarpras = request()->routeIs('portal.sarpras.*', 'portal.kategori-sarpras.*', 'portal.peminjaman-sarpras.*');
    $aktifPengaturan = request()->routeIs('portal.kelas.*', 'portal.tahun-ajaran.*', 'portal.pengaturan-sekolah.*');
    $aktifSurat = request()->routeIs('portal.surat-template.*', 'portal.surat.*');
    $aktifAdministrasi = request()->routeIs('portal.users.*');
  @endphp

  <div class="body-wrap">
    <aside class="sidebar" id="sidebar">

      <div class="sb-section">
        <a class="sb-link {{ request()->routeIs('portal.dashboard') ? 'active' : '' }}" href="{{ route('portal.dashboard') }}">
          <span class="sb-icon">🏠</span><span class="sb-text">Home</span>
        </a>
      </div>

      @if($isAdminSidebar)
      <div class="sb-section sb-group {{ $aktifCms ? 'open' : '' }}">
        <button type="button" class="sb-group-toggle {{ $aktifCms ? 'has-active' : '' }}" onclick="this.parentElement.classList.toggle('open')">
          <span class="sb-icon">🌐</span><span class="sb-text" style="color:inherit;font-weight:inherit">CMS Website</span>
          <span class="sb-chevron">▶</span>
        </button>
        <div class="sb-group-links">
          <a class="sb-link {{ request()->routeIs('portal.cms.beranda.*') ? 'active' : '' }}" href="{{ route('portal.cms.beranda.edit') }}">
            <span class="sb-icon">🏠</span><span class="sb-text">Kelola Beranda</span>
          </a>
          <a class="sb-link {{ request()->routeIs('portal.cms.profil.*') ? 'active' : '' }}" href="{{ route('portal.cms.profil.edit') }}">
            <span class="sb-icon">🏫</span><span class="sb-text">Kelola Profil Sekolah</span>
          </a>
          <a class="sb-link {{ request()->routeIs('portal.cms.guru.*') ? 'active' : '' }}" href="{{ route('portal.cms.guru.index') }}">
            <span class="sb-icon">🧑‍🏫</span><span class="sb-text">Kelola Tenaga Pendidik</span>
          </a>
          <a class="sb-link {{ request()->routeIs('portal.cms.berita.*') ? 'active' : '' }}" href="{{ route('portal.cms.berita.index') }}">
            <span class="sb-icon">📰</span><span class="sb-text">Kelola Berita</span>
          </a>
          <a class="sb-link {{ request()->routeIs('portal.cms.alumni.*') ? 'active' : '' }}" href="{{ route('portal.cms.alumni.index') }}">
            <span class="sb-icon">👥</span><span class="sb-text">Kelola Alumni</span>
          </a>
        </div>
      </div>
      @endif

      @if($isAdminSidebar || $isGuruBiasaSidebar)
      <div class="sb-section sb-group {{ $aktifAkademik ? 'open' : '' }}">
        <button type="button" class="sb-group-toggle {{ $aktifAkademik ? 'has-active' : '' }}" onclick="this.parentElement.classList.toggle('open')">
          <span class="sb-icon">🎓</span><span class="sb-text" style="color:inherit;font-weight:inherit">Data Siswa</span>
          <span class="sb-chevron">▶</span>
        </button>
        <div class="sb-group-links">
          <a class="sb-link {{ request()->routeIs('portal.siswa.*') ? 'active' : '' }}" href="{{ route('portal.siswa.index') }}">
            <span class="sb-icon">🎓</span><span class="sb-text">Data Siswa</span>
          </a>
          <a class="sb-link {{ request()->routeIs('portal.presensi.*') ? 'active' : '' }}" href="{{ route('portal.presensi.index') }}">
            <span class="sb-icon">📋</span><span class="sb-text">Presensi Siswa</span>
          </a>
          <a class="sb-link {{ request()->routeIs('portal.kenaikan-kelas.*') ? 'active' : '' }}" href="{{ route('portal.kenaikan-kelas.start') }}">
            <span class="sb-icon">🎓</span><span class="sb-text">Kenaikan Kelas</span>
          </a>
          <a class="sb-link {{ request()->routeIs('portal.ijazah.*') ? 'active' : '' }}" href="{{ route('portal.ijazah.index') }}">
            <span class="sb-icon">📜</span><span class="sb-text">Ijazah Digital</span>
          </a>
          <a class="sb-link {{ request()->routeIs('portal.mbr.*') ? 'active' : '' }}" href="{{ route('portal.mbr.index') }}">
            <span class="sb-icon">🎁</span><span class="sb-text">Data MBR</span>
          </a>
          <a class="sb-link {{ request()->routeIs('portal.prestasi.*') ? 'active' : '' }}" href="{{ route('portal.prestasi.index') }}">
            <span class="sb-icon">🏆</span><span class="sb-text">Prestasi Siswa</span>
          </a>
        </div>
      </div>
      @endif

      @if($isAdminSidebar || $isGuruBiasaSidebar || $isKepsekSidebar)
      <div class="sb-section">
        <a class="sb-link {{ $aktifGuru ? 'active' : '' }}" href="{{ route('portal.guru.index') }}">
          <span class="sb-icon">👩‍🏫</span><span class="sb-text">Portal Guru</span>
          @if(($jumlahDokumenMenunggu ?? 0) + ($jumlahIzinMenunggu ?? 0) > 0)
            <span class="sb-count">{{ $jumlahDokumenMenunggu + $jumlahIzinMenunggu }}</span>
          @endif
        </a>
      </div>
      @endif

      @if($isAdminSidebar || $isGuruSarprasSidebar)
      <div class="sb-section sb-group {{ $aktifSarpras ? 'open' : '' }}">
        <button type="button" class="sb-group-toggle {{ $aktifSarpras ? 'has-active' : '' }}" onclick="this.parentElement.classList.toggle('open')">
          <span class="sb-icon">🏗️</span><span class="sb-text" style="color:inherit;font-weight:inherit">Sarana Prasarana</span>
          <span class="sb-chevron">▶</span>
        </button>
        <div class="sb-group-links">
          <a class="sb-link {{ request()->routeIs('portal.sarpras.*') ? 'active' : '' }}" href="{{ route('portal.sarpras.index') }}">
            <span class="sb-icon">📦</span><span class="sb-text">Inventaris Barang</span>
          </a>
          <a class="sb-link {{ request()->routeIs('portal.kategori-sarpras.*') ? 'active' : '' }}" href="{{ route('portal.kategori-sarpras.index') }}">
            <span class="sb-icon">🏷️</span><span class="sb-text">Kategori Sarpras</span>
          </a>
          <a class="sb-link {{ request()->routeIs('portal.peminjaman-sarpras.*') ? 'active' : '' }}" href="{{ route('portal.peminjaman-sarpras.index') }}">
            <span class="sb-icon">🤝</span><span class="sb-text">Peminjaman</span>
          </a>
        </div>
      </div>
      @endif

      @if($isAdminSidebar)
      <div class="sb-section sb-group {{ $aktifPengaturan ? 'open' : '' }}">
        <button type="button" class="sb-group-toggle {{ $aktifPengaturan ? 'has-active' : '' }}" onclick="this.parentElement.classList.toggle('open')">
          <span class="sb-icon">⚙️</span><span class="sb-text" style="color:inherit;font-weight:inherit">Pengaturan Akademik</span>
          <span class="sb-chevron">▶</span>
        </button>
        <div class="sb-group-links">
          <a class="sb-link {{ request()->routeIs('portal.kelas.*') ? 'active' : '' }}" href="{{ route('portal.kelas.index') }}">
            <span class="sb-icon">🏫</span><span class="sb-text">Kelola Kelas</span>
          </a>
          <a class="sb-link {{ request()->routeIs('portal.tahun-ajaran.*') ? 'active' : '' }}" href="{{ route('portal.tahun-ajaran.index') }}">
            <span class="sb-icon">📅</span><span class="sb-text">Tahun Ajaran</span>
          </a>
          <a class="sb-link {{ request()->routeIs('portal.pengaturan-sekolah.*') ? 'active' : '' }}" href="{{ route('portal.pengaturan-sekolah.edit') }}">
            <span class="sb-icon">📍</span><span class="sb-text">Lokasi Sekolah (GPS)</span>
          </a>
        </div>
      </div>
      @endif

      @if($isAdminSidebar)
      <div class="sb-section sb-group {{ $aktifSurat ? 'open' : '' }}">
        <button type="button" class="sb-group-toggle {{ $aktifSurat ? 'has-active' : '' }}" onclick="this.parentElement.classList.toggle('open')">
          <span class="sb-icon">✉️</span><span class="sb-text" style="color:inherit;font-weight:inherit">Surat-Menyurat</span>
          <span class="sb-chevron">▶</span>
        </button>
        <div class="sb-group-links">
          <a class="sb-link {{ request()->routeIs('portal.surat-template.*') ? 'active' : '' }}" href="{{ route('portal.surat-template.index') }}">
            <span class="sb-icon">📑</span><span class="sb-text">Template Surat</span>
          </a>
          <a class="sb-link {{ request()->routeIs('portal.surat.*') ? 'active' : '' }}" href="{{ route('portal.surat.index') }}">
            <span class="sb-icon">✉️</span><span class="sb-text">Arsip Surat</span>
          </a>
        </div>
      </div>
      @endif

      @if($isAdminSidebar)
      <div class="sb-section sb-group {{ $aktifAdministrasi ? 'open' : '' }}">
        <button type="button" class="sb-group-toggle {{ $aktifAdministrasi ? 'has-active' : '' }}" onclick="this.parentElement.classList.toggle('open')">
          <span class="sb-icon">👥</span><span class="sb-text" style="color:inherit;font-weight:inherit">Administrasi</span>
          <span class="sb-chevron">▶</span>
        </button>
        <div class="sb-group-links">
          <a class="sb-link {{ request()->routeIs('portal.users.*') ? 'active' : '' }}" href="{{ route('portal.users.index') }}">
            <span class="sb-icon">👥</span><span class="sb-text">Kelola Pengguna</span>
          </a>
        </div>
      </div>
      @endif

      <div class="sb-section">
        <a class="sb-link {{ request()->routeIs('portal.cms.profil-saya.*') ? 'active' : '' }}" href="{{ route('portal.cms.profil-saya.edit') }}">
          <span class="sb-icon">🙍</span><span class="sb-text">Profil Saya</span>
        </a>
      </div>

      <div class="sb-bottom">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="sb-logout" style="background:none;border:none;width:100%;text-align:left;cursor:pointer">
            <span>🚪</span>
            <span style="color:#e07070;font-size:12px;">Keluar</span>
          </button>
        </form>
      </div>
    </aside>

    <main class="main">
      @yield('content')
    </main>
  </div>

  <div class="mob-bottom">
    <div class="mob-bottom-links">
      <a class="mob-bl {{ request()->routeIs('portal.dashboard') ? 'active' : '' }}" href="{{ route('portal.dashboard') }}">
        <span>🏠</span><span>Home</span>
      </a>
      @if($isAdminSidebar || $isGuruBiasaSidebar)
      <a class="mob-bl {{ request()->routeIs('portal.siswa.*') ? 'active' : '' }}" href="{{ route('portal.siswa.index') }}">
        <span>🎓</span><span>Siswa</span>
      </a>
      @endif
      @if($isAdminSidebar || $isGuruBiasaSidebar || $isKepsekSidebar)
      <a class="mob-bl {{ request()->routeIs('portal.guru.*') ? 'active' : '' }}" href="{{ route('portal.guru.index') }}">
        <span>👩‍🏫</span><span>Guru</span>
      </a>
      @endif
      @if($isAdminSidebar || $isGuruSarprasSidebar)
      <a class="mob-bl {{ request()->routeIs('portal.sarpras.*') ? 'active' : '' }}" href="{{ route('portal.sarpras.index') }}">
        <span>🏗️</span><span>Sarpras</span>
      </a>
      @endif
    </div>
  </div>

  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('open');
    }
  </script>
  @stack('scripts')
</body>
</html>
