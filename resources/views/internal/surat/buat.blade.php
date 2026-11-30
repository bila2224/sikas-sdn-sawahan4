@extends('layouts.internal')

@section('title', (isset($surat) ? 'Edit Naskah: ' : 'Pembuatan Naskah: ') . $template->judul)

@section('content')
@php
  $currentPaperSize = old('ukuran_kertas', $surat->isi_data['ukuran_kertas'] ?? ($template->ukuran_kertas ?? 'A4'));
@endphp
<div class="space-y-4 max-w-[1600px] mx-auto pb-20">

  <!-- Breadcrumb Header -->
  <div class="flex items-center justify-between border-b border-slate-200/80 pb-3">
    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500">
      <a href="{{ route('portal.surat.pilih-template') }}" class="hover:text-primary transition-colors text-slate-400">PEMBUATAN NASKAH</a>
      <span class="text-slate-300">/</span>
      <span class="text-slate-800 font-extrabold">{{ strtoupper($template->judul) }}</span>
      @if(isset($surat))
        <span class="ml-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $surat->status === 'draft' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
          {{ strtoupper($surat->status) }}
        </span>
      @endif
    </div>
    <div class="flex items-center gap-2">
      <a href="{{ route('portal.surat.pilih-template') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 flex items-center gap-1 transition-colors">
        <span class="material-symbols-outlined text-base">arrow_back</span>
        Ganti Naskah
      </a>
      <a href="{{ route('portal.surat.index') }}" class="text-xs font-semibold text-slate-500 hover:text-primary flex items-center gap-1 transition-colors ml-3">
        <span class="material-symbols-outlined text-base">folder</span>
        Arsip Surat
      </a>
    </div>
  </div>

  @if(session('success'))
    <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
      <span class="material-symbols-outlined text-emerald-600 text-base">check_circle</span>
      {{ session('success') }}
    </div>
  @endif

  <!-- ======================================================== -->
  <!-- SECTION 1: ACCORDION "FORM" (INFORMASI DOKUMEN)          -->
  <!-- ======================================================== -->
  <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden transition-all duration-200" id="accordionFormSection">
    
    <!-- Accordion Header -->
    <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-200/70 flex items-center justify-between cursor-pointer select-none hover:bg-slate-100/60 transition-colors"
         onclick="toggleAccordionForm()">
      <div class="flex items-center gap-2.5">
        <span class="material-symbols-outlined text-primary text-xl">assignment</span>
        <h2 class="text-sm font-bold text-slate-800 tracking-tight">Form</h2>
        <span class="text-[11px] text-slate-400 font-normal ml-2">Data arsip dan metadata naskah surat dinas</span>
      </div>
      <button type="button" class="text-slate-400 hover:text-slate-600 p-1 rounded-md transition-transform" id="btnToggleFormIcon">
        <span class="material-symbols-outlined text-lg" id="iconChevronForm">expand_less</span>
      </button>
    </div>

    <!-- Accordion Content -->
    <div class="p-5 space-y-4" id="contentFormBody">
      
      <!-- Row 1: Tanggal Naskah -->
      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Naskah / Surat *</label>
        <input type="date" id="inputTglNaskah" 
               min="2000-01-01" max="{{ now()->format('Y-m-d') }}"
               value="{{ old('tgl_surat', isset($surat) && $surat->tgl_surat ? $surat->tgl_surat->format('Y-m-d') : date('Y-m-d')) }}" 
               class="w-full sm:w-72 rounded-lg border-slate-200 text-xs px-3 py-2 text-slate-800 focus:ring-primary focus:border-primary shadow-2xs">
      </div>

      <!-- Row 2: Pihak Pertama -->
      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Pihak Pertama (Penandatangan / Pihak Kesatu) *</label>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
          <select id="selectPihakPertama" onchange="handleSelectPihakPertama(this)" 
                  class="rounded-lg border-slate-200 text-xs px-3 py-2 text-slate-800 focus:ring-primary focus:border-primary shadow-2xs">
            <option value="">-- Pilih Pegawai / Guru --</option>
            @if($kepalaSekolah)
              <option value="{{ $kepalaSekolah->nama_lengkap }}|{{ $kepalaSekolah->jabatan }}" selected>
                {{ $kepalaSekolah->nama_lengkap }} ({{ $kepalaSekolah->jabatan }})
              </option>
            @endif
            @foreach($daftarGuru as $g)
              @if(!$kepalaSekolah || $g->id !== $kepalaSekolah->id)
                <option value="{{ $g->nama_lengkap }}|{{ $g->jabatan ?? 'Guru' }}">
                  {{ $g->nama_lengkap }} ({{ $g->jabatan ?? 'Guru' }})
                </option>
              @endif
            @endforeach
            <option value="CUSTOM">-- Ketik Manual --</option>
          </select>
          <input type="text" id="inputNamaPihakPertama" placeholder="Nama Lengkap Pihak Pertama" 
                 value="{{ old('pihak_pertama', $surat->isi_data['pihak_pertama'] ?? ($kepalaSekolah->nama_lengkap ?? 'Dian Nurtjahjaning Pantjawati, M.Pd')) }}"
                 class="rounded-lg border-slate-200 text-xs px-3 py-2 text-slate-800 focus:ring-primary focus:border-primary shadow-2xs">
          <input type="text" id="inputJabatanPihakPertama" placeholder="Jabatan Pihak Pertama" 
                 value="{{ $kepalaSekolah->jabatan ?? 'Kepala Sekolah' }}"
                 class="rounded-lg border-slate-200 text-xs px-3 py-2 text-slate-800 focus:ring-primary focus:border-primary shadow-2xs">
        </div>
      </div>

      <!-- Row 3: Pihak Kedua -->
      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Pihak Kedua (Penerima / Mitra / Siswa) *</label>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
          <select id="selectPihakKedua" onchange="handleSelectPihakKedua(this)"
                  class="rounded-lg border-slate-200 text-xs px-3 py-2 text-slate-800 focus:ring-primary focus:border-primary shadow-2xs">
            <option value="">-- Pilih dari Database Siswa / Guru --</option>
            <optgroup label="Siswa SDN Sawahan 4">
              @foreach($daftarSiswa as $s)
                <option value="{{ $s->nama_lengkap }}|Siswa Kelas {{ $s->kelas ? $s->kelas->tingkat . $s->kelas->rombel : '-' }}"
                        data-tipe="siswa"
                        data-id="{{ $s->id }}"
                        data-nama="{{ $s->nama_lengkap }}"
                        data-nis="{{ $s->nis }}"
                        data-nisn="{{ $s->nisn }}"
                        data-kelas="{{ $s->kelas ? $s->kelas->tingkat . $s->kelas->rombel : '-' }}"
                        data-tempat-lahir="{{ $s->tempat_lahir ?? '' }}"
                        data-tanggal-lahir="{{ $s->tanggal_lahir ? $s->tanggal_lahir->translatedFormat('d F Y') : '' }}"
                        data-ortu="{{ $s->waliMurid->first()?->nama_wali ?? '' }}"
                        data-alamat="{{ $s->alamat ?? '' }}">
                  {{ $s->nama_lengkap }} (Kelas {{ $s->kelas ? $s->kelas->tingkat . $s->kelas->rombel : '-' }} - NIS {{ $s->nis }})
                </option>
              @endforeach
            </optgroup>
            <optgroup label="Guru / Staf">
              @foreach($daftarGuru as $g)
                <option value="{{ $g->nama_lengkap }}|{{ $g->jabatan ?? 'Guru' }}">
                  {{ $g->nama_lengkap }} ({{ $g->jabatan ?? 'Guru' }})
                </option>
              @endforeach
            </optgroup>
            <option value="CUSTOM" selected>-- Ketik Manual --</option>
          </select>
          <input type="text" id="inputNamaPihakKedua" placeholder="Nama Lengkap Pihak Kedua" 
                 value="{{ old('pihak_kedua', $surat->ditujukan ?? ($surat->isi_data['pihak_kedua'] ?? 'Ahmad Fauzi')) }}"
                 class="rounded-lg border-slate-200 text-xs px-3 py-2 text-slate-800 focus:ring-primary focus:border-primary shadow-2xs">
          <input type="text" id="inputJabatanPihakKedua" placeholder="Jabatan / Keterangan Pihak Kedua" 
                 value="Ketua Komite / Siswa / Mitra"
                 class="rounded-lg border-slate-200 text-xs px-3 py-2 text-slate-800 focus:ring-primary focus:border-primary shadow-2xs">
        </div>
      </div>

      <!-- Row 4: Perihal -->
      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1">Perihal / Tentang *</label>
        <input type="text" id="inputPerihal" 
               value="{{ old('perihal', $surat->perihal ?? ($template->judul . ' - Kegiatan Sekolah')) }}"
               placeholder="cth: Serah Terima Inventaris Sekolah / Keterangan Siswa Aktif"
               class="w-full rounded-lg border-slate-200 text-xs px-3 py-2 text-slate-800 focus:ring-primary focus:border-primary shadow-2xs">
      </div>

      <!-- Row 5, 6, 7: Grid 3 Kolom (Tembusan, Konseptor, Nomor Naskah) -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Tembusan</label>
          <input type="text" id="inputTembusan" 
                 value="{{ old('tembusan', $surat->isi_data['tembusan'] ?? '1. Dinas Pendidikan Kota Surabaya, 2. Arsip Sekolah') }}"
                 placeholder="cth: 1. Dinas Pendidikan, 2. Arsip"
                 class="w-full rounded-lg border-slate-200 text-xs px-3 py-2 text-slate-800 focus:ring-primary focus:border-primary shadow-2xs">
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Konseptor</label>
          <select id="selectKonseptor" class="w-full rounded-lg border-slate-200 text-xs px-3 py-2 text-slate-800 focus:ring-primary focus:border-primary shadow-2xs">
            <option value="{{ (auth()->user()?->nama ?? 'Administrator') }} (Administrator TU)">{{ auth()->user()?->nama ?? 'Administrator' }} (Administrator / Konseptor)</option>
            @foreach($daftarGuru as $g)
              <option value="{{ $g->nama_lengkap }} ({{ $g->jabatan ?? 'Guru' }})">{{ $g->nama_lengkap }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Nomor Naskah *</label>
          <input type="text" id="inputNoNaskah" 
                 value="{{ old('no_surat', $surat->no_surat ?? $noSuratUsulan) }}"
                 class="w-full rounded-lg border-slate-200 text-xs px-3 py-2 text-slate-800 font-mono focus:ring-primary focus:border-primary shadow-2xs">
        </div>

      </div>

      <!-- Row 8: Lampiran & Ukuran Kertas Dokumen -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-1">
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1">Lampiran</label>
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-slate-400 text-lg">attach_file</span>
            <input type="text" id="inputLampiran" 
                   value="{{ old('lampiran', $surat->isi_data['lampiran'] ?? '-') }}"
                   placeholder="cth: 1 (satu) Berkas / -"
                   class="w-full rounded-lg border-slate-200 text-xs px-3 py-2 text-slate-800 focus:ring-primary focus:border-primary shadow-2xs">
          </div>
        </div>

        <div>
          <div class="flex items-center justify-between mb-1">
            <label class="block text-xs font-bold text-slate-700 flex items-center gap-1.5">
              <span class="material-symbols-outlined text-primary text-base">aspect_ratio</span>
              Ukuran Kertas Dokumen *
            </label>
            <span class="text-[10px] text-slate-500 font-mono font-medium bg-slate-100 px-2 py-0.5 rounded border border-slate-200" id="labelDimensiKertasForm">210 &times; 297 mm</span>
          </div>
          <div class="relative">
            <select id="selectPaperSizeForm" onchange="changePaperSize(this.value)"
                    class="w-full rounded-lg border-slate-200 text-xs px-3 py-2 text-slate-800 font-semibold focus:ring-primary focus:border-primary shadow-2xs">
              <option value="A4" {{ $currentPaperSize === 'A4' ? 'selected' : '' }}>A4 (210 &times; 297 mm) &mdash; Standar Nasional</option>
              <option value="F4" {{ $currentPaperSize === 'F4' ? 'selected' : '' }}>F4 / Folio (215 &times; 330 mm) &mdash; Standar Dinas & Ijazah</option>
              <option value="LETTER" {{ $currentPaperSize === 'LETTER' ? 'selected' : '' }}>Letter (216 &times; 279 mm) &mdash; Kuarto</option>
              <option value="LEGAL" {{ $currentPaperSize === 'LEGAL' ? 'selected' : '' }}>Legal (216 &times; 356 mm)</option>
            </select>
          </div>
        </div>
      </div>

    </div>
  </div>


  <!-- ======================================================== -->
  <!-- SECTION 2: ACCORDION "EDITOR" (LEMBAR KERJA DOKUMEN)     -->
  <!-- ======================================================== -->
  <div class="bg-white rounded-xl border border-slate-200 shadow-2xs overflow-hidden transition-all duration-200" id="accordionEditorSection">
    
    <!-- Accordion Header -->
    <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-200/70 flex items-center justify-between cursor-pointer select-none hover:bg-slate-100/60 transition-colors"
         onclick="toggleAccordionEditor()">
      <div class="flex items-center gap-2.5">
        <span class="material-symbols-outlined text-primary text-xl">description</span>
        <h2 class="text-sm font-bold text-slate-800 tracking-tight">Editor Naskah</h2>
        <span class="text-[11px] text-slate-400 font-normal ml-2">Ketik dan sunting naskah langsung di atas kertas A4 (WYSIWYG)</span>
      </div>
      <div class="flex items-center gap-2">
        <button type="button" class="text-slate-400 hover:text-slate-600 p-1 rounded-md transition-transform" id="btnToggleEditorIcon">
          <span class="material-symbols-outlined text-lg" id="iconChevronEditor">expand_less</span>
        </button>
      </div>
    </div>

    <!-- RIBBON TOOLBAR -->
    <div class="bg-white border-b border-slate-200 px-4 py-2 flex items-center gap-1.5 flex-wrap text-slate-700 select-none overflow-x-auto text-[11px]" id="ribbonToolbar">
      
      <!-- Undo / Redo -->
      <button type="button" onclick="formatDoc('undo')" title="Undo (Ctrl+Z)" class="toolbar-btn">
        <span class="material-symbols-outlined text-base">undo</span>
        <span>Undo</span>
      </button>
      <button type="button" onclick="formatDoc('redo')" title="Redo (Ctrl+Y)" class="toolbar-btn">
        <span class="material-symbols-outlined text-base">redo</span>
        <span>Redo</span>
      </button>

      <div class="h-6 w-px bg-slate-200 mx-1"></div>

      <!-- Image -->
      <button type="button" onclick="document.getElementById('inputInsertImage').click()" title="Sisip Gambar / Logo / Stempel" class="toolbar-btn">
        <span class="material-symbols-outlined text-base">image</span>
        <span>Image</span>
      </button>
      <input type="file" id="inputInsertImage" accept="image/*" class="hidden" onchange="handleInsertImage(this)">

      <!-- Table -->
      <button type="button" onclick="sisipTabelEditor()" title="Sisip Tabel" class="toolbar-btn">
        <span class="material-symbols-outlined text-base">table_chart</span>
        <span>Table</span>
      </button>

      <!-- Link -->
      <button type="button" onclick="sisipLinkEditor()" title="Sisip Tautan" class="toolbar-btn">
        <span class="material-symbols-outlined text-base">link</span>
        <span>Link</span>
      </button>

      <!-- Pembatas Baris -->
      <button type="button" onclick="formatDoc('insertHorizontalRule')" title="Garis Pembatas" class="toolbar-btn">
        <span class="material-symbols-outlined text-base">horizontal_rule</span>
        <span>Garis</span>
      </button>

      <div class="h-6 w-px bg-slate-200 mx-1"></div>

      <!-- Header & Footer Quick Scroll -->
      <button type="button" onclick="fokusKeKopSurat()" title="Ke Kop Surat" class="toolbar-btn">
        <span class="material-symbols-outlined text-base">vertical_align_top</span>
        <span>Header</span>
      </button>
      <button type="button" onclick="fokusKeFooter()" title="Ke Tanda Tangan" class="toolbar-btn">
        <span class="material-symbols-outlined text-base">vertical_align_bottom</span>
        <span>Footer</span>
      </button>

      <!-- Page Break -->
      <button type="button" onclick="sisipPageBreak()" title="Pemisah Halaman" class="toolbar-btn">
        <span class="material-symbols-outlined text-base">insert_page_break</span>
        <span>Break</span>
      </button>

      <!-- Clear Formatting -->
      <button type="button" onclick="formatDoc('removeFormat')" title="Bersihkan Format" class="toolbar-btn">
        <span class="material-symbols-outlined text-base">format_clear</span>
        <span>Bersihkan</span>
      </button>

      <div class="flex-1"></div>

      <!-- Fullscreen Toggle -->
      <button type="button" onclick="toggleFullscreenEditor()" title="Fokus Layar Penuh" class="toolbar-btn text-slate-500 hover:text-primary">
        <span class="material-symbols-outlined text-lg" id="iconFullscreen">fullscreen</span>
      </button>

    </div>

    <!-- MAIN WORKSPACE -->
    <div class="flex flex-col lg:flex-row min-h-[750px] bg-[#eaedf1] border-b border-slate-200 relative" id="editorContainerWrapper">
      
      <!-- LEMBAR KERJA A4 (TENGAH) -->
      <div class="flex-1 overflow-auto p-4 sm:p-8 flex justify-center items-start relative select-text" id="paperWorkspaceCanvas">
        
        <!-- Virtual Sheet of Paper (A4/F4/Letter/Legal format) -->
        <div class="w-full max-w-[794px] min-h-[1123px] bg-white rounded-xs shadow-[0_4px_25px_rgba(0,0,0,0.12),0_0_0_1px_rgba(0,0,0,0.06)] p-10 sm:p-14 relative flex flex-col justify-between transition-all duration-300 origin-top"
             id="virtualSheetA4"
             style="font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.6; color: #111;">

          <!-- Real-time Paper Dimension Badge (No-print) -->
          <div id="badgePaperSizeLive" 
               class="no-print absolute top-3 right-4 z-10 flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100/90 border border-slate-200 text-[11px] font-mono font-bold text-slate-600 shadow-2xs transition-all duration-300 select-none cursor-default"
               title="Ukuran kertas dokumen saat ini">
            <span class="material-symbols-outlined text-[13px] text-primary">aspect_ratio</span>
            <span id="badgePaperSizeLiveText">{{ $currentPaperSize }} &bull; {!! $currentPaperSize === 'F4' ? '215 &times; 330 mm' : ($currentPaperSize === 'LETTER' ? '216 &times; 279 mm' : ($currentPaperSize === 'LEGAL' ? '216 &times; 356 mm' : '210 &times; 297 mm')) !!}</span>
          </div>

          <div>
            <!-- KOP RESMI SEKOLAH (EDITABLE WYSIWYG) -->
            @php
              $kopDisimpan = $surat->isi_data['kop_html'] ?? ($template->kop_html ?? null);
            @endphp
            <div id="kopSuratArea" class="border-b-[3px] border-b-black pb-3 mb-6 relative group transition-all" style="{{ !($surat->isi_data['tampilkan_kop'] ?? true) ? 'display: none;' : '' }}">
              
              <!-- Floating Edit Helper Bar (Hidden in Print) -->
              <div class="no-print absolute -top-8 left-0 right-0 flex items-center justify-between opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity bg-slate-800 text-white text-[11px] px-3 py-1 rounded-md shadow-md z-10 select-none">
                <div class="flex items-center gap-1.5 font-semibold text-slate-200">
                  <span class="material-symbols-outlined text-sm text-sky-400">edit_note</span>
                  <span>Kop Surat (Editable &mdash; klik teks untuk mengedit langsung)</span>
                </div>
                <div class="flex items-center gap-2">
                  <button type="button" onclick="document.getElementById('inGantiLogoKop').click()" class="hover:text-sky-300 flex items-center gap-1 cursor-pointer">
                    <span class="material-symbols-outlined text-xs">image</span> Ganti Logo
                  </button>
                  <span class="text-slate-500">|</span>
                  <button type="button" onclick="resetKopSuratDefault()" class="hover:text-amber-300 flex items-center gap-1 cursor-pointer">
                    <span class="material-symbols-outlined text-xs">restart_alt</span> Reset Default
                  </button>
                </div>
              </div>
              <input type="file" id="inGantiLogoKop" accept="image/*" class="hidden" onchange="gantiLogoKop(this)">

              <!-- Content of Kop Surat (Directly Editable) -->
              <div id="kopSuratContent" contenteditable="true" spellcheck="false" 
                   class="outline-none focus:ring-1 focus:ring-sky-400/50 rounded transition-all">
                @if(!empty(trim($kopDisimpan)))
                  {!! $kopDisimpan !!}
                @else
                  <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                      <td style="width: 90px; text-align: center; vertical-align: middle;">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/9/9c/Logo_Tut_Wuri_Handayani.png" 
                             alt="Logo SDN Sawahan 4" 
                             id="imgLogoKop"
                             style="width: 75px; height: auto; display: block; margin: 0 auto;"
                             onerror="this.style.display='none'">
                      </td>
                      <td style="text-align: center; vertical-align: middle; padding-left: 8px;">
                        <div style="font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; line-height: 1.2;">PEMERINTAH KOTA SURABAYA</div>
                        <div style="font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; line-height: 1.2;">DINAS PENDIDIKAN</div>
                        <div style="font-size: 15pt; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; line-height: 1.3; color: #0288d1;">SEKOLAH DASAR NEGERI SAWAHAN IV/343</div>
                        <div style="font-size: 9.5pt; font-family: 'Arial', sans-serif; margin-top: 3px; line-height: 1.3; color: #333;">
                          JL. Kedung Anyar VII / 58 Telp. ( 031 ) 547 0382 SURABAYA 60251
                        </div>
                        <div style="font-size: 9.5pt; font-family: 'Arial', sans-serif; line-height: 1.3; color: #333;">
                          Email: sdn_sawahan4@yahoo.co.id &bull; Website: sdnsawahan4sby.sch.id
                        </div>
                      </td>
                    </tr>
                  </table>
                  <div style="height: 2px; background: #000; margin-top: 4px;"></div>
                  <div style="height: 1px; background: #000; margin-top: 1px;"></div>
                @endif
              </div>
            </div>

            <!-- AREA NASKAH WYSIWYG LANGSUNG -->
            <div id="editableDocContent" 
                 contenteditable="true" 
                 spellcheck="false"
                 class="outline-none min-h-[600px] leading-relaxed text-justify focus:ring-0"
                 style="font-size: 12pt;">
              {!! isset($surat) ? ($surat->isi_data['isi_final'] ?? '') : ($template->isi ?? '<p>Ketik naskah surat di sini...</p>') !!}
            </div>
          </div>

          <!-- FOOTER DOKUMEN (Info Layar Editor & ID Draft) -->
          <div id="footerDocSection" class="no-print mt-12 pt-4 border-t border-slate-200 text-[10px] text-slate-500 font-sans flex items-center justify-between select-none">
            <div>
              Dokumen resmi diterbitkan melalui <strong>SIKAS SDN Sawahan 4 Surabaya</strong> &bull; Tata Naskah Dinas Elektronik
            </div>
            <div class="text-right text-[9px] text-slate-400 font-mono">
              ID: {{ isset($surat) ? 'SRT-'.$surat->id : 'NEW-DRAFT' }} &bull; {{ date('d/m/Y') }}
            </div>
          </div>

        </div>

      </div>

      <!-- PANEL PROPERTI FORMAT (KANAN) -->
      <div class="w-full lg:w-[290px] bg-white border-l border-slate-200 flex flex-col shrink-0 select-none" id="sidebarFormatProperties">
        
        <!-- Tab Header -->
        <div class="flex items-center border-b border-slate-200 bg-slate-50/50">
          <button type="button" onclick="switchSidebarTab('TEXT')" id="tabBtnText"
                  class="flex-1 py-3 text-xs font-bold text-center border-b-2 border-rose-600 text-rose-600 transition-colors">
            TEXT
          </button>
          <button type="button" onclick="switchSidebarTab('PAGE')" id="tabBtnPage"
                  class="flex-1 py-3 text-xs font-bold text-center border-b-2 border-transparent text-slate-400 hover:text-slate-700 transition-colors">
            PAGE
          </button>
        </div>

        <!-- TAB CONTENT: TEXT -->
        <div class="p-4 space-y-4 overflow-y-auto max-h-[700px]" id="tabContentText">
          
          <!-- Font Family & Font Size -->
          <div class="flex items-center gap-2">
            <select id="selectFontFamily" onchange="formatDoc('fontName', this.value)" 
                    class="flex-1 rounded-md border-slate-200 text-xs px-2.5 py-1.5 text-slate-700 focus:ring-primary shadow-2xs">
              <option value="Arial">Arial</option>
              <option value="'Times New Roman', Times, serif" selected>Times New Roman</option>
              <option value="Calibri, sans-serif">Calibri</option>
              <option value="'Plus Jakarta Sans', sans-serif">Plus Jakarta Sans</option>
              <option value="Georgia, serif">Georgia</option>
              <option value="'Courier New', monospace">Courier New</option>
            </select>

            <select id="selectFontSize" onchange="changeFontSizePt(this.value)" 
                    class="w-20 rounded-md border-slate-200 text-xs px-2 py-1.5 text-slate-700 focus:ring-primary shadow-2xs">
              <option value="8">8 pt</option>
              <option value="9">9 pt</option>
              <option value="10">10 pt</option>
              <option value="11">11 pt</option>
              <option value="12" selected>12 pt</option>
              <option value="14">14 pt</option>
              <option value="16">16 pt</option>
              <option value="18">18 pt</option>
              <option value="20">20 pt</option>
              <option value="24">24 pt</option>
            </select>
          </div>

          <!-- Basic Formatting Row: B, I, U, S, X2, X2, Color, Highlight -->
          <div class="flex items-center gap-1 border border-slate-200 rounded-lg p-1 bg-slate-50/70 flex-wrap">
            <button type="button" onclick="formatDoc('bold')" title="Tebal (Bold)" class="format-btn font-bold">B</button>
            <button type="button" onclick="formatDoc('italic')" title="Miring (Italic)" class="format-btn italic">I</button>
            <button type="button" onclick="formatDoc('underline')" title="Garis Bawah (Underline)" class="format-btn underline">U</button>
            <button type="button" onclick="formatDoc('strikeThrough')" title="Coret (Strikethrough)" class="format-btn line-through">S</button>
            
            <div class="h-4 w-px bg-slate-200 mx-0.5"></div>
            
            <button type="button" onclick="formatDoc('superscript')" title="Superscript (X²)" class="format-btn text-[10px]">X²</button>
            <button type="button" onclick="formatDoc('subscript')" title="Subscript (X₂)" class="format-btn text-[10px]">X₂</button>
            
            <div class="h-4 w-px bg-slate-200 mx-0.5"></div>

            <!-- Text Color -->
            <label class="format-btn relative cursor-pointer" title="Warna Huruf">
              <span class="font-bold border-b-2 border-black leading-none">A</span>
              <input type="color" onchange="formatDoc('foreColor', this.value)" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full">
            </label>

            <!-- Highlight Color -->
            <label class="format-btn relative cursor-pointer text-amber-500" title="Warna Highlight (Stabilo)">
              <span class="material-symbols-outlined text-sm">ink_highlighter</span>
              <input type="color" value="#fef08a" onchange="formatDoc('hiliteColor', this.value)" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full">
            </label>

            <!-- Clear Format -->
            <button type="button" onclick="formatDoc('removeFormat')" title="Hapus Format" class="format-btn text-[10px]">
              Tx
            </button>
          </div>

          <!-- Paragraph Section -->
          <div class="space-y-2 pt-2 border-t border-slate-100">
            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Paragraph</div>
            
            <!-- Paragraph Style Select -->
            <select onchange="formatDoc('formatBlock', this.value)" 
                    class="w-full rounded-md border-slate-200 text-xs px-2.5 py-1.5 text-slate-700 focus:ring-primary shadow-2xs">
              <option value="p">Normal (Paragraf)</option>
              <option value="h3">Heading 1 (Judul)</option>
              <option value="h4">Heading 2 (Sub-judul)</option>
            </select>

            <!-- Alignment Buttons -->
            <div class="grid grid-cols-4 gap-1 p-1 border border-slate-200 rounded-lg bg-slate-50/70">
              <button type="button" onclick="formatDoc('justifyLeft')" title="Rata Kiri" class="format-btn">
                <span class="material-symbols-outlined text-base">format_align_left</span>
              </button>
              <button type="button" onclick="formatDoc('justifyCenter')" title="Rata Tengah" class="format-btn">
                <span class="material-symbols-outlined text-base">format_align_center</span>
              </button>
              <button type="button" onclick="formatDoc('justifyRight')" title="Rata Kanan" class="format-btn">
                <span class="material-symbols-outlined text-base">format_align_right</span>
              </button>
              <button type="button" onclick="formatDoc('justifyFull')" title="Rata Kiri-Kanan" class="format-btn">
                <span class="material-symbols-outlined text-base">format_align_justify</span>
              </button>
            </div>

            <!-- Indent & Lists Buttons -->
            <div class="grid grid-cols-4 gap-1 p-1 border border-slate-200 rounded-lg bg-slate-50/70">
              <button type="button" onclick="formatDoc('outdent')" title="Kurangi Indent" class="format-btn">
                <span class="material-symbols-outlined text-base">format_indent_decrease</span>
              </button>
              <button type="button" onclick="formatDoc('indent')" title="Tambah Indent" class="format-btn">
                <span class="material-symbols-outlined text-base">format_indent_increase</span>
              </button>
              <button type="button" onclick="formatDoc('insertOrderedList')" title="Daftar Nomor" class="format-btn">
                <span class="material-symbols-outlined text-base">format_list_numbered</span>
              </button>
              <button type="button" onclick="formatDoc('insertUnorderedList')" title="Daftar Poin" class="format-btn">
                <span class="material-symbols-outlined text-base">format_list_bulleted</span>
              </button>
            </div>
          </div>

        </div>

        <!-- TAB CONTENT: PAGE -->
        <div class="p-4 space-y-4 hidden overflow-y-auto max-h-[700px]" id="tabContentPage">
          
          @php
            $currentPaperSize = old('ukuran_kertas', $surat->isi_data['ukuran_kertas'] ?? ($template->ukuran_kertas ?? 'A4'));
          @endphp
          <!-- Ukuran Kertas Dokumen -->
          <div class="space-y-1.5">
            <div class="flex items-center justify-between">
              <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider flex items-center gap-1">
                <span class="material-symbols-outlined text-xs">aspect_ratio</span>
                Ukuran Kertas
              </label>
              <span class="text-[10px] text-slate-400 font-mono" id="labelDimensiKertasEditor">210 &times; 297 mm</span>
            </div>
            <select id="selectPaperSize" onchange="changePaperSize(this.value)"
                    class="w-full rounded-md border-slate-200 text-xs px-2.5 py-1.5 text-slate-700 font-semibold focus:ring-primary shadow-2xs">
              <option value="A4" {{ $currentPaperSize === 'A4' ? 'selected' : '' }}>A4 (210 &times; 297 mm)</option>
              <option value="F4" {{ $currentPaperSize === 'F4' ? 'selected' : '' }}>F4 / Folio (215 &times; 330 mm)</option>
              <option value="LETTER" {{ $currentPaperSize === 'LETTER' ? 'selected' : '' }}>Letter (216 &times; 279 mm)</option>
              <option value="LEGAL" {{ $currentPaperSize === 'LEGAL' ? 'selected' : '' }}>Legal (216 &times; 356 mm)</option>
            </select>
          </div>

          <div class="space-y-3 pt-2 border-t border-slate-100">
            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Margin Kertas (px)</div>
            
            <div class="grid grid-cols-2 gap-3 text-xs">
              <div>
                <label class="block text-slate-500 mb-1">Top</label>
                <input type="number" id="marginInputTop" value="40" onchange="updatePaperMargins()" 
                       class="w-full rounded-md border-slate-200 text-xs px-2.5 py-1.5">
              </div>
              <div>
                <label class="block text-slate-500 mb-1">Bottom</label>
                <input type="number" id="marginInputBottom" value="40" onchange="updatePaperMargins()" 
                       class="w-full rounded-md border-slate-200 text-xs px-2.5 py-1.5">
              </div>
              <div>
                <label class="block text-slate-500 mb-1">Left</label>
                <input type="number" id="marginInputLeft" value="50" onchange="updatePaperMargins()" 
                       class="w-full rounded-md border-slate-200 text-xs px-2.5 py-1.5">
              </div>
              <div>
                <label class="block text-slate-500 mb-1">Right</label>
                <input type="number" id="marginInputRight" value="50" onchange="updatePaperMargins()" 
                       class="w-full rounded-md border-slate-200 text-xs px-2.5 py-1.5">
              </div>
            </div>
          </div>

          <div class="pt-3 border-t border-slate-100 space-y-2.5">
            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider flex items-center justify-between">
              <span>Kop Surat (Header)</span>
              <span class="text-[9px] font-bold text-sky-600 bg-sky-50 px-1.5 py-0.5 rounded border border-sky-100">Editable</span>
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
              <input type="checkbox" id="checkToggleKopSurat" {{ ($surat->isi_data['tampilkan_kop'] ?? true) ? 'checked' : '' }} onchange="toggleTampilkanKop(this.checked)"
                     class="rounded text-primary focus:ring-primary">
              Tampilkan Kop Surat
            </label>
            <div class="flex items-center gap-2 pt-1">
              <button type="button" onclick="document.getElementById('inGantiLogoKop').click()" 
                      class="flex-1 py-1.5 px-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-md text-[11px] font-semibold transition-colors flex items-center justify-center gap-1 cursor-pointer">
                <span class="material-symbols-outlined text-xs">image</span> Ganti Logo
              </button>
              <button type="button" onclick="resetKopSuratDefault()" 
                      class="flex-1 py-1.5 px-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-md text-[11px] font-semibold transition-colors flex items-center justify-center gap-1 cursor-pointer">
                <span class="material-symbols-outlined text-xs">restart_alt</span> Reset Kop
              </button>
            </div>
            <p class="text-[10px] text-slate-400 leading-normal">
              Header surat dapat diedit langsung: klik teks instansi, nama sekolah, atau alamat di atas kertas.
            </p>
          </div>

        </div>

      </div>

    </div>

    <!-- ======================================================== -->
    <!-- BOTTOM STATUS & ACTION BAR                                -->
    <!-- ======================================================== -->
    <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs select-none">
      
      <!-- Left: Page Info & Paper Info -->
      <div class="text-slate-500 font-medium flex items-center gap-3">
        <span>Page <strong class="text-slate-800">1</strong> of 1</span>
        <span class="text-slate-300">|</span>
        <span class="text-slate-400 text-[11px]" id="docWordCount">0 kata</span>
        <span class="text-slate-300">|</span>
        <span class="text-slate-600 text-[11px] flex items-center gap-1 font-medium" id="footerPaperSizeStatus">
          <span class="material-symbols-outlined text-xs text-primary">aspect_ratio</span>
          Format: <strong class="text-slate-800 font-mono">{{ $currentPaperSize }}</strong>
        </span>
      </div>

      <!-- Center & Right: Zoom & Action Buttons -->
      <div class="flex items-center gap-3 flex-wrap">
        
        <!-- Zoom Dropdown -->
        <div class="flex items-center gap-1">
          <select id="selectZoomLevel" onchange="changeZoomLevel(this.value)" 
                  class="rounded-md border-slate-200 text-xs px-2 py-1 text-slate-700 focus:ring-primary shadow-2xs font-semibold">
            <option value="0.5">50%</option>
            <option value="0.75" selected>75%</option>
            <option value="1">100%</option>
            <option value="1.25">125%</option>
          </select>
        </div>

        <div class="h-6 w-px bg-slate-200"></div>

        <!-- ACTION BUTTONS -->
        <button type="button" onclick="handlePreviewPdf()" 
                class="px-4 py-2 bg-slate-200 text-slate-700 hover:bg-slate-300 rounded-lg font-bold text-xs shadow-2xs transition-colors flex items-center gap-1.5 cursor-pointer">
          <span class="material-symbols-outlined text-base">visibility</span>
          PREVIEW PDF
        </button>

        <button type="button" onclick="submitSimpanNaskah('draft')" id="btnSimpanDraft"
                class="px-4 py-2 bg-slate-200 text-slate-700 hover:bg-slate-300 rounded-lg font-bold text-xs shadow-2xs transition-colors flex items-center gap-1.5 cursor-pointer">
          <span class="material-symbols-outlined text-base">save_as</span>
          SIMPAN DRAFT
        </button>

        <button type="button" onclick="submitSimpanNaskah('terbit')" id="btnTerbitkan"
                class="px-5 py-2 bg-primary text-white hover:bg-primary-dark rounded-lg font-bold text-xs shadow-sm transition-colors flex items-center gap-1.5 cursor-pointer">
          <span class="material-symbols-outlined text-base">send</span>
          {{ isset($surat) ? 'SIMPAN PERUBAHAN' : 'TERBITKAN' }}
        </button>

      </div>

    </div>

  </div>

</div>

<!-- Hidden Standard Form for Backend Submission -->
<form id="hiddenSubmissionForm" method="POST" 
      action="{{ isset($surat) ? route('portal.surat.update-isi', $surat->id) : route('portal.surat.simpan') }}">
  @csrf
  @if(isset($surat))
    @method('PUT')
  @endif
  <input type="hidden" name="template_id" value="{{ $template->id ?? '' }}">
  <input type="hidden" name="siswa_id" id="submitSiswaId">
  <input type="hidden" name="no_surat" id="submitNoSurat">
  <input type="hidden" name="tgl_surat" id="submitTglSurat">
  <input type="hidden" name="perihal" id="submitPerihal">
  <input type="hidden" name="ditujukan" id="submitDitujukan">
  <input type="hidden" name="status" id="submitStatus" value="terbit">
  <input type="hidden" name="pihak_pertama" id="submitPihakPertama">
  <input type="hidden" name="pihak_kedua" id="submitPihakKedua">
  <input type="hidden" name="tembusan" id="submitTembusan">
  <input type="hidden" name="konseptor" id="submitKonseptor">
  <input type="hidden" name="kode_klasifikasi" id="submitKodeKlasifikasi">
  <input type="hidden" name="lampiran" id="submitLampiran">
  <input type="hidden" name="ukuran_kertas" id="submitUkuranKertas" value="{{ $currentPaperSize }}">
  <input type="hidden" name="kop_html" id="submitKopHtml">
  <input type="hidden" name="tampilkan_kop" id="submitTampilkanKop" value="{{ ($surat->isi_data['tampilkan_kop'] ?? true) ? '1' : '0' }}">
  <input type="hidden" name="isi" id="submitIsiHtml">
</form>

<style>
.toolbar-btn {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 5px 8px;
  border-radius: 6px;
  font-weight: 600;
  color: #475569;
  background: transparent;
  transition: all 0.15s;
  cursor: pointer;
  border: 1px solid transparent;
}
.toolbar-btn:hover {
  background: #f1f5f9;
  color: #0288d1;
  border-color: #e2e8f0;
}
.format-btn {
  width: 28px;
  height: 28px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 6px;
  font-size: 12px;
  color: #334155;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  cursor: pointer;
  transition: all 0.15s;
}
.format-btn:hover {
  background: #e0f2fe;
  color: #0288d1;
  border-color: #38bdf8;
}
#editableDocContent table {
  width: 100%;
  border-collapse: collapse;
}
#editableDocContent table td, #editableDocContent table th {
  padding: 4px 6px;
}
</style>

<script>
// ==========================================
// ACCORDION TOGGLES
// ==========================================
let isFormOpen = true;
let isEditorOpen = true;

function toggleAccordionForm() {
  isFormOpen = !isFormOpen;
  const body = document.getElementById('contentFormBody');
  const icon = document.getElementById('iconChevronForm');
  body.style.display = isFormOpen ? 'block' : 'none';
  icon.textContent = isFormOpen ? 'expand_less' : 'expand_more';
}

function toggleAccordionEditor() {
  isEditorOpen = !isEditorOpen;
  const container = document.getElementById('editorContainerWrapper');
  const toolbar = document.getElementById('ribbonToolbar');
  const icon = document.getElementById('iconChevronEditor');
  container.style.display = isEditorOpen ? 'flex' : 'none';
  toolbar.style.display = isEditorOpen ? 'flex' : 'none';
  icon.textContent = isEditorOpen ? 'expand_less' : 'expand_more';
}

// ==========================================
// RICH TEXT FORMATTING
// ==========================================
function formatDoc(command, value = null) {
  document.getElementById('editableDocContent').focus();
  document.execCommand(command, false, value);
  updateWordCount();
}

function changeFontSizePt(pt) {
  document.getElementById('editableDocContent').focus();
  const selection = window.getSelection();
  if (!selection.rangeCount) return;
  const span = document.createElement('span');
  span.style.fontSize = pt + 'pt';
  const range = selection.getRangeAt(0);
  span.appendChild(range.extractContents());
  range.insertNode(span);
}

function sisipTabelEditor() {
  const html = `<table border="1" style="width:100%; border-collapse:collapse; margin:12px 0;" cellpadding="6">
    <thead>
      <tr style="background:#f8fafc;">
        <th style="width:10%; text-align:center;">No</th>
        <th>Uraian / Deskripsi</th>
        <th style="width:25%; text-align:center;">Keterangan</th>
      </tr>
    </thead>
    <tbody>
      <tr><td style="text-align:center;">1</td><td>Contoh rincian kegiatan / barang</td><td>Lengkap</td></tr>
      <tr><td style="text-align:center;">2</td><td>Contoh rincian kegiatan / barang</td><td>Sesuai</td></tr>
    </tbody>
  </table><p><br></p>`;
  document.getElementById('editableDocContent').focus();
  document.execCommand('insertHTML', false, html);
}

function sisipLinkEditor() {
  const url = prompt('Masukkan URL tautan:', 'https://');
  if (url) formatDoc('createLink', url);
}

function sisipPageBreak() {
  document.getElementById('editableDocContent').focus();
  document.execCommand('insertHTML', false, '<div style="page-break-after: always; border-bottom: 2px dashed #cbd5e1; margin: 30px 0; text-align:center; color:#94a3b8; font-size:10px;">-- PEMISAH HALAMAN (PAGE BREAK) --</div><p><br></p>');
}

function handleInsertImage(input) {
  const file = input.files[0];
  if (!file) return;
  if (file.size > 2 * 1024 * 1024) {
    alert('Ukuran gambar maksimal 2MB.');
    input.value = '';
    return;
  }
  const reader = new FileReader();
  reader.onload = function(e) {
    document.getElementById('editableDocContent').focus();
    document.execCommand('insertHTML', false, `<img src="${e.target.result}" style="max-width:200px; height:auto; display:inline-block; margin:8px;" alt="Lampiran Gambar">`);
  };
  reader.readAsDataURL(file);
  input.value = '';
}

function fokusKeKopSurat() {
  document.getElementById('kopSuratArea').scrollIntoView({ behavior: 'smooth' });
}

function fokusKeFooter() {
  document.getElementById('footerDocSection').scrollIntoView({ behavior: 'smooth' });
}

// ==========================================
// SIDEBAR TABS (TEXT / PAGE)
// ==========================================
function switchSidebarTab(tab) {
  const tabText = document.getElementById('tabContentText');
  const tabPage = document.getElementById('tabContentPage');
  const btnText = document.getElementById('tabBtnText');
  const btnPage = document.getElementById('tabBtnPage');

  if (tab === 'TEXT') {
    tabText.classList.remove('hidden');
    tabPage.classList.add('hidden');
    btnText.className = 'flex-1 py-3 text-xs font-bold text-center border-b-2 border-rose-600 text-rose-600 transition-colors';
    btnPage.className = 'flex-1 py-3 text-xs font-bold text-center border-b-2 border-transparent text-slate-400 hover:text-slate-700 transition-colors';
  } else {
    tabPage.classList.remove('hidden');
    tabText.classList.add('hidden');
    btnPage.className = 'flex-1 py-3 text-xs font-bold text-center border-b-2 border-rose-600 text-rose-600 transition-colors';
    btnText.className = 'flex-1 py-3 text-xs font-bold text-center border-b-2 border-transparent text-slate-400 hover:text-slate-700 transition-colors';
  }
}

function updatePaperMargins() {
  const top = document.getElementById('marginInputTop').value || '40';
  const bottom = document.getElementById('marginInputBottom').value || '40';
  const left = document.getElementById('marginInputLeft').value || '50';
  const right = document.getElementById('marginInputRight').value || '50';
  const sheet = document.getElementById('virtualSheetA4');
  sheet.style.padding = `${top}px ${right}px ${bottom}px ${left}px`;
}

// ==========================================
// ZOOM LEVEL & FULLSCREEN
// ==========================================
function changeZoomLevel(val) {
  const sheet = document.getElementById('virtualSheetA4');
  sheet.style.transform = `scale(${val})`;
  sheet.style.transformOrigin = 'top center';
}

function toggleFullscreenEditor() {
  const elem = document.getElementById('accordionEditorSection');
  if (!document.fullscreenElement) {
    elem.requestFullscreen().catch(err => {
      alert(`Error fullscreen: ${err.message}`);
    });
    document.getElementById('iconFullscreen').textContent = 'fullscreen_exit';
  } else {
    document.exitFullscreen();
    document.getElementById('iconFullscreen').textContent = 'fullscreen';
  }
}

// ==========================================
// FORM DROPDOWN HELPERS
// ==========================================
function handleSelectPihakPertama(select) {
  if (select.value && select.value !== 'CUSTOM') {
    const parts = select.value.split('|');
    document.getElementById('inputNamaPihakPertama').value = parts[0] || '';
    document.getElementById('inputJabatanPihakPertama').value = parts[1] || '';
  }
}

function handleSelectPihakKedua(select) {
  if (select.value && select.value !== 'CUSTOM') {
    const parts = select.value.split('|');
    document.getElementById('inputNamaPihakKedua').value = parts[0] || '';
    document.getElementById('inputJabatanPihakKedua').value = parts[1] || '';

    const selectedOpt = select.options[select.selectedIndex];
    if (selectedOpt && selectedOpt.dataset.tipe === 'siswa') {
      const siswaId = selectedOpt.dataset.id || '';
      const inputSiswaId = document.getElementById('submitSiswaId');
      if (inputSiswaId) inputSiswaId.value = siswaId;

      // Auto-substitusi token siswa di editableDocContent jika masih berbentuk token
      const doc = document.getElementById('editableDocContent');
      if (doc) {
        let content = doc.innerHTML;
        const replacements = {
          '@{{nama_siswa}}': selectedOpt.dataset.nama || '',
          '@{{nis}}': selectedOpt.dataset.nis || '',
          '@{{nisn}}': selectedOpt.dataset.nisn || '',
          '@{{kelas}}': selectedOpt.dataset.kelas || '',
          '@{{tempat_lahir}}': selectedOpt.dataset.tempatLahir || '',
          '@{{tanggal_lahir}}': selectedOpt.dataset.tanggalLahir || '',
          '@{{nama_ortu}}': selectedOpt.dataset.ortu || '',
          '@{{alamat}}': selectedOpt.dataset.alamat || '',
        };
        for (const [key, val] of Object.entries(replacements)) {
          if (val) {
            content = content.split(key).join(val);
          }
        }
        doc.innerHTML = content;
        updateWordCount();
      }
    }
  }
}

function updateWordCount() {
  const text = document.getElementById('editableDocContent').innerText || '';
  const words = text.trim().split(/\s+/).filter(Boolean).length;
  document.getElementById('docWordCount').textContent = words + ' kata';
}

// ==========================================
// PENGATURAN UKURAN KERTAS DOKUMEN
// ==========================================
const paperConfigs = {
  'A4': { maxWidth: '794px', minHeight: '1123px', printSize: 'A4', label: '210 &times; 297 mm' },
  'F4': { maxWidth: '812px', minHeight: '1248px', printSize: '215mm 330mm', label: '215 &times; 330 mm' },
  'LETTER': { maxWidth: '816px', minHeight: '1056px', printSize: 'letter', label: '216 &times; 279 mm' },
  'LEGAL': { maxWidth: '816px', minHeight: '1346px', printSize: 'legal', label: '216 &times; 356 mm' },
};

let activePaperSize = '{{ $currentPaperSize }}';

function changePaperSize(ukuran) {
  activePaperSize = ukuran;
  const config = paperConfigs[ukuran] || paperConfigs['A4'];
  
  // 1. Sinkronisasi dropdown Form (Section 1) & Sidebar Editor (Section 2)
  const formSelect = document.getElementById('selectPaperSizeForm');
  if (formSelect && formSelect.value !== ukuran) {
    formSelect.value = ukuran;
  }
  const sidebarSelect = document.getElementById('selectPaperSize');
  if (sidebarSelect && sidebarSelect.value !== ukuran) {
    sidebarSelect.value = ukuran;
  }

  // 2. Update Label Dimensi di Form & Sidebar
  const formLabel = document.getElementById('labelDimensiKertasForm');
  if (formLabel) formLabel.innerHTML = config.label;
  const sidebarLabel = document.getElementById('labelDimensiKertasEditor');
  if (sidebarLabel) sidebarLabel.innerHTML = config.label;

  // 3. Update hidden input untuk submit naskah
  const submitInput = document.getElementById('submitUkuranKertas');
  if (submitInput) submitInput.value = ukuran;

  // 4. Update Dimensi Virtual Paper secara Real-time dengan Animasi Pulse Ring
  const sheet = document.getElementById('virtualSheetA4');
  if (sheet) {
    sheet.style.maxWidth = config.maxWidth;
    sheet.style.minHeight = config.minHeight;

    // Visual feedback ring pulse
    sheet.classList.remove('ring-4', 'ring-primary/40');
    void sheet.offsetWidth; // Force reflow
    sheet.classList.add('ring-4', 'ring-primary/40');
    setTimeout(() => {
      sheet.classList.remove('ring-4', 'ring-primary/40');
    }, 450);
  }

  // 5. Update Watermark Badge di Atas Kertas
  const badgeText = document.getElementById('badgePaperSizeLiveText');
  if (badgeText) {
    badgeText.innerHTML = `${ukuran} &bull; ${config.label}`;
  }
  const badge = document.getElementById('badgePaperSizeLive');
  if (badge) {
    badge.classList.add('bg-primary/10', 'text-primary', 'border-primary/40');
    setTimeout(() => {
      badge.classList.remove('bg-primary/10', 'text-primary', 'border-primary/40');
    }, 600);
  }

  // 6. Update Status Bar di Footer
  const statusFooter = document.getElementById('footerPaperSizeStatus');
  if (statusFooter) {
    statusFooter.innerHTML = `<span class="material-symbols-outlined text-xs text-primary">aspect_ratio</span> Format: <strong class="text-slate-800 font-mono">${ukuran}</strong> (${config.label})`;
  }
}

// ==========================================
// SUBMISSION: SIMPAN DRAFT / TERBITKAN
// ==========================================
function submitSimpanNaskah(status) {
  const form = document.getElementById('hiddenSubmissionForm');
  
  document.getElementById('submitNoSurat').value = document.getElementById('inputNoNaskah').value;
  document.getElementById('submitTglSurat').value = document.getElementById('inputTglNaskah').value;
  document.getElementById('submitPerihal').value = document.getElementById('inputPerihal').value;
  document.getElementById('submitDitujukan').value = document.getElementById('inputNamaPihakKedua').value;
  document.getElementById('submitStatus').value = status;
  document.getElementById('submitPihakPertama').value = document.getElementById('inputNamaPihakPertama').value;
  document.getElementById('submitPihakKedua').value = document.getElementById('inputNamaPihakKedua').value;
  document.getElementById('submitTembusan').value = document.getElementById('inputTembusan').value;
  document.getElementById('submitKonseptor').value = document.getElementById('selectKonseptor').value;
  document.getElementById('submitKodeKlasifikasi').value = document.getElementById('inputNoNaskah').value;
  document.getElementById('submitLampiran').value = document.getElementById('inputLampiran').value;
  document.getElementById('submitUkuranKertas').value = activePaperSize;
  const kopContent = document.getElementById('kopSuratContent');
  document.getElementById('submitKopHtml').value = kopContent ? kopContent.innerHTML : '';
  const toggleKop = document.getElementById('checkToggleKopSurat');
  document.getElementById('submitTampilkanKop').value = toggleKop && toggleKop.checked ? '1' : '0';
  document.getElementById('submitIsiHtml').value = document.getElementById('editableDocContent').innerHTML;

  if (!document.getElementById('submitNoSurat').value) {
    alert('Nomor naskah wajib diisi!');
    return;
  }
  if (!document.getElementById('submitPerihal').value) {
    alert('Perihal naskah wajib diisi!');
    return;
  }

  // Use fetch/AJAX for seamless saving
  const formData = new FormData(form);
  const btn = status === 'draft' ? document.getElementById('btnSimpanDraft') : document.getElementById('btnTerbitkan');
  const originalText = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = `<span class="material-symbols-outlined text-sm animate-spin">refresh</span> Menyimpan...`;

  fetch(form.action, {
    method: 'POST',
    body: formData,
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
      'Accept': 'application/json'
    }
  })
  .then(res => res.json())
  .then(data => {
    btn.disabled = false;
    btn.innerHTML = originalText;
    if (data.success) {
      if (status === 'draft') {
        alert('Naskah berhasil disimpan sebagai Draft!');
      } else {
        if (confirm('Naskah berhasil diterbitkan! Buka halaman cetak sekarang?')) {
          window.location.href = data.cetak_url;
        } else {
          window.location.href = data.index_url;
        }
      }
    } else {
      alert('Gagal menyimpan: ' + (data.message || 'Periksa kembali isian formulir.'));
    }
  })
  .catch(err => {
    btn.disabled = false;
    btn.innerHTML = originalText;
    form.submit();
  });
}

// ==========================================
// KOP SURAT (HEADER) FUNCTIONS
// ==========================================
function toggleTampilkanKop(show) {
  const kopArea = document.getElementById('kopSuratArea');
  if (kopArea) {
    kopArea.style.display = show ? 'block' : 'none';
  }
  const submitTampilkanKop = document.getElementById('submitTampilkanKop');
  if (submitTampilkanKop) {
    submitTampilkanKop.value = show ? '1' : '0';
  }
}

function gantiLogoKop(input) {
  const file = input.files[0];
  if (!file) return;
  if (file.size > 2 * 1024 * 1024) {
    alert('Ukuran file logo maksimal 2MB.');
    input.value = '';
    return;
  }
  const reader = new FileReader();
  reader.onload = function(e) {
    const kopImg = document.querySelector('#kopSuratContent img');
    if (kopImg) {
      kopImg.src = e.target.result;
      kopImg.style.display = 'block';
    }
  };
  reader.readAsDataURL(file);
  input.value = '';
}

const defaultKopSuratHtml = `<table style="width: 100%; border-collapse: collapse;">
  <tr>
    <td style="width: 90px; text-align: center; vertical-align: middle;">
      <img src="https://upload.wikimedia.org/wikipedia/commons/9/9c/Logo_Tut_Wuri_Handayani.png" 
           alt="Logo SDN Sawahan 4" 
           id="imgLogoKop"
           style="width: 75px; height: auto; display: block; margin: 0 auto;"
           onerror="this.style.display='none'">
    </td>
    <td style="text-align: center; vertical-align: middle; padding-left: 8px;">
      <div style="font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; line-height: 1.2;">PEMERINTAH KOTA SURABAYA</div>
      <div style="font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; line-height: 1.2;">DINAS PENDIDIKAN</div>
      <div style="font-size: 15pt; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; line-height: 1.3; color: #0288d1;">SEKOLAH DASAR NEGERI SAWAHAN IV/343</div>
      <div style="font-size: 9.5pt; font-family: 'Arial', sans-serif; margin-top: 3px; line-height: 1.3; color: #333;">
        JL. Kedung Anyar VII / 58 Telp. ( 031 ) 547 0382 SURABAYA 60251
      </div>
      <div style="font-size: 9.5pt; font-family: 'Arial', sans-serif; line-height: 1.3; color: #333;">
        Email: sdn_sawahan4@yahoo.co.id &bull; Website: sdnsawahan4sby.sch.id
      </div>
    </td>
  </tr>
</table>
<div style="height: 2px; background: #000; margin-top: 4px;"></div>
<div style="height: 1px; background: #000; margin-top: 1px;"></div>`;

function resetKopSuratDefault() {
  if (confirm('Kembalikan format kop surat ke standar resmi SDN Sawahan 4?')) {
    const kopContent = document.getElementById('kopSuratContent');
    if (kopContent) {
      kopContent.innerHTML = defaultKopSuratHtml;
    }
  }
}

function handlePreviewPdf() {
  const content = document.getElementById('virtualSheetA4').innerHTML;
  const printSize = paperConfigs[activePaperSize]?.printSize || 'A4';
  const printWindow = window.open('', '_blank');
  printWindow.document.write(`
    <!DOCTYPE html>
    <html>
    <head>
      <title>Preview PDF - ${document.getElementById('inputNoNaskah').value}</title>
      <style>
        @page { size: ${printSize}; margin: 2cm; }
        body { font-family: 'Times New Roman', serif; font-size: 12pt; line-height: 1.6; color: #000; margin: 0; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        .no-print { display: none !important; }
        @media print {
          body { padding: 0; }
          .no-print { display: none !important; }
        }
      </style>
    </head>
    <body>
      ${content}
      <script>
        window.onload = function() { window.print(); };
      <\/script>
    </body>
    </html>
  `);
  printWindow.document.close();
}

// Initial setup
document.addEventListener('DOMContentLoaded', function() {
  updateWordCount();
  changeZoomLevel(0.75);
  changePaperSize(activePaperSize);
  
  // Real-time word count when typing
  document.getElementById('editableDocContent').addEventListener('input', updateWordCount);
});
</script>
@endsection
