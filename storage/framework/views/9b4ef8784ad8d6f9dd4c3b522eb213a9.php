<?php $__env->startSection('title', 'Profil Saya'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('internal.portal-guru._tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if($errors->any()): ?>
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px"><?php echo e($errors->first()); ?></div>
<?php endif; ?>

<div class="page-header">
  <div class="ph-row"><div><h1>👤 Profil Saya</h1><p>Kelola informasi pribadi dan data profesional kamu</p></div></div>
</div>

<?php if(! $guru): ?>
  <div class="card" style="text-align:center;padding:40px;color:var(--text-muted)">Data kepegawaian Anda belum terhubung. Hubungi admin sekolah.</div>
<?php else: ?>
  <div class="card" style="background:var(--primary-deep);color:#fff;display:flex;align-items:center;gap:16px">
    <?php if($guru->foto): ?>
      <img src="<?php echo e(asset('storage/' . $guru->foto)); ?>" style="width:64px;height:64px;border-radius:50%;object-fit:cover">
    <?php else: ?>
      <div style="width:64px;height:64px;border-radius:50%;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:700"><?php echo e(strtoupper(substr($guru->nama_lengkap,0,1))); ?></div>
    <?php endif; ?>
    <div>
      <div style="font-weight:800;font-size:16px"><?php echo e($guru->nama_lengkap); ?></div>
      <small>NIP: <?php echo e($guru->nip ?: '-'); ?> · <?php echo e($guru->jabatan); ?></small>
    </div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
    <div class="card">
      <div class="card-header"><h3>✏️ Update Foto & Kontak</h3></div>
      <form method="POST" action="<?php echo e(route('portal.cms.profil-saya.update')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div style="margin-bottom:14px">
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Foto Profil</label>
          <input type="file" name="foto" accept="image/*" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        </div>
        <div style="margin-bottom:16px">
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">No. Telepon</label>
          <input type="text" name="no_telepon" value="<?php echo e(old('no_telepon', $guru->no_telepon)); ?>" placeholder="08xxxxxxxxxx" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-family:inherit;font-size:13px">
        </div>
        <button type="submit" style="background:var(--primary-deep);color:#fff;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700;cursor:pointer">💾 Simpan Perubahan</button>
      </form>
    </div>

    <div class="card">
      <div class="card-header"><h3>🔒 Ganti Password</h3></div>
      <form method="POST" action="<?php echo e(route('portal.guru.profil.password')); ?>">
        <?php echo csrf_field(); ?>
        <div style="margin-bottom:12px">
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Password Lama</label>
          <input type="password" name="password_lama" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
          <?php $__errorArgs = ['password_lama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small style="color:var(--danger)"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div style="margin-bottom:12px">
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Password Baru</label>
          <input type="password" name="password_baru" required minlength="6" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
        </div>
        <div style="margin-bottom:16px">
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Konfirmasi Password Baru</label>
          <input type="password" name="password_baru_confirmation" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
        </div>
        <button type="submit" style="background:var(--primary-deep);color:#fff;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700;cursor:pointer">🔒 Update Password</button>
      </form>
    </div>
  </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/portal-guru/profil.blade.php ENDPATH**/ ?>