<?php $__env->startSection('title', 'Kelola Tahun Ajaran'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Kelola Tahun Ajaran</h1>
      <p>Hanya satu tahun ajaran yang bisa aktif dalam satu waktu</p>
    </div>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px"><?php echo e(session('error')); ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <h3>📅 Daftar Tahun Ajaran</h3>
    <a class="card-link" href="<?php echo e(route('portal.tahun-ajaran.create')); ?>">+ Tambah Tahun Ajaran</a>
  </div>

  <table class="mini-table">
    <thead><tr><th>Tahun Ajaran</th><th>Semester</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $daftar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><?php echo e($ta->nama); ?></td>
          <td><?php echo e($ta->semester); ?></td>
          <td>
            <?php if($ta->status == 'aktif'): ?>
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a">Aktif</span>
            <?php else: ?>
              <span class="pill" style="background:#f1f1f1;color:var(--text-muted)">Nonaktif</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if($ta->status !== 'aktif'): ?>
              <form method="POST" action="<?php echo e(route('portal.tahun-ajaran.aktifkan', $ta->id)); ?>" style="display:inline">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <button type="submit" style="color:var(--primary);font-size:12px;background:none;border:none;cursor:pointer;padding:0;margin-right:8px">Aktifkan</button>
              </form>
              <form method="POST" action="<?php echo e(route('portal.tahun-ajaran.destroy', $ta->id)); ?>" style="display:inline" onsubmit="return confirm('Hapus tahun ajaran ini?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
              </form>
            <?php else: ?>
              <span style="color:var(--text-muted);font-size:12px">Sedang digunakan</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="4" style="text-align:center;color:var(--text-muted)">Belum ada tahun ajaran.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/tahun-ajaran/index.blade.php ENDPATH**/ ?>