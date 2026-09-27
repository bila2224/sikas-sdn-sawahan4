<?php $__env->startSection('title', 'Verifikasi Kenaikan Kelas'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Verifikasi Data Siswa</h1>
      <p>Tahap 2 dari 4 — Tandai siswa yang tinggal kelas sesuai KKTP (default: naik kelas)</p>
    </div>
  </div>
</div>

<div style="background:#e6f1fb;color:#1a5276;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:16px">
  ℹ️ Siswa kelas 6 yang <strong>naik</strong> akan dinyatakan <strong>lulus</strong> dan otomatis menjadi data alumni yang tampil di halaman publik.
</div>

<form method="POST" action="<?php echo e(route('portal.kenaikan-kelas.konfirmasi')); ?>">
  <?php echo csrf_field(); ?>
  <input type="hidden" name="tahun_ajaran_asal_id" value="<?php echo e($tahunAjaranAsalId); ?>">
  <input type="hidden" name="tahun_ajaran_tujuan_id" value="<?php echo e($tahunAjaranTujuanId); ?>">

  <?php $__empty_1 = true; $__currentLoopData = $kelasAsal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kelas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card">
      <div class="card-header">
        <h3><?php echo e($kelas->tingkat); ?><?php echo e($kelas->rombel); ?> <?php echo e($kelas->tingkat >= 6 ? '(Kelas Akhir)' : ''); ?></h3>
        <span style="font-size:12px;color:var(--text-muted)"><?php echo e($kelas->siswa->count()); ?> siswa</span>
      </div>

      <?php if($kelas->siswa->isEmpty()): ?>
        <div style="color:var(--text-muted);font-size:13px;padding:12px 0">Tidak ada siswa aktif di kelas ini.</div>
      <?php else: ?>
        <table class="mini-table">
          <thead><tr><th>NIS</th><th>Nama Siswa</th><th>Keputusan</th></tr></thead>
          <tbody>
            <?php $__currentLoopData = $kelas->siswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <tr>
                <td><?php echo e($s->nis); ?></td>
                <td><?php echo e($s->nama_lengkap); ?></td>
                <td>
                  <label style="margin-right:16px;font-size:12px;color:#1a7a4a">
                    <input type="radio" name="keputusan[<?php echo e($s->id); ?>]" value="naik" checked>
                    <?php echo e($kelas->tingkat >= 6 ? 'Naik (Lulus)' : 'Naik Kelas'); ?>

                  </label>
                  <label style="font-size:12px;color:#8a1a1a">
                    <input type="radio" name="keputusan[<?php echo e($s->id); ?>]" value="tinggal">
                    Tinggal Kelas
                  </label>
                </td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="card" style="text-align:center;padding:40px;color:var(--text-muted)">
      Tidak ada kelas dengan siswa aktif pada tahun ajaran ini.
    </div>
  <?php endif; ?>

  <?php if($kelasAsal->isNotEmpty()): ?>
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Lanjut: Lihat Ringkasan →</button>
  <?php endif; ?>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\sikas-sdn-sawahan4-FULL\sikas-sdn-sawahan4\resources\views/internal/kenaikan-kelas/verifikasi.blade.php ENDPATH**/ ?>