<?php $__env->startSection('title', 'Rekap Presensi Guru'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Rekap Presensi Guru</h1>
      <p>Ringkasan kehadiran seluruh guru per bulan</p>
    </div>
    <a href="<?php echo e(route('portal.presensi-guru.index')); ?>" class="ph-tag" style="text-decoration:none">📍 Presensi Harian</a>
  </div>
</div>

<div class="card">
  <form method="GET" action="<?php echo e(route('portal.presensi-guru.rekap')); ?>" style="display:flex;gap:8px;margin-bottom:16px">
    <select name="bulan" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px">
      <?php $__currentLoopData = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $namaBulan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($i+1); ?>" <?php echo e($bulan == $i+1 ? 'selected' : ''); ?>><?php echo e($namaBulan); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <select name="tahun" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px">
      <?php $__currentLoopData = range(now()->year - 1, now()->year + 1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $th): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($th); ?>" <?php echo e($tahun == $th ? 'selected' : ''); ?>><?php echo e($th); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
  </form>

  <table class="mini-table">
    <thead><tr><th>Nama Guru</th><th>Hadir</th><th>Izin</th><th>Sakit</th><th>Alpa</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $rekap; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><?php echo e($r->guru->nama_lengkap); ?></td>
          <td><span class="pill" style="background:#e8f8f0;color:#1a7a4a"><?php echo e($r->hadir); ?></span></td>
          <td><span class="pill pill-amber"><?php echo e($r->izin); ?></span></td>
          <td><span class="pill" style="background:#e6f1fb;color:#1a5276"><?php echo e($r->sakit); ?></span></td>
          <td><span class="pill pill-red"><?php echo e($r->alpa); ?></span></td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="5" style="text-align:center;color:var(--text-muted)">Belum ada data.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views\internal\presensi-guru\rekap.blade.php ENDPATH**/ ?>