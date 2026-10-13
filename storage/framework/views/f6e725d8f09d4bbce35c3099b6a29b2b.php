<?php $__env->startSection('title', 'Direktori Guru & Tenaga Kependidikan - SDN Sawahan IV/343 Surabaya'); ?>

<?php $__env->startSection('content'); ?>

<!-- ========================================================
     ATMOSPHERIC HEADER & STAT BANNER
======================================================== -->
<section class="relative w-full bg-gradient-to-b from-[#0288d1]/15 via-surface-ice-soft to-background overflow-hidden py-12 sm:py-16 border-b border-border-ice-subtle">
  <div class="absolute -top-32 -right-24 w-96 h-96 rounded-full bg-[#0288d1]/10 blur-3xl pointer-events-none"></div>
  <div class="absolute top-12 left-1/4 w-64 h-64 rounded-full bg-tertiary-container/10 blur-2xl pointer-events-none"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-on-surface-variant text-xs font-bold uppercase tracking-wider mb-3">
      <span class="inline-flex items-center gap-1 text-[#0288d1]">
        <span class="material-symbols-outlined text-[16px]">school</span>
        Civitas Akademika
      </span>
      <span>•</span>
      <span>SDN Sawahan IV/343 Surabaya</span>
    </div>

    <!-- Title & Intro -->
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
      <div class="max-w-3xl">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-on-surface tracking-tight">
          Direktori Guru &amp; <span class="text-[#0288d1]">Tenaga Kependidikan</span>
        </h1>
        <p class="text-sm sm:text-base text-slate-600 mt-2 leading-relaxed">
          Mengenal lebih dekat para pendidik berdedikasi tinggi, fasilitator pembelajaran kurikulum Merdeka, dan tim penunjang operasional sekolah berbudaya Adiwiyata mandiri.
        </p>
      </div>

      <!-- Live Academic Year Badge -->
      <div class="inline-flex items-center gap-3 px-4 py-2.5 bg-white/90 backdrop-blur border border-border-ice-subtle rounded-2xl shadow-sm self-start lg:self-auto">
        <div class="w-3 h-3 rounded-full bg-[#2e7d32] animate-pulse"></div>
        <div class="flex flex-col text-xs">
          <span class="text-[10px] text-slate-500 font-bold uppercase">Status Akademik</span>
          <span class="font-bold text-on-surface">Pendidik Aktif SDN Sawahan 4</span>
        </div>
      </div>
    </div>

    <!-- Bento Key Metrics -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white/90 backdrop-blur p-4 rounded-2xl border border-border-ice-subtle shadow-sm flex items-center gap-3 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-[#cee5ff] flex items-center justify-center text-[#0288d1] shrink-0">
          <span class="material-symbols-outlined text-[24px]">groups</span>
        </div>
        <div class="flex flex-col min-w-0">
          <span class="text-xl sm:text-2xl font-bold text-on-surface"><?php echo e($guru->total()); ?></span>
          <span class="text-xs text-slate-500 truncate">Total Terdata</span>
        </div>
      </div>

      <div class="bg-white/90 backdrop-blur p-4 rounded-2xl border border-border-ice-subtle shadow-sm flex items-center gap-3 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center text-tertiary shrink-0">
          <span class="material-symbols-outlined text-[24px]">badge</span>
        </div>
        <div class="flex flex-col min-w-0">
          <span class="text-xl sm:text-2xl font-bold text-on-surface">PNS &amp; PPPK</span>
          <span class="text-xs text-slate-500 truncate">Aparatur Sipil Negara</span>
        </div>
      </div>

      <div class="bg-white/90 backdrop-blur p-4 rounded-2xl border border-border-ice-subtle shadow-sm flex items-center gap-3 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-sky-100 flex items-center justify-center text-primary shrink-0">
          <span class="material-symbols-outlined text-[24px]">school</span>
        </div>
        <div class="flex flex-col min-w-0">
          <span class="text-xl sm:text-2xl font-bold text-on-surface">S1 &amp; S2</span>
          <span class="text-xs text-slate-500 truncate">Kualifikasi Akademik</span>
        </div>
      </div>

      <div class="bg-white/90 backdrop-blur p-4 rounded-2xl border border-border-ice-subtle shadow-sm flex items-center gap-3 hover:shadow-md transition-shadow">
        <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center text-[#f59e0b] shrink-0">
          <span class="material-symbols-outlined text-[24px]">eco</span>
        </div>
        <div class="flex flex-col min-w-0">
          <span class="text-xl sm:text-2xl font-bold text-on-surface">Adiwiyata</span>
          <span class="text-xs text-slate-500 truncate">Pembina Lingkungan</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========================================================
     FILTER & PENCARIAN
======================================================== -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-border-ice-subtle flex flex-col md:flex-row md:items-center justify-between gap-4">
    
    <!-- Status Filter Pills -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0 scrollbar-none">
      <?php $statusAktif = request('status', '') ?>
      <a href="<?php echo e(route('guru.index', array_filter(['q' => request('q')]))); ?>"
         class="px-4 py-2 rounded-xl text-xs font-bold transition-all shrink-0 <?php echo e($statusAktif === '' ? 'bg-[#0288d1] text-white shadow-sm shadow-[#0288d1]/30' : 'bg-surface-ice-soft text-slate-700 hover:bg-surface-ice-light border border-border-ice-subtle'); ?>">
        Semua Status
      </a>
      <?php $__currentLoopData = ['PNS', 'PPPK', 'PPPK PW', 'GTT', 'PTT']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('guru.index', array_filter(['q' => request('q'), 'status' => $st]))); ?>"
           class="px-4 py-2 rounded-xl text-xs font-bold transition-all shrink-0 <?php echo e($statusAktif === $st ? 'bg-[#0288d1] text-white shadow-sm shadow-[#0288d1]/30' : 'bg-surface-ice-soft text-slate-700 hover:bg-surface-ice-light border border-border-ice-subtle'); ?>">
          <?php echo e($st); ?>

        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- Search Form -->
    <form method="GET" action="<?php echo e(route('guru.index')); ?>" class="flex items-center gap-2 w-full md:w-80">
      <?php if(request('status')): ?>
        <input type="hidden" name="status" value="<?php echo e(request('status')); ?>">
      <?php endif; ?>
      <div class="relative flex-1">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama atau NIP..."
               class="w-full pl-9 pr-4 py-2 bg-surface-ice-soft border border-border-ice-subtle rounded-xl text-xs text-on-surface placeholder:text-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all"/>
      </div>
      <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition-colors shadow-xs">
        Cari
      </button>
    </form>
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

          <!-- Status Kepegawaian Badge -->
          <div class="absolute top-3 right-3">
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold shadow-xs <?php echo e($g->status_kepegawaian === 'PNS' ? 'bg-emerald-100 text-tertiary border border-emerald-200' : 'bg-surface-ice-soft text-primary border border-border-ice-subtle'); ?>">
              <?php echo e($g->status_kepegawaian ?? 'Tendik'); ?>

            </span>
          </div>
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
        <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci lain atau pilih filter status "Semua".</p>
      </div>
    <?php endif; ?>
  </div>

  <!-- Pagination Links -->
  <div class="mt-8 flex justify-center">
    <?php echo e($guru->links()); ?>

  </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views\public\guru_index.blade.php ENDPATH**/ ?>