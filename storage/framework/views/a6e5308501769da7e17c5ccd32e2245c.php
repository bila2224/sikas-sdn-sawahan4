<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — SDN Sawahan 4</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo e(asset('css/internal.css')); ?>">
</head>
<body>

  <nav class="topnav">
    <div class="tn-left">
      <button class="tn-sidebar-toggle" onclick="toggleSidebar()" id="sb-toggle">
        <span></span><span></span><span></span>
      </button>
      <div class="tn-logo"><img src="<?php echo e(asset('images/logo-sekolah.png')); ?>" alt="Logo" style="width:100%;height:100%;object-fit:contain;border-radius:8px"></div>
      <div class="tn-title">
        <p>SDN Sawahan 4</p>
        <small>Sistem Informasi Internal</small>
      </div>
    </div>
    <div class="tn-right">
      <div class="tn-user">
        <div class="tn-avatar"><?php echo e(strtoupper(substr(auth()->user()->nama,0,2))); ?></div>
        <div class="tn-user-info">
          <p><?php echo e(auth()->user()->nama); ?></p>
          <small><?php echo e(auth()->user()->role->nama_role); ?></small>
        </div>
      </div>
    </div>
  </nav>

  <?php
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
  ?>

  <div class="body-wrap">
    <aside class="sidebar" id="sidebar">

      <div class="sb-section">
        <a class="sb-link <?php echo e(request()->routeIs('portal.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('portal.dashboard')); ?>">
          <span class="sb-icon">🏠</span><span class="sb-text">Home</span>
        </a>
      </div>

      <?php if($isAdminSidebar): ?>
      <div class="sb-section sb-group <?php echo e($aktifCms ? 'open' : ''); ?>">
        <button type="button" class="sb-group-toggle <?php echo e($aktifCms ? 'has-active' : ''); ?>" onclick="this.parentElement.classList.toggle('open')">
          <span class="sb-icon">🌐</span><span class="sb-text" style="color:inherit;font-weight:inherit">CMS Website</span>
          <span class="sb-chevron">▶</span>
        </button>
        <div class="sb-group-links">
          <a class="sb-link <?php echo e(request()->routeIs('portal.cms.beranda.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.cms.beranda.edit')); ?>">
            <span class="sb-icon">🏠</span><span class="sb-text">Kelola Beranda</span>
          </a>
          <a class="sb-link <?php echo e(request()->routeIs('portal.cms.profil.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.cms.profil.edit')); ?>">
            <span class="sb-icon">🏫</span><span class="sb-text">Kelola Profil Sekolah</span>
          </a>
          <a class="sb-link <?php echo e(request()->routeIs('portal.cms.guru.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.cms.guru.index')); ?>">
            <span class="sb-icon">🧑‍🏫</span><span class="sb-text">Kelola Tenaga Pendidik</span>
          </a>
          <a class="sb-link <?php echo e(request()->routeIs('portal.cms.berita.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.cms.berita.index')); ?>">
            <span class="sb-icon">📰</span><span class="sb-text">Kelola Berita</span>
          </a>
          <a class="sb-link <?php echo e(request()->routeIs('portal.cms.alumni.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.cms.alumni.index')); ?>">
            <span class="sb-icon">👥</span><span class="sb-text">Kelola Alumni</span>
          </a>
        </div>
      </div>
      <?php endif; ?>

      <?php if($isAdminSidebar || $isGuruBiasaSidebar): ?>
      <div class="sb-section sb-group <?php echo e($aktifAkademik ? 'open' : ''); ?>">
        <button type="button" class="sb-group-toggle <?php echo e($aktifAkademik ? 'has-active' : ''); ?>" onclick="this.parentElement.classList.toggle('open')">
          <span class="sb-icon">🎓</span><span class="sb-text" style="color:inherit;font-weight:inherit">Data Siswa</span>
          <span class="sb-chevron">▶</span>
        </button>
        <div class="sb-group-links">
          <a class="sb-link <?php echo e(request()->routeIs('portal.siswa.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.siswa.index')); ?>">
            <span class="sb-icon">🎓</span><span class="sb-text">Data Siswa</span>
          </a>
          <a class="sb-link <?php echo e(request()->routeIs('portal.presensi.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.presensi.index')); ?>">
            <span class="sb-icon">📋</span><span class="sb-text">Presensi Siswa</span>
          </a>
          <a class="sb-link <?php echo e(request()->routeIs('portal.kenaikan-kelas.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.kenaikan-kelas.start')); ?>">
            <span class="sb-icon">🎓</span><span class="sb-text">Kenaikan Kelas</span>
          </a>
          <a class="sb-link <?php echo e(request()->routeIs('portal.ijazah.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.ijazah.index')); ?>">
            <span class="sb-icon">📜</span><span class="sb-text">Ijazah Digital</span>
          </a>
          <a class="sb-link <?php echo e(request()->routeIs('portal.mbr.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.mbr.index')); ?>">
            <span class="sb-icon">🎁</span><span class="sb-text">Data MBR</span>
          </a>
          <a class="sb-link <?php echo e(request()->routeIs('portal.prestasi.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.prestasi.index')); ?>">
            <span class="sb-icon">🏆</span><span class="sb-text">Prestasi Siswa</span>
          </a>
        </div>
      </div>
      <?php endif; ?>

      <?php if($isAdminSidebar || $isGuruBiasaSidebar || $isKepsekSidebar): ?>
      <div class="sb-section">
        <a class="sb-link <?php echo e($aktifGuru ? 'active' : ''); ?>" href="<?php echo e(route('portal.guru.index')); ?>">
          <span class="sb-icon">👩‍🏫</span><span class="sb-text">Portal Guru</span>
          <?php if(($jumlahDokumenMenunggu ?? 0) + ($jumlahIzinMenunggu ?? 0) > 0): ?>
            <span class="sb-count"><?php echo e($jumlahDokumenMenunggu + $jumlahIzinMenunggu); ?></span>
          <?php endif; ?>
        </a>
      </div>
      <?php endif; ?>

      <?php if($isAdminSidebar || $isGuruSarprasSidebar): ?>
      <div class="sb-section sb-group <?php echo e($aktifSarpras ? 'open' : ''); ?>">
        <button type="button" class="sb-group-toggle <?php echo e($aktifSarpras ? 'has-active' : ''); ?>" onclick="this.parentElement.classList.toggle('open')">
          <span class="sb-icon">🏗️</span><span class="sb-text" style="color:inherit;font-weight:inherit">Sarana Prasarana</span>
          <span class="sb-chevron">▶</span>
        </button>
        <div class="sb-group-links">
          <a class="sb-link <?php echo e(request()->routeIs('portal.sarpras.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.sarpras.index')); ?>">
            <span class="sb-icon">📦</span><span class="sb-text">Inventaris Barang</span>
          </a>
          <a class="sb-link <?php echo e(request()->routeIs('portal.kategori-sarpras.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.kategori-sarpras.index')); ?>">
            <span class="sb-icon">🏷️</span><span class="sb-text">Kategori Sarpras</span>
          </a>
          <a class="sb-link <?php echo e(request()->routeIs('portal.peminjaman-sarpras.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.peminjaman-sarpras.index')); ?>">
            <span class="sb-icon">🤝</span><span class="sb-text">Peminjaman</span>
          </a>
        </div>
      </div>
      <?php endif; ?>

      <?php if($isAdminSidebar): ?>
      <div class="sb-section sb-group <?php echo e($aktifPengaturan ? 'open' : ''); ?>">
        <button type="button" class="sb-group-toggle <?php echo e($aktifPengaturan ? 'has-active' : ''); ?>" onclick="this.parentElement.classList.toggle('open')">
          <span class="sb-icon">⚙️</span><span class="sb-text" style="color:inherit;font-weight:inherit">Pengaturan Akademik</span>
          <span class="sb-chevron">▶</span>
        </button>
        <div class="sb-group-links">
          <a class="sb-link <?php echo e(request()->routeIs('portal.kelas.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.kelas.index')); ?>">
            <span class="sb-icon">🏫</span><span class="sb-text">Kelola Kelas</span>
          </a>
          <a class="sb-link <?php echo e(request()->routeIs('portal.tahun-ajaran.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.tahun-ajaran.index')); ?>">
            <span class="sb-icon">📅</span><span class="sb-text">Tahun Ajaran</span>
          </a>
          <a class="sb-link <?php echo e(request()->routeIs('portal.pengaturan-sekolah.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.pengaturan-sekolah.edit')); ?>">
            <span class="sb-icon">📍</span><span class="sb-text">Lokasi Sekolah (GPS)</span>
          </a>
        </div>
      </div>
      <?php endif; ?>

      <?php if($isAdminSidebar): ?>
      <div class="sb-section sb-group <?php echo e($aktifSurat ? 'open' : ''); ?>">
        <button type="button" class="sb-group-toggle <?php echo e($aktifSurat ? 'has-active' : ''); ?>" onclick="this.parentElement.classList.toggle('open')">
          <span class="sb-icon">✉️</span><span class="sb-text" style="color:inherit;font-weight:inherit">Surat-Menyurat</span>
          <span class="sb-chevron">▶</span>
        </button>
        <div class="sb-group-links">
          <a class="sb-link <?php echo e(request()->routeIs('portal.surat-template.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.surat-template.index')); ?>">
            <span class="sb-icon">📑</span><span class="sb-text">Template Surat</span>
          </a>
          <a class="sb-link <?php echo e(request()->routeIs('portal.surat.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.surat.index')); ?>">
            <span class="sb-icon">✉️</span><span class="sb-text">Arsip Surat</span>
          </a>
        </div>
      </div>
      <?php endif; ?>

      <?php if($isAdminSidebar): ?>
      <div class="sb-section sb-group <?php echo e($aktifAdministrasi ? 'open' : ''); ?>">
        <button type="button" class="sb-group-toggle <?php echo e($aktifAdministrasi ? 'has-active' : ''); ?>" onclick="this.parentElement.classList.toggle('open')">
          <span class="sb-icon">👥</span><span class="sb-text" style="color:inherit;font-weight:inherit">Administrasi</span>
          <span class="sb-chevron">▶</span>
        </button>
        <div class="sb-group-links">
          <a class="sb-link <?php echo e(request()->routeIs('portal.users.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.users.index')); ?>">
            <span class="sb-icon">👥</span><span class="sb-text">Kelola Pengguna</span>
          </a>
        </div>
      </div>
      <?php endif; ?>

      <div class="sb-section">
        <a class="sb-link <?php echo e(request()->routeIs('portal.cms.profil-saya.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.cms.profil-saya.edit')); ?>">
          <span class="sb-icon">🙍</span><span class="sb-text">Profil Saya</span>
        </a>
      </div>

      <div class="sb-bottom">
        <form method="POST" action="<?php echo e(route('logout')); ?>">
          <?php echo csrf_field(); ?>
          <button type="submit" class="sb-logout" style="background:none;border:none;width:100%;text-align:left;cursor:pointer">
            <span>🚪</span>
            <span style="color:#e07070;font-size:12px;">Keluar</span>
          </button>
        </form>
      </div>
    </aside>

    <main class="main">
      <?php echo $__env->yieldContent('content'); ?>
    </main>
  </div>

  <div class="mob-bottom">
    <div class="mob-bottom-links">
      <a class="mob-bl <?php echo e(request()->routeIs('portal.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('portal.dashboard')); ?>">
        <span>🏠</span><span>Home</span>
      </a>
      <?php if($isAdminSidebar || $isGuruBiasaSidebar): ?>
      <a class="mob-bl <?php echo e(request()->routeIs('portal.siswa.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.siswa.index')); ?>">
        <span>🎓</span><span>Siswa</span>
      </a>
      <?php endif; ?>
      <?php if($isAdminSidebar || $isGuruBiasaSidebar || $isKepsekSidebar): ?>
      <a class="mob-bl <?php echo e(request()->routeIs('portal.guru.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.guru.index')); ?>">
        <span>👩‍🏫</span><span>Guru</span>
      </a>
      <?php endif; ?>
      <?php if($isAdminSidebar || $isGuruSarprasSidebar): ?>
      <a class="mob-bl <?php echo e(request()->routeIs('portal.sarpras.*') ? 'active' : ''); ?>" href="<?php echo e(route('portal.sarpras.index')); ?>">
        <span>🏗️</span><span>Sarpras</span>
      </a>
      <?php endif; ?>
    </div>
  </div>

  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('open');
    }
  </script>
  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH E:\sikas-sdn-sawahan4-FULL\sikas-sdn-sawahan4\resources\views/layouts/internal.blade.php ENDPATH**/ ?>