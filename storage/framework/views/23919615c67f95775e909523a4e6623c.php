<?php $__env->startSection('title', 'Template Surat'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>📄 Template Surat</h1>
      <p>Kelola template surat resmi sekolah per kategori</p>
    </div>
    <div style="display:flex;gap:8px">
      <a href="<?php echo e(route('portal.surat-template.create')); ?>" class="ph-tag" style="text-decoration:none;background:var(--primary);color:#fff">+ Template Baru</a>
      <a href="<?php echo e(route('portal.surat.pilih-template')); ?>" class="ph-tag" style="text-decoration:none;background:#4a7a95;color:#fff">+ Buat Surat</a>
    </div>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:repeat(6,1fr);gap:12px;margin-bottom:20px">
  <a href="<?php echo e(route('portal.surat-template.index')); ?>" style="text-decoration:none;background:#fff;border:2px solid <?php echo e(! $kategoriDipilih ? 'var(--primary)' : 'var(--border)'); ?>;border-radius:10px;padding:16px">
    <div style="font-size:22px;margin-bottom:6px">📁</div>
    <div style="font-size:13px;font-weight:700;color:var(--text-main)">Semua Kategori</div>
    <div style="font-size:11px;color:var(--text-muted)"><?php echo e($totalSemua); ?> template</div>
  </a>
  <?php $__currentLoopData = $daftarKategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="<?php echo e(route('portal.surat-template.index', ['kategori' => $kat])); ?>" style="text-decoration:none;background:#fff;border:2px solid <?php echo e($kategoriDipilih == $kat ? 'var(--primary)' : 'var(--border)'); ?>;border-radius:10px;padding:16px">
      <div style="font-size:22px;margin-bottom:6px">📄</div>
      <div style="font-size:13px;font-weight:700;color:var(--text-main)"><?php echo e($kat); ?></div>
      <div style="font-size:11px;color:var(--text-muted)"><?php echo e($jumlahPerKategori[$kat] ?? 0); ?> template</div>
    </a>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px">
  <?php $__empty_1 = true; $__currentLoopData = $templates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card" style="margin-bottom:0">
      <div style="font-size:14px;font-weight:700;margin-bottom:8px"><?php echo e($t->judul); ?></div>
      <span class="pill" style="background:var(--primary-light);color:var(--primary)">📄 <?php echo e($t->kategori); ?></span>
      <div style="font-size:11px;color:var(--text-muted);margin-top:10px;margin-bottom:14px">Diperbarui: <?php echo e($t->updated_at->translatedFormat('d M Y')); ?></div>

      <div style="display:flex;gap:6px">
        <a href="<?php echo e(route('portal.surat.buat', $t->id)); ?>" style="flex:1;background:var(--primary);color:#fff;border-radius:6px;padding:8px;font-size:12px;font-weight:700;text-align:center;text-decoration:none">📝 Gunakan</a>
        <a href="<?php echo e(route('portal.surat-template.edit', $t->id)); ?>" title="Edit" style="background:#f5f0ff;border-radius:6px;width:34px;display:flex;align-items:center;justify-content:center;text-decoration:none">✏️</a>
        <a href="<?php echo e(route('portal.surat-template.download', $t->id)); ?>" title="Download .docx" style="background:#eef;border-radius:6px;width:34px;display:flex;align-items:center;justify-content:center;text-decoration:none">⬇️</a>
        <form method="POST" action="<?php echo e(route('portal.surat-template.destroy', $t->id)); ?>" onsubmit="return confirm('Hapus template ini?')">
          <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
          <button type="submit" title="Hapus" style="background:#fde8e8;border:none;border-radius:6px;width:34px;height:100%;cursor:pointer">🗑️</button>
        </form>
      </div>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="card" style="grid-column:1/-1;text-align:center;color:var(--text-muted);padding:40px">
      Belum ada template di kategori ini.
    </div>
  <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\sikas-sdn-sawahan4-FULL\sikas-sdn-sawahan4\resources\views/internal/surat-template/index.blade.php ENDPATH**/ ?>