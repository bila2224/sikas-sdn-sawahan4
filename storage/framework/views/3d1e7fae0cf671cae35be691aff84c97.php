<?php $__env->startSection('title', 'Detail Barang'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1><?php echo e($sarpras->nama_barang); ?></h1>
      <p><?php echo e($sarpras->kategori->nama_kategori ?? '-'); ?> · <?php echo e($sarpras->merk ?: '-'); ?></p>
    </div>
    <a href="<?php echo e(route('portal.sarpras.edit', $sarpras->id)); ?>" class="ph-tag" style="text-decoration:none">✏️ Update Data</a>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3>📋 Spesifikasi Barang</h3></div>
  <?php if($sarpras->foto_path): ?>
    <img src="<?php echo e(asset('storage/' . $sarpras->foto_path)); ?>" style="max-width:200px;border-radius:10px;margin-bottom:16px">
  <?php endif; ?>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;font-size:13px">
    <div><strong>Kondisi:</strong> <?php echo e($sarpras->kondisi); ?></div>
    <div><strong>Jumlah Unit:</strong> <?php echo e($sarpras->jumlah_unit); ?></div>
    <div><strong>Tanggal Pengadaan:</strong> <?php echo e(optional($sarpras->tgl_pengadaan)->translatedFormat('d F Y') ?: '-'); ?></div>
    <div style="grid-column:1/-1"><strong>Spesifikasi:</strong> <?php echo e($sarpras->spesifikasi ?: '-'); ?></div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3>🤝 Riwayat Peminjaman</h3></div>
  <table class="mini-table">
    <thead><tr><th>Peminjam</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $sarpras->peminjaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><?php echo e($p->guru->nama_lengkap ?? '-'); ?></td>
          <td><?php echo e($p->tgl_pinjam->translatedFormat('d M Y')); ?></td>
          <td><?php echo e($p->tgl_kembali ? $p->tgl_kembali->translatedFormat('d M Y') : '-'); ?></td>
          <td>
            <?php if($p->status == 'dipinjam'): ?>
              <span class="pill" style="background:#fef3e2;color:#8a5a00">Dipinjam</span>
            <?php else: ?>
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a">Dikembalikan</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="4" style="text-align:center;color:var(--text-muted)">Belum pernah dipinjam.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views\internal\sarpras\show.blade.php ENDPATH**/ ?>