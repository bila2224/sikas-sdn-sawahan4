<?php $__env->startSection('title', 'Data Tracer Alumni - SDN Sawahan IV/343 Surabaya'); ?>

<?php $__env->startSection('content'); ?>

<!-- ========================================================
     HEADER & KEY STATS (Stitch Design)
======================================================== -->
<section class="relative w-full bg-gradient-to-b from-[#0288d1]/15 via-surface-ice-soft to-background overflow-hidden py-12 sm:py-16 border-b border-border-ice-subtle">
  <div class="absolute -top-32 -right-24 w-96 h-96 rounded-full bg-shield-sky-bright/20 blur-3xl pointer-events-none"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    <div class="flex items-center gap-2 text-on-surface-variant text-xs font-bold uppercase tracking-wider mb-3">
      <span class="inline-flex items-center gap-1 text-[#0288d1]">
        <span class="material-symbols-outlined text-[16px]">school</span>
        Tracer Study Lulusan
      </span>
      <span>•</span>
      <span>SDN Sawahan IV/343 Surabaya</span>
    </div>

    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
      <div class="max-w-3xl">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-on-surface tracking-tight">
          Data Alumni &amp; <span class="text-[#0288d1]">Rekam Jejak Prestasi</span>
        </h1>
        <p class="text-sm sm:text-base text-slate-600 mt-2 leading-relaxed">
          Dokumentasi persebaran lulusan SDN Sawahan IV/343 Surabaya menuju jenjang Sekolah Menengah Pertama (SMP/MTs) negeri dan swasta unggulan.
        </p>
      </div>

      <div class="inline-flex items-center gap-3 px-4 py-2 bg-white/90 backdrop-blur border border-border-ice-subtle rounded-2xl shadow-sm self-start lg:self-auto">
        <span class="material-symbols-outlined text-primary text-[20px]">groups</span>
        <div class="flex flex-col text-xs">
          <span class="text-[10px] text-slate-500 font-bold uppercase">Total Alumni Publik</span>
          <span class="font-bold text-on-surface"><?php echo e($alumni->total()); ?> Siswa Terdata</span>
        </div>
      </div>
    </div>

    <!-- Quick Stats Bento -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white/90 backdrop-blur p-4 rounded-2xl border border-border-ice-subtle shadow-sm flex items-center gap-3">
        <div class="w-12 h-12 rounded-xl bg-sky-100 flex items-center justify-center text-primary shrink-0">
          <span class="material-symbols-outlined text-[24px]">trending_up</span>
        </div>
        <div class="flex flex-col min-w-0">
          <span class="text-xl sm:text-2xl font-bold text-on-surface">100%</span>
          <span class="text-xs text-slate-500 truncate">Tingkat Kelulusan</span>
        </div>
      </div>

      <div class="bg-white/90 backdrop-blur p-4 rounded-2xl border border-border-ice-subtle shadow-sm flex items-center gap-3">
        <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center text-tertiary shrink-0">
          <span class="material-symbols-outlined text-[24px]">verified</span>
        </div>
        <div class="flex flex-col min-w-0">
          <span class="text-xl sm:text-2xl font-bold text-on-surface">SMP Negeri</span>
          <span class="text-xs text-slate-500 truncate">Zonasi &amp; Prestasi</span>
        </div>
      </div>

      <div class="bg-white/90 backdrop-blur p-4 rounded-2xl border border-border-ice-subtle shadow-sm flex items-center gap-3">
        <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center text-secondary shrink-0">
          <span class="material-symbols-outlined text-[24px]">account_balance</span>
        </div>
        <div class="flex flex-col min-w-0">
          <span class="text-xl sm:text-2xl font-bold text-on-surface">SMP Swasta</span>
          <span class="text-xs text-slate-500 truncate">Sekolah Favorit</span>
        </div>
      </div>

      <div class="bg-white/90 backdrop-blur p-4 rounded-2xl border border-border-ice-subtle shadow-sm flex items-center gap-3">
        <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center text-[#f59e0b] shrink-0">
          <span class="material-symbols-outlined text-[24px]">history</span>
        </div>
        <div class="flex flex-col min-w-0">
          <span class="text-xl sm:text-2xl font-bold text-on-surface"><?php echo e(count($daftarAngkatan)); ?></span>
          <span class="text-xs text-slate-500 truncate">Angkatan Terarsip</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========================================================
     PENCARIAN & FILTER ANGKATAN
======================================================== -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
  <form method="GET" action="<?php echo e(route('alumni.index')); ?>" 
        class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-border-ice-subtle flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
    
    <div class="flex items-center gap-3 flex-1">
      <div class="relative flex-1">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama alumni atau NISN..."
               class="w-full pl-9 pr-4 py-2.5 bg-surface-ice-soft border border-border-ice-subtle rounded-xl text-xs text-on-surface placeholder:text-slate-400 focus:outline-none focus:border-primary focus:bg-white transition-all"/>
      </div>
    </div>

    <div class="flex items-center gap-3">
      <div class="relative">
        <select name="angkatan" onchange="this.form.submit()" 
                class="px-4 py-2.5 bg-surface-ice-soft border border-border-ice-subtle rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:border-primary cursor-pointer pr-8">
          <option value="">Semua Angkatan</option>
          <?php $__currentLoopData = $daftarAngkatan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $th): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($th); ?>" <?php echo e(request('angkatan') == $th ? 'selected' : ''); ?>>
              Lulusan Angkatan <?php echo e($th); ?>

            </option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>

      <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition-colors shadow-xs">
        Filter
      </button>

      <?php if(request('q') || request('angkatan')): ?>
        <a href="<?php echo e(route('alumni.index')); ?>" class="p-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition-colors" title="Reset Filter">
          <span class="material-symbols-outlined text-[16px] block">refresh</span>
        </a>
      <?php endif; ?>
    </div>
  </form>
</section>

<!-- ========================================================
     GRID KARTU ALUMNI
======================================================== -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    <?php $__empty_1 = true; $__currentLoopData = $alumni; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <?php
        $siswa = $a->siswa;
        $fotoPath = $a->foto ?: ($siswa->foto ?? null);
        $hasFoto = $fotoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($fotoPath);
        $fotoUrl = $hasFoto ? asset('storage/' . $fotoPath) : null;
      ?>
      <div class="bg-white rounded-3xl overflow-hidden border border-border-ice-subtle shadow-sm hover:shadow-lg hover:border-primary transition-all flex flex-col justify-between group">
        
        <div>
          <!-- Card Header Area -->
          <div class="p-4 bg-gradient-to-r from-surface-ice-soft to-[#eef4ff] border-b border-border-ice-subtle/70 flex items-center justify-between">
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-primary text-white shadow-2xs">
              Lulusan Th. <?php echo e($a->angkatan); ?>

            </span>
            <?php if(!empty($a->sekolah_lanjut)): ?>
              <span class="inline-flex items-center gap-1 text-[10px] font-bold text-tertiary bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                <span class="material-symbols-outlined text-[13px]">check_circle</span> Diterima
              </span>
            <?php else: ?>
              <span class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200">
                <span class="material-symbols-outlined text-[13px]">hourglass_empty</span> Dalam Penelusuran
              </span>
            <?php endif; ?>
          </div>

          <!-- Card Body -->
          <div class="p-5 space-y-4">
            <div class="flex items-center gap-3.5">
              <!-- Foto Siswa Alumni dengan Fallback Icon -->
              <div class="relative w-14 h-14 rounded-2xl overflow-hidden shadow-sm shrink-0 bg-gradient-to-br from-primary/10 to-primary/20 border border-border-ice-subtle flex items-center justify-center">
                <?php if($fotoUrl): ?>
                  <img src="<?php echo e($fotoUrl); ?>" alt="<?php echo e($siswa->nama_lengkap ?? 'Alumni'); ?>" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"/>
                  <div class="w-full h-full hidden items-center justify-center font-extrabold text-primary text-lg bg-sky-50">
                    <?php echo e(strtoupper(substr($siswa->nama_lengkap ?? 'A', 0, 1))); ?>

                  </div>
                <?php else: ?>
                  <div class="w-full h-full flex items-center justify-center font-extrabold text-primary text-lg bg-sky-50">
                    <?php echo e(strtoupper(substr($siswa->nama_lengkap ?? 'A', 0, 1))); ?>

                  </div>
                <?php endif; ?>
              </div>
              <div class="min-w-0 flex-1">
                <h3 class="font-extrabold text-sm text-on-surface group-hover:text-primary transition-colors truncate">
                  <?php echo e($siswa->nama_lengkap ?? '-'); ?>

                </h3>
                <p class="text-[11px] text-slate-500 font-mono mt-0.5 truncate">
                  NIS: <?php echo e($siswa->nis ?? '-'); ?> • NISN: <?php echo e($siswa->nisn ?? '-'); ?>

                </p>
                <p class="text-[10px] text-slate-500 mt-0.5">
                  <?php echo e(optional($siswa)->jenis_kelamin == 'L' ? '👦 Laki-laki' : '👧 Perempuan'); ?>

                </p>
              </div>
            </div>

            <div class="space-y-2 text-xs">
              <!-- Sekolah Lanjutan -->
              <div class="p-3 rounded-2xl bg-surface-ice-soft border border-border-ice-subtle/60">
                <span class="text-[10px] font-bold text-slate-400 block uppercase">Melanjutkan ke SMP:</span>
                <span class="font-bold <?php echo e(!empty($a->sekolah_lanjut) ? 'text-primary' : 'text-slate-500 italic font-medium'); ?> text-xs block truncate mt-0.5">
                  <?php echo e($a->sekolah_lanjut ?: 'Belum Didata'); ?>

                </span>
              </div>

              <!-- Jalur Masuk (Pengganti Cita-cita) -->
              <div class="p-2.5 rounded-xl <?php echo e(!empty($a->jalur_masuk) ? 'bg-sky-50/80 border-sky-200/70 text-sky-900' : 'bg-slate-50 border-slate-200/70 text-slate-600'); ?> border text-[11px] flex items-center justify-between">
                <span class="text-[10px] font-bold <?php echo e(!empty($a->jalur_masuk) ? 'text-sky-700' : 'text-slate-500'); ?> uppercase">Jalur Masuk:</span>
                <span class="font-extrabold <?php echo e(!empty($a->jalur_masuk) ? 'text-sky-800' : 'text-slate-500 italic font-normal'); ?> truncate">
                  <?php echo e($a->jalur_masuk ?: 'Belum Didata'); ?>

                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- Card Footer Trigger -->
        <div class="p-4 bg-surface-container-low/40 border-t border-border-ice-subtle/50 flex items-center justify-between">
          <button type="button" onclick="openModalAlumni('<?php echo e($a->id); ?>')" 
                  class="text-xs font-bold text-primary hover:text-primary-dark flex items-center gap-1 cursor-pointer">
            <span class="material-symbols-outlined text-[15px]">info</span>
            <span>Rincian Kelulusan</span>
          </button>
          <?php if(optional($siswa)->ijazah): ?>
            <span class="text-[10px] text-tertiary font-bold flex items-center gap-0.5 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200" title="Ijazah Digital Terarsip">
              <span class="material-symbols-outlined text-[13px]">file_present</span> Ijazah Ada
            </span>
          <?php else: ?>
            <span class="text-[10px] text-slate-400 font-medium">Belum Ada Scan</span>
          <?php endif; ?>
        </div>

      </div>

      <!-- Modal Detail Alumni -->
      <div id="modalAlumni<?php echo e($a->id); ?>" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl border border-border-ice-subtle animate-in fade-in zoom-in duration-200">
          
          <div class="p-6 bg-gradient-to-r from-primary to-shield-sky-vibrant text-white relative text-center">
            <button type="button" onclick="closeModalAlumni('<?php echo e($a->id); ?>')" 
                    class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 text-white flex items-center justify-center transition-colors">
              <span class="material-symbols-outlined text-sm">close</span>
            </button>
            <div class="w-20 h-20 rounded-full overflow-hidden mx-auto shadow-md border-2 border-white/80 bg-white/20 flex items-center justify-center mb-2">
              <?php if($fotoUrl): ?>
                <img src="<?php echo e($fotoUrl); ?>" alt="<?php echo e($siswa->nama_lengkap ?? 'Alumni'); ?>" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"/>
                <div class="w-full h-full hidden items-center justify-center font-extrabold text-white text-2xl">
                  <?php echo e(strtoupper(substr($siswa->nama_lengkap ?? 'A', 0, 1))); ?>

                </div>
              <?php else: ?>
                <div class="w-full h-full flex items-center justify-center font-extrabold text-white text-2xl">
                  <?php echo e(strtoupper(substr($siswa->nama_lengkap ?? 'A', 0, 1))); ?>

                </div>
              <?php endif; ?>
            </div>
            <h3 class="font-extrabold text-lg text-white leading-tight"><?php echo e($siswa->nama_lengkap ?? '-'); ?></h3>
            <p class="text-xs text-white/80 mt-1">NISN: <?php echo e($siswa->nisn ?? '-'); ?> • Lulusan Th. <?php echo e($a->angkatan); ?></p>
          </div>

          <div class="p-6 space-y-3 text-xs">
            <div class="flex justify-between py-2 border-b border-slate-100">
              <span class="font-bold text-slate-500">Nomor Induk Siswa (NIS)</span>
              <span class="font-mono text-on-surface font-semibold"><?php echo e($siswa->nis ?? '-'); ?></span>
            </div>
            <div class="flex justify-between py-2 border-b border-slate-100">
              <span class="font-bold text-slate-500">Nomor Induk Siswa Nasional (NISN)</span>
              <span class="font-mono text-on-surface font-semibold"><?php echo e($siswa->nisn ?? '-'); ?></span>
            </div>
            <div class="flex justify-between py-2 border-b border-slate-100">
              <span class="font-bold text-slate-500">Jenis Kelamin</span>
              <span class="text-on-surface font-semibold"><?php echo e(optional($siswa)->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan'); ?></span>
            </div>
            <div class="flex justify-between py-2 border-b border-slate-100">
              <span class="font-bold text-slate-500">Tahun Kelulusan</span>
              <span class="text-on-surface font-semibold">Tahun <?php echo e($a->angkatan); ?></span>
            </div>
            <div class="flex justify-between py-2 border-b border-slate-100">
              <span class="font-bold text-slate-500">Melanjutkan ke SMP</span>
              <span class="font-bold <?php echo e(!empty($a->sekolah_lanjut) ? 'text-primary' : 'text-slate-500 italic font-normal'); ?>">
                <?php echo e($a->sekolah_lanjut ?: 'Belum Didata'); ?>

              </span>
            </div>
            <div class="flex justify-between py-2 border-b border-slate-100">
              <span class="font-bold text-slate-500">Jalur Masuk SMP</span>
              <?php if(!empty($a->jalur_masuk)): ?>
                <span class="font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded border border-sky-200"><?php echo e($a->jalur_masuk); ?></span>
              <?php else: ?>
                <span class="text-slate-500 italic font-normal">Belum Didata</span>
              <?php endif; ?>
            </div>
            <div class="flex justify-between py-2 items-center">
              <span class="font-bold text-slate-500">Pemindaian Ijazah</span>
              <div>
                <?php if(optional($siswa)->ijazah): ?>
                  <a href="<?php echo e(route('alumni.ijazah.preview', $a->id)); ?>" target="_blank" 
                     class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 text-tertiary border border-emerald-200 font-bold text-[11px] hover:bg-emerald-100 transition-colors">
                    <span class="material-symbols-outlined text-[14px]">visibility</span>
                    <span>Lihat Berkas Ijazah</span>
                  </a>
                <?php else: ?>
                  <span class="text-slate-400 font-medium">Belum Ada Pindaian</span>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <div class="p-4 bg-surface-ice-soft border-t border-border-ice-subtle flex justify-end">
            <button type="button" onclick="closeModalAlumni('<?php echo e($a->id); ?>')" 
                    class="px-5 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold transition-colors">
              Tutup
            </button>
          </div>

        </div>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <div class="col-span-4 p-12 text-center bg-white rounded-3xl border border-dashed border-slate-300">
        <span class="material-symbols-outlined text-4xl text-slate-400 mb-2 block">person_search</span>
        <p class="font-bold text-sm text-slate-600">Tidak ada data alumni yang cocok dengan pencarian.</p>
        <p class="text-xs text-slate-400 mt-1">Gunakan kata kunci pencarian lain atau pilih Semua Angkatan.</p>
      </div>
    <?php endif; ?>
  </div>

  <div class="mt-8 flex justify-center">
    <?php echo e($alumni->links()); ?>

  </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  function openModalAlumni(id) {
    const modal = document.getElementById('modalAlumni' + id);
    if (modal) {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }
  }

  function closeModalAlumni(id) {
    const modal = document.getElementById('modalAlumni' + id);
    if (modal) {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }
  }

  window.addEventListener('click', (e) => {
    if (e.target.id && e.target.id.startsWith('modalAlumni')) {
      e.target.classList.add('hidden');
      e.target.classList.remove('flex');
    }
  });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views/public/alumni_index.blade.php ENDPATH**/ ?>