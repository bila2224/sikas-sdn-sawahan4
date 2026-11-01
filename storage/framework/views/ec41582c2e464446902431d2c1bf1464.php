<div class="card" style="display:flex;gap:8px;padding:8px;margin-bottom:20px">
  <a href="<?php echo e(route('portal.siswa.index')); ?>"
     style="flex:1;text-align:center;padding:10px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:6px;
            <?php echo e(request()->routeIs('portal.siswa.index') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main)'); ?>">
    <span class="material-symbols-outlined text-lg">groups</span>
    <span>Data Siswa</span>
  </a>
  <a href="<?php echo e(route('portal.kenaikan-kelas.start')); ?>"
     style="flex:1;text-align:center;padding:10px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:6px;
            <?php echo e(request()->routeIs('portal.kenaikan-kelas.*') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main)'); ?>">
    <span class="material-symbols-outlined text-lg">school</span>
    <span>Proses Kenaikan Kelas</span>
  </a>
  <a href="<?php echo e(route('portal.siswa.riwayat-kelas')); ?>"
     style="flex:1;text-align:center;padding:10px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:6px;
            <?php echo e(request()->routeIs('portal.siswa.riwayat-kelas') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main)'); ?>">
    <span class="material-symbols-outlined text-lg">history_edu</span>
    <span>Riwayat Kelas</span>
  </a>
</div>
<?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/_siswa_tabs.blade.php ENDPATH**/ ?>