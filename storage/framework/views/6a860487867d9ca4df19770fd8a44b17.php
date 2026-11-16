<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>📝 Presensi Siswa</h1>
      <p>Input kehadiran harian, lihat rekap, dan export ke Excel — semua dalam satu halaman</p>
    </div>
  </div>
</div>

<div class="card" style="display:flex;gap:4px;padding:4px;margin-bottom:20px;max-width:400px">
  <a href="<?php echo e(route('portal.presensi.index')); ?>"
     style="flex:1;text-align:center;padding:9px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;
            <?php echo e(request()->routeIs('portal.presensi.index') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main)'); ?>">
    📝 Input Presensi
  </a>
  <a href="<?php echo e(route('portal.presensi.rekap')); ?>"
     style="flex:1;text-align:center;padding:9px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;
            <?php echo e(request()->routeIs('portal.presensi.rekap') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main)'); ?>">
    📊 Rekap & Export
  </a>
</div>
<?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/presensi/_tabs.blade.php ENDPATH**/ ?>