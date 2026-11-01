<?php $__env->startSection('title', isset($alumnus) ? 'Edit Alumni' : 'Tambah Alumni'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1><?php echo e(isset($alumnus) ? 'Edit Data Alumni' : 'Tambah Data Alumni'); ?></h1>
      <p>Pilih siswa yang sudah lulus untuk dijadikan data alumni</p>
    </div>
  </div>
</div>

<div class="card">
  <form method="POST" action="<?php echo e(isset($alumnus) ? route('portal.cms.alumni.update', $alumnus->id) : route('portal.cms.alumni.store')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php if(isset($alumnus)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Siswa *</label>
      <select name="siswa_id" required <?php echo e(isset($alumnus) ? 'disabled' : ''); ?> style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <option value="">- Pilih Siswa -</option>
        <?php $__currentLoopData = $daftarSiswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($s->id); ?>" <?php echo e(old('siswa_id', $alumnus->siswa_id ?? '') == $s->id ? 'selected' : ''); ?>><?php echo e($s->nama_lengkap); ?> (<?php echo e($s->nis); ?>)</option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
      <?php if(isset($alumnus)): ?>
        <input type="hidden" name="siswa_id" value="<?php echo e($alumnus->siswa_id); ?>">
        <small style="color:var(--text-muted)">Siswa tidak bisa diganti setelah data alumni dibuat.</small>
      <?php endif; ?>
      <?php $__errorArgs = ['siswa_id'];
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
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Angkatan (Lulus) *</label>
        <input type="text" name="angkatan" value="<?php echo e(old('angkatan', $alumnus->angkatan ?? date('Y'))); ?>" required maxlength="4"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        <?php $__errorArgs = ['angkatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Sekolah Lanjutan</label>
        <input type="text" name="sekolah_lanjut" value="<?php echo e(old('sekolah_lanjut', $alumnus->sekolah_lanjut ?? '')); ?>" placeholder="SMPN 5 Surabaya"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      </div>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jalur Masuk SMP (Prestasi / Zonasi / dll)</label>
      <input type="text" name="jalur_masuk" list="opsiJalurMasuk" value="<?php echo e(old('jalur_masuk', $alumnus->jalur_masuk ?? '')); ?>" placeholder="Contoh: Jalur Zonasi / Jalur Prestasi / Jalur Afirmasi"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      <datalist id="opsiJalurMasuk">
        <option value="Jalur Zonasi">
        <option value="Jalur Prestasi Nilai Rapor">
        <option value="Jalur Prestasi Lomba">
        <option value="Jalur Afirmasi (MBR)">
        <option value="Jalur Perpindahan Tugas Orang Tua">
      </datalist>
      <small style="color:var(--text-muted);display:block;margin-top:4px">Jalur seleksi saat diterima di SMP/MTs lanjutan.</small>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Foto (opsional)</label>
      <input type="file" name="foto" accept="image/*" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      <?php if(isset($alumnus) && $alumnus->foto): ?>
        <img src="<?php echo e(asset('storage/' . $alumnus->foto)); ?>" style="margin-top:8px;max-height:70px;border-radius:8px">
      <?php endif; ?>
    </div>

    <div style="margin-bottom:24px;display:flex;align-items:center;gap:8px">
      <input type="checkbox" name="tampil_publik" id="tampil_publik" value="1" <?php echo e(old('tampil_publik', $alumnus->tampil_publik ?? false) ? 'checked' : ''); ?>>
      <label for="tampil_publik" style="font-size:13px;font-weight:600">Tampilkan di halaman Alumni publik</label>
    </div>

    <div style="display:flex;gap:10px">
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan</button>
      <a href="<?php echo e(route('portal.cms.alumni.index')); ?>" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views\internal\cms\alumni_form.blade.php ENDPATH**/ ?>