<?php $__env->startSection('title', 'Tambah Tenaga Pendidik & Guru'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Tambah Tenaga Pendidik &amp; Guru</h1>
      <p>Buat data kepegawaian sekaligus akun login sistem &amp; profil direktori publik</p>
    </div>
  </div>
</div>

<div class="card">
  <form method="POST" action="<?php echo e(route('portal.cms.guru.store')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>

    
    <div style="font-size:14px;font-weight:800;margin-bottom:14px;color:var(--primary);display:flex;align-items:center;gap:8px">
      <span>🔐</span>
      <span>1. Informasi Akun &amp; Kredensial Login</span>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Lengkap *</label>
        <input type="text" name="nama" id="namaInput" value="<?php echo e(old('nama')); ?>" required placeholder="cth: Siti Rahayu, S.Pd."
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
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Username * <small style="font-weight:400;color:var(--text-muted)">(bisa disamakan dengan NIP)</small></label>
        <input type="text" name="username" id="usernameInput" value="<?php echo e(old('username')); ?>" required placeholder="cth: 198507122010012015"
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
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Email <small style="font-weight:400;color:var(--text-muted)">(opsional)</small></label>
        <input type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="guru@sdnsawahan4.sch.id"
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
          <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($r->id); ?>" <?php echo e(old('role_id', $roles->firstWhere('nama_role', 'Guru Biasa')->id ?? '') == $r->id ? 'selected' : ''); ?>>
              <?php echo e($r->nama_role); ?>

            </option>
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
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Password * <small style="font-weight:400;color:var(--text-muted)">(min. 6 karakter)</small></label>
        <input type="password" name="password" required placeholder="••••••••"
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
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Konfirmasi Password *</label>
        <input type="password" name="password_confirmation" required placeholder="••••••••"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      </div>
    </div>

    <hr style="border:none;border-top:1px solid var(--border);margin:24px 0">

    
    <div style="font-size:14px;font-weight:800;margin-bottom:14px;color:var(--primary);display:flex;align-items:center;gap:8px">
      <span>👩‍🏫</span>
      <span>2. Data Kepegawaian &amp; Tampilan Profil</span>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">
          NIP (Nomor Induk Pegawai) * 
          <small style="font-weight:400;color:var(--primary)">(ID Utama Login Guru)</small>
        </label>
        <input type="text" name="nip" id="nipInput" value="<?php echo e(old('nip')); ?>" required placeholder="cth: 198507122010012015"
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
        <input type="text" name="jabatan" value="<?php echo e(old('jabatan')); ?>" placeholder="cth: Wali Kelas 3A, Guru PJOK, Staf TU"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        <?php $__errorArgs = ['jabatan'];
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
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Status Kepegawaian</label>
        <select name="status_kepegawaian" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">- Belum ditentukan -</option>
          <?php $__currentLoopData = ['PNS','PPPK','PPPK PW','GTT','PTT']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($status); ?>" <?php echo e(old('status_kepegawaian') == $status ? 'selected' : ''); ?>><?php echo e($status); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['status_kepegawaian'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Mapel yang Diampu</label>
        <input type="text" name="mapel" value="<?php echo e(old('mapel')); ?>" placeholder="cth: Tematik, Matematika, PJOK, PAI"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        <?php $__errorArgs = ['mapel'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nomor Telepon / WhatsApp</label>
        <input type="text" name="no_telepon" value="<?php echo e(old('no_telepon')); ?>" placeholder="08xxxxxxxxxx"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        <?php $__errorArgs = ['no_telepon'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Foto Profil Resmi <small style="font-weight:400;color:var(--text-muted)">(JPG/PNG, maks 2MB)</small></label>
        <input type="file" name="foto" accept="image/*"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px;background:#fafafa">
        <?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
    </div>

    
    <div style="margin-bottom:24px;display:flex;align-items:center;gap:10px;background:var(--primary-light);padding:14px 18px;border-radius:10px;border:1px solid #b9ddf5">
      <input type="checkbox" name="tampil_di_website" id="tampil_di_website" value="1" <?php echo e(old('tampil_di_website', '1') == '1' ? 'checked' : ''); ?> style="width:18px;height:18px;cursor:pointer">
      <label for="tampil_di_website" style="font-size:13px;font-weight:700;color:#0b4d8c;cursor:pointer">
        Tampilkan di direktori guru website publik (/guru)
        <div style="font-weight:400;color:var(--text-muted);font-size:11px;margin-top:2px">
          Jika dicentang, nama dan foto guru akan otomatis muncul pada halaman direktori publik sekolah.
        </div>
      </label>
    </div>

    <div style="display:flex;gap:10px;align-items:center">
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:11px 28px;font-size:13px;font-weight:800;cursor:pointer;box-shadow:0 2px 6px rgba(2,136,209,0.3)">
        💾 Simpan Data Guru
      </button>
      <a href="<?php echo e(route('portal.cms.guru.index')); ?>" style="background:#eee;color:var(--text-main);border-radius:8px;padding:11px 24px;font-size:13px;font-weight:700;text-decoration:none">
        Batal
      </a>
    </div>
  </form>
</div>

<script>
  // Otomatis salin NIP ke Username jika username masih kosong
  const nipInput = document.getElementById('nipInput');
  const usernameInput = document.getElementById('usernameInput');
  nipInput.addEventListener('input', function() {
    if (!usernameInput.dataset.manualEdited) {
      usernameInput.value = nipInput.value;
    }
  });
  usernameInput.addEventListener('input', function() {
    usernameInput.dataset.manualEdited = 'true';
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views/internal/cms/guru_create.blade.php ENDPATH**/ ?>