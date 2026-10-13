<?php $__env->startSection('title', 'Tambah Tahun Ajaran'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row"><div><h1>Tambah Tahun Ajaran</h1></div></div>
</div>

<div class="card">
  <form method="POST" action="<?php echo e(route('portal.tahun-ajaran.store')); ?>">
    <?php echo csrf_field(); ?>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Ajaran *</label>
        <input type="text" name="nama" value="<?php echo e(old('nama')); ?>" placeholder="2025/2026" required
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Semester *</label>
        <select name="semester" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="Ganjil" <?php echo e(old('semester') == 'Ganjil' ? 'selected' : ''); ?>>Ganjil</option>
          <option value="Genap" <?php echo e(old('semester') == 'Genap' ? 'selected' : ''); ?>>Genap</option>
        </select>
      </div>
    </div>

    <small style="color:var(--text-muted);display:block;margin-bottom:16px">Tahun ajaran baru akan tersimpan berstatus nonaktif. Aktifkan lewat tombol "Aktifkan" di daftar setelah disimpan.</small>

    <div style="display:flex;gap:10px">
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan</button>
      <a href="<?php echo e(route('portal.tahun-ajaran.index')); ?>" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views\internal\tahun-ajaran\form.blade.php ENDPATH**/ ?>