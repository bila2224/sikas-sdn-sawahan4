<?php $__env->startSection('title', 'Pengaturan Lokasi Sekolah'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Pengaturan Lokasi Sekolah</h1>
      <p>Titik koordinat & radius ini dipakai untuk validasi presensi GPS guru</p>
    </div>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="card" style="max-width:480px">
  <form method="POST" action="<?php echo e(route('portal.pengaturan-sekolah.update')); ?>">
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Latitude *</label>
        <input type="text" name="latitude" value="<?php echo e(old('latitude', $pengaturan->latitude)); ?>" required
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        <?php $__errorArgs = ['latitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Longitude *</label>
        <input type="text" name="longitude" value="<?php echo e(old('longitude', $pengaturan->longitude)); ?>" required
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        <?php $__errorArgs = ['longitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Radius Toleransi (meter) *</label>
      <input type="number" name="radius_meter" value="<?php echo e(old('radius_meter', $pengaturan->radius_meter)); ?>" required min="10" max="2000"
             style="width:100%;max-width:180px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      <?php $__errorArgs = ['radius_meter'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      <small style="color:var(--text-muted);display:block;margin-top:6px">Guru di luar radius ini akan gagal presensi GPS.</small>
    </div>

    <div style="background:var(--primary-light);padding:12px 16px;border-radius:8px;font-size:12px;color:var(--text-muted);margin-bottom:20px">
      💡 Cara dapat koordinat: buka Google Maps → cari lokasi sekolah → klik kanan titiknya → salin angka yang muncul (format: latitude, longitude).
    </div>

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan</button>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/pengaturan-sekolah/edit.blade.php ENDPATH**/ ?>