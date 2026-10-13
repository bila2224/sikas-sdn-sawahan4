<?php $__env->startSection('title', 'Pengajuan Izin'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1><?php echo e($bisaApprove ? 'Tinjau Pengajuan Izin Guru' : 'Pengajuan Izin Saya'); ?></h1>
      <p><?php echo e($bisaApprove ? 'Setujui atau tolak permohonan izin dari seluruh guru' : 'Ajukan izin dan pantau status persetujuannya'); ?></p>
    </div>
    <?php if (! ($bisaApprove)): ?>
      <a href="<?php echo e(route('portal.izin-guru.create')); ?>" class="ph-tag" style="text-decoration:none">+ Ajukan Izin</a>
    <?php endif; ?>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="sc-icon" style="background:#fef3e2;">⏳</div>
    <div><div class="sc-val"><?php echo e($totalMenunggu); ?></div><div class="sc-lbl">Menunggu</div></div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#e8f8f0;">✅</div>
    <div><div class="sc-val"><?php echo e($totalDisetujui); ?></div><div class="sc-lbl">Disetujui</div></div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fde8e8;">❌</div>
    <div><div class="sc-val"><?php echo e($totalDitolak); ?></div><div class="sc-lbl">Ditolak</div></div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3>📝 <?php echo e($bisaApprove ? 'Semua Pengajuan' : 'Riwayat Pengajuan Saya'); ?></h3></div>

  <?php if($bisaApprove): ?>
    <form method="GET" action="<?php echo e(route('portal.izin-guru.index')); ?>" style="display:flex;gap:8px;margin-bottom:16px">
      <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama guru..."
             style="flex:1;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:12px">
      <select name="status" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Semua Status</option>
        <option value="menunggu" <?php echo e(request('status') == 'menunggu' ? 'selected' : ''); ?>>Menunggu</option>
        <option value="disetujui" <?php echo e(request('status') == 'disetujui' ? 'selected' : ''); ?>>Disetujui</option>
        <option value="ditolak" <?php echo e(request('status') == 'ditolak' ? 'selected' : ''); ?>>Ditolak</option>
      </select>
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:8px 16px;font-size:12px;font-weight:600;cursor:pointer">Filter</button>
    </form>
  <?php endif; ?>

  <table class="mini-table">
    <thead>
      <tr>
        <?php if($bisaApprove): ?><th>Guru</th><?php endif; ?>
        <th>Jenis</th><th>Tanggal</th><th>Alasan</th><th>Status</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $izin; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <?php if($bisaApprove): ?><td><?php echo e($i->guru->nama_lengkap ?? '-'); ?></td><?php endif; ?>
          <td><?php echo e($i->jenis_izin); ?></td>
          <td><?php echo e($i->tgl_mulai->translatedFormat('d M Y')); ?> - <?php echo e($i->tgl_selesai->translatedFormat('d M Y')); ?> <small style="color:var(--text-muted)">(<?php echo e($i->jumlahHari()); ?> hari)</small></td>
          <td style="max-width:220px"><?php echo e(\Illuminate\Support\Str::limit($i->alasan, 60)); ?></td>
          <td>
            <?php if($i->status_approval == 'disetujui'): ?>
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a">✅ Disetujui</span>
            <?php elseif($i->status_approval == 'ditolak'): ?>
              <span class="pill" style="background:#fde8e8;color:#8a1a1a">❌ Ditolak</span>
              <?php if($i->catatan_approval): ?><div style="font-size:10px;color:var(--text-muted);margin-top:2px"><?php echo e($i->catatan_approval); ?></div><?php endif; ?>
            <?php else: ?>
              <span class="pill" style="background:#fef3e2;color:#8a5a00">⏳ Menunggu</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if($i->file_pendukung): ?>
              <a href="<?php echo e(route('portal.izin-guru.download', $i->id)); ?>" style="color:var(--primary);font-size:12px;text-decoration:none;margin-right:8px">Berkas</a>
            <?php endif; ?>

            <?php if($bisaApprove && $i->status_approval == 'menunggu'): ?>
              <form method="POST" action="<?php echo e(route('portal.izin-guru.setujui', $i->id)); ?>" style="display:inline;margin-right:8px">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <button type="submit" style="color:#1a7a4a;font-size:12px;background:none;border:none;cursor:pointer;padding:0">Setujui</button>
              </form>
              <button type="button" onclick="document.getElementById('tolak<?php echo e($i->id); ?>').style.display='block'" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Tolak</button>
              <div id="tolak<?php echo e($i->id); ?>" style="display:none;margin-top:10px;padding:10px;background:#fde8e8;border-radius:8px">
                <form method="POST" action="<?php echo e(route('portal.izin-guru.tolak', $i->id)); ?>">
                  <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                  <textarea name="catatan_approval" placeholder="Alasan penolakan..." required rows="2" style="width:100%;border:1px solid var(--border);border-radius:6px;padding:6px;font-size:12px;margin-bottom:6px"></textarea>
                  <button type="submit" style="background:var(--danger);color:#fff;border:none;border-radius:6px;padding:4px 12px;font-size:11px;cursor:pointer">Kirim Penolakan</button>
                </form>
              </div>
            <?php endif; ?>

            <?php if(! $bisaApprove && $i->status_approval == 'menunggu'): ?>
              <form method="POST" action="<?php echo e(route('portal.izin-guru.destroy', $i->id)); ?>" style="display:inline" onsubmit="return confirm('Batalkan pengajuan izin ini?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Batalkan</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="<?php echo e($bisaApprove ? 6 : 5); ?>" style="text-align:center;color:var(--text-muted)">Belum ada pengajuan izin.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div style="margin-top:16px"><?php echo e($izin->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views\internal\izin-guru\index.blade.php ENDPATH**/ ?>