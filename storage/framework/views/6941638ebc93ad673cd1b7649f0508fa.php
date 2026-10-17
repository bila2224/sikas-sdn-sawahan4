<div class="card" style="display:flex;gap:8px;padding:8px;margin-bottom:20px;flex-wrap:wrap">
  <a href="<?php echo e(route('portal.siswa.index')); ?>"
     style="flex:1;min-width:130px;text-align:center;padding:10px 14px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:6px;
            <?php echo e(request()->routeIs('portal.siswa.index', 'portal.siswa.show') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main);background:#f8fbff'); ?>">
    <span class="material-symbols-outlined text-lg">groups</span>
    <span>Daftar Siswa</span>
  </a>
  <a href="<?php echo e(route('portal.siswa.create')); ?>"
     style="flex:1;min-width:140px;text-align:center;padding:10px 14px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:6px;
            <?php echo e(request()->routeIs('portal.siswa.create', 'portal.siswa.edit') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main);background:#f8fbff'); ?>">
    <span class="material-symbols-outlined text-lg">person_add</span>
    <span>+ Tambah Siswa</span>
  </a>
  <a href="<?php echo e(route('portal.siswa.import.form')); ?>"
     style="flex:1;min-width:180px;text-align:center;padding:10px 14px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:6px;
            <?php echo e(request()->routeIs('portal.siswa.import.*') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main);background:#f8fbff'); ?>">
    <span class="material-symbols-outlined text-lg">upload_file</span>
    <span>📥 Import 30–40 Siswa (CSV)</span>
  </a>
  <a href="<?php echo e(route('portal.kenaikan-kelas.start')); ?>"
     style="flex:1;min-width:150px;text-align:center;padding:10px 14px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:6px;
            <?php echo e(request()->routeIs('portal.kenaikan-kelas.*') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main);background:#f8fbff'); ?>">
    <span class="material-symbols-outlined text-lg">school</span>
    <span>Kenaikan Kelas</span>
  </a>
  <a href="<?php echo e(route('portal.siswa.riwayat-kelas')); ?>"
     style="flex:1;min-width:130px;text-align:center;padding:10px 14px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:6px;
            <?php echo e(request()->routeIs('portal.siswa.riwayat-kelas') ? 'background:var(--primary);color:#fff' : 'color:var(--text-main);background:#f8fbff'); ?>">
    <span class="material-symbols-outlined text-lg">history_edu</span>
    <span>Riwayat Kelas</span>
  </a>
</div>
<?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views/internal/_siswa_tabs.blade.php ENDPATH**/ ?>