<?php $__env->startSection('title', 'CMS - Data Guru'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Kelola Data Guru &amp; Tenaga Pendidik</h1>
      <p>Atur data kepegawaian, foto &amp; profil yang tampil di direktori publik</p>
    </div>
    <a href="<?php echo e(route('portal.cms.guru.create')); ?>" style="background:var(--primary);color:#fff;padding:9px 18px;border-radius:8px;text-decoration:none;font-weight:700;font-size:13px;display:inline-flex;align-items:center;gap:6px;box-shadow:0 2px 6px rgba(2,136,209,0.25)">
      <span>➕</span>
      <span>Tambah Guru Baru</span>
    </a>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <h3>👩‍🏫 Daftar Guru &amp; Tenaga Pendidik</h3>
    <a href="<?php echo e(route('portal.cms.guru.create')); ?>" class="card-link" style="background:var(--primary-light);color:var(--primary);padding:6px 12px;border-radius:6px;text-decoration:none;font-weight:700;font-size:12px">
      + Tambah Guru
    </a>
  </div>

  <form method="GET" action="<?php echo e(route('portal.cms.guru.index')); ?>" style="margin-bottom:16px">
    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama guru..."
           style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:12px">
  </form>

  <table class="mini-table">
    <thead><tr><th>Foto</th><th>Nama</th><th>Jabatan</th><th>Mapel</th><th>Tampil di Website</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $guru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td>
            <?php if($g->foto): ?>
              <img src="<?php echo e(asset('storage/' . $g->foto)); ?>" style="width:36px;height:36px;border-radius:50%;object-fit:cover">
            <?php else: ?>
              <div style="width:36px;height:36px;border-radius:50%;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--primary)"><?php echo e(strtoupper(substr($g->nama_lengkap,0,1))); ?></div>
            <?php endif; ?>
          </td>
          <td><?php echo e($g->nama_lengkap); ?></td>
          <td><?php echo e($g->jabatan); ?></td>
          <td><?php echo e($g->mapel); ?></td>
          <td>
            <?php if($g->tampil_di_website): ?>
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a">✓ Tampil</span>
            <?php else: ?>
              <span class="pill" style="background:#f1f1f1;color:var(--text-muted)">✗ Disembunyikan</span>
            <?php endif; ?>
          </td>
          <td><a href="<?php echo e(route('portal.cms.guru.edit', $g->id)); ?>" style="color:var(--primary);font-size:12px;text-decoration:none">Edit Foto & Profil</a></td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" style="text-align:center;color:var(--text-muted)">Belum ada data guru.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div style="margin-top:16px"><?php echo e($guru->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views/internal/cms/guru_index.blade.php ENDPATH**/ ?>