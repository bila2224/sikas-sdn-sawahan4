

<?php $__env->startSection('title', isset($kelas) ? 'Edit Kelas' : 'Tambah Kelas'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div><h1><?php echo e(isset($kelas) ? 'Edit Kelas' : 'Tambah Kelas Baru'); ?></h1></div>
  </div>
</div>

<div class="card">
  <form method="POST" action="<?php echo e(isset($kelas) ? route('portal.kelas.update', $kelas->id) : route('portal.kelas.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if(isset($kelas)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tingkat Kelas *</label>
        <select name="tingkat" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <?php $__currentLoopData = range(1,6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($t); ?>" <?php echo e(old('tingkat', $kelas->tingkat ?? '') == $t ? 'selected' : ''); ?>>Kelas <?php echo e($t); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['tingkat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Rombel *</label>
        <input type="text" name="rombel" list="rombelOptions" value="<?php echo e(old('rombel', $kelas->rombel ?? '')); ?>" maxlength="5" required placeholder="Pilih A, B, C, D, E, F"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px;text-transform:uppercase">
        <datalist id="rombelOptions">
          <option value="A">Rombel A</option>
          <option value="B">Rombel B</option>
          <option value="C">Rombel C</option>
          <option value="D">Rombel D</option>
          <option value="E">Rombel E</option>
          <option value="F">Rombel F</option>
        </datalist>
        <?php $__errorArgs = ['rombel'];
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
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Wali Kelas</label>
      <select name="wali_kelas_id" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <option value="">- Belum ditentukan -</option>
        <?php $__currentLoopData = $daftarGuru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($g->id); ?>" <?php echo e(old('wali_kelas_id', $kelas->wali_kelas_id ?? '') == $g->id ? 'selected' : ''); ?>><?php echo e($g->nama_lengkap); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Ajaran *</label>
      <select name="tahun_ajaran_id" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <?php $__currentLoopData = $daftarTahunAjaran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($ta->id); ?>" <?php echo e(old('tahun_ajaran_id', $kelas->tahun_ajaran_id ?? '') == $ta->id ? 'selected' : ''); ?>><?php echo e($ta->nama); ?> — <?php echo e($ta->semester); ?> <?php echo e($ta->status == 'aktif' ? '(aktif)' : ''); ?></option>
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

    <div style="display:flex;gap:10px">
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan</button>
      <a href="<?php echo e(route('portal.kelas.index')); ?>" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/kelas/form.blade.php ENDPATH**/ ?>