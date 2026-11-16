<?php $__env->startSection('title', 'CMS - Profil Sekolah'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex flex-col gap-6 max-w-4xl">

  <!-- Header Card -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-[#b9ddf5]/60">
    <div class="flex flex-col">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-2xl">apartment</span>
        <h1 class="text-xl sm:text-2xl font-extrabold text-on-surface tracking-tight">Kelola Profil Sekolah</h1>
      </div>
      <p class="text-xs sm:text-sm text-on-surface-variant mt-1">Ubah deskripsi, visi, misi, dan tautan video yang tampil di halaman publik Profil Sekolah</p>
    </div>
    <a href="<?php echo e(route('profil')); ?>" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white text-primary text-xs font-bold border border-[#b9ddf5] hover:bg-sky-50 transition-colors shadow-2xs self-start sm:self-auto">
      <span class="material-symbols-outlined text-sm">visibility</span>
      <span>Lihat di Web</span>
    </a>
  </div>

  <?php if(session('success')): ?>
    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm flex items-center gap-2 shadow-2xs">
      <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
      <span class="font-semibold"><?php echo e(session('success')); ?></span>
    </div>
  <?php endif; ?>

  <!-- Form Card -->
  <div class="bg-white rounded-2xl border border-[#b9ddf5]/70 p-6 sm:p-8 shadow-sm">
    <form method="POST" action="<?php echo e(route('portal.cms.profil.update')); ?>" class="space-y-6">
      <?php echo csrf_field(); ?>
      <?php echo method_field('PUT'); ?>

      <!-- Deskripsi Sekolah -->
      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-on-surface mb-2">Deskripsi Sekolah</label>
        <textarea name="profil_deskripsi" 
                  rows="4" 
                  class="w-full rounded-xl border border-[#b9ddf5] p-3.5 text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all bg-surface-container-low shadow-inner leading-relaxed"><?php echo e(old('profil_deskripsi', $profil_deskripsi ?: 'SD Negeri Sawahan 4 merupakan sekolah dasar negeri yang berlokasi di Kecamatan Sawahan, Kota Surabaya. Berdiri sejak tahun 1970, sekolah ini telah mendidik ribuan siswa dengan tenaga pengajar profesional dan berhasil meraih Akreditasi A.')); ?></textarea>
        <?php $__errorArgs = ['profil_deskripsi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> 
          <p class="text-xs text-red-600 mt-1.5 flex items-center gap-1 font-medium">
            <span class="material-symbols-outlined text-sm">error</span>
            <span><?php echo e($message); ?></span>
          </p> 
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>

      <!-- Visi Sekolah -->
      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-on-surface mb-2">Visi Sekolah</label>
        <textarea name="profil_visi" 
                  rows="2" 
                  class="w-full rounded-xl border border-[#b9ddf5] p-3.5 text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all bg-surface-container-low shadow-inner leading-relaxed"><?php echo e(old('profil_visi', $profil_visi ?: 'Terwujudnya peserta didik SDN Sawahan 4 yang berkarakter, berprestasi, dan berwawasan lingkungan')); ?></textarea>
        <?php $__errorArgs = ['profil_visi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> 
          <p class="text-xs text-red-600 mt-1.5 flex items-center gap-1 font-medium">
            <span class="material-symbols-outlined text-sm">error</span>
            <span><?php echo e($message); ?></span>
          </p> 
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>

      <!-- Misi Sekolah -->
      <div>
        <div class="flex items-center justify-between mb-2">
          <label class="text-xs font-bold uppercase tracking-wider text-on-surface">Misi Sekolah</label>
          <span class="text-[11px] text-slate-500 font-medium">Satu poin misi per baris</span>
        </div>
        <textarea name="profil_misi_lines" 
                  rows="6" 
                  class="w-full rounded-xl border border-[#b9ddf5] p-3.5 text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all bg-surface-container-low shadow-inner leading-relaxed font-sans"><?php echo e(old('profil_misi_lines', $profil_misi_lines ?: "Meningkatkan kompetensi peserta didik sesuai standar kompetensi lulusan dan berkarakter profil pelajar Pancasila.\nMeningkatkan kompetensi SDM sesuai era revolusi industri.\nMempererat kerja sama dengan dunia usaha untuk meningkatkan daya saing.\nMelaksanakan manajemen sekolah yang adaptif, akuntabel, dan transparan.\nMewujudkan sekolah yang menyenangkan dan berwawasan lingkungan.")); ?></textarea>
        <?php $__errorArgs = ['profil_misi_lines'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> 
          <p class="text-xs text-red-600 mt-1.5 flex items-center gap-1 font-medium">
            <span class="material-symbols-outlined text-sm">error</span>
            <span><?php echo e($message); ?></span>
          </p> 
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <p class="text-[11px] text-slate-500 mt-1.5">Setiap baris baru akan otomatis ditampilkan sebagai butir daftar bernomor di halaman profil publik.</p>
      </div>

      <!-- Link Video YouTube -->
      <div>
        <label class="block text-xs font-bold uppercase tracking-wider text-on-surface mb-2">
          Link Video Profil (YouTube) 
          <span class="text-slate-400 font-normal lowercase">(opsional)</span>
        </label>
        <div class="relative flex items-center">
          <span class="material-symbols-outlined absolute left-3.5 text-slate-400 text-lg pointer-events-none">video_library</span>
          <input type="url" 
                 name="profil_video_url" 
                 value="<?php echo e(old('profil_video_url', $profil_video_url ?? '')); ?>" 
                 placeholder="https://www.youtube.com/watch?v=..."
                 class="w-full pl-11 pr-4 py-3 rounded-xl border border-[#b9ddf5] text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all bg-surface-container-low shadow-inner">
        </div>
        <?php $__errorArgs = ['profil_video_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> 
          <p class="text-xs text-red-600 mt-1.5 flex items-center gap-1 font-medium">
            <span class="material-symbols-outlined text-sm">error</span>
            <span><?php echo e($message); ?></span>
          </p> 
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <p class="text-[11px] text-slate-500 mt-1.5">Tempel link video YouTube apa saja (link tonton biasa) — sistem otomatis mengubahnya menjadi pemutar video resmi.</p>
      </div>

      <!-- Submit Action -->
      <div class="pt-4 border-t border-[#b9ddf5]/50 flex items-center gap-3">
        <button type="submit" 
                class="px-6 py-3 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-xs sm:text-sm shadow-md hover:shadow-lg transition-all flex items-center gap-2 cursor-pointer">
          <span class="material-symbols-outlined text-base">save</span>
          <span>Simpan Perubahan Profil</span>
        </button>
      </div>
    </form>
  </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/cms/profil.blade.php ENDPATH**/ ?>