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

<div class="card" style="max-width:580px">
  <div class="card-header" style="display:flex;align-items:center;gap:8px">
    <span class="material-symbols-outlined text-primary text-xl">analytics</span>
    <h3 style="margin:0;font-size:15px;font-weight:700">Ringkasan Keputusan</h3>
  </div>

  <div style="margin-bottom:16px;font-size:13px;line-height:1.8">
    <div>Tahun Ajaran Asal: <strong><?php echo e($tahunAjaranAsal->nama); ?> &mdash; <?php echo e($tahunAjaranAsal->semester); ?></strong></div>
    <div>Tahun Ajaran Tujuan: <strong><?php echo e($tahunAjaranTujuan->nama); ?> &mdash; <?php echo e($tahunAjaranTujuan->semester); ?></strong></div>
    <div>Total Siswa Diproses: <strong><?php echo e($totalSiswa); ?> orang</strong></div>
  </div>

  <div style="display:flex;gap:8px;margin-bottom:24px">
    <div style="flex:1;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:14px;text-align:center">
      <div style="font-size:22px;font-weight:800;color:#16a34a"><?php echo e($jumlahNaik); ?></div>
      <div style="font-size:11px;color:#15803d;font-weight:600">Naik Kelas</div>
    </div>
    <div style="flex:1;background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:14px;text-align:center">
      <div style="font-size:22px;font-weight:800;color:#dc2626"><?php echo e($jumlahTinggal); ?></div>
      <div style="font-size:11px;color:#b91c1c;font-weight:600">Tinggal Kelas</div>
    </div>
    <div style="flex:1;background:#f0f9ff;border:1px solid #bae6fd;border-radius:8px;padding:14px;text-align:center">
      <div style="font-size:22px;font-weight:800;color:#0284c7"><?php echo e($jumlahLulus); ?></div>
      <div style="font-size:11px;color:#0369a1;font-weight:600">Lulus &rarr; Alumni</div>
    </div>
  </div>

  <?php if($jumlahLulus > 0): ?>
    <div style="background:#e0f2fe;color:#0369a1;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:20px;display:flex;align-items:center;gap:8px;border:1px solid #bae6fd">
      <span class="material-symbols-outlined text-sky-700 text-lg">info</span>
      <span><strong><?php echo e($jumlahLulus); ?> siswa</strong> kelas 6 akan otomatis dibuatkan data alumni dan langsung tampil di halaman publik Alumni.</span>
    </div>
  <?php endif; ?>

  <form method="POST" action="<?php echo e(route('portal.kenaikan-kelas.proses')); ?>" onsubmit="return document.getElementById('teks_konfirmasi').value === <?php echo e(Illuminate\Support\Js::from($teksKonfirmasi)); ?>">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="tahun_ajaran_asal_id" value="<?php echo e($tahunAjaranAsal->id); ?>">
    <input type="hidden" name="tahun_ajaran_tujuan_id" value="<?php echo e($tahunAjaranTujuan->id); ?>">
    <?php $__currentLoopData = $keputusan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siswaId => $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <input type="hidden" name="keputusan[<?php echo e($siswaId); ?>]" value="<?php echo e($k); ?>">
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div style="background:#fffbeb;color:#92400e;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:16px;display:flex;align-items:flex-start;gap:8px;border:1px solid #fde68a">
      <span class="material-symbols-outlined text-amber-600 text-lg">warning</span>
      <div>Tindakan ini <strong>tidak dapat dibatalkan</strong>. Ketik <strong><?php echo e($teksKonfirmasi); ?></strong> di bawah untuk memproses kenaikan kelas secara permanen.</div>
    </div>

    <div style="margin-bottom:20px">
      <input type="text" id="teks_konfirmasi" name="teks_konfirmasi" required placeholder="Ketik persis: <?php echo e($teksKonfirmasi); ?>"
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

    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px">
      <button type="submit" style="background:var(--danger);color:#fff;border:none;border-radius:8px;padding:10px 22px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
        <span class="material-symbols-outlined text-base">task_alt</span>
        Proses Kenaikan Kelas Sekarang
      </button>

      <a href="<?php echo e(route('portal.kenaikan-kelas.verifikasi')); ?>" 
         style="background:#f1f5f9;color:var(--text-main);border-radius:8px;padding:10px 16px;font-size:13px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:4px;border:1px solid #e2e8f0">
        <span class="material-symbols-outlined text-base">edit_note</span>
        Ubah Verifikasi
      </a>

      <a href="<?php echo e(route('portal.kenaikan-kelas.start')); ?>" 
         style="color:var(--text-muted);font-size:13px;text-decoration:none;padding:10px 12px">
        Batalkan
      </a>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/kenaikan-kelas/konfirmasi.blade.php ENDPATH**/ ?>