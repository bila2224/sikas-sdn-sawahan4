<?php $__env->startSection('title', 'Dokumen Guru'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1><?php echo e($isAdmin ? 'Verifikasi Dokumen Guru' : 'Dokumen Saya'); ?></h1>
      <p><?php echo e($isAdmin ? 'Tinjau dan verifikasi berkas yang diunggah seluruh guru' : 'Unggah dan pantau status verifikasi dokumen kepegawaian Anda'); ?></p>
    </div>
    <?php if (! ($isAdmin)): ?>
      <a href="<?php echo e(route('portal.dokumen-guru.create')); ?>" class="ph-tag" style="text-decoration:none">+ Unggah Dokumen</a>
    <?php endif; ?>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="sc-icon" style="background:#fef3e2;">⏳</div>
    <div><div class="sc-val"><?php echo e($totalMenunggu); ?></div><div class="sc-lbl">Menunggu Verifikasi</div></div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#e8f8f0;">✅</div>
    <div><div class="sc-val"><?php echo e($totalTerverifikasi); ?></div><div class="sc-lbl">Terverifikasi</div></div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fde8e8;">❌</div>
    <div><div class="sc-val"><?php echo e($totalDitolak); ?></div><div class="sc-lbl">Ditolak</div></div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3>📁 <?php echo e($isAdmin ? 'Semua Dokumen' : 'Dokumen yang Sudah Diunggah'); ?></h3></div>

  <form method="GET" action="<?php echo e(route('portal.dokumen-guru.index')); ?>" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap">
    <?php if($isAdmin): ?>
      <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama guru..."
             style="flex:1;min-width:180px;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:12px">
    <?php endif; ?>
    <select name="jenis_dokumen" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      <option value="">Semua Jenis</option>
      <?php $__currentLoopData = $daftarJenis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($j); ?>" <?php echo e(request('jenis_dokumen') == $j ? 'selected' : ''); ?>><?php echo e($j); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <select name="status" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      <option value="">Semua Status</option>
      <option value="menunggu" <?php echo e(request('status') == 'menunggu' ? 'selected' : ''); ?>>Menunggu</option>
      <option value="terverifikasi" <?php echo e(request('status') == 'terverifikasi' ? 'selected' : ''); ?>>Terverifikasi</option>
      <option value="ditolak" <?php echo e(request('status') == 'ditolak' ? 'selected' : ''); ?>>Ditolak</option>
    </select>
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:8px 16px;font-size:12px;font-weight:600;cursor:pointer">Filter</button>
  </form>

  <table class="mini-table">
    <thead>
      <tr>
        <?php if($isAdmin): ?><th>Guru</th><?php endif; ?>
        <th>Jenis Dokumen</th><th>Tahun Ajaran</th><th>Tgl Upload</th><th>Status</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $dokumen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <?php if($isAdmin): ?><td><?php echo e($d->guru->nama_lengkap ?? '-'); ?></td><?php endif; ?>
          <td><?php echo e($d->jenis_dokumen); ?><?php echo e($d->nama_dokumen ? ' — '.$d->nama_dokumen : ''); ?></td>
          <td><?php echo e($d->tahunAjaran->nama ?? '-'); ?></td>
          <td><?php echo e($d->created_at->translatedFormat('d M Y')); ?></td>
          <td>
            <?php if($d->status_verifikasi == 'terverifikasi'): ?>
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a">✅ Terverifikasi</span>
            <?php elseif($d->status_verifikasi == 'ditolak'): ?>
              <span class="pill" style="background:#fde8e8;color:#8a1a1a" title="<?php echo e($d->catatan_verifikasi); ?>">❌ Ditolak</span>
            <?php else: ?>
              <span class="pill" style="background:#fef3e2;color:#8a5a00">⏳ Menunggu</span>
            <?php endif; ?>
            <?php if($d->status_verifikasi == 'ditolak' && $d->catatan_verifikasi): ?>
              <div style="font-size:10px;color:var(--text-muted);margin-top:2px"><?php echo e($d->catatan_verifikasi); ?></div>
            <?php endif; ?>
          </td>
          <td>
            <a href="<?php echo e(route('portal.dokumen-guru.download', $d->id)); ?>" style="color:var(--primary);font-size:12px;text-decoration:none;margin-right:8px">Download</a>

            <?php if($isAdmin && $d->status_verifikasi == 'menunggu'): ?>
              <form method="POST" action="<?php echo e(route('portal.dokumen-guru.verifikasi', $d->id)); ?>" style="display:inline;margin-right:8px">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <button type="submit" style="color:#1a7a4a;font-size:12px;background:none;border:none;cursor:pointer;padding:0">Verifikasi</button>
              </form>
              <button type="button" onclick="document.getElementById('tolak<?php echo e($d->id); ?>').style.display='block'" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Tolak</button>

              <div id="tolak<?php echo e($d->id); ?>" style="display:none;margin-top:10px;padding:10px;background:#fde8e8;border-radius:8px">
                <form method="POST" action="<?php echo e(route('portal.dokumen-guru.tolak', $d->id)); ?>">
                  <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                  <textarea name="catatan_verifikasi" placeholder="Alasan penolakan..." required rows="2" style="width:100%;border:1px solid var(--border);border-radius:6px;padding:6px;font-size:12px;margin-bottom:6px"></textarea>
                  <button type="submit" style="background:var(--danger);color:#fff;border:none;border-radius:6px;padding:4px 12px;font-size:11px;cursor:pointer">Kirim Penolakan</button>
                </form>
              </div>
            <?php endif; ?>

            <?php if(! $isAdmin || true): ?>
              <form method="POST" action="<?php echo e(route('portal.dokumen-guru.destroy', $d->id)); ?>" style="display:inline" onsubmit="return confirm('Hapus dokumen ini?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0;margin-left:8px">Hapus</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="<?php echo e($isAdmin ? 6 : 5); ?>" style="text-align:center;color:var(--text-muted)">Belum ada dokumen.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div style="margin-top:16px"><?php echo e($dokumen->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/dokumen-guru/index.blade.php ENDPATH**/ ?>