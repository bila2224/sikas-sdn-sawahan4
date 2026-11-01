<?php $__env->startSection('title', 'Buat Surat: Dokumen Kosong'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1 class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-2xl">note_add</span> Buat Surat &mdash; Dokumen Kosong</h1>
      <p>Isi data dasar dulu, isi lengkap surat ditulis manual di langkah berikutnya</p>
    </div>
  </div>
</div>

<div class="card" style="max-width:560px">
  <form method="POST" action="<?php echo e(route('portal.surat.preview')); ?>">
    <?php echo csrf_field(); ?>
    

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nomor Surat *</label>
      <input type="text" name="no_surat" value="<?php echo e(old('no_surat', $noSuratUsulan)); ?>" required
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      <?php $__errorArgs = ['no_surat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Kategori Surat</label>
      <input type="text" name="kategori" list="listKategoriKosong" value="<?php echo e(old('kategori')); ?>" placeholder="cth: Surat Keterangan, Surat Undangan, dsb."
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      <datalist id="listKategoriKosong">
        <?php $__currentLoopData = $daftarKategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($kat); ?>">
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </datalist>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Perihal *</label>
      <input type="text" name="perihal" value="<?php echo e(old('perihal')); ?>" required placeholder="cth: Undangan Rapat Wali Murid"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      <?php $__errorArgs = ['perihal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Ditujukan Kepada (opsional)</label>
      <select name="siswa_id" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;margin-bottom:8px">
        <option value="">- Bukan untuk siswa tertentu -</option>
        <?php $__currentLoopData = $daftarSiswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($s->id); ?>" <?php echo e(old('siswa_id') == $s->id ? 'selected' : ''); ?>><?php echo e($s->nama_lengkap); ?> (<?php echo e($s->nis); ?>)</option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
      <input type="text" name="ditujukan" value="<?php echo e(old('ditujukan')); ?>" placeholder="atau ketik manual: nama guru/pihak lain/instansi"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      <small style="color:var(--text-muted)">Pilih siswa dari daftar, atau ketik manual kalau surat ditujukan ke pihak lain (bukan siswa).</small>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Surat *</label>
      <input type="date" name="tgl_surat" value="<?php echo e(old('tgl_surat', now()->format('Y-m-d'))); ?>" required
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      <?php $__errorArgs = ['tgl_surat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
      Lanjut ke Editor Surat
      <span class="material-symbols-outlined" style="font-size:16px">arrow_forward</span>
    </button>
    <a href="<?php echo e(route('portal.surat.pilih-template')); ?>" style="margin-left:8px;color:var(--text-muted);font-size:13px;text-decoration:none">Batal</a>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views\internal\surat\buat-kosong.blade.php ENDPATH**/ ?>