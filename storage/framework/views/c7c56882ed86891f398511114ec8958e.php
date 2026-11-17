<?php $__env->startSection('title', 'Unggah Ijazah'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Unggah Scan Ijazah</h1>
      <p><?php echo e($siswa->nama_lengkap); ?> — NIS <?php echo e($siswa->nis); ?></p>
    </div>
  </div>
</div>

<div class="card" style="max-width:520px">
  <?php if($siswa->ijazah): ?>
    <div style="background:#e6f1fb;color:#1a5276;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:20px">
      📄 Berkas saat ini: <a href="<?php echo e(route('portal.ijazah.download', $siswa->ijazah->id)); ?>">Unduh (<?php echo e(strtoupper($siswa->ijazah->file_type)); ?>)</a>.
      Mengunggah berkas baru akan menggantikan berkas ini.
    </div>
  <?php endif; ?>

  <form method="POST" action="<?php echo e(route('portal.ijazah.upload.store', $siswa->id)); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nomor Ijazah</label>
        <input type="text" name="no_ijazah" value="<?php echo e(old('no_ijazah', $siswa->ijazah->no_ijazah ?? '')); ?>"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        <?php $__errorArgs = ['no_ijazah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Terbit</label>
        <input type="date" name="tgl_terbit" value="<?php echo e(old('tgl_terbit', isset($siswa->ijazah->tgl_terbit) ? $siswa->ijazah->tgl_terbit->format('Y-m-d') : '')); ?>"
               min="2000-01-01" max="<?php echo e(now()->format('Y-m-d')); ?>"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      </div>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Ajaran Kelulusan *</label>
      <select name="tahun_ajaran_id" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <option value="">- Pilih Tahun Ajaran -</option>
        <?php $__currentLoopData = $daftarTahunAjaran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($ta->id); ?>" <?php echo e(old('tahun_ajaran_id', $siswa->ijazah->tahun_ajaran_id ?? '') == $ta->id ? 'selected' : ''); ?>><?php echo e($ta->nama); ?> — <?php echo e($ta->semester); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
      <?php $__errorArgs = ['tahun_ajaran_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">File Scan Ijazah * <small style="font-weight:400;color:var(--text-muted)">(PDF/JPG/PNG, maks 5MB)</small></label>
      <input type="file" name="file_scan" accept=".pdf,.jpg,.jpeg,.png" required
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      <?php $__errorArgs = ['file_scan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div style="display:flex;gap:10px">
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">⬆️ Unggah</button>
      <a href="<?php echo e(route('portal.ijazah.index')); ?>" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views/internal/ijazah/upload.blade.php ENDPATH**/ ?>