<?php $__env->startSection('title', 'Ijazah Digital'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>🎖️ Ijazah Digital</h1>
      <p>Scan ijazah asli siswa kelas 6, lalu guru bisa mengunduhnya kapan saja</p>
    </div>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="card">
  <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Kelulusan / Angkatan:</label>
  <form method="GET" action="<?php echo e(route('portal.ijazah.index')); ?>" id="formAngkatan">
    <select name="angkatan" onchange="this.form.submit()" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:14px;font-weight:700;margin-bottom:16px">
      <?php $__currentLoopData = $daftarTahunAjaran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($ta->id); ?>" <?php echo e(optional($tahunAjaranTerpilih)->id == $ta->id ? 'selected' : ''); ?>>Angkatan <?php echo e($ta->nama); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
  </form>

  <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:10px">Pilih Kelas</div>
  <div style="display:flex;gap:8px;flex-wrap:wrap">
    <a href="<?php echo e(route('portal.ijazah.index', array_merge(request()->except('kelas'), ['kelas' => 'semua']))); ?>"
       style="padding:8px 18px;border-radius:20px;font-size:12px;font-weight:700;text-decoration:none;
              <?php echo e(! request('kelas') || request('kelas') == 'semua' ? 'background:var(--primary);color:#fff' : 'background:#fff;border:1px solid var(--border);color:var(--text-main)'); ?>">
      Semua Kelas
    </a>
    <?php $__currentLoopData = $daftarRombel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rombel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <a href="<?php echo e(route('portal.ijazah.index', array_merge(request()->except('kelas'), ['kelas' => $rombel]))); ?>"
         style="padding:8px 18px;border-radius:20px;font-size:12px;font-weight:700;text-decoration:none;
                <?php echo e(request('kelas') == $rombel ? 'background:var(--primary);color:#fff' : 'background:#fff;border:1px solid var(--border);color:var(--text-main)'); ?>">
        6<?php echo e($rombel); ?>

      </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(3,1fr)">
  <div class="stat-card" style="justify-content:center;text-align:center">
    <div>
      <div class="sc-val" style="color:var(--text-main)"><?php echo e($totalLulus); ?></div>
      <div class="sc-lbl">Total Siswa</div>
    </div>
  </div>
  <div class="stat-card" style="justify-content:center;text-align:center">
    <div>
      <div class="sc-val" style="color:#1a7a4a"><?php echo e($totalSudahScan); ?></div>
      <div class="sc-lbl">Sudah Discan</div>
    </div>
  </div>
  <div class="stat-card" style="justify-content:center;text-align:center">
    <div>
      <div class="sc-val" style="color:#c0782e"><?php echo e($totalBelumScan); ?></div>
      <div class="sc-lbl">Belum Discan</div>
    </div>
  </div>
</div>

<div class="card">
  <form method="GET" action="<?php echo e(route('portal.ijazah.index')); ?>" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;align-items:center">
    <?php if(request('angkatan')): ?><input type="hidden" name="angkatan" value="<?php echo e(request('angkatan')); ?>"><?php endif; ?>
    <?php if(request('kelas')): ?><input type="hidden" name="kelas" value="<?php echo e(request('kelas')); ?>"><?php endif; ?>

    <select name="status" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      <option value="">Semua Status</option>
      <option value="sudah" <?php echo e(request('status') == 'sudah' ? 'selected' : ''); ?>>Sudah Discan</option>
      <option value="belum" <?php echo e(request('status') == 'belum' ? 'selected' : ''); ?>>Belum Discan</option>
    </select>

    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="🔍 Cari nama / NISN..."
           style="flex:1;min-width:200px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 16px;font-size:12px;font-weight:600;cursor:pointer">Filter</button>

    <a href="<?php echo e(route('portal.ijazah.download-zip', request()->query())); ?>" style="background:#c0392b;color:#fff;border-radius:8px;padding:10px 16px;font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap">
      🗄️ Download Semua (ZIP)
    </a>
  </form>

  <table class="mini-table">
    <thead><tr><th>NISN</th><th>Nama Siswa</th><th>Kelas</th><th>Status Scan</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $siswaLulus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><?php echo e($s->nisn); ?></td>
          <td><?php echo e($s->nama_lengkap); ?></td>
          <td><?php echo e($s->kelas ? $s->kelas->tingkat . $s->kelas->rombel : ($s->alumni->angkatan ?? '-') . ' (Alumni)'); ?></td>
          <td>
            <?php if($s->ijazah): ?>
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a">✅ Sudah Discan</span>
            <?php else: ?>
              <span class="pill" style="background:#fef3e2;color:#8a5a00">⏳ Belum Discan</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if($s->ijazah): ?>
              <a href="<?php echo e(route('portal.ijazah.preview', $s->ijazah->id)); ?>" target="_blank" style="background:#eee;color:var(--text-main);border-radius:6px;padding:6px 12px;font-size:11px;font-weight:600;text-decoration:none;margin-right:6px">👁️ Lihat</a>
              <a href="<?php echo e(route('portal.ijazah.upload.form', $s->id)); ?>" style="background:#eee;color:var(--text-main);border-radius:6px;padding:6px 12px;font-size:11px;font-weight:600;text-decoration:none;margin-right:6px">🔄 Ganti Scan</a>
              <a href="<?php echo e(route('portal.ijazah.download', $s->ijazah->id)); ?>" style="background:var(--primary);color:#fff;border-radius:6px;padding:6px 12px;font-size:11px;font-weight:600;text-decoration:none">⬇️ Download</a>
            <?php else: ?>
              <a href="<?php echo e(route('portal.ijazah.upload.form', $s->id)); ?>" style="background:var(--primary);color:#fff;border-radius:6px;padding:6px 12px;font-size:11px;font-weight:600;text-decoration:none">⬆️ Upload Scan</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="5" style="text-align:center;color:var(--text-muted)">Belum ada siswa pada angkatan/kelas ini.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div style="margin-top:16px"><?php echo e($siswaLulus->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/ijazah/index.blade.php ENDPATH**/ ?>