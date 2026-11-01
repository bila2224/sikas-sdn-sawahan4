<?php $__env->startSection('title', 'Kategori Sarpras'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row"><div><h1>Kategori Sarana Prasarana</h1></div></div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px"><?php echo e(session('error')); ?></div>
<?php endif; ?>

<div class="card" style="max-width:520px">
  <div class="card-header"><h3>🏷️ Daftar Kategori</h3></div>

  <form method="POST" action="<?php echo e(route('portal.kategori-sarpras.store')); ?>" style="display:flex;gap:8px;margin-bottom:16px">
    <?php echo csrf_field(); ?>
    <input type="text" name="nama_kategori" placeholder="Nama kategori baru..." required
           style="flex:1;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:13px">
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:8px 20px;font-size:13px;font-weight:600;cursor:pointer">Tambah</button>
  </form>

  <table class="mini-table">
    <thead><tr><th>Nama Kategori</th><th>Jumlah Barang</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td>
            <form method="POST" action="<?php echo e(route('portal.kategori-sarpras.update', $k->id)); ?>" style="display:flex;gap:6px">
              <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
              <input type="text" name="nama_kategori" value="<?php echo e($k->nama_kategori); ?>" style="border:1px solid transparent;border-radius:6px;padding:4px 6px;font-size:13px;background:transparent" onfocus="this.style.border='1px solid var(--border)'">
              <button type="submit" style="color:var(--primary);font-size:11px;background:none;border:none;cursor:pointer">Simpan</button>
            </form>
          </td>
          <td><?php echo e($k->sarpras_count); ?></td>
          <td>
            <form method="POST" action="<?php echo e(route('portal.kategori-sarpras.destroy', $k->id)); ?>" onsubmit="return confirm('Hapus kategori ini?')">
              <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="3" style="text-align:center;color:var(--text-muted)">Belum ada kategori.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/kategori-sarpras/index.blade.php ENDPATH**/ ?>