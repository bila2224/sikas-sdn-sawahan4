<?php $__env->startSection('title', 'Import Data Prestasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Import Data Prestasi</h1>
      <p>Tambahkan banyak data prestasi sekaligus lewat file CSV/Excel</p>
    </div>
  </div>
</div>

<?php if(session('error')): ?>
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px"><?php echo e(session('error')); ?></div>
<?php endif; ?>

<div class="card" style="max-width:560px">
  <div style="background:#fef3e2;color:#8a5a00;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:20px">
    📌 Pastikan format file sesuai template. Kolom yang dibutuhkan: <strong>nis, nama_prestasi, jenis, tingkat, penyelenggara, peringkat, tanggal, nama_pembimbing, keterangan</strong>.
    Siswa dicocokkan berdasarkan NIS yang sudah terdaftar di Data Siswa.
  </div>

  <a href="<?php echo e(route('portal.prestasi.import.template')); ?>" style="display:inline-flex;align-items:center;gap:6px;color:var(--primary);font-size:13px;font-weight:600;text-decoration:none;margin-bottom:20px">
    ⬇️ Unduh Template CSV
  </a>

  <form method="POST" action="<?php echo e(route('portal.prestasi.import')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <div style="margin-bottom:20px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Upload File (.csv) *</label>
      <input type="file" name="file" accept=".csv,.txt" required
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      <small style="color:var(--text-muted);display:block;margin-top:6px">Maksimal 2 MB. Simpan file Excel sebagai "CSV UTF-8 (Comma delimited)" sebelum upload.</small>
    </div>

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">⬆️ Proses Import</button>
    <a href="<?php echo e(route('portal.prestasi.index')); ?>" style="margin-left:8px;color:var(--text-muted);font-size:13px;text-decoration:none">Batal</a>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views\internal\prestasi\import.blade.php ENDPATH**/ ?>