<?php $__env->startSection('title', 'Edit Profil Guru'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Edit Profil: <?php echo e($guru->nama_lengkap); ?></h1>
      <p>NIP <?php echo e($guru->nip ?? '-'); ?></p>
    </div>
  </div>
</div>

<div class="card">
  <form method="POST" action="<?php echo e(route('portal.cms.guru.update', $guru->id)); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px">
      <?php if($guru->foto): ?>
        <img src="<?php echo e(asset('storage/' . $guru->foto)); ?>" style="width:72px;height:72px;border-radius:50%;object-fit:cover">
      <?php else: ?>
        <div style="width:72px;height:72px;border-radius:50%;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:22px;color:var(--primary)"><?php echo e(strtoupper(substr($guru->nama_lengkap,0,1))); ?></div>
      <?php endif; ?>
      <div style="flex:1">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Ganti Foto</label>
        <input type="file" name="foto" accept="image/*" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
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

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jabatan</label>
        <input type="text" name="jabatan" value="<?php echo e(old('jabatan', $guru->jabatan)); ?>" placeholder="Wali Kelas 3A, Guru Mapel, dll"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Status Kepegawaian</label>
        <select name="status_kepegawaian" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">- Belum ditentukan -</option>
          <?php $__currentLoopData = ['PNS','PPPK','PPPK PW','GTT','PTT']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($status); ?>" <?php echo e(old('status_kepegawaian', $guru->status_kepegawaian) == $status ? 'selected' : ''); ?>><?php echo e($status); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <small style="color:var(--text-muted)">Dipakai buat filter tab di direktori guru publik.</small>
      </div>
      <div style="grid-column:1/-1">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Mapel yang Diampu</label>
        <input type="text" name="mapel" value="<?php echo e(old('mapel', $guru->mapel)); ?>"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      </div>
    </div>

    <div style="margin-bottom:24px;display:flex;align-items:center;gap:8px;background:var(--primary-light);padding:12px 16px;border-radius:8px">
      <input type="checkbox" name="tampil_di_website" id="tampil_di_website" value="1" <?php echo e(old('tampil_di_website', $guru->tampil_di_website) ? 'checked' : ''); ?>>
      <label for="tampil_di_website" style="font-size:13px;font-weight:600">
        Tampilkan di direktori guru website publik
        <div style="font-weight:400;color:var(--text-muted);font-size:11px">Data guru tetap sama satu sumber — ini cuma atur tampil/sembunyi di halaman publik.</div>
      </label>
    </div>

    <div style="display:flex;gap:10px">
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan</button>
      <a href="<?php echo e(route('portal.cms.guru.index')); ?>" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views\internal\cms\guru_form.blade.php ENDPATH**/ ?>