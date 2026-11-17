<?php $__env->startSection('title', 'Direktori Guru & Tenaga Kependidikan - SDN Sawahan IV/343 Surabaya'); ?>

<?php $__env->startSection('content'); ?>

<!-- ========================================================
     ATMOSPHERIC HEADER & STAT BANNER
======================================================== -->
<section class="relative w-full bg-gradient-to-b from-[#0288d1]/15 via-surface-ice-soft to-background overflow-hidden py-10 sm:py-14 border-b border-border-ice-subtle">
  <div class="absolute -top-32 -right-24 w-96 h-96 rounded-full bg-[#0288d1]/10 blur-3xl pointer-events-none"></div>
  <div class="absolute top-12 left-1/4 w-64 h-64 rounded-full bg-tertiary-container/10 blur-2xl pointer-events-none"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-on-surface-variant text-xs font-bold uppercase tracking-wider mb-3">
      <span class="inline-flex items-center gap-1 text-[#0288d1]">
        <span class="material-symbols-outlined text-[16px]">school</span>
        Pendidik
      </span>
      <span>•</span>
      <span>SDN Sawahan IV/343 Surabaya</span>
    </div>

    <!-- Title & Intro -->
    <div class="max-w-3xl">
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-on-surface tracking-tight">
        Direktori Guru &amp; <span class="text-[#0288d1]">Tenaga Kependidikan</span>
      </h1>
      <p class="text-sm sm:text-base text-slate-600 mt-2 leading-relaxed">
        Mengenal lebih dekat para pendidik berdedikasi tinggi, fasilitator pembelajaran kurikulum Merdeka, dan tim penunjang operasional sekolah SDN Sawahan IV/343 Surabaya.
      </p>

      <?php if(auth()->guard()->check()): ?>
        <?php if(auth()->user()->role && auth()->user()->role->nama_role === 'Admin'): ?>
          <div class="mt-4 flex flex-wrap items-center gap-2.5">
            <a href="<?php echo e(route('portal.cms.guru.create')); ?>" 
               class="inline-flex items-center gap-2 px-4 py-2 bg-[#0288d1] hover:bg-[#0277bd] text-white rounded-xl text-xs font-extrabold shadow-md hover:shadow-lg transition-all">
              <span class="material-symbols-outlined text-[18px]">person_add</span>
              <span>+ Tambah Guru Baru</span>
            </a>
            <a href="<?php echo e(route('portal.cms.guru.index')); ?>" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white/90 hover:bg-white text-slate-700 rounded-xl text-xs font-bold border border-slate-200 shadow-2xs transition-all">
              <span class="material-symbols-outlined text-[16px]">edit_note</span>
              <span>Kelola di CMS</span>
            </a>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ========================================================
     PENCARIAN DIREKTORI GURU
======================================================== -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-border-ice-subtle flex flex-col md:flex-row md:items-center justify-between gap-4">
    
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-surface-ice-soft text-primary flex items-center justify-center border border-border-ice-subtle shrink-0">
        <span class="material-symbols-outlined text-[20px]">groups</span>
      </div>
      <div>
        <h3 class="text-xs font-bold text-on-surface">Daftar Dewan Guru &amp; Tenaga Kependidikan</h3>
        <p class="text-[11px] text-slate-500">Menampilkan <?php echo e($guru->total()); ?> pendidik terdaftar</p>
      </div>
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full md:w-auto">
      <?php if(auth()->guard()->check()): ?>
        <?php if(auth()->user()->role && auth()->user()->role->nama_role === 'Admin'): ?>
          <a href="<?php echo e(route('portal.cms.guru.create')); ?>" 
             class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-xs shrink-0"
             title="Tambah Tenaga Pendidik & Guru Baru">
            <span class="material-symbols-outlined text-[17px]">person_add</span>
            <span>+ Tambah Guru</span>
          </a>
        <?php endif; ?>
      <?php endif; ?>

      <!-- Search Form -->
      <form method="GET" action="<?php echo e(route('guru.index')); ?>" class="flex items-center gap-2 w-full md:w-80">
        <div class="relative flex-1">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
          <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama guru atau NIP..."
                 class="w-full pl-9 pr-4 py-2 bg-surface-ice-soft border border-border-ice-subtle rounded-xl text-xs text-on-surface placeholder:text-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all"/>
        </div>
        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition-colors shadow-xs shrink-0">
          Cari
        </button>
        <?php if(request('q')): ?>
          <a href="<?php echo e(route('guru.index')); ?>" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition-colors shrink-0" title="Reset pencarian">
            Reset
          </a>
        <?php endif; ?>
      </form>
    </div>
  </div>
</section>

<!-- ========================================================
     GRID KARTU GURU & TENDIK
======================================================== -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    <?php $__empty_1 = true; $__currentLoopData = $guru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div class="bg-white rounded-3xl overflow-hidden border border-border-ice-subtle shadow-sm hover:shadow-xl hover:border-primary transition-all flex flex-col group">
        
        <!-- Header Wave / Top Photo Area -->
        <div class="relative bg-gradient-to-br from-surface-ice-light via-[#eef4ff] to-surface-container h-44 flex items-center justify-center p-4 overflow-hidden border-b border-border-ice-subtle">
          <div class="absolute -top-12 -right-12 w-32 h-32 rounded-full bg-primary/10 blur-xl"></div>
          
          <?php if($g->foto): ?>
            <img src="<?php echo e(asset('storage/' . $g->foto)); ?>" alt="<?php echo e($g->nama_lengkap); ?>" 
                 class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-300"/>
          <?php else: ?>
            <div class="w-24 h-24 rounded-full bg-gradient-to-br from-[#0288d1] to-[#1860a4] text-white flex items-center justify-center font-extrabold text-3xl border-4 border-white shadow-md group-hover:scale-105 transition-transform duration-300">
              <?php echo e(strtoupper(substr($g->nama_lengkap, 0, 1))); ?>

            </div>
          <?php endif; ?>
        </div>

        <!-- Information Area -->
        <div class="p-5 flex-1 flex flex-col justify-between text-center">
          <div>
            <h3 class="font-extrabold text-sm text-on-surface group-hover:text-primary transition-colors leading-snug mb-1">
              <?php echo e($g->nama_lengkap); ?>

            </h3>
            <p class="text-xs text-primary font-bold mb-2">
              <?php echo e($g->jabatan ?? 'Tenaga Pendidik'); ?>

            </p>
            <?php if($g->mapel): ?>
              <div class="inline-block px-2.5 py-1 rounded-lg bg-surface-ice-soft text-[11px] text-slate-600 font-medium border border-border-ice-subtle/60 mb-2">
                Mapel: <?php echo e($g->mapel); ?>

              </div>
            <?php endif; ?>
          </div>

          <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-500 font-mono">
            NIP: <?php echo e($g->nip ?: '—'); ?>

          </div>
        </div>

      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <div class="col-span-4 p-12 text-center bg-white rounded-3xl border border-dashed border-slate-300">
        <span class="material-symbols-outlined text-4xl text-slate-400 mb-2 block">person_search</span>
        <p class="font-bold text-sm text-slate-600">Tidak ada data guru yang cocok dengan kriteria pencarian.</p>
        <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci pencarian nama atau NIP lainnya.</p>
      </div>
    <?php endif; ?>
  </div>

  <!-- Pagination Links -->
  <div class="mt-8 flex justify-center">
    <?php echo e($guru->links()); ?>

  </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views/public/guru_index.blade.php ENDPATH**/ ?>