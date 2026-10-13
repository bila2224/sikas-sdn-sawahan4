<?php $__env->startSection('title', 'Ajukan Izin'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row"><div><h1>Ajukan Izin Baru</h1></div></div>
</div>

<div class="card" style="max-width:520px">
  <form method="POST" action="<?php echo e(route('portal.izin-guru.store')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jenis Izin *</label>
      <select name="jenis_izin" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <option value="">- Pilih Jenis -</option>
        <?php $__currentLoopData = $daftarJenis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($j); ?>" <?php echo e(old('jenis_izin') == $j ? 'selected' : ''); ?>><?php echo e($j); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
      <?php $__errorArgs = ['jenis_izin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Mulai *</label>
        <input type="date" name="tgl_mulai" value="<?php echo e(old('tgl_mulai')); ?>" required
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <?php $__errorArgs = ['tgl_mulai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Selesai *</label>
        <input type="date" name="tgl_selesai" value="<?php echo e(old('tgl_selesai')); ?>" required
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <?php $__errorArgs = ['tgl_selesai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Alasan *</label>
      <textarea name="alasan" rows="4" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px"><?php echo e(old('alasan')); ?></textarea>
      <?php $__errorArgs = ['alasan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Berkas Pendukung <small style="font-weight:400;color:var(--text-muted)">(opsional, mis. surat dokter — PDF/JPG/PNG maks 3MB)</small></label>
      <input type="file" name="file_pendukung" accept=".pdf,.jpg,.jpeg,.png" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      <?php $__errorArgs = ['file_pendukung'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Kirim Pengajuan</button>
    <a href="<?php echo e(route('portal.izin-guru.index')); ?>" style="margin-left:8px;color:var(--text-muted);font-size:13px;text-decoration:none">Batal</a>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views\internal\izin-guru\form.blade.php ENDPATH**/ ?>