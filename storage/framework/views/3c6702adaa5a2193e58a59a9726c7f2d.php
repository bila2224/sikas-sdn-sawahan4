<?php $__env->startSection('title', 'Export Sarpras'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row"><div><h1>Export Data Sarpras</h1><p>Atur filter data yang ingin di-export ke Excel</p></div></div>
</div>

<div class="card" style="max-width:480px">
  <form method="GET" action="<?php echo e(route('portal.sarpras.export')); ?>">

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:8px">Kondisi Barang</label>
      <div style="display:flex;gap:16px">
        <?php $__currentLoopData = ['Bagus','Rusak','Hilang']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <label style="font-size:12px;display:flex;align-items:center;gap:4px">
            <input type="checkbox" name="kondisi[]" value="<?php echo e($k); ?>" checked> <?php echo e($k); ?>

          </label>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Kategori Barang</label>
      <select name="kategori_id" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <option value="">Semua Kategori</option>
        <?php $__currentLoopData = $daftarKategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($k->id); ?>"><?php echo e($k->nama_kategori); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Pengadaan</label>
      <select name="tahun_pengadaan" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <option value="">Semua Tahun</option>
        <?php $__currentLoopData = range(now()->year, now()->year - 10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $th): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($th); ?>"><?php echo e($th); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">⬇️ Export ke Excel</button>
    <a href="<?php echo e(route('portal.sarpras.index')); ?>" style="margin-left:8px;color:var(--text-muted);font-size:13px;text-decoration:none">Batal</a>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views\internal\sarpras\export.blade.php ENDPATH**/ ?>