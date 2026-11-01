<?php $__env->startSection('title', isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1><?php echo e(isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna Baru'); ?></h1>
      <p>Kelola data akun dan hak akses (role)</p>
    </div>
  </div>
</div>

<div class="card">
  <form method="POST" action="<?php echo e(isset($user) ? route('portal.users.update', $user->id) : route('portal.users.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if(isset($user)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div style="font-size:13px;font-weight:700;margin-bottom:12px;color:var(--primary)">Data Akun</div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Lengkap *</label>
        <input type="text" name="nama" value="<?php echo e(old('nama', $user->nama ?? '')); ?>" required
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
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Username *</label>
        <input type="text" name="username" value="<?php echo e(old('username', $user->username ?? '')); ?>" required
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Email</label>
        <input type="email" name="email" value="<?php echo e(old('email', $user->email ?? '')); ?>"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Role / Hak Akses *</label>
        <select name="role_id" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">- Pilih Role -</option>
          <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($r->id); ?>" <?php echo e(old('role_id', $user->role_id ?? '') == $r->id ? 'selected' : ''); ?>><?php echo e($r->nama_role); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['role_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px"><?php echo e(isset($user) ? 'Password Baru (kosongkan jika tidak diubah)' : 'Password *'); ?></label>
        <input type="password" id="password" name="password" <?php echo e(isset($user) ? '' : 'required'); ?>

               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        <small id="password-match-error" style="color:var(--danger); display:none; margin-top:6px; font-size:12px;">Kata sandi tidak cocok/tidak sama.</small>
      </div>
    </div>

    <div style="font-size:13px;font-weight:700;margin-bottom:12px;color:var(--primary)">Data Kepegawaian</div>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">NIP * <small style="font-weight:400;color:var(--text-muted)">(dipakai untuk login)</small></label>
        <input type="text" name="nip" value="<?php echo e(old('nip', $user->guru->nip ?? '')); ?>" required
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        <?php $__errorArgs = ['nip'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jabatan</label>
        <input type="text" name="jabatan" value="<?php echo e(old('jabatan', $user->guru->jabatan ?? '')); ?>" placeholder="Wali Kelas 3A, Admin/TU, dll"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Mapel yang Diampu</label>
        <input type="text" name="mapel" value="<?php echo e(old('mapel', $user->guru->mapel ?? '')); ?>"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      </div>
    </div>

    <div id="btn-style" style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">No. Telepon</label>
      <input type="text" name="no_telepon" value="<?php echo e(old('no_telepon', $user->guru->no_telepon ?? '')); ?>"
               placeholder="08xxxxxxxxxx"
             style="width:100%;max-width:300px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
    </div>

    <div style="display:flex;gap:10px">
      <button type="submit" id="btn-simpan" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan</button>
      <a href="<?php echo e(route('portal.users.index')); ?>" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    </div>
  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('password_confirmation');
    const errorText = document.getElementById('password-match-error');
    const btnSimpan = document.getElementById('btn-simpan');

    function checkPasswordMatch() {
        if (confirmPassword.value === '') {
            errorText.style.display = 'none';
            if(btnSimpan) btnSimpan.disabled = false;
            return;
        }

        // Cek kecocokan saat pengguna mengetik
        if (password.value !== confirmPassword.value) {
            errorText.style.display = 'block';
            if(btnSimpan) btnSimpan.disabled = true; // Kunci tombol submit
        } else {
            errorText.style.display = 'none';
            if(btnSimpan) btnSimpan.disabled = false; // Buka kunci tombol
        }
    }

    password.addEventListener('input', checkPasswordMatch);
    confirmPassword.addEventListener('input', checkPasswordMatch);
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/users/form.blade.php ENDPATH**/ ?>