<?php $__env->startSection('title', 'Kenaikan Kelas Selesai'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--primary);margin-bottom:4px">
        PROSES KENAIKAN KELAS &bull; TAHAP 4 DARI 4
      </div>
      <h1>Proses Kenaikan Kelas Selesai</h1>
      <p>Data kenaikan kelas, penempatan rombel baru, dan alumni telah berhasil diperbarui.</p>
    </div>
  </div>
</div>

<div class="card" style="max-width:540px;text-align:center;padding:40px 24px">
  <div style="width:64px;height:64px;border-radius:50%;background:#f0fdf4;border:2px solid #bbf7d0;color:#16a34a;display:flex;align-items:center;justify-content:center;margin:0 auto 16px auto">
    <span class="material-symbols-outlined text-4xl">check_circle</span>
  </div>
  <h3 style="margin-bottom:8px;font-size:18px;font-weight:800">Kenaikan Kelas Berhasil</h3>
  <p style="color:var(--text-muted);font-size:13px;margin-bottom:24px">Seluruh data siswa telah dipindahkan ke tahun ajaran tujuan sesuai keputusan.</p>

  <div style="display:flex;gap:8px;margin-bottom:24px">
    <div style="flex:1;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:16px;text-align:center">
      <div style="font-size:26px;font-weight:800;color:#16a34a"><?php echo e($ringkasan['naik']); ?></div>
      <div style="font-size:11px;color:#15803d;font-weight:600">Siswa Naik Kelas</div>
    </div>
    <div style="flex:1;background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:16px;text-align:center">
      <div style="font-size:26px;font-weight:800;color:#dc2626"><?php echo e($ringkasan['tinggal']); ?></div>
      <div style="font-size:11px;color:#b91c1c;font-weight:600">Siswa Tinggal Kelas</div>
    </div>
    <div style="flex:1;background:#f0f9ff;border:1px solid #bae6fd;border-radius:8px;padding:16px;text-align:center">
      <div style="font-size:26px;font-weight:800;color:#0284c7"><?php echo e($ringkasan['lulus']); ?></div>
      <div style="font-size:11px;color:#0369a1;font-weight:600">Lulus &rarr; Alumni</div>
    </div>
  </div>

  <?php if($ringkasan['lulus'] > 0): ?>
    <div style="background:#e0f2fe;color:#0369a1;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:24px;text-align:left;display:flex;align-items:flex-start;gap:8px;border:1px solid #bae6fd">
      <span class="material-symbols-outlined text-sky-700 text-lg">info</span>
      <div>
        <strong><?php echo e($ringkasan['lulus']); ?> siswa</strong> telah otomatis tercatat sebagai alumni dan dapat dilihat di
        <a href="<?php echo e(route('alumni.index')); ?>" target="_blank" style="font-weight:700;text-decoration:underline">Halaman Publik Alumni</a>.
        Anda juga dapat melengkapi profil lanjutan mereka melalui <a href="<?php echo e(route('portal.cms.alumni.index')); ?>" style="font-weight:700;text-decoration:underline">Kelola Alumni</a>.
      </div>
    </div>
  <?php endif; ?>

  <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
    <a href="<?php echo e(route('portal.siswa.index')); ?>" 
       style="background:var(--primary);color:#fff;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:6px">
      <span class="material-symbols-outlined text-base">groups</span>
      <span>Lihat Data Siswa</span>
    </a>
    <a href="<?php echo e(route('portal.dashboard')); ?>" 
       style="background:#f1f5f9;color:var(--text-main);border-radius:8px;padding:10px 20px;font-size:13px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;border:1px solid #e2e8f0">
      <span class="material-symbols-outlined text-base">dashboard</span>
      <span>Kembali ke Dashboard</span>
    </a>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/kenaikan-kelas/selesai.blade.php ENDPATH**/ ?>