<?php $__env->startSection('title', 'Arsip Surat — SIKAS'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

  <!-- Header Breadcrumb & Actions -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200/80 pb-5">
    <div>
      <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Tata Naskah Dinas Elektronik</div>
      <h1 class="text-2xl font-black tracking-tight text-slate-800 flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-3xl">mark_email_read</span>
        ARSIP PERSURATAN
      </h1>
      <p class="text-xs text-slate-500 mt-1">Daftar agenda naskah dinas, surat keluar resmi, dan arsip dokumen fisik sekolah</p>
    </div>
    <div class="flex items-center gap-2 flex-wrap">
      <button type="button" onclick="document.getElementById('modalUploadLama').style.display='flex'" 
              class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-white text-slate-700 border border-slate-200 hover:border-primary hover:text-primary shadow-xs transition-all cursor-pointer">
        <span class="material-symbols-outlined text-base">upload_file</span>
        Upload Surat Fisik/Lama
      </button>
      <a href="<?php echo e(route('portal.surat.pilih-template')); ?>" 
         class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-primary text-white hover:bg-primary-dark shadow-sm transition-all">
        <span class="material-symbols-outlined text-base">edit_document</span>
        + Buat Naskah Baru
      </a>
    </div>
  </div>

  <?php if(session('success')): ?>
    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
      <span class="material-symbols-outlined text-emerald-600 text-base">check_circle</span>
      <?php echo e(session('success')); ?>

    </div>
  <?php endif; ?>

  <!-- Filter Card -->
  <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
    <form method="GET" action="<?php echo e(route('portal.surat.index')); ?>" class="space-y-3">
      
      <!-- Search Input -->
      <div>
        <div class="relative">
          <span class="material-symbols-outlined absolute left-3 top-2.5 text-slate-400 text-lg">search</span>
          <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nomor naskah, perihal, atau nama penerima/ditujukan..."
                 class="w-full rounded-xl border-slate-200 text-xs pl-9 pr-4 py-2 text-slate-800 focus:ring-primary focus:border-primary shadow-2xs">
        </div>
      </div>

      <!-- Filters Row -->
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 pt-1">
        
        <!-- Kategori -->
        <div>
          <select name="kategori" onchange="this.form.submit()" 
                  class="w-full rounded-xl border-slate-200 text-xs px-3 py-2 text-slate-700 focus:ring-primary focus:border-primary shadow-2xs">
            <option value="">-- Semua Kategori Naskah --</option>
            <?php $__currentLoopData = $daftarKategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($kat); ?>" <?php echo e(request('kategori') == $kat ? 'selected' : ''); ?>><?php echo e($kat); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>

        <!-- Status -->
        <div>
          <select name="status" onchange="this.form.submit()" 
                  class="w-full rounded-xl border-slate-200 text-xs px-3 py-2 text-slate-700 focus:ring-primary focus:border-primary shadow-2xs">
            <option value="">-- Semua Status (Draft & Terbit) --</option>
            <option value="terbit" <?php echo e(request('status') == 'terbit' ? 'selected' : ''); ?>>Diterbitkan (Resmi)</option>
            <option value="draft" <?php echo e(request('status') == 'draft' ? 'selected' : ''); ?>>Draft (Konsep)</option>
          </select>
        </div>

        <!-- Tanggal Rentang -->
        <div class="flex items-center gap-1.5 sm:col-span-2">
          <input type="date" name="tgl_awal" value="<?php echo e(request('tgl_awal')); ?>" 
                 class="flex-1 rounded-xl border-slate-200 text-xs px-3 py-2 text-slate-700 focus:ring-primary focus:border-primary shadow-2xs">
          <span class="text-xs text-slate-400">s/d</span>
          <input type="date" name="tgl_akhir" value="<?php echo e(request('tgl_akhir')); ?>" 
                 class="flex-1 rounded-xl border-slate-200 text-xs px-3 py-2 text-slate-700 focus:ring-primary focus:border-primary shadow-2xs">
          
          <button type="submit" class="px-3.5 py-2 bg-slate-800 text-white rounded-xl text-xs font-bold hover:bg-slate-900 transition-colors shrink-0">
            Filter
          </button>
          
          <?php if(request()->anyFilled(['q', 'kategori', 'status', 'tgl_awal', 'tgl_akhir'])): ?>
            <a href="<?php echo e(route('portal.surat.index')); ?>" title="Reset Filter" 
               class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs shrink-0 flex items-center justify-center">
              <span class="material-symbols-outlined text-base">clear</span>
            </a>
          <?php endif; ?>

          <a href="<?php echo e(route('portal.surat.export', request()->query())); ?>" title="Export ke CSV Excel" 
             class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-colors shrink-0 flex items-center gap-1">
            <span class="material-symbols-outlined text-sm">download</span>
            Excel
          </a>
        </div>

      </div>

    </form>
  </div>

  <!-- Data Table Card -->
  <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-slate-50/80 border-b border-slate-200 text-slate-600 uppercase tracking-wider text-[11px] font-bold">
          <tr>
            <th class="px-5 py-3.5">Nomor Naskah</th>
            <th class="px-4 py-3.5">Jenis / Kategori</th>
            <th class="px-4 py-3.5">Perihal</th>
            <th class="px-4 py-3.5">Ditujukan / Penerima</th>
            <th class="px-4 py-3.5">Tanggal</th>
            <th class="px-4 py-3.5">Status</th>
            <th class="px-5 py-3.5 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700">
          <?php $__empty_1 = true; $__currentLoopData = $surat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-slate-50/60 transition-colors">
              
              <!-- Nomor Surat -->
              <td class="px-5 py-4 font-mono font-bold text-slate-800">
                <?php echo e($s->no_surat); ?>

              </td>

              <!-- Kategori -->
              <td class="px-4 py-4">
                <div class="font-semibold text-slate-800"><?php echo e($s->jenis_surat); ?></div>
                <div class="text-[11px] text-slate-400 mt-0.5"><?php echo e($s->kategori); ?></div>
              </td>

              <!-- Perihal -->
              <td class="px-4 py-4 max-w-xs truncate" title="<?php echo e($s->perihal); ?>">
                <?php echo e($s->perihal); ?>

              </td>

              <!-- Ditujukan -->
              <td class="px-4 py-4 text-slate-600">
                <?php echo e($s->ditujukan ?: '-'); ?>

              </td>

              <!-- Tanggal -->
              <td class="px-4 py-4 whitespace-nowrap text-slate-500 font-mono text-[11px]">
                <?php echo e(optional($s->tgl_surat)->translatedFormat('d M Y')); ?>

              </td>

              <!-- Status & Sumber -->
              <td class="px-4 py-4 whitespace-nowrap">
                <?php if($s->status === 'draft'): ?>
                  <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    Draft
                  </span>
                <?php else: ?>
                  <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Terbit
                  </span>
                <?php endif; ?>

                <?php if($s->sumber === 'upload'): ?>
                  <span class="inline-flex items-center gap-1 text-[10px] text-slate-400 mt-1">
                    <span class="material-symbols-outlined text-xs">upload_file</span>
                    Upload Fisik
                  </span>
                <?php endif; ?>
              </td>

              <!-- Aksi -->
              <td class="px-5 py-4 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1">
                  
                  <?php if($s->sumber === 'upload'): ?>
                    <a href="<?php echo e(route('portal.surat.download-upload', $s->id)); ?>" 
                       class="p-1.5 text-slate-600 hover:text-primary hover:bg-sky-50 rounded-lg transition-colors" title="Download Berkas Fisik">
                      <span class="material-symbols-outlined text-lg">download</span>
                    </a>
                  <?php else: ?>
                    <a href="<?php echo e(route('portal.surat.cetak', $s->id)); ?>" target="_blank"
                       class="p-1.5 text-slate-600 hover:text-primary hover:bg-sky-50 rounded-lg transition-colors" title="Cetak / Pratinjau PDF">
                      <span class="material-symbols-outlined text-lg">print</span>
                    </a>
                    <a href="<?php echo e(route('portal.surat.download-word', $s->id)); ?>" 
                       class="p-1.5 text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Unduh File Word (.doc)">
                      <span class="material-symbols-outlined text-lg">description</span>
                    </a>
                    <a href="<?php echo e(route('portal.surat.edit-isi', $s->id)); ?>" 
                       class="p-1.5 text-slate-600 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-colors" title="Buka di Editor Naskah">
                      <span class="material-symbols-outlined text-lg">edit</span>
                    </a>
                  <?php endif; ?>

                  <form method="POST" action="<?php echo e(route('portal.surat.destroy', $s->id)); ?>" 
                        class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus arsip naskah ini?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer" title="Hapus Arsip">
                      <span class="material-symbols-outlined text-lg">delete</span>
                    </button>
                  </form>

                </div>
              </td>

            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                <span class="material-symbols-outlined text-4xl mb-1 text-slate-300">folder_off</span>
                <p>Belum ada rekapan naskah dinas atau surat di arsip.</p>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <?php if($surat->hasPages()): ?>
      <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50">
        <?php echo e($surat->links()); ?>

      </div>
    <?php endif; ?>
  </div>

</div>

<!-- Modal Upload Surat Lama (Fisik) -->
<div id="modalUploadLama" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4" style="display:none;">
  <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl relative animate-in fade-in zoom-in-95 duration-150">
    
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-xl">upload_file</span>
        <h3 class="font-bold text-slate-800 text-sm">Upload Surat Fisik / Lama</h3>
      </div>
      <button type="button" onclick="document.getElementById('modalUploadLama').style.display='none'" class="text-slate-400 hover:text-slate-600">
        <span class="material-symbols-outlined text-base">close</span>
      </button>
    </div>

    <form method="POST" action="<?php echo e(route('portal.surat.upload-lama')); ?>" enctype="multipart/form-data" class="space-y-3.5 mt-4">
      <?php echo csrf_field(); ?>

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori Surat *</label>
        <select name="kategori" id="kategoriUpload" required onchange="isiNomorOtomatis()" 
                class="w-full rounded-xl border-slate-200 text-xs px-3 py-2 text-slate-700 focus:ring-primary shadow-2xs">
          <option value="">-- Pilih Kategori --</option>
          <?php $__currentLoopData = $daftarKategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($kat); ?>"><?php echo e($kat); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <option value="Surat Masuk">Surat Masuk (Eksternal)</option>
          <option value="Surat Keluar Manual">Surat Keluar Manual</option>
        </select>
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Nomor Surat *</label>
        <input type="text" name="no_surat" id="noSuratUpload" required placeholder="cth: 001/421.2/SDN.SW4-VI/X/2026"
               class="w-full rounded-xl border-slate-200 text-xs px-3 py-2 text-slate-800 font-mono focus:ring-primary shadow-2xs">
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Surat *</label>
        <input type="date" name="tgl_surat" required value="<?php echo e(date('Y-m-d')); ?>" 
               class="w-full rounded-xl border-slate-200 text-xs px-3 py-2 text-slate-800 focus:ring-primary shadow-2xs">
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Perihal *</label>
        <input type="text" name="perihal" required placeholder="cth: Undangan Sosialisasi PPDB"
               class="w-full rounded-xl border-slate-200 text-xs px-3 py-2 text-slate-800 focus:ring-primary shadow-2xs">
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Ditujukan Kepada</label>
        <input type="text" name="ditujukan" placeholder="cth: Kepala Dinas / Orang Tua Siswa"
               class="w-full rounded-xl border-slate-200 text-xs px-3 py-2 text-slate-800 focus:ring-primary shadow-2xs">
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">File Dokumen Fisik *</label>
        <input type="file" name="file" accept=".pdf,.doc,.docx" required 
               class="w-full rounded-xl border-slate-200 text-xs px-3 py-2 text-slate-700 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
        <p class="text-[10px] text-slate-400 mt-1">Format: PDF, DOC, atau DOCX. Maksimal 5MB.</p>
      </div>

      <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
        <button type="button" onclick="document.getElementById('modalUploadLama').style.display='none'"
                class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold">
          Batal
        </button>
        <button type="submit" 
                class="px-5 py-2 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold shadow-sm">
          Simpan ke Arsip
        </button>
      </div>

    </form>

  </div>
</div>

<script>
function isiNomorOtomatis() {
  const kat = document.getElementById('kategoriUpload').value;
  const input = document.getElementById('noSuratUpload');
  if (kat && !input.value) {
    const bulan = new Date().getMonth() + 1;
    const romawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][bulan - 1];
    input.value = '001/421.2/SDN.SW4-VI/' + romawi + '/' + new Date().getFullYear();
  }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views\internal\surat\index.blade.php ENDPATH**/ ?>