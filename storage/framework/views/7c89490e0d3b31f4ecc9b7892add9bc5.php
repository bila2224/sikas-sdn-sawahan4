<?php $__env->startSection('title', 'Konfirmasi Kenaikan Kelas'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Konfirmasi Proses</h1>
      <p>Tahap 3 dari 4 — Periksa ringkasan sebelum diproses. Tindakan ini tidak dapat dibatalkan.</p>
    </div>
  </div>
</div>

<div class="card" style="max-width:560px">
  <div class="card-header"><h3>📊 Ringkasan Proses</h3></div>

  <div style="margin-bottom:16px;font-size:13px;line-height:1.8">
    <div>Tahun Ajaran Asal: <strong><?php echo e($tahunAjaranAsal->nama); ?> — <?php echo e($tahunAjaranAsal->semester); ?></strong></div>
    <div>Tahun Ajaran Tujuan: <strong><?php echo e($tahunAjaranTujuan->nama); ?> — <?php echo e($tahunAjaranTujuan->semester); ?></strong></div>
    <div>Total Siswa Diproses: <strong><?php echo e($totalSiswa); ?></strong></div>
  </div>

  <div style="display:flex;gap:8px;margin-bottom:24px">
    <div style="flex:1;background:#e8f8f0;border-radius:8px;padding:14px;text-align:center">
      <div style="font-size:22px;font-weight:800;color:#1a7a4a"><?php echo e($jumlahNaik); ?></div>
      <div style="font-size:11px;color:#3a8a5a">Naik Kelas</div>
    </div>
    <div style="flex:1;background:#fde8e8;border-radius:8px;padding:14px;text-align:center">
      <div style="font-size:22px;font-weight:800;color:#8a1a1a"><?php echo e($jumlahTinggal); ?></div>
      <div style="font-size:11px;color:#a05050">Tinggal Kelas</div>
    </div>
    <div style="flex:1;background:#e6f1fb;border-radius:8px;padding:14px;text-align:center">
      <div style="font-size:22px;font-weight:800;color:#1a5276"><?php echo e($jumlahLulus); ?></div>
      <div style="font-size:11px;color:#3a6a8a">Lulus → Alumni</div>
    </div>
  </div>

  <?php if($jumlahLulus > 0): ?>
    <div style="background:#e6f1fb;color:#1a5276;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:20px">
      ℹ️ <?php echo e($jumlahLulus); ?> siswa akan otomatis dibuatkan data alumni dan langsung tampil di halaman publik Alumni.
    </div>
  <?php endif; ?>

  <form method="POST" action="<?php echo e(route('portal.kenaikan-kelas.proses')); ?>" onsubmit="return document.getElementById('teks_konfirmasi').value === <?php echo e(Illuminate\Support\Js::from($teksKonfirmasi)); ?>">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="tahun_ajaran_asal_id" value="<?php echo e($tahunAjaranAsal->id); ?>">
    <input type="hidden" name="tahun_ajaran_tujuan_id" value="<?php echo e($tahunAjaranTujuan->id); ?>">
    <?php $__currentLoopData = $keputusan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siswaId => $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <input type="hidden" name="keputusan[<?php echo e($siswaId); ?>]" value="<?php echo e($k); ?>">
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div style="background:#fef3e2;color:#8a5a00;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:16px">
      ⚠️ Tindakan ini <strong>tidak dapat dibatalkan</strong>. Ketik <strong><?php echo e($teksKonfirmasi); ?></strong> di bawah untuk melanjutkan.
    </div>

    <div style="margin-bottom:20px">
      <input type="text" id="teks_konfirmasi" name="teks_konfirmasi" required placeholder="Ketik: <?php echo e($teksKonfirmasi); ?>"
             style="width:100%;border:1.5px solid var(--danger);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      <?php $__errorArgs = ['teks_konfirmasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)">Teks konfirmasi tidak sesuai.</small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <button type="submit" style="background:var(--danger);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">🚨 Proses Kenaikan Kelas Sekarang</button>
    <a href="<?php echo e(route('portal.kenaikan-kelas.start')); ?>" style="margin-left:8px;color:var(--text-muted);font-size:13px;text-decoration:none">Batalkan</a>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\sikas-sdn-sawahan4-FULL\sikas-sdn-sawahan4\resources\views/internal/kenaikan-kelas/konfirmasi.blade.php ENDPATH**/ ?>