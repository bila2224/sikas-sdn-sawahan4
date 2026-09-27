<?php $__env->startSection('title', 'Kelola Kelas'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Kelola Kelas</h1>
      <p>Atur rombongan belajar dan wali kelas</p>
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
    <h3>🏫 Daftar Kelas</h3>
    <a class="card-link" href="<?php echo e(route('portal.kelas.create')); ?>">+ Tambah Kelas</a>
  </div>

  <table class="mini-table">
    <thead><tr><th>Kelas</th><th>Wali Kelas</th><th>Tahun Ajaran</th><th>Jumlah Siswa</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><strong><?php echo e($k->tingkat); ?><?php echo e($k->rombel); ?></strong></td>
          <td><?php echo e($k->waliKelas->nama_lengkap ?? '- belum ditentukan -'); ?></td>
          <td><?php echo e($k->tahunAjaran->nama); ?> (<?php echo e($k->tahunAjaran->semester); ?>)</td>
          <td><?php echo e($k->siswa_count); ?> siswa</td>
          <td>
            <a href="<?php echo e(route('portal.kelas.edit', $k->id)); ?>" style="color:var(--primary);font-size:12px;text-decoration:none;margin-right:8px">Edit</a>
            <form method="POST" action="<?php echo e(route('portal.kelas.destroy', $k->id)); ?>" style="display:inline" onsubmit="return confirm('Hapus kelas ini?')">
              <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="5" style="text-align:center;color:var(--text-muted)">Belum ada kelas.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\sikas-sdn-sawahan4-FULL\sikas-sdn-sawahan4\resources\views/internal/kelas/index.blade.php ENDPATH**/ ?>