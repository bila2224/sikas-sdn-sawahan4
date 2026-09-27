<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Selamat Datang, <?php echo e(auth()->user()->nama); ?> 👋</h1>
      <p><?php echo e(now()->translatedFormat('l, d F Y')); ?> — Login sebagai <strong><?php echo e(auth()->user()->role->nama_role); ?></strong></p>
    </div>
    <div class="ph-tag">📅 <?php echo e($tahunAjaran->nama ?? 'Tahun Ajaran belum diatur'); ?> <?php if($tahunAjaran): ?> — Semester <?php echo e($tahunAjaran->semester); ?> <?php endif; ?></div>
  </div>
</div>

<div class="stats-grid">
  <div class="stat-card">
    <div class="sc-icon" style="background:#e6f1fb;">🎓</div>
    <div>
      <div class="sc-val"><?php echo e($totalSiswa); ?></div>
      <div class="sc-lbl">Siswa Aktif</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#faeeda;">👩‍🏫</div>
    <div>
      <div class="sc-val"><?php echo e($totalGuru); ?></div>
      <div class="sc-lbl">Guru Terdaftar</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#e8f8f0;">🏫</div>
    <div>
      <div class="sc-val"><?php echo e($totalKelas); ?></div>
      <div class="sc-lbl">Kelas Aktif</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fde8e8;">📰</div>
    <div>
      <div class="sc-val"><?php echo e($totalBerita); ?></div>
      <div class="sc-lbl">Berita Terbit</div>
    </div>
  </div>
</div>

<div class="grid-1">
  <div class="card">
    <div class="card-header"><h3>⚡ Akses Cepat</h3></div>
    <div class="quick-grid">
      <a class="quick-btn" href="<?php echo e(route('portal.siswa.index')); ?>">
        <div class="qb-icon">🎓</div>
        <span class="qb-label">Data Siswa</span>
      </a>
      <a class="quick-btn" href="<?php echo e(route('portal.presensi.index')); ?>">
        <div class="qb-icon">📋</div>
        <span class="qb-label">Presensi Siswa</span>
      </a>
      <a class="quick-btn" href="<?php echo e(auth()->user()->role->nama_role === 'Admin' ? route('portal.dokumen-guru.index') : route('portal.guru.dokumen')); ?>">
        <div class="qb-icon">📁</div>
        <span class="qb-label"><?php echo e(auth()->user()->role->nama_role === 'Admin' ? 'Verifikasi Dokumen Guru' : 'Dokumen Saya'); ?></span>
      </a>
      <a class="quick-btn" href="<?php echo e(route('portal.guru.index')); ?>">
        <div class="qb-icon">👩‍🏫</div>
        <span class="qb-label">Portal Guru</span>
      </a>
      <a class="quick-btn" href="<?php echo e(route('portal.sarpras.index')); ?>">
        <div class="qb-icon">🏗️</div>
        <span class="qb-label">Sarpras</span>
      </a>

      <?php if(auth()->user()->role->nama_role === 'Admin'): ?>
        <a class="quick-btn" href="<?php echo e(route('portal.users.index')); ?>">
          <div class="qb-icon">👥</div>
          <span class="qb-label">Kelola Pengguna</span>
        </a>
        <a class="quick-btn" href="<?php echo e(route('portal.cms.beranda.edit')); ?>">
          <div class="qb-icon">🌐</div>
          <span class="qb-label">CMS Website</span>
        </a>
        <a class="quick-btn" href="<?php echo e(route('portal.cms.guru.index')); ?>">
          <div class="qb-icon">🧑‍🏫</div>
          <span class="qb-label">Kelola Tenaga Pendidik</span>
        </a>
        <a class="quick-btn" href="<?php echo e(route('portal.cms.berita.index')); ?>">
          <div class="qb-icon">📰</div>
          <span class="qb-label">Kelola Berita</span>
        </a>
      <?php endif; ?>

      <?php if(auth()->user()->role->nama_role === 'Kepala Sekolah'): ?>
        <div class="quick-btn" style="opacity:.6;cursor:default">
          <div class="qb-icon">📊</div>
          <span class="qb-label">Monitoring (khusus lihat)</span>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\sikas-sdn-sawahan4-FULL\sikas-sdn-sawahan4\resources\views/internal/dashboard.blade.php ENDPATH**/ ?>