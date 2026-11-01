<?php $__env->startSection('title', isset($sarpras) ? 'Edit Barang' : 'Tambah Barang'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row"><div><h1><?php echo e(isset($sarpras) ? 'Edit Barang' : 'Tambah Barang Baru'); ?></h1></div></div>
</div>

<div class="card" style="max-width:560px">
  <form method="POST" action="<?php echo e(isset($sarpras) ? route('portal.sarpras.update', $sarpras->id) : route('portal.sarpras.store')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php if(isset($sarpras)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Kategori *</label>
        <select name="kategori_id" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">- Pilih Kategori -</option>
          <?php $__currentLoopData = $daftarKategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($k->id); ?>" <?php echo e(old('kategori_id', $sarpras->kategori_id ?? '') == $k->id ? 'selected' : ''); ?>><?php echo e($k->nama_kategori); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['kategori_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <small style="color:var(--text-muted)">Belum ada kategorinya? <a href="<?php echo e(route('portal.kategori-sarpras.index')); ?>" target="_blank">Tambah kategori</a> dulu.</small>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Barang *</label>
        <input type="text" name="nama_barang" value="<?php echo e(old('nama_barang', $sarpras->nama_barang ?? '')); ?>" required
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        <?php $__errorArgs = ['nama_barang'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Merk</label>
        <input type="text" name="merk" value="<?php echo e(old('merk', $sarpras->merk ?? '')); ?>"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Kondisi *</label>
        <select name="kondisi" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="Bagus" <?php echo e(old('kondisi', $sarpras->kondisi ?? 'Bagus') == 'Bagus' ? 'selected' : ''); ?>>Bagus</option>
          <option value="Rusak" <?php echo e(old('kondisi', $sarpras->kondisi ?? '') == 'Rusak' ? 'selected' : ''); ?>>Rusak</option>
          <option value="Hilang" <?php echo e(old('kondisi', $sarpras->kondisi ?? '') == 'Hilang' ? 'selected' : ''); ?>>Hilang</option>
        </select>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jumlah Unit *</label>
        <input type="number" name="jumlah_unit" value="<?php echo e(old('jumlah_unit', $sarpras->jumlah_unit ?? 1)); ?>" required min="1"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      </div>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Pengadaan</label>
      <input type="date" name="tgl_pengadaan" value="<?php echo e(old('tgl_pengadaan', isset($sarpras->tgl_pengadaan) ? $sarpras->tgl_pengadaan->format('Y-m-d') : '')); ?>"
             style="width:100%;max-width:220px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Spesifikasi</label>
      <textarea name="spesifikasi" rows="3" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px"><?php echo e(old('spesifikasi', $sarpras->spesifikasi ?? '')); ?></textarea>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Foto Barang</label>
      <input type="file" name="foto" accept="image/*" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      <?php if(isset($sarpras) && $sarpras->foto_path): ?>
        <img src="<?php echo e(asset('storage/' . $sarpras->foto_path)); ?>" style="margin-top:8px;max-height:90px;border-radius:8px">
      <?php endif; ?>
    </div>

    <div style="display:flex;gap:10px">
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan</button>
      <a href="<?php echo e(route('portal.sarpras.index')); ?>" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/sarpras/form.blade.php ENDPATH**/ ?>