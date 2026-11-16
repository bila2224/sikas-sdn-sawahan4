<?php $__env->startSection('title', 'CMS - Berita'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Kelola Berita</h1>
      <p>Tambah, edit, atau publikasikan berita sekolah</p>
    </div>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <h3>📰 Daftar Berita</h3>
    <a class="card-link" href="<?php echo e(route('portal.cms.berita.create')); ?>">+ Tambah Berita</a>
  </div>

  <form method="GET" action="<?php echo e(route('portal.cms.berita.index')); ?>" style="margin-bottom:16px">
    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari judul berita..."
           style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:12px">
  </form>

  <table class="mini-table">
    <thead><tr><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $berita; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><?php echo e($b->judul); ?></td>
          <td><?php echo e($b->kategori); ?></td>
          <td><?php echo e($b->created_at->translatedFormat('d M Y')); ?></td>
          <td>
            <form method="POST" action="<?php echo e(route('portal.cms.berita.toggle', $b->id)); ?>" style="display:inline">
              <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
              <button type="submit" class="pill" style="border:none;cursor:pointer;<?php echo e($b->published ? 'background:#e8f8f0;color:#1a7a4a' : 'background:#fde8e8;color:#8a1a1a'); ?>">
                <?php echo e($b->published ? 'Terbit' : 'Draft'); ?>

              </button>
            </form>
          </td>
          <td>
            <a href="<?php echo e(route('portal.cms.berita.edit', $b->id)); ?>" style="color:var(--primary);font-size:12px;text-decoration:none;margin-right:8px">Edit</a>
            <form method="POST" action="<?php echo e(route('portal.cms.berita.destroy', $b->id)); ?>" style="display:inline" onsubmit="return confirm('Hapus berita ini?')">
              <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="5" style="text-align:center;color:var(--text-muted)">Belum ada berita. Klik "+ Tambah Berita" untuk mulai.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div style="margin-top:16px"><?php echo e($berita->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/cms/berita_index.blade.php ENDPATH**/ ?>