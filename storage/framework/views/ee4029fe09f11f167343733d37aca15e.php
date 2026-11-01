<?php $__env->startSection('title', 'Peminjaman Sarpras'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Peminjaman Sarana Prasarana</h1>
      <p>Catat peminjaman barang oleh guru</p>
    </div>
    <a href="<?php echo e(route('portal.sarpras.index')); ?>" class="ph-tag" style="text-decoration:none">📦 Kembali ke Inventaris</a>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="card" style="max-width:560px">
  <div class="card-header"><h3>+ Catat Peminjaman Baru</h3></div>
  <form method="POST" action="<?php echo e(route('portal.peminjaman-sarpras.store')); ?>">
    <?php echo csrf_field(); ?>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Barang *</label>
        <select name="sarpras_id" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">- Pilih Barang -</option>
          <?php $__currentLoopData = $daftarBarang; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($b->id); ?>"><?php echo e($b->nama_barang); ?> (<?php echo e($b->kategori->nama_kategori ?? '-'); ?>)</option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Pinjam *</label>
        <input type="date" name="tgl_pinjam" value="<?php echo e(now()->format('Y-m-d')); ?>" required
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      </div>
    </div>
    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Keterangan</label>
      <input type="text" name="keterangan" placeholder="Contoh: dipakai untuk acara perpisahan"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
    </div>
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Catat Peminjaman</button>
  </form>
</div>

<div class="card">
  <div class="card-header"><h3>📋 Daftar Peminjaman</h3></div>

  <form method="GET" action="<?php echo e(route('portal.peminjaman-sarpras.index')); ?>" style="margin-bottom:16px">
    <select name="status" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      <option value="">Semua Status</option>
      <option value="dipinjam" <?php echo e(request('status') == 'dipinjam' ? 'selected' : ''); ?>>Sedang Dipinjam</option>
      <option value="dikembalikan" <?php echo e(request('status') == 'dikembalikan' ? 'selected' : ''); ?>>Sudah Dikembalikan</option>
    </select>
  </form>

  <table class="mini-table">
    <thead><tr><th>Barang</th><th>Peminjam</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $peminjaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><?php echo e($p->sarpras->nama_barang ?? '-'); ?></td>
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
          <td>
            <?php if($p->status == 'dipinjam'): ?>
              <form method="POST" action="<?php echo e(route('portal.peminjaman-sarpras.kembalikan', $p->id)); ?>" style="display:inline;margin-right:8px">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <button type="submit" style="color:#1a7a4a;font-size:12px;background:none;border:none;cursor:pointer;padding:0">Tandai Kembali</button>
              </form>
            <?php endif; ?>
            <form method="POST" action="<?php echo e(route('portal.peminjaman-sarpras.destroy', $p->id)); ?>" style="display:inline" onsubmit="return confirm('Hapus data peminjaman ini?')">
              <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" style="text-align:center;color:var(--text-muted)">Belum ada data peminjaman.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div style="margin-top:16px"><?php echo e($peminjaman->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/peminjaman-sarpras/index.blade.php ENDPATH**/ ?>