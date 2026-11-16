<?php $__env->startSection('title', isset($berita) ? 'Edit Berita' : 'Tambah Berita'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1><?php echo e(isset($berita) ? 'Edit Berita' : 'Tambah Berita Baru'); ?></h1>
      <p>Isi konten berita yang akan tampil di halaman publik</p>
    </div>
  </div>
</div>

<div class="card">
  <form method="POST" action="<?php echo e(isset($berita) ? route('portal.cms.berita.update', $berita->id) : route('portal.cms.berita.store')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php if(isset($berita)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Judul Berita *</label>
      <input type="text" name="judul" value="<?php echo e(old('judul', $berita->judul ?? '')); ?>" required
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      <?php $__errorArgs = ['judul'];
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
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Kategori *</label>
        <select name="kategori" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <?php $__currentLoopData = ['Akademik', 'Prestasi', 'Kegiatan', 'Seni & Budaya', 'Pengumuman', 'Peringatan Hari Besar', 'Ekstrakurikuler']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($kat); ?>" <?php echo e(old('kategori', $berita->kategori ?? '') == $kat ? 'selected' : ''); ?>><?php echo e($kat); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['kategori'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Gambar Berita</label>
        <input type="file" name="gambar" accept="image/*"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <?php $__errorArgs = ['gambar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <?php if(isset($berita) && $berita->gambar): ?>
          <img src="<?php echo e(asset('storage/' . $berita->gambar)); ?>" style="margin-top:8px;max-height:80px;border-radius:8px">
        <?php endif; ?>
      </div>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Isi Berita *</label>
      <textarea name="isi" rows="8" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px"><?php echo e(old('isi', $berita->isi ?? '')); ?></textarea>
      <?php $__errorArgs = ['isi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div style="margin-bottom:24px;display:flex;align-items:center;gap:8px">
      <input type="checkbox" name="published" id="published" value="1" <?php echo e(old('published', $berita->published ?? true) ? 'checked' : ''); ?>>
      <label for="published" style="font-size:13px;font-weight:600">Publikasikan sekarang (tampil di halaman publik)</label>
    </div>

    <div style="display:flex;gap:10px">
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan</button>
      <a href="<?php echo e(route('portal.cms.berita.index')); ?>" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/cms/berita_form.blade.php ENDPATH**/ ?>