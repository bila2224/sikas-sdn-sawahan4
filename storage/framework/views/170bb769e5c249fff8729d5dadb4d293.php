<?php $__env->startSection('title', 'Riwayat Kelas'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>👥 Data Siswa</h1>
      <p>Kelola data siswa, riwayat kelas, dan proses kenaikan kelas — SDN Sawahan 4</p>
    </div>
  </div>
</div>

<?php echo $__env->make('internal._siswa_tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="card">
  <form method="GET" action="<?php echo e(route('portal.siswa.riwayat-kelas')); ?>" style="display:flex;gap:8px;margin-bottom:20px">
    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="🔍 Cari nama atau NIS siswa..."
           style="flex:1;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
    <select name="kelas_id" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      <option value="">Semua Kelas</option>
      <?php $__currentLoopData = $daftarKelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($k->id); ?>" <?php echo e(request('kelas_id') == $k->id ? 'selected' : ''); ?>><?php echo e($k->tingkat); ?><?php echo e($k->rombel); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
  </form>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
    <?php $__empty_1 = true; $__currentLoopData = $siswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div style="border:1px solid var(--border);border-radius:10px;padding:16px">
        <div style="display:flex;gap:10px;align-items:center;margin-bottom:12px">
          <div style="width:36px;height:36px;border-radius:50%;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:16px">🧒</div>
          <div>
            <div style="font-weight:700;font-size:14px"><?php echo e($s->nama_lengkap); ?></div>
            <small style="color:var(--text-muted)">NIS: <?php echo e($s->nis); ?> · Wali: <?php echo e(optional($s->waliMurid->first())->nama_wali ?? '-'); ?></small>
          </div>
        </div>

        <div style="margin-bottom:12px">
          <?php
            $warnaStatus = [
              'aktif'         => ['#e8f8f0', '#1a7a4a'],
              'mutasi_masuk'  => ['#e6f1fb', '#1a5276'],
              'mutasi_keluar' => ['#fef3e2', '#8a5a00'],
              'lulus'         => ['#fde8e8', '#8a1a1a'],
              'nonaktif'      => ['#f1f1f1', '#6b7280'],
            ][$s->status] ?? ['#f1f1f1', '#6b7280'];
          ?>
          <span class="pill" style="background:<?php echo e($warnaStatus[0]); ?>;color:<?php echo e($warnaStatus[1]); ?>"><?php echo e(\App\Http\Controllers\Internal\SiswaController::labelStatus($s->status)); ?></span>
          <span class="pill" style="background:#f1f1f1;color:var(--text-muted)">Kelas <?php echo e($s->kelas ? $s->kelas->tingkat . $s->kelas->rombel : '-'); ?></span>
        </div>

        <div style="position:relative;padding-left:18px;border-left:2px solid var(--border)">
          
          <?php if($s->kelas): ?>
            <div style="position:relative;margin-bottom:14px">
              <span style="position:absolute;left:-24px;top:2px;width:10px;height:10px;border-radius:50%;background:var(--primary);border:2px solid #fff"></span>
              <div style="font-size:11px;color:var(--text-muted)"><?php echo e(optional($s->kelas->tahunAjaran)->nama); ?> — Sekarang</div>
              <div style="font-weight:700;font-size:13px">Kelas <?php echo e($s->kelas->tingkat); ?><?php echo e($s->kelas->rombel); ?></div>
              <div style="font-size:11px;color:var(--text-muted)">
                Wali Kelas: <?php echo e(optional($s->kelas->waliKelas)->nama_lengkap ?? '-'); ?> ·
                <span class="pill" style="background:#e8f8f0;color:#1a7a4a;font-size:9px">Aktif</span>
              </div>
            </div>
          <?php endif; ?>

          <?php $__empty_2 = true; $__currentLoopData = $s->riwayatKelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
            <div style="position:relative;margin-bottom:14px">
              <span style="position:absolute;left:-24px;top:2px;width:10px;height:10px;border-radius:50%;
                           background:<?php echo e($r->status_naik == 'tinggal' ? '#e74c3c' : '#27ae60'); ?>;border:2px solid #fff"></span>
              <div style="font-size:11px;color:var(--text-muted)"><?php echo e(optional($r->tahunAjaran)->nama); ?></div>
              <div style="font-weight:700;font-size:13px">Kelas <?php echo e($r->kelas->tingkat ?? '-'); ?><?php echo e($r->kelas->rombel ?? ''); ?></div>
              <div style="font-size:11px;color:var(--text-muted)">
                Wali Kelas: <?php echo e(optional($r->kelas->waliKelas)->nama_lengkap ?? '-'); ?> ·
                <span class="pill" style="background:<?php echo e($r->status_naik == 'tinggal' ? '#fde8e8' : '#e8f8f0'); ?>;color:<?php echo e($r->status_naik == 'tinggal' ? '#8a1a1a' : '#1a7a4a'); ?>;font-size:9px">
                  <?php echo e(ucfirst(str_replace('_', ' ', $r->status_naik))); ?>

                </span>
              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
            <?php if (! ($s->kelas)): ?>
              <div style="font-size:12px;color:var(--text-muted)">Belum ada riwayat kelas tercatat.</div>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <p style="color:var(--text-muted);grid-column:1/-1;text-align:center">Belum ada data siswa.</p>
    <?php endif; ?>
  </div>

  <div style="margin-top:20px"><?php echo e($siswa->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\sikas-sdn-sawahan4-FULL\sikas-sdn-sawahan4\resources\views/internal/siswa_riwayat_kelas.blade.php ENDPATH**/ ?>