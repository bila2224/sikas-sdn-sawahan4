<?php $__env->startSection('title', 'CMS - Data Alumni'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Kelola Data Alumni</h1>
      <p>Tambah, verifikasi, dan atur tampilan alumni di halaman publik</p>
    </div>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <h3>👥 Daftar Alumni</h3>
    <a class="card-link" href="<?php echo e(route('portal.cms.alumni.create')); ?>">+ Tambah Alumni</a>
  </div>

  <form method="GET" action="<?php echo e(route('portal.cms.alumni.index')); ?>" style="margin-bottom:16px">
    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama alumni..."
           style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:12px">
  </form>

  <table class="mini-table">
    <thead><tr><th>Nama</th><th>Angkatan</th><th>Sekolah Lanjutan</th><th>Jalur Masuk</th><th>Tampil di Publik</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $alumni; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><?php echo e($a->siswa->nama_lengkap ?? '(siswa tidak ditemukan)'); ?></td>
          <td><?php echo e($a->angkatan); ?></td>
          <td><?php echo e($a->sekolah_lanjut ?: '-'); ?></td>
          <td><span class="pill" style="background:#e8f4fd;color:#0369a1"><?php echo e($a->jalur_masuk ?: 'Belum diisi'); ?></span></td>
          <td>
            <form method="POST" action="<?php echo e(route('portal.cms.alumni.toggle', $a->id)); ?>" style="display:inline">
              <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
              <button type="submit" class="pill" style="border:none;cursor:pointer;<?php echo e($a->tampil_publik ? 'background:#e8f8f0;color:#1a7a4a' : 'background:#fde8e8;color:#8a1a1a'); ?>">
                <?php echo e($a->tampil_publik ? 'Tampil' : 'Disembunyikan'); ?>

              </button>
            </form>
          </td>
          <td>
            <a href="<?php echo e(route('portal.cms.alumni.edit', $a->id)); ?>" style="color:var(--primary);font-size:12px;text-decoration:none;margin-right:8px">Edit</a>
            <form method="POST" action="<?php echo e(route('portal.cms.alumni.destroy', $a->id)); ?>" style="display:inline" onsubmit="return confirm('Hapus data alumni ini?')">
              <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="5" style="text-align:center;color:var(--text-muted)">Belum ada data alumni. Klik "+ Tambah Alumni" untuk mulai.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div style="margin-top:16px"><?php echo e($alumni->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/cms/alumni_index.blade.php ENDPATH**/ ?>