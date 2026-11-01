<?php $__env->startSection('title', 'Portal Guru'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('internal.portal-guru._tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Selamat <?php echo e(now()->hour < 11 ? 'Pagi' : (now()->hour < 15 ? 'Siang' : 'Sore')); ?>, <?php echo e($guru->nama_lengkap); ?> 👋</h1>
      <p><?php echo e(now()->translatedFormat('l, d F Y')); ?> <?php if($tahunAjaranAktif): ?> — Tahun Ajaran <?php echo e($tahunAjaranAktif->nama); ?> Semester <?php echo e($tahunAjaranAktif->semester); ?> <?php endif; ?></p>
    </div>
  </div>
</div>

<div class="card" style="background:var(--primary-deep);color:#fff;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
  <div style="display:flex;align-items:center;gap:14px">
    <div style="font-size:28px">📍</div>
    <div>
      <div style="font-weight:700">Presensi Harian</div>
      <span class="pill" style="background:rgba(255,255,255,.15);color:#fff"><?php echo e($absenHariIni ? '✅ Sudah Presensi' : '⚠️ Belum Presensi Hari Ini'); ?></span>
    </div>
  </div>
  <a href="<?php echo e(route('portal.guru.kehadiran')); ?>" style="background:#fff;color:var(--primary-deep);border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700;text-decoration:none">📍 Presensi Sekarang</a>
</div>

<?php $belumUpload = collect($dokumenWajibStatus)->filter(fn($v) => !$v)->keys(); ?>
<?php if($belumUpload->isNotEmpty()): ?>
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
    <div style="color:#8a1a1a;font-size:13px">
      ⚠️ Anda belum mengupload <strong><?php echo e($belumUpload->implode(', ')); ?></strong>. Segera lengkapi sebelum batas waktu.
    </div>
    <a href="<?php echo e(route('portal.guru.dokumen')); ?>" style="background:var(--primary-deep);color:#fff;border-radius:8px;padding:8px 16px;font-size:12px;font-weight:700;text-decoration:none">Upload Sekarang</a>
  </div>
<?php endif; ?>

<div class="stats-grid">
  <div class="stat-card"><div class="sc-icon" style="background:#e6f1fb">📄</div><div><div class="sc-val"><?php echo e($totalDokumen); ?></div><div class="sc-lbl">Dokumen Diupload</div></div></div>
  <div class="stat-card"><div class="sc-icon" style="background:#fde8e8">⚠️</div><div><div class="sc-val"><?php echo e($belumUpload->count()); ?></div><div class="sc-lbl">Belum Diupload</div></div></div>
  <div class="stat-card"><div class="sc-icon" style="background:#e8f8f0">📚</div><div><div class="sc-val"><?php echo e($totalModulAjar); ?></div><div class="sc-lbl">Modul Ajar</div></div></div>
  <div class="stat-card"><div class="sc-icon" style="background:#e8f8f0">✅</div><div><div class="sc-val"><?php echo e($rekapBulanIni['total'] > 0 ? round($rekapBulanIni['hadir']/$rekapBulanIni['total']*100) : 0); ?>%</div><div class="sc-lbl">Kehadiran Bulan Ini</div></div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
  <div class="card">
    <div class="card-header"><h3>📄 Status Dokumen Wajib</h3><a href="<?php echo e(route('portal.guru.dokumen')); ?>" class="card-link">Upload →</a></div>
    <?php $__currentLoopData = $dokumenWajibStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenis => $sudah): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div style="margin-bottom:12px">
        <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
          <span><?php echo e($jenis); ?></span>
          <span style="color:<?php echo e($sudah ? '#1a7a4a' : '#8a1a1a'); ?>;font-weight:600"><?php echo e($sudah ? 'Sudah upload ✓' : 'Belum upload'); ?></span>
        </div>
        <div style="height:4px;background:#eee;border-radius:2px"><div style="height:4px;width:<?php echo e($sudah ? '100' : '0'); ?>%;background:#27ae60;border-radius:2px"></div></div>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>

  <div class="card">
    <div class="card-header"><h3>📅 Rekap Kehadiran</h3></div>
    <div style="display:flex;gap:10px">
      <div style="flex:1;background:#e8f8f0;border-radius:8px;padding:14px;text-align:center"><div style="font-size:22px;font-weight:800;color:#1a7a4a"><?php echo e($rekapBulanIni['hadir']); ?></div><small>Hadir</small></div>
      <div style="flex:1;background:#fef3e2;border-radius:8px;padding:14px;text-align:center"><div style="font-size:22px;font-weight:800;color:#8a5a00"><?php echo e($rekapBulanIni['izin']); ?></div><small>Izin</small></div>
      <div style="flex:1;background:#fde8e8;border-radius:8px;padding:14px;text-align:center"><div style="font-size:22px;font-weight:800;color:#8a1a1a"><?php echo e($rekapBulanIni['alpa']); ?></div><small>Alpha</small></div>
    </div>

    <div class="card-header" style="margin-top:16px"><h3>⚡ Akses Cepat</h3></div>
    <a href="<?php echo e(route('portal.guru.kehadiran')); ?>" style="display:block;background:var(--primary-deep);color:#fff;border-radius:8px;padding:12px;text-align:center;text-decoration:none;font-size:13px;font-weight:600">📍 Presensi Harian</a>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/portal-guru/beranda.blade.php ENDPATH**/ ?>