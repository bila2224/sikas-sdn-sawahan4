<div class="card" style="display:flex;gap:4px;padding:4px;margin-bottom:20px;overflow-x:auto">
  <?php
    $tabs = [
      ['route' => 'portal.guru.index', 'icon' => '🏠', 'label' => 'Beranda'],
      ['route' => 'portal.guru.dokumen', 'icon' => '📄', 'label' => 'Dokumen'],
      ['route' => 'portal.guru.modul-ajar', 'icon' => '📚', 'label' => 'Modul Ajar'],
      ['route' => 'portal.guru.kehadiran', 'icon' => '📅', 'label' => 'Kehadiran'],
      ['route' => 'portal.guru.laporan-izin', 'icon' => '📊', 'label' => 'Laporan & Izin'],
      ['route' => 'portal.guru.profil', 'icon' => '👤', 'label' => 'Profil'],
    ];
  ?>
  <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="<?php echo e(route($tab['route'])); ?>"
       style="flex-shrink:0;padding:9px 16px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;white-space:nowrap;
              <?php echo e(request()->routeIs($tab['route']) ? 'background:var(--primary);color:#fff' : 'color:var(--text-main)'); ?>">
      <?php echo e($tab['icon']); ?> <?php echo e($tab['label']); ?>

    </a>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH E:\sikas-sdn-sawahan4-FULL\sikas-sdn-sawahan4\resources\views/internal/portal-guru/_tabs.blade.php ENDPATH**/ ?>