<?php $__env->startSection('title', 'Dokumen Saya'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('internal.portal-guru._tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="page-header">
  <div class="ph-row"><div><h1>📄 Dokumen Saya</h1><p>Kelola dokumen administrasi pribadi — hanya kamu yang bisa mengakses ini</p></div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1.2fr;gap:16px">
  <div class="card">
    <div class="card-header"><h3>⬆️ Upload Dokumen Baru</h3></div>
    <form method="POST" action="<?php echo e(route('portal.dokumen-guru.store')); ?>" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <div style="margin-bottom:14px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jenis Dokumen</label>
        <select name="jenis_dokumen" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
          <option value="">Pilih jenis dokumen</option>
          <?php $__currentLoopData = $daftarJenis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($j); ?>"><?php echo e($j); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div style="margin-bottom:14px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Dokumen</label>
        <input type="text" name="nama_dokumen" placeholder="Contoh: Perangkat Ajar Sem 2 Kelas 5A..." style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-family:inherit;font-size:13px">
      </div>
      <div style="margin-bottom:14px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Ajaran</label>
        <select name="tahun_ajaran_id" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
          <option value="">- Tidak terkait -</option>
          <?php $__currentLoopData = $daftarTahunAjaran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($ta->id); ?>"><?php echo e($ta->nama); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>

      <label for="fileDokumen" style="display:block;border:2px dashed var(--border);border-radius:10px;padding:28px;text-align:center;cursor:pointer;margin-bottom:14px">
        <div style="font-size:26px;margin-bottom:6px">📁</div>
        <div style="font-size:13px;font-weight:600" id="labelFileDokumen">Klik untuk pilih file</div>
        <small style="color:var(--text-muted)">PDF, DOCX, XLSX — Maks. 10MB</small>
      </label>
      <input type="file" name="file" id="fileDokumen" accept=".pdf,.doc,.docx,.xlsx" required style="display:none"
             onchange="document.getElementById('labelFileDokumen').textContent = this.files[0]?.name || 'Klik untuk pilih file'">

      <div style="display:flex;gap:8px">
        <button type="submit" style="flex:1;background:var(--primary-deep);color:#fff;border:none;border-radius:8px;padding:10px;font-size:13px;font-weight:700;cursor:pointer">💾 Upload Dokumen</button>
        <button type="reset" style="background:#eee;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:600;cursor:pointer">Reset</button>
      </div>
    </form>
  </div>

  <div class="card">
    <div class="card-header"><h3>📄 Dokumen Saya (<?php echo e($dokumen->count()); ?>)</h3></div>
    <?php $__empty_1 = true; $__currentLoopData = $dokumen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border)">
        <div style="font-size:22px">📄</div>
        <div style="flex:1">
          <div style="font-size:13px;font-weight:600"><?php echo e($d->jenis_dokumen); ?><?php echo e($d->nama_dokumen ? ' — '.$d->nama_dokumen : ''); ?></div>
          <small style="color:var(--text-muted)"><?php echo e(strtoupper($d->file_type)); ?> · Upload: <?php echo e($d->created_at->format('d M Y')); ?>

            <?php if($d->status_verifikasi == 'terverifikasi'): ?> · <span style="color:#1a7a4a">✅ Terverifikasi</span>
            <?php elseif($d->status_verifikasi == 'ditolak'): ?> · <span style="color:#8a1a1a">❌ Ditolak</span>
            <?php else: ?> · <span style="color:#8a5a00">⏳ Menunggu</span> <?php endif; ?>
          </small>
        </div>
        <a href="<?php echo e(route('portal.dokumen-guru.download', $d->id)); ?>" title="Download" style="background:var(--primary-deep);color:#fff;border-radius:6px;width:32px;height:32px;display:flex;align-items:center;justify-content:center;text-decoration:none">⬇️</a>
        <form method="POST" action="<?php echo e(route('portal.dokumen-guru.destroy', $d->id)); ?>" onsubmit="return confirm('Hapus dokumen ini?')">
          <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
          <button type="submit" title="Hapus" style="background:#fde8e8;border:none;border-radius:6px;width:32px;height:32px;cursor:pointer">🗑️</button>
        </form>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <p style="color:var(--text-muted);text-align:center;padding:20px">Belum ada dokumen yang diupload.</p>
    <?php endif; ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/portal-guru/dokumen.blade.php ENDPATH**/ ?>