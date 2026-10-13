<?php $__env->startSection('title', isset($template) ? 'Edit Template Surat' : 'Tambah Template Surat'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-5 max-w-6xl mx-auto pb-16">

  <!-- Header Breadcrumb & Actions -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200/80 pb-4">
    <div>
      <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Tata Naskah Dinas &bull; Template</div>
      <h1 class="text-xl sm:text-2xl font-black tracking-tight text-slate-800 flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-2xl sm:text-3xl">edit_document</span>
        <?php echo e(isset($template) ? 'Edit Template Surat' : 'Tambah Template Surat'); ?>

      </h1>
      <p class="text-xs text-slate-500 mt-1">Susun isi template dokumen resmi dan tentukan ukuran kertas standar yang digunakan.</p>
    </div>
    <div class="flex items-center gap-2">
      <a href="<?php echo e(route('portal.surat-template.index')); ?>" 
         class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-white text-slate-700 border border-slate-200 hover:border-slate-300 shadow-2xs transition-colors">
        <span class="material-symbols-outlined text-base">arrow_back</span>
        Kembali
      </a>
    </div>
  </div>

  <?php if(session('info')): ?>
    <div class="p-4 rounded-xl bg-sky-50 border border-sky-200 text-sky-800 text-xs font-semibold flex items-center gap-2.5">
      <span class="material-symbols-outlined text-sky-600 text-lg">info</span>
      <span><?php echo e(session('info')); ?></span>
    </div>
  <?php endif; ?>

  <?php if(session('success')): ?>
    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2.5">
      <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
      <span><?php echo e(session('success')); ?></span>
    </div>
  <?php endif; ?>

  <!-- Form Metadata Template & Pengaturan Kertas -->
  <div class="bg-white rounded-xl border border-slate-200 shadow-2xs p-5 space-y-4">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      
      <!-- Nama Template -->
      <div class="md:col-span-1">
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Template *</label>
        <input type="text" form="formTemplate" name="judul" id="judulTemplate" 
               value="<?php echo e(old('judul', $template->judul ?? '')); ?>" required 
               placeholder="cth: Berita Acara Rapat / Surat Biasa"
               class="w-full rounded-lg border-slate-200 text-xs px-3 py-2 text-slate-800 focus:ring-primary focus:border-primary shadow-2xs">
        <?php $__errorArgs = ['judul'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-[11px] text-rose-600 mt-1 font-semibold"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>

      <!-- Kategori Surat -->
      <div class="md:col-span-1">
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Surat *</label>
        <input type="text" form="formTemplate" name="kategori" list="listKategori" 
               value="<?php echo e(old('kategori', $template->kategori ?? '')); ?>" required 
               placeholder="cth: Surat Dinas / Berita Acara"
               class="w-full rounded-lg border-slate-200 text-xs px-3 py-2 text-slate-800 focus:ring-primary focus:border-primary shadow-2xs">
        <datalist id="listKategori">
          <?php $__currentLoopData = $daftarKategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($kat); ?>">
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </datalist>
        <?php $__errorArgs = ['kategori'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-[11px] text-rose-600 mt-1 font-semibold"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>

      <!-- FITUR UKURAN KERTAS DOKUMEN -->
      <div class="md:col-span-1">
        <div class="flex items-center justify-between mb-1.5">
          <label class="block text-xs font-bold text-slate-700 flex items-center gap-1.5">
            <span class="material-symbols-outlined text-primary text-base">aspect_ratio</span>
            Ukuran Kertas Dokumen *
          </label>
          <span class="text-[10px] text-slate-400 font-mono" id="labelDimensiKertas">210 &times; 297 mm</span>
        </div>
        <select form="formTemplate" name="ukuran_kertas" id="selectUkuranKertas" onchange="gantiUkuranKertas(this.value)"
                class="w-full rounded-lg border-slate-200 text-xs px-3 py-2 text-slate-800 font-semibold focus:ring-primary focus:border-primary shadow-2xs">
          <option value="A4" <?php echo e(old('ukuran_kertas', $template->ukuran_kertas ?? 'A4') === 'A4' ? 'selected' : ''); ?>>A4 (210 &times; 297 mm) &mdash; Standar</option>
          <option value="F4" <?php echo e(old('ukuran_kertas', $template->ukuran_kertas ?? 'A4') === 'F4' ? 'selected' : ''); ?>>F4 / Folio (215 &times; 330 mm) &mdash; Dinas & Ijazah</option>
          <option value="LETTER" <?php echo e(old('ukuran_kertas', $template->ukuran_kertas ?? 'A4') === 'LETTER' ? 'selected' : ''); ?>>Letter / Kuarto (216 &times; 279 mm)</option>
          <option value="LEGAL" <?php echo e(old('ukuran_kertas', $template->ukuran_kertas ?? 'A4') === 'LEGAL' ? 'selected' : ''); ?>>Legal (216 &times; 356 mm)</option>
        </select>
        <?php $__errorArgs = ['ukuran_kertas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-[11px] text-rose-600 mt-1 font-semibold"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>

    </div>

    <!-- Upload Word Helper -->
    <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
      <div class="flex items-center gap-2 text-slate-500">
        <span class="material-symbols-outlined text-slate-400 text-base">description</span>
        <span>Atau ekstrak naskah dari file Word:</span>
      </div>
      <div>
        <label for="uploadDocx" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-sky-50 text-sky-700 hover:bg-sky-100 border border-sky-200 cursor-pointer transition-colors shadow-2xs">
          <span class="material-symbols-outlined text-base">upload_file</span>
          Upload Dokumen Word (.docx)
        </label>
        <input type="file" form="formTemplate" name="file_docx" id="uploadDocx" accept=".docx" class="hidden" onchange="this.form.submit()">
      </div>
    </div>
  </div>

  <!-- EDITOR & VIRTUAL PAPER WORKSPACE -->
  <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden">
    
    <!-- TOOLBAR EDITOR (MATERIAL SYMBOLS ICONS) -->
    <div class="bg-slate-50/80 border-b border-slate-200 px-4 py-2 flex items-center gap-1.5 flex-wrap text-slate-700 text-xs">
      
      <!-- History -->
      <button type="button" onclick="formatDoc('undo')" title="Undo" class="p-1.5 hover:bg-white hover:text-primary rounded-lg border border-transparent hover:border-slate-200 transition-colors flex items-center">
        <span class="material-symbols-outlined text-lg">undo</span>
      </button>
      <button type="button" onclick="formatDoc('redo')" title="Redo" class="p-1.5 hover:bg-white hover:text-primary rounded-lg border border-transparent hover:border-slate-200 transition-colors flex items-center">
        <span class="material-symbols-outlined text-lg">redo</span>
      </button>

      <div class="h-5 w-px bg-slate-200 mx-1"></div>

      <!-- Basic Formatting -->
      <button type="button" onclick="formatDoc('bold')" title="Tebal (Bold)" class="w-7 h-7 font-bold hover:bg-white hover:text-primary rounded-lg border border-transparent hover:border-slate-200 transition-colors flex items-center justify-center text-xs">
        B
      </button>
      <button type="button" onclick="formatDoc('italic')" title="Miring (Italic)" class="w-7 h-7 italic hover:bg-white hover:text-primary rounded-lg border border-transparent hover:border-slate-200 transition-colors flex items-center justify-center text-xs">
        I
      </button>
      <button type="button" onclick="formatDoc('underline')" title="Garis Bawah (Underline)" class="w-7 h-7 underline hover:bg-white hover:text-primary rounded-lg border border-transparent hover:border-slate-200 transition-colors flex items-center justify-center text-xs">
        U
      </button>

      <div class="h-5 w-px bg-slate-200 mx-1"></div>

      <!-- Alignment (Material Symbols) -->
      <button type="button" onclick="formatDoc('justifyLeft')" title="Rata Kiri" class="p-1.5 hover:bg-white hover:text-primary rounded-lg border border-transparent hover:border-slate-200 transition-colors flex items-center">
        <span class="material-symbols-outlined text-lg">format_align_left</span>
      </button>
      <button type="button" onclick="formatDoc('justifyCenter')" title="Rata Tengah" class="p-1.5 hover:bg-white hover:text-primary rounded-lg border border-transparent hover:border-slate-200 transition-colors flex items-center">
        <span class="material-symbols-outlined text-lg">format_align_center</span>
      </button>
      <button type="button" onclick="formatDoc('justifyRight')" title="Rata Kanan" class="p-1.5 hover:bg-white hover:text-primary rounded-lg border border-transparent hover:border-slate-200 transition-colors flex items-center">
        <span class="material-symbols-outlined text-lg">format_align_right</span>
      </button>
      <button type="button" onclick="formatDoc('justifyFull')" title="Rata Kiri-Kanan" class="p-1.5 hover:bg-white hover:text-primary rounded-lg border border-transparent hover:border-slate-200 transition-colors flex items-center">
        <span class="material-symbols-outlined text-lg">format_align_justify</span>
      </button>

      <div class="h-5 w-px bg-slate-200 mx-1"></div>

      <!-- Lists (Material Symbols) -->
      <button type="button" onclick="formatDoc('insertOrderedList')" title="Daftar Nomor" class="p-1.5 hover:bg-white hover:text-primary rounded-lg border border-transparent hover:border-slate-200 transition-colors flex items-center">
        <span class="material-symbols-outlined text-lg">format_list_numbered</span>
      </button>
      <button type="button" onclick="formatDoc('insertUnorderedList')" title="Daftar Poin" class="p-1.5 hover:bg-white hover:text-primary rounded-lg border border-transparent hover:border-slate-200 transition-colors flex items-center">
        <span class="material-symbols-outlined text-lg">format_list_bulleted</span>
      </button>

      <div class="h-5 w-px bg-slate-200 mx-1"></div>

      <!-- Font Size -->
      <select onchange="if(this.value){formatDoc('fontSize', this.value); this.value=''}" title="Ukuran Font" 
              class="rounded-lg border-slate-200 text-xs px-2 py-1 text-slate-700 bg-white focus:ring-primary shadow-2xs">
        <option value="">Ukuran Font</option>
        <option value="2">Kecil (10pt)</option>
        <option value="3">Normal (12pt)</option>
        <option value="4">Sedang (14pt)</option>
        <option value="5">Besar (16pt)</option>
        <option value="6">Judul (18pt)</option>
      </select>

      <div class="h-5 w-px bg-slate-200 mx-1"></div>

      <!-- Insert Elements -->
      <button type="button" onclick="sisipkanTabel()" title="Sisip Tabel" class="p-1.5 hover:bg-white hover:text-primary rounded-lg border border-transparent hover:border-slate-200 transition-colors flex items-center">
        <span class="material-symbols-outlined text-lg">table_chart</span>
      </button>
      <button type="button" onclick="document.getElementById('inGambarTemplate').click()" title="Sisip Gambar / Logo" class="p-1.5 hover:bg-white hover:text-primary rounded-lg border border-transparent hover:border-slate-200 transition-colors flex items-center">
        <span class="material-symbols-outlined text-lg">image</span>
      </button>
      <input type="file" id="inGambarTemplate" accept="image/*" class="hidden" onchange="sisipkanGambarTemplate(this)">

      <button type="button" onclick="formatDoc('removeFormat')" title="Bersihkan Format" class="p-1.5 hover:bg-white hover:text-primary rounded-lg border border-transparent hover:border-slate-200 transition-colors flex items-center">
        <span class="material-symbols-outlined text-lg">format_clear</span>
      </button>

    </div>

    <!-- CANVAS LEMBAR KERJA DOKUMEN -->
    <div class="p-6 sm:p-10 bg-[#eaedf1] flex justify-center items-start overflow-x-auto min-h-[600px]">
      
      <!-- Virtual Paper Container (Resizes Dynamically Based on Paper Size) -->
      <div id="virtualSheetContainer"
           class="bg-white rounded-xs shadow-[0_4px_25px_rgba(0,0,0,0.1),0_0_0_1px_rgba(0,0,0,0.06)] p-8 sm:p-12 transition-all duration-300 mx-auto relative origin-top"
           style="width: 100%; max-width: 794px; min-height: 1123px; font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.6; color: #111;">
        
        <!-- Live Paper Dimension Badge (No-print) -->
        <div id="badgePaperSizeTemplateLive" 
             class="no-print absolute top-3 right-4 z-10 flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100/90 border border-slate-200 text-[11px] font-mono font-bold text-slate-600 shadow-2xs transition-all duration-300 select-none cursor-default"
             title="Ukuran kertas template dokumen saat ini">
          <span class="material-symbols-outlined text-[13px] text-primary">aspect_ratio</span>
          <span id="badgePaperSizeTemplateText"><?php echo e(old('ukuran_kertas', $template->ukuran_kertas ?? 'A4')); ?> &bull; 210 &times; 297 mm</span>
        </div>

        <!-- KOP RESMI SEKOLAH (EDITABLE WYSIWYG) -->
        <?php
          $kopTemplateDisimpan = old('kop_html', $template->kop_html ?? null);
        ?>
        <div id="kopSuratTemplateArea" class="border-b-[3px] border-b-black pb-3 mb-6 relative group transition-all">
          
          <!-- Floating Edit Helper Bar (Hidden in Print) -->
          <div class="no-print absolute -top-8 left-0 right-0 flex items-center justify-between opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity bg-slate-800 text-white text-[11px] px-3 py-1 rounded-md shadow-md z-10 select-none">
            <div class="flex items-center gap-1.5 font-semibold text-slate-200">
              <span class="material-symbols-outlined text-sm text-sky-400">edit_note</span>
              <span>Kop Surat (Editable &mdash; klik teks untuk mengedit langsung)</span>
            </div>
            <div class="flex items-center gap-2">
              <button type="button" onclick="document.getElementById('inGantiLogoKopTemplate').click()" class="hover:text-sky-300 flex items-center gap-1 cursor-pointer">
                <span class="material-symbols-outlined text-xs">image</span> Ganti Logo
              </button>
              <span class="text-slate-500">|</span>
              <button type="button" onclick="resetKopTemplateDefault()" class="hover:text-amber-300 flex items-center gap-1 cursor-pointer">
                <span class="material-symbols-outlined text-xs">restart_alt</span> Reset Default
              </button>
            </div>
          </div>
          <input type="file" id="inGantiLogoKopTemplate" accept="image/*" class="hidden" onchange="gantiLogoKopTemplate(this)">

          <!-- Content of Kop Surat (Directly Editable) -->
          <div id="kopSuratTemplateContent" contenteditable="true" spellcheck="false" 
               class="outline-none focus:ring-1 focus:ring-sky-400/50 rounded transition-all">
            <?php if(!empty(trim($kopTemplateDisimpan))): ?>
              <?php echo $kopTemplateDisimpan; ?>

            <?php else: ?>
              <table style="width: 100%; border-collapse: collapse;">
                <tr>
                  <td style="width: 85px; text-align: center; vertical-align: middle;">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/9/9c/Logo_Tut_Wuri_Handayani.png" 
                         alt="Logo Tut Wuri Handayani" 
                         id="imgLogoKopTemplate"
                         style="width: 70px; height: auto; display: block; margin: 0 auto;"
                         onerror="this.style.display='none'">
                  </td>
                  <td style="text-align: center; vertical-align: middle; padding-left: 8px;">
                    <div style="font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; line-height: 1.2;">PEMERINTAH KOTA SURABAYA</div>
                    <div style="font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; line-height: 1.2;">DINAS PENDIDIKAN</div>
                    <div style="font-size: 15pt; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; line-height: 1.3; color: #0288d1;">SEKOLAH DASAR NEGERI SAWAHAN 4</div>
                    <div style="font-size: 9.5pt; font-family: 'Arial', sans-serif; margin-top: 3px; line-height: 1.3; color: #333;">
                      Jl. Kedung Anyar VII/58, Kec. Sawahan, Kota Surabaya, Jawa Timur 60252 &bull; Telp. 031-5470382
                    </div>
                    <div style="font-size: 9.5pt; font-family: 'Arial', sans-serif; line-height: 1.3; color: #333;">
                      NPSN: 20532345 &bull; Website: sdnsawahan4sby.sch.id &bull; Email: sdnsawahan4@gmail.com
                    </div>
                  </td>
                </tr>
              </table>
              <div style="height: 1px; background: #000; margin-top: 2px;"></div>
            <?php endif; ?>
          </div>
        </div>

        <!-- AREA TEKS TEMPLATE (WYSIWYG) -->
        <div id="editorSurat" contenteditable="true" spellcheck="false" 
             class="outline-none min-h-[450px] leading-relaxed text-justify focus:ring-0"
             style="font-size: 12pt;">
          <?php echo old('isi', $template->isi ?? '<p>Ketik draf isi template surat dinas di sini...</p>'); ?>

        </div>

      </div>

    </div>

  </div>

  <!-- Form Submission Wrapper -->
  <form method="POST" 
        action="<?php echo e(isset($template) ? route('portal.surat-template.update', $template->id) : route('portal.surat-template.store')); ?>" 
        enctype="multipart/form-data" 
        id="formTemplate" 
        onsubmit="document.getElementById('isiHidden').value = document.getElementById('editorSurat').innerHTML; document.getElementById('kopHidden').value = document.getElementById('kopSuratTemplateContent').innerHTML;">
    <?php echo csrf_field(); ?>
    <?php if(isset($template)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <input type="hidden" name="isi" id="isiHidden">
    <input type="hidden" name="kop_html" id="kopHidden">

    <div class="flex items-center justify-between gap-3 pt-2">
      <a href="<?php echo e(route('portal.surat-template.index')); ?>" 
         class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold bg-white text-slate-700 border border-slate-200 hover:bg-slate-50 transition-colors shadow-2xs">
        <span class="material-symbols-outlined text-base">close</span>
        Batal
      </a>

      <div class="flex items-center gap-2">
        <a href="<?php echo e(isset($template) ? route('portal.surat-template.download', $template->id) : '#'); ?>" 
           onclick="<?php echo e(isset($template) ? '' : 'alert(\'Simpan template terlebih dahulu sebelum dapat diunduh.\');return false;'); ?>"
           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold bg-sky-700 text-white hover:bg-sky-800 transition-colors shadow-xs">
          <span class="material-symbols-outlined text-base">download</span>
          Unduh .doc
        </a>

        <button type="submit" 
                class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl text-xs font-bold bg-primary text-white hover:bg-primary-dark transition-colors shadow-sm">
          <span class="material-symbols-outlined text-base">save</span>
          Simpan Template
        </button>
      </div>
    </div>
  </form>

</div>

<script>
// ==========================================
// PENGATURAN UKURAN KERTAS DOKUMEN
// ==========================================
const paperDimensions = {
  'A4': { maxWidth: '794px', minHeight: '1123px', label: '210 × 297 mm' },
  'F4': { maxWidth: '812px', minHeight: '1248px', label: '215 × 330 mm' },
  'LETTER': { maxWidth: '816px', minHeight: '1056px', label: '216 × 279 mm' },
  'LEGAL': { maxWidth: '816px', minHeight: '1346px', label: '216 × 356 mm' },
};

function gantiUkuranKertas(ukuran) {
  const config = paperDimensions[ukuran] || paperDimensions['A4'];
  const sheet = document.getElementById('virtualSheetContainer');
  const label = document.getElementById('labelDimensiKertas');
  
  if (sheet) {
    sheet.style.maxWidth = config.maxWidth;
    sheet.style.minHeight = config.minHeight;

    // Realtime visual feedback pulse ring
    sheet.classList.remove('ring-4', 'ring-primary/40');
    void sheet.offsetWidth; // Force reflow
    sheet.classList.add('ring-4', 'ring-primary/40');
    setTimeout(() => {
      sheet.classList.remove('ring-4', 'ring-primary/40');
    }, 450);
  }

  if (label) {
    label.innerHTML = config.label;
  }

  // Update live watermark badge on paper
  const badgeText = document.getElementById('badgePaperSizeTemplateText');
  if (badgeText) {
    badgeText.innerHTML = `${ukuran} &bull; ${config.label}`;
  }
  const badge = document.getElementById('badgePaperSizeTemplateLive');
  if (badge) {
    badge.classList.add('bg-primary/10', 'text-primary', 'border-primary/40');
    setTimeout(() => {
      badge.classList.remove('bg-primary/10', 'text-primary', 'border-primary/40');
    }, 600);
  }
}

// ==========================================
// EDITOR FORMATTING HELPERS
// ==========================================
function formatDoc(command, value = null) {
  document.getElementById('editorSurat').focus();
  document.execCommand(command, false, value);
}

function sisipkanTabel() {
  const html = `<table border="1" style="width:100%; border-collapse:collapse; margin:12px 0;" cellpadding="6">
    <thead>
      <tr style="background:#f8fafc;">
        <th style="width:10%; text-align:center;">No</th>
        <th>Uraian / Keterangan</th>
        <th style="width:30%; text-align:center;">Catatan</th>
      </tr>
    </thead>
    <tbody>
      <tr><td style="text-align:center;">1</td><td>Keterangan data 1</td><td>-</td></tr>
      <tr><td style="text-align:center;">2</td><td>Keterangan data 2</td><td>-</td></tr>
    </tbody>
  </table><p><br></p>`;
  formatDoc('insertHTML', html);
}

function sisipkanGambarTemplate(input) {
  const file = input.files[0];
  if (!file) return;
  if (file.size > 2 * 1024 * 1024) {
    alert('Ukuran gambar maksimal 2MB.');
    input.value = '';
    return;
  }
  const reader = new FileReader();
  reader.onload = function(e) {
    formatDoc('insertHTML', `<img src="${e.target.result}" style="max-width:220px; height:auto; display:inline-block; margin:8px;" alt="Sisipan Gambar">`);
  };
  reader.readAsDataURL(file);
  input.value = '';
}

// ==========================================
// KOP SURAT (HEADER) HELPERS
// ==========================================
function gantiLogoKopTemplate(input) {
  const file = input.files[0];
  if (!file) return;
  if (file.size > 2 * 1024 * 1024) {
    alert('Ukuran file logo maksimal 2MB.');
    input.value = '';
    return;
  }
  const reader = new FileReader();
  reader.onload = function(e) {
    const kopImg = document.querySelector('#kopSuratTemplateContent img');
    if (kopImg) {
      kopImg.src = e.target.result;
      kopImg.style.display = 'block';
    }
  };
  reader.readAsDataURL(file);
  input.value = '';
}

const defaultKopTemplateHtml = `<table style="width: 100%; border-collapse: collapse;">
  <tr>
    <td style="width: 85px; text-align: center; vertical-align: middle;">
      <img src="https://upload.wikimedia.org/wikipedia/commons/9/9c/Logo_Tut_Wuri_Handayani.png" 
           alt="Logo Tut Wuri Handayani" 
           id="imgLogoKopTemplate"
           style="width: 70px; height: auto; display: block; margin: 0 auto;"
           onerror="this.style.display='none'">
    </td>
    <td style="text-align: center; vertical-align: middle; padding-left: 8px;">
      <div style="font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; line-height: 1.2;">PEMERINTAH KOTA SURABAYA</div>
      <div style="font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; line-height: 1.2;">DINAS PENDIDIKAN</div>
      <div style="font-size: 15pt; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; line-height: 1.3; color: #0288d1;">SEKOLAH DASAR NEGERI SAWAHAN 4</div>
      <div style="font-size: 9.5pt; font-family: 'Arial', sans-serif; margin-top: 3px; line-height: 1.3; color: #333;">
        Jl. Kedung Anyar VII/58, Kec. Sawahan, Kota Surabaya, Jawa Timur 60252 &bull; Telp. 031-5470382
      </div>
      <div style="font-size: 9.5pt; font-family: 'Arial', sans-serif; line-height: 1.3; color: #333;">
        NPSN: 20532345 &bull; Website: sdnsawahan4sby.sch.id &bull; Email: sdnsawahan4@gmail.com
      </div>
    </td>
  </tr>
</table>
<div style="height: 1px; background: #000; margin-top: 2px;"></div>`;

function resetKopTemplateDefault() {
  if (confirm('Kembalikan format kop surat ke standar resmi SDN Sawahan 4?')) {
    const kopContent = document.getElementById('kopSuratTemplateContent');
    if (kopContent) {
      kopContent.innerHTML = defaultKopTemplateHtml;
    }
  }
}

// Inisialisasi awal saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
  const select = document.getElementById('selectUkuranKertas');
  if (select) {
    gantiUkuranKertas(select.value);
  }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views\internal\surat-template\form.blade.php ENDPATH**/ ?>