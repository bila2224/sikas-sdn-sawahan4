<?php $__env->startSection('title', 'Pembuatan Naskah — SIKAS'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

  <!-- Header Breadcrumb & Actions -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200/80 pb-5">
    <div>
      <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Tata Naskah Dinas Elektronik</div>
      <h1 class="text-2xl font-black tracking-tight text-slate-800 flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-3xl">edit_document</span>
        PEMBUATAN NASKAH
      </h1>
      <p class="text-xs text-slate-500 mt-1">Pilih jenis naskah atau template surat resmi yang akan dibuat dan diterbitkan</p>
    </div>
    <div class="flex items-center gap-2 flex-wrap">
      <a href="<?php echo e(route('portal.surat.buat-kosong')); ?>" 
         class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-white text-slate-700 border border-slate-200 hover:border-primary hover:text-primary shadow-xs transition-all">
        <span class="material-symbols-outlined text-base">note_add</span>
        + Dokumen Kosong
      </a>
      <a href="<?php echo e(route('portal.surat-template.index')); ?>" 
         class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-white text-slate-700 border border-slate-200 hover:border-primary hover:text-primary shadow-xs transition-all">
        <span class="material-symbols-outlined text-base">style</span>
        Kelola Template
      </a>
      <a href="<?php echo e(route('portal.surat.index')); ?>" 
         class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-primary text-white hover:bg-primary-dark shadow-sm transition-all">
        <span class="material-symbols-outlined text-base">folder_open</span>
        Buka Arsip Surat
      </a>
    </div>
  </div>

  <?php if(session('success')): ?>
    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
      <span class="material-symbols-outlined text-emerald-600 text-base">check_circle</span>
      <?php echo e(session('success')); ?>

    </div>
  <?php endif; ?>

  <!-- Template Cards Grid (Matching Image 3) -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
    <?php $__empty_1 = true; $__currentLoopData = $templates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <a href="<?php echo e(route('portal.surat.buat', $t->id)); ?>" 
         class="group bg-white rounded-xl border border-slate-200/90 hover:border-primary/60 p-4 shadow-2xs hover:shadow-md transition-all duration-200 flex items-center gap-3.5 block relative overflow-hidden">
        
        <!-- Left Document Icon in Blue Box -->
        <div class="w-11 h-11 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 border border-sky-100 group-hover:bg-primary group-hover:text-white group-hover:border-primary transition-all duration-200">
          <span class="material-symbols-outlined text-2xl">description</span>
        </div>

        <!-- Right Title -->
        <div class="min-w-0 flex-1">
          <div class="font-bold text-slate-800 text-sm group-hover:text-primary transition-colors leading-snug">
            <?php echo e($t->judul); ?>

          </div>
          <?php if($t->kategori): ?>
            <div class="text-[11px] text-slate-400 mt-0.5 truncate">
              <?php echo e($t->kategori); ?>

            </div>
          <?php endif; ?>
        </div>

        <!-- Subtle Arrow on Hover -->
        <span class="material-symbols-outlined text-slate-300 group-hover:text-primary text-base transition-transform group-hover:translate-x-0.5">
          chevron_right
        </span>
      </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-12 text-center">
        <span class="material-symbols-outlined text-slate-300 text-5xl mb-2">article</span>
        <h3 class="text-base font-bold text-slate-700">Belum Ada Template Tersedia</h3>
        <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">Anda dapat membuat template surat dinas baru atau langsung memulai dari dokumen kosong.</p>
        <div class="mt-4 flex justify-center gap-3">
          <a href="<?php echo e(route('portal.surat-template.create')); ?>" class="px-4 py-2 bg-primary text-white text-xs font-bold rounded-xl shadow-sm hover:bg-primary-dark">
            + Tambah Template Baru
          </a>
          <a href="<?php echo e(route('portal.surat.buat-kosong')); ?>" class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl hover:bg-slate-200">
            Mulai Dokumen Kosong
          </a>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Dokumen Bebas Card -->
  <div class="mt-6 bg-gradient-to-r from-sky-50 to-indigo-50 border border-sky-100 rounded-2xl p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
    <div class="flex items-center gap-3">
      <div class="w-12 h-12 rounded-xl bg-white text-primary flex items-center justify-center shadow-2xs border border-sky-100 shrink-0">
        <span class="material-symbols-outlined text-2xl">post_add</span>
      </div>
      <div>
        <div class="text-sm font-bold text-slate-800">Butuh Format Surat Khusus di Luar Daftar?</div>
        <div class="text-xs text-slate-500 mt-0.5">Mulai dari kertas kosong dengan editor lengkap dan kop surat resmi SDN Sawahan 4 Surabaya.</div>
      </div>
    </div>
    <a href="<?php echo e(route('portal.surat.buat-kosong')); ?>" class="px-5 py-2.5 bg-primary text-white text-xs font-bold rounded-xl hover:bg-primary-dark shadow-sm shrink-0 flex items-center gap-2">
      <span class="material-symbols-outlined text-base">edit_note</span>
      Tulis Surat Bebas
    </a>
  </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/surat/pilih-template.blade.php ENDPATH**/ ?>