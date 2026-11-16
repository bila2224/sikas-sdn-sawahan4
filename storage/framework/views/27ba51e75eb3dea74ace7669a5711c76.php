<?php $__env->startSection('title', 'Proses Kenaikan Kelas'); ?>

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

<?php if(session('warning')): ?>
  <div style="background:#fffbeb;color:#92400e;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:16px;display:flex;align-items:center;gap:8px;border:1px solid #fde68a">
    <span class="material-symbols-outlined text-amber-600 text-base">warning</span>
    <span><?php echo e(session('warning')); ?></span>
  </div>
<?php endif; ?>
<?php if(session('error')): ?>
  <div style="background:#fef2f2;color:#991b1b;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:16px;display:flex;align-items:center;gap:8px;border:1px solid #fecaca">
    <span class="material-symbols-outlined text-rose-600 text-base">error</span>
    <span><?php echo e(session('error')); ?></span>
  </div>
<?php endif; ?>
<?php if(session('success')): ?>
  <div style="background:#f0fdf4;color:#166534;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:16px;display:flex;align-items:center;gap:8px;border:1px solid #bbf7d0">
    <span class="material-symbols-outlined text-emerald-600 text-base">check_circle</span>
    <span><?php echo e(session('success')); ?></span>
  </div>
<?php endif; ?>

<div class="page-header">
  <div class="ph-row">
    <div>
      <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--primary);margin-bottom:4px">
        PROSES KENAIKAN KELAS &bull; TAHAP 1 DARI 4
      </div>
      <h1>Pilih Tahun Ajaran</h1>
      <p>Pilih tahun ajaran asal yang akan ditutup dan tahun ajaran tujuan untuk penempatan siswa.</p>
    </div>
  </div>
</div>

<div class="card" style="max-width:580px">
  <?php if(! $tahunAjaranAsal): ?>
    <div style="background:#fef2f2;color:#991b1b;padding:14px 18px;border-radius:8px;font-size:13px;display:flex;align-items:center;gap:8px;border:1px solid #fecaca">
      <span class="material-symbols-outlined text-rose-600 text-lg">warning</span>
      <span>Belum ada tahun ajaran aktif. Aktifkan dulu di <a href="<?php echo e(route('portal.tahun-ajaran.index')); ?>" style="font-weight:700;text-decoration:underline">Kelola Tahun Ajaran</a>.</span>
    </div>
  <?php elseif($pilihanTujuan->isEmpty()): ?>
    <div style="background:#fef2f2;color:#991b1b;padding:14px 18px;border-radius:8px;font-size:13px;display:flex;align-items:flex-start;gap:8px;border:1px solid #fecaca">
      <span class="material-symbols-outlined text-rose-600 text-lg">warning</span>
      <div>
        Belum ada tahun ajaran tujuan. Buat dulu tahun ajaran baru (misalnya tahun ajaran berikutnya) di
        <a href="<?php echo e(route('portal.tahun-ajaran.index')); ?>" style="font-weight:700;text-decoration:underline">Kelola Tahun Ajaran</a> sebelum memproses kenaikan kelas &mdash;
        siswa yang naik/tinggal kelas akan ditempatkan di tahun ajaran tersebut.
      </div>
    </div>
  <?php else: ?>
    <form method="POST" action="<?php echo e(route('portal.kenaikan-kelas.verifikasi')); ?>">
      <?php echo csrf_field(); ?>

      <div style="margin-bottom:16px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Ajaran Asal (akan ditutup)</label>
        <input type="text" value="<?php echo e($tahunAjaranAsal->nama); ?> — <?php echo e($tahunAjaranAsal->semester); ?>" disabled
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;background:#f5f5f5;color:var(--text-muted)">
        <input type="hidden" name="tahun_ajaran_asal_id" value="<?php echo e($tahunAjaranAsal->id); ?>">
      </div>

      <div style="margin-bottom:24px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Ajaran Tujuan *</label>
        <select name="tahun_ajaran_tujuan_id" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">- Pilih Tahun Ajaran Tujuan -</option>
          <?php $__currentLoopData = $pilihanTujuan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($ta->id); ?>" <?php echo e(old('tahun_ajaran_tujuan_id', session('kenaikan_ta_tujuan_id')) == $ta->id ? 'selected' : ''); ?>>
              <?php echo e($ta->nama); ?> &mdash; <?php echo e($ta->semester); ?>

            </option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <small style="color:var(--text-muted);display:block;margin-top:4px">
          Siswa yang naik/tinggal kelas akan ditempatkan di kelas pada tahun ajaran ini. Kelas tujuan dibuat otomatis bila belum ada.
        </small>
      </div>

      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
        <span>Lanjut: Verifikasi Data</span>
        <span class="material-symbols-outlined text-base">arrow_forward</span>
      </button>
    </form>
  <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/kenaikan-kelas/start.blade.php ENDPATH**/ ?>