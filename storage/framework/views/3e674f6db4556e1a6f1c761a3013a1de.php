

<?php $__env->startSection('title', 'Kelola Kelas'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Kelola Kelas</h1>
      <p>Atur rombongan belajar (Kelas 1 A–F s/d Kelas 6 A–F) dan penugasan wali kelas</p>
    </div>
    <div>
      <a class="btn-primary" href="<?php echo e(route('portal.kelas.create')); ?>" style="background:#0288d1;color:#fff;border-radius:8px;padding:9px 18px;font-size:13px;font-weight:700;text-decoration:none">+ Tambah Rombel Kelas</a>
    </div>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px;border-radius:10px"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px;border-radius:10px"><?php echo e(session('error')); ?></div>
<?php endif; ?>

<div class="card" style="border-radius:12px;margin-bottom:16px">
  <form method="GET" action="<?php echo e(route('portal.kelas.index')); ?>" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
      <label style="font-size:12px;font-weight:700;color:var(--text-muted)">Tahun Ajaran:</label>
      <select name="tahun_ajaran_id" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px;font-weight:600">
        <?php $__currentLoopData = $tahunAjaranList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($ta->id); ?>" <?php echo e($taId == $ta->id ? 'selected' : ''); ?>>
            <?php echo e($ta->nama); ?> (<?php echo e($ta->semester); ?>) <?php echo e($ta->status == 'aktif' ? '★ Aktif' : ''); ?>

          </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>

      <label style="font-size:12px;font-weight:700;color:var(--text-muted);margin-left:8px">Tingkat:</label>
      <select name="tingkat" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px">
        <option value="">Semua Tingkat (1 - 6)</option>
        <?php $__currentLoopData = range(1, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($t); ?>" <?php echo e(request('tingkat') == $t ? 'selected' : ''); ?>>Kelas <?php echo e($t); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>

    <div style="font-size:12px;color:var(--text-muted)">
      Total Ditemukan: <strong><?php echo e($kelas->count()); ?></strong> rombel kelas
    </div>
  </form>
</div>

<div class="card" style="border-radius:12px">
  <div class="card-header">
    <h3>🏫 Daftar Rombongan Belajar</h3>
    <a class="card-link" href="<?php echo e(route('portal.kelas.create')); ?>">+ Tambah Kelas</a>
  </div>

  <div style="overflow-x:auto">
    <table class="mini-table" style="width:100%">
      <thead>
        <tr>
          <th style="width:100px">Kelas</th>
          <th>Wali Kelas</th>
          <th>Tahun Ajaran</th>
          <th style="text-align:center">Jumlah Siswa</th>
          <th style="text-align:right">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td>
              <span style="font-size:14px;font-weight:800;color:#0288d1;background:#eef4ff;padding:4px 10px;border-radius:6px;border:1px solid #d0e2ff">
                Kelas <?php echo e($k->tingkat); ?><?php echo e($k->rombel); ?>

              </span>
            </td>
            <td>
              <?php if($k->waliKelas): ?>
                <div style="font-weight:700;color:var(--text-main)"><?php echo e($k->waliKelas->nama_lengkap); ?></div>
                <small style="color:var(--text-muted)">NIP: <?php echo e($k->waliKelas->nip ?? '-'); ?></small>
              <?php else: ?>
                <span style="color:#e67e22;font-style:italic;font-size:12px">⚠️ Belum ditentukan</span>
              <?php endif; ?>
            </td>
            <td><?php echo e($k->tahunAjaran->nama); ?> (<?php echo e($k->tahunAjaran->semester); ?>)</td>
            <td style="text-align:center">
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a;font-weight:700">
                <?php echo e($k->siswa_count); ?> siswa
              </span>
            </td>
            <td style="text-align:right">
              <a href="<?php echo e(route('portal.presensi.index', ['kelas_id' => $k->id])); ?>" 
                 style="color:#1a7a4a;font-size:12px;font-weight:700;text-decoration:none;margin-right:10px">
                📋 Presensi
              </a>
              <a href="<?php echo e(route('portal.kelas.edit', $k->id)); ?>" 
                 style="color:var(--primary);font-size:12px;font-weight:700;text-decoration:none;margin-right:10px">
                Edit
              </a>
              <form method="POST" action="<?php echo e(route('portal.kelas.destroy', $k->id)); ?>" style="display:inline" onsubmit="return confirm('Hapus rombel kelas ini?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button type="submit" style="color:var(--danger);font-size:12px;font-weight:700;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:30px">Belum ada kelas untuk kriteria yang dipilih.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/kelas/index.blade.php ENDPATH**/ ?>