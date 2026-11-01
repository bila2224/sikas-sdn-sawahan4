<?php $__env->startSection('title', 'Sarana Prasarana'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Sarana &amp; Prasarana</h1>
      <p>Kelola inventaris barang, kondisi, dan peminjaman</p>
    </div>
    <div style="display:flex;gap:8px">
      <a href="<?php echo e(route('portal.kategori-sarpras.index')); ?>" class="ph-tag" style="text-decoration:none">🏷️ Kategori</a>
      <a href="<?php echo e(route('portal.peminjaman-sarpras.index')); ?>" class="ph-tag" style="text-decoration:none">🤝 Peminjaman</a>
      <a href="<?php echo e(route('portal.sarpras.import.form')); ?>" class="ph-tag" style="text-decoration:none">⬆️ Import Excel</a>
      <a href="<?php echo e(route('portal.sarpras.export.form')); ?>" class="ph-tag" style="text-decoration:none">⬇️ Export Excel</a>
    </div>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px"><?php echo e(session('error')); ?></div>
<?php endif; ?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="sc-icon" style="background:#e6f1fb;">📦</div>
    <div><div class="sc-val"><?php echo e($totalBarang); ?></div><div class="sc-lbl">Total Barang</div></div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#e8f8f0;">🏷️</div>
    <div><div class="sc-val"><?php echo e($totalKategori); ?></div><div class="sc-lbl">Kategori</div></div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fef3e2;">🔧</div>
    <div><div class="sc-val"><?php echo e($totalRusak); ?></div><div class="sc-lbl">Kondisi Rusak</div></div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fde8e8;">❌</div>
    <div><div class="sc-val"><?php echo e($totalHilang); ?></div><div class="sc-lbl">Hilang</div></div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3>📋 Daftar Inventaris Barang</h3>
    <a class="card-link" href="<?php echo e(route('portal.sarpras.create')); ?>">+ Tambah Barang</a>
  </div>

  <form method="GET" action="<?php echo e(route('portal.sarpras.index')); ?>" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap">
    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama barang / merk..."
           style="flex:1;min-width:180px;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:12px">
    <select name="kategori_id" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      <option value="">Semua Kategori</option>
      <?php $__currentLoopData = $daftarKategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($k->id); ?>" <?php echo e(request('kategori_id') == $k->id ? 'selected' : ''); ?>><?php echo e($k->nama_kategori); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <select name="kondisi" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      <option value="">Semua Kondisi</option>
      <option value="Bagus" <?php echo e(request('kondisi') == 'Bagus' ? 'selected' : ''); ?>>Bagus</option>
      <option value="Rusak" <?php echo e(request('kondisi') == 'Rusak' ? 'selected' : ''); ?>>Rusak</option>
      <option value="Hilang" <?php echo e(request('kondisi') == 'Hilang' ? 'selected' : ''); ?>>Hilang</option>
    </select>
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:8px 16px;font-size:12px;font-weight:600;cursor:pointer">Filter</button>
  </form>

  <table class="mini-table">
    <thead><tr><th>Kategori</th><th>Nama Barang</th><th>Merk</th><th>Kondisi</th><th>Tgl Pengadaan</th><th>Unit</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $sarpras; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><?php echo e($s->kategori->nama_kategori ?? '-'); ?></td>
          <td><?php echo e($s->nama_barang); ?></td>
          <td><?php echo e($s->merk ?: '-'); ?></td>
          <td>
            <?php $warnaKondisi = ['Bagus'=>['#e8f8f0','#1a7a4a'],'Rusak'=>['#fef3e2','#8a5a00'],'Hilang'=>['#fde8e8','#8a1a1a']][$s->kondisi] ?>
            <span class="pill" style="background:<?php echo e($warnaKondisi[0]); ?>;color:<?php echo e($warnaKondisi[1]); ?>"><?php echo e($s->kondisi); ?></span>
          </td>
          <td><?php echo e(optional($s->tgl_pengadaan)->translatedFormat('d M Y') ?: '-'); ?></td>
          <td><?php echo e($s->jumlah_unit); ?></td>
          <td>
            <a href="<?php echo e(route('portal.sarpras.show', $s->id)); ?>" style="color:var(--text-muted);font-size:12px;text-decoration:none;margin-right:8px">Detail</a>
            <a href="<?php echo e(route('portal.sarpras.edit', $s->id)); ?>" style="color:var(--primary);font-size:12px;text-decoration:none;margin-right:8px">Edit</a>
            <form method="POST" action="<?php echo e(route('portal.sarpras.destroy', $s->id)); ?>" style="display:inline" onsubmit="return confirm('Hapus barang ini?')">
              <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="7" style="text-align:center;color:var(--text-muted)">Belum ada data barang. Klik "+ Tambah Barang" atau "Import Excel" untuk mulai.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div style="margin-top:16px"><?php echo e($sarpras->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/sarpras/index.blade.php ENDPATH**/ ?>