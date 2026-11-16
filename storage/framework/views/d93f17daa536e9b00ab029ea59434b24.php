<?php $__env->startSection('title', 'Template Surat — SIKAS'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

  <!-- Header Breadcrumb & Actions -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200/80 pb-4">
    <div>
      <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Tata Naskah Dinas Elektronik</div>
      <h1 class="text-2xl font-black tracking-tight text-slate-800 flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-3xl">description</span>
        TEMPLATE SURAT
      </h1>
      <p class="text-xs text-slate-500 mt-1">Kelola format template surat resmi sekolah, ukuran kertas, dan naskah dinas</p>
    </div>
    <div class="flex items-center gap-2 flex-wrap">
      <a href="<?php echo e(route('portal.surat-template.create')); ?>" 
         class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-primary text-white hover:bg-primary-dark shadow-sm transition-all">
        <span class="material-symbols-outlined text-base">add_circle</span>
        Template Baru
      </a>
      <a href="<?php echo e(route('portal.surat.pilih-template')); ?>" 
         class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-white text-slate-700 border border-slate-200 hover:border-primary hover:text-primary shadow-xs transition-all">
        <span class="material-symbols-outlined text-base">post_add</span>
        Buat Surat
      </a>
    </div>
  </div>

  <?php if(session('success')): ?>
    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
      <span class="material-symbols-outlined text-emerald-600 text-base">check_circle</span>
      <?php echo e(session('success')); ?>

    </div>
  <?php endif; ?>

  <!-- Category Filter Cards -->
  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
    <a href="<?php echo e(route('portal.surat-template.index')); ?>" 
       class="bg-white rounded-xl p-4 border transition-all text-center block shadow-2xs hover:shadow-xs <?php echo e(! $kategoriDipilih ? 'border-primary ring-2 ring-primary/10' : 'border-slate-200 hover:border-slate-300'); ?>">
      <div class="w-10 h-10 rounded-lg bg-sky-50 text-primary flex items-center justify-center mx-auto mb-2">
        <span class="material-symbols-outlined text-2xl">folder_open</span>
      </div>
      <div class="text-xs font-bold text-slate-800 truncate">Semua Kategori</div>
      <div class="text-[11px] text-slate-400 mt-0.5"><?php echo e($totalSemua); ?> template</div>
    </a>
    <?php $__currentLoopData = $daftarKategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <a href="<?php echo e(route('portal.surat-template.index', ['kategori' => $kat])); ?>" 
         class="bg-white rounded-xl p-4 border transition-all text-center block shadow-2xs hover:shadow-xs <?php echo e($kategoriDipilih == $kat ? 'border-primary ring-2 ring-primary/10' : 'border-slate-200 hover:border-slate-300'); ?>">
        <div class="w-10 h-10 rounded-lg <?php echo e($kategoriDipilih == $kat ? 'bg-primary text-white' : 'bg-slate-50 text-slate-600'); ?> flex items-center justify-center mx-auto mb-2 transition-colors">
          <span class="material-symbols-outlined text-2xl">article</span>
        </div>
        <div class="text-xs font-bold text-slate-800 truncate" title="<?php echo e($kat); ?>"><?php echo e($kat); ?></div>
        <div class="text-[11px] text-slate-400 mt-0.5"><?php echo e($jumlahPerKategori[$kat] ?? 0); ?> template</div>
      </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>

  <!-- Template Cards Grid -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php $__empty_1 = true; $__currentLoopData = $templates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div class="bg-white rounded-xl border border-slate-200/90 hover:border-slate-300 p-5 shadow-2xs flex flex-col justify-between transition-all">
        <div>
          <div class="flex items-start justify-between gap-2 mb-2">
            <h3 class="text-sm font-bold text-slate-800 leading-snug"><?php echo e($t->judul); ?></h3>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200/60 shrink-0">
              <span class="material-symbols-outlined text-xs">aspect_ratio</span>
              <?php echo e($t->ukuran_kertas ?? 'A4'); ?>

            </span>
          </div>

          <div class="flex items-center gap-1.5 flex-wrap mb-4">
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-sky-50 text-primary border border-sky-100">
              <span class="material-symbols-outlined text-xs">label</span>
              <?php echo e($t->kategori); ?>

            </span>
            <span class="text-[11px] text-slate-400">
              &bull; Diperbarui <?php echo e($t->updated_at->translatedFormat('d M Y')); ?>

            </span>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-2 pt-3 border-t border-slate-100">
          <a href="<?php echo e(route('portal.surat.buat', $t->id)); ?>" 
             class="flex-1 inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg text-xs font-bold bg-primary text-white hover:bg-primary-dark transition-colors shadow-2xs">
            <span class="material-symbols-outlined text-base">edit_document</span>
            Buat Naskah
          </a>
          
          <a href="<?php echo e(route('portal.surat-template.edit', $t->id)); ?>" 
             title="Edit Template" 
             class="p-2 text-slate-600 hover:text-purple-700 hover:bg-purple-50 rounded-lg border border-slate-200 hover:border-purple-200 transition-colors">
            <span class="material-symbols-outlined text-base">edit</span>
          </a>

          <a href="<?php echo e(route('portal.surat-template.download', $t->id)); ?>" 
             title="Download Berkas .doc" 
             class="p-2 text-slate-600 hover:text-blue-700 hover:bg-blue-50 rounded-lg border border-slate-200 hover:border-blue-200 transition-colors">
            <span class="material-symbols-outlined text-base">download</span>
          </a>

          <form method="POST" action="<?php echo e(route('portal.surat-template.destroy', $t->id)); ?>" 
                onsubmit="return confirm('Hapus template ini?')">
            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button type="submit" 
                    title="Hapus Template" 
                    class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg border border-slate-200 hover:border-rose-200 transition-colors cursor-pointer">
              <span class="material-symbols-outlined text-base">delete</span>
            </button>
          </form>
        </div>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-12 text-center">
        <span class="material-symbols-outlined text-slate-300 text-5xl mb-2">description</span>
        <h3 class="text-base font-bold text-slate-700">Belum Ada Template Surat</h3>
        <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">Silakan buat template surat dinas baru untuk kategori ini.</p>
        <div class="mt-4">
          <a href="<?php echo e(route('portal.surat-template.create')); ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white text-xs font-bold rounded-xl shadow-sm hover:bg-primary-dark">
            <span class="material-symbols-outlined text-base">add_circle</span>
            Tambah Template Baru
          </a>
        </div>
      </div>
    <?php endif; ?>
  </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/surat-template/index.blade.php ENDPATH**/ ?>