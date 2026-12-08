@php
  $areaId = $areaId ?? 'kopSuratArea';
  $contentId = $contentId ?? 'kopSuratContent';
  $visible = $visible ?? true;
  $kopDisimpan = $kopHtml ?? null;
  $uid = preg_replace('/[^a-zA-Z0-9]/', '', $contentId);
@endphp

<div id="{{ $areaId }}" class="pb-2 mb-6 relative group transition-all" style="{{ ! $visible ? 'display: none;' : '' }}">

  <!-- Compact Floating Header Bar (Muncul saat hover / fokus / panel terbuka) -->
  <div id="kopBar_{{ $uid }}"
       class="no-print mb-2 flex flex-wrap items-center justify-between gap-2 bg-slate-800 text-white text-[11px] px-3 py-1.5 rounded-lg shadow-md select-none transition-all opacity-0 group-hover:opacity-100 focus-within:opacity-100">
    <div class="flex items-center gap-1.5 font-semibold text-slate-200">
      <iconify-icon icon="lucide:file-pen-line" class="text-sm text-sky-400"></iconify-icon>
      <span>Kop Surat <span class="hidden sm:inline font-normal text-slate-400">&mdash; klik teks untuk edit, klik gambar untuk atur posisi &amp; ukuran</span></span>
    </div>
    <div class="flex items-center gap-1.5 flex-wrap">
      <button type="button" onclick="window['kopEditor_{{ $uid }}'].togglePanel(true, 0)"
              class="px-2 py-0.5 rounded bg-slate-700 hover:bg-sky-600 text-slate-100 flex items-center gap-1 cursor-pointer transition-colors">
        <iconify-icon icon="lucide:sliders-horizontal" class="text-xs"></iconify-icon> Atur Gambar &amp; Kop
      </button>
      <button type="button" onclick="window['kopEditor_{{ $uid }}'].resetDefault()"
              class="px-2 py-0.5 rounded hover:bg-amber-600/80 text-amber-300 hover:text-white flex items-center gap-1 cursor-pointer transition-colors">
        <iconify-icon icon="lucide:rotate-ccw" class="text-xs"></iconify-icon> Reset Default
      </button>
    </div>
  </div>

  <!-- Panel Kontrol Visual Gambar & Tata Letak Kop Surat -->
  <div id="kopPanel_{{ $uid }}"
       class="no-print hidden mb-3 p-3 rounded-xl bg-slate-50 border border-slate-200 shadow-sm text-xs text-slate-700 space-y-3 select-none">

    <!-- Baris Atas Panel: Target Logo + Aksi Cepat + Tutup -->
    <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-slate-200">
      <div class="flex items-center gap-1.5">
        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mr-1">Target:</span>
        <button type="button" id="btnTargetLeft_{{ $uid }}" onclick="window['kopEditor_{{ $uid }}'].selectLogo(0)"
                class="px-2.5 py-1 rounded-md font-bold text-[11px] bg-primary text-white cursor-pointer transition-colors">
          Logo Kiri
        </button>
        <button type="button" id="btnTargetRight_{{ $uid }}" onclick="window['kopEditor_{{ $uid }}'].selectLogo(1)"
                class="px-2.5 py-1 rounded-md font-bold text-[11px] bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 cursor-pointer transition-colors">
          Logo Kanan
        </button>
        <button type="button" onclick="window['kopEditor_{{ $uid }}'].swapLogos()" title="Tukar posisi Logo Kiri & Logo Kanan"
                class="px-2 py-1 rounded-md font-semibold text-[11px] bg-white border border-slate-200 text-slate-600 hover:text-primary hover:border-primary/40 flex items-center gap-1 cursor-pointer transition-colors">
          <iconify-icon icon="lucide:arrow-left-right" class="text-sm"></iconify-icon> Tukar
        </button>
      </div>

      <div class="flex items-center gap-2">
        <button type="button" onclick="window['kopEditor_{{ $uid }}'].triggerUpload()"
                class="px-2.5 py-1 rounded-md font-bold text-[11px] bg-sky-600 hover:bg-sky-700 text-white flex items-center gap-1 cursor-pointer transition-colors">
          <iconify-icon icon="lucide:upload" class="text-sm"></iconify-icon> Ganti Gambar
        </button>
        <button type="button" onclick="window['kopEditor_{{ $uid }}'].togglePanel(false)" title="Tutup panel pengaturan kop"
                class="p-1 rounded-md text-slate-400 hover:text-slate-700 hover:bg-slate-200 cursor-pointer transition-colors">
          <iconify-icon icon="lucide:x" class="text-base"></iconify-icon>
        </button>
      </div>
    </div>

    <input type="file" id="kopFile_{{ $uid }}" accept="image/*" class="hidden" onchange="window['kopEditor_{{ $uid }}'].handleUpload(this)">

    <!-- Baris Kontrol Gambar Terpilih -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

      <!-- 1. Ukuran & Visibilitas -->
      <div class="bg-white p-2.5 rounded-lg border border-slate-200/80 space-y-2">
        <div class="flex items-center justify-between">
          <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Ukuran Logo</span>
          <span id="lblLogoSize_{{ $uid }}" class="font-mono text-[11px] font-bold text-primary">78px</span>
        </div>
        <input type="range" id="rngLogoSize_{{ $uid }}" min="36" max="130" value="78"
               oninput="window['kopEditor_{{ $uid }}'].setSize(this.value)"
               class="w-full accent-sky-600 cursor-pointer">
        <div class="flex items-center justify-between gap-2 pt-0.5">
          <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-600 cursor-pointer">
            <input type="checkbox" id="chkLogoVisible_{{ $uid }}" checked
                   onchange="window['kopEditor_{{ $uid }}'].setVisible(this.checked)"
                   class="rounded border-slate-300 text-primary focus:ring-primary">
            Tampilkan logo ini
          </label>
          <button type="button" onclick="window['kopEditor_{{ $uid }}'].equalizeSizes()"
                  class="text-[10px] font-bold text-sky-700 hover:underline cursor-pointer">
            Samakan Kiri=Kanan
          </button>
        </div>
      </div>

      <!-- 2. Posisi dalam Kolom & Lebar Kolom -->
      <div class="bg-white p-2.5 rounded-lg border border-slate-200/80 space-y-2">
        <div class="flex items-center justify-between">
          <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Perataan &amp; Lebar Kolom</span>
          <span id="lblColWidth_{{ $uid }}" class="font-mono text-[11px] font-bold text-slate-600">85px</span>
        </div>
        <div class="flex items-center gap-1.5">
          <div class="flex rounded-md border border-slate-200 overflow-hidden text-[10px] font-bold flex-1">
            <button type="button" onclick="window['kopEditor_{{ $uid }}'].setCellAlign('left')" class="flex-1 py-1 bg-white hover:bg-slate-100 cursor-pointer" title="Rata Kiri">Kiri</button>
            <button type="button" onclick="window['kopEditor_{{ $uid }}'].setCellAlign('center')" class="flex-1 py-1 bg-white hover:bg-slate-100 border-x border-slate-200 cursor-pointer" title="Rata Tengah">Tengah</button>
            <button type="button" onclick="window['kopEditor_{{ $uid }}'].setCellAlign('right')" class="flex-1 py-1 bg-white hover:bg-slate-100 cursor-pointer" title="Rata Kanan">Kanan</button>
          </div>
          <div class="flex rounded-md border border-slate-200 overflow-hidden text-[10px] font-bold flex-1">
            <button type="button" onclick="window['kopEditor_{{ $uid }}'].setCellVAlign('top')" class="flex-1 py-1 bg-white hover:bg-slate-100 cursor-pointer" title="Rata Atas">Atas</button>
            <button type="button" onclick="window['kopEditor_{{ $uid }}'].setCellVAlign('middle')" class="flex-1 py-1 bg-white hover:bg-slate-100 border-x border-slate-200 cursor-pointer" title="Rata Tengah">Tengah</button>
            <button type="button" onclick="window['kopEditor_{{ $uid }}'].setCellVAlign('bottom')" class="flex-1 py-1 bg-white hover:bg-slate-100 cursor-pointer" title="Rata Bawah">Bawah</button>
          </div>
        </div>
        <input type="range" id="rngColWidth_{{ $uid }}" min="55" max="140" value="85"
               oninput="window['kopEditor_{{ $uid }}'].setColWidth(this.value)"
               class="w-full accent-sky-600 cursor-pointer">
      </div>

      <!-- 3. Geser Posisi Bebas (Nudge X / Y) -->
      <div class="bg-white p-2.5 rounded-lg border border-slate-200/80 space-y-2">
        <div class="flex items-center justify-between">
          <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Geser Halus (X / Y)</span>
          <span id="lblOffset_{{ $uid }}" class="font-mono text-[11px] font-bold text-slate-600">0, 0 px</span>
        </div>
        <div class="flex items-center justify-between gap-1">
          <div class="flex items-center gap-1">
            <button type="button" onclick="window['kopEditor_{{ $uid }}'].nudge(-4, 0)" title="Geser Kiri"
                    class="w-7 h-7 rounded border border-slate-200 bg-slate-50 hover:bg-sky-50 hover:border-sky-300 flex items-center justify-center cursor-pointer">
              <iconify-icon icon="lucide:arrow-left" class="text-base"></iconify-icon>
            </button>
            <button type="button" onclick="window['kopEditor_{{ $uid }}'].nudge(0, -4)" title="Geser Atas"
                    class="w-7 h-7 rounded border border-slate-200 bg-slate-50 hover:bg-sky-50 hover:border-sky-300 flex items-center justify-center cursor-pointer">
              <iconify-icon icon="lucide:arrow-up" class="text-base"></iconify-icon>
            </button>
            <button type="button" onclick="window['kopEditor_{{ $uid }}'].nudge(0, 4)" title="Geser Bawah"
                    class="w-7 h-7 rounded border border-slate-200 bg-slate-50 hover:bg-sky-50 hover:border-sky-300 flex items-center justify-center cursor-pointer">
              <iconify-icon icon="lucide:arrow-down" class="text-base"></iconify-icon>
            </button>
            <button type="button" onclick="window['kopEditor_{{ $uid }}'].nudge(4, 0)" title="Geser Kanan"
                    class="w-7 h-7 rounded border border-slate-200 bg-slate-50 hover:bg-sky-50 hover:border-sky-300 flex items-center justify-center cursor-pointer">
              <iconify-icon icon="lucide:arrow-right" class="text-base"></iconify-icon>
            </button>
          </div>
          <button type="button" onclick="window['kopEditor_{{ $uid }}'].resetOffset()"
                  class="px-2 py-1 rounded border border-slate-200 text-[10px] font-bold text-slate-500 hover:text-slate-800 hover:bg-slate-100 cursor-pointer">
            0,0
          </button>
        </div>
      </div>

    </div>

    <!-- Baris Bawah Panel: Pengaturan Teks & Garis Pembatas Kop -->
    <div class="flex flex-wrap items-center justify-between gap-3 pt-1 border-t border-slate-200/80 text-[11px]">
      <div class="flex items-center gap-2">
        <span class="font-bold text-slate-500 text-[10px] uppercase tracking-wider">Teks Kop:</span>
        <div class="inline-flex rounded-md border border-slate-200 bg-white overflow-hidden">
          <button type="button" onclick="window['kopEditor_{{ $uid }}'].setTextAlign('left')" class="px-2 py-0.5 hover:bg-slate-100 cursor-pointer font-semibold">Kiri</button>
          <button type="button" onclick="window['kopEditor_{{ $uid }}'].setTextAlign('center')" class="px-2 py-0.5 hover:bg-slate-100 border-x border-slate-200 cursor-pointer font-semibold">Tengah</button>
          <button type="button" onclick="window['kopEditor_{{ $uid }}'].setTextAlign('right')" class="px-2 py-0.5 hover:bg-slate-100 cursor-pointer font-semibold">Kanan</button>
        </div>
      </div>

      <div class="flex items-center gap-2">
        <span class="font-bold text-slate-500 text-[10px] uppercase tracking-wider">Garis Bawah:</span>
        <select id="selDivider_{{ $uid }}" onchange="window['kopEditor_{{ $uid }}'].setDividerStyle(this.value)"
                class="rounded-md border-slate-200 text-[11px] py-0.5 px-2 bg-white font-semibold focus:ring-primary">
          <option value="double">Garis Ganda Resmi</option>
          <option value="single">Garis Tunggal</option>
          <option value="none">Tanpa Garis</option>
        </select>
      </div>
    </div>

  </div>

  <!-- Content of Kop Surat (Directly Editable) -->
  <div id="{{ $contentId }}" contenteditable="true" spellcheck="false" 
       class="kop-editable-content outline-none focus:ring-1 focus:ring-sky-400/50 rounded transition-all">
    @if(!empty(trim($kopDisimpan)))
      {!! $kopDisimpan !!}
    @else
      <table style="width: 100%; border-collapse: collapse;">
        <tr>
          <td style="width: 85px; text-align: center; vertical-align: middle;">
            <img src="/images/kop-logo-surabaya.png?v=2" 
                 alt="Logo Pemerintah Kota Surabaya" 
                 style="height: 78px; width: auto; object-fit: contain; display: inline-block;">
          </td>
          <td style="text-align: center; vertical-align: middle; padding: 0 8px;">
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
          <td style="width: 85px; text-align: center; vertical-align: middle;">
            <img src="/images/kop-logo-sekolah.png?v=2" 
                 alt="Logo SDN Sawahan IV/343" 
                 style="height: 78px; width: auto; object-fit: contain; display: inline-block;">
          </td>
        </tr>
      </table>
      <div class="kop-divider" style="height: 2px; background: #000; margin-top: 6px;"></div>
      <div class="kop-divider" style="height: 1px; background: #000; margin-top: 2px;"></div>
    @endif
  </div>
</div>

@once
<style>
  .kop-img-selected {
    outline: 2px dashed #0284c7 !important;
    outline-offset: 3px;
    border-radius: 4px;
    cursor: pointer;
  }
  .kop-editable-content img {
    cursor: pointer;
    transition: outline 0.15s;
  }
  @media print {
    .kop-img-selected {
      outline: none !important;
    }
  }
</style>
<script>
window.KopSuratEditor = class KopSuratEditor {
  constructor(uid, contentId) {
    this.uid = uid;
    this.contentId = contentId;
    this.selectedIdx = 0;
    this.defaultHtml = `<table style="width: 100%; border-collapse: collapse;">
  <tr>
    <td style="width: 85px; text-align: center; vertical-align: middle;">
      <img src="/images/kop-logo-surabaya.png?v=2" 
           alt="Logo Pemerintah Kota Surabaya" 
           style="height: 78px; width: auto; object-fit: contain; display: inline-block;">
    </td>
    <td style="text-align: center; vertical-align: middle; padding: 0 8px;">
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
    <td style="width: 85px; text-align: center; vertical-align: middle;">
      <img src="/images/kop-logo-sekolah.png?v=2" 
           alt="Logo SDN Sawahan IV/343" 
           style="height: 78px; width: auto; object-fit: contain; display: inline-block;">
    </td>
  </tr>
</table>
<div class="kop-divider" style="height: 2px; background: #000; margin-top: 6px;"></div>
<div class="kop-divider" style="height: 1px; background: #000; margin-top: 2px;"></div>`;

    this.initEvents();
  }

  getContentEl() {
    return document.getElementById(this.contentId);
  }

  getPanelEl() {
    return document.getElementById('kopPanel_' + this.uid);
  }

  getBarEl() {
    return document.getElementById('kopBar_' + this.uid);
  }

  getImages() {
    const el = this.getContentEl();
    return el ? Array.from(el.querySelectorAll('img')) : [];
  }

  getSelectedImg() {
    const imgs = this.getImages();
    return imgs[this.selectedIdx] || null;
  }

  getSelectedCell() {
    const img = this.getSelectedImg();
    return img ? img.closest('td') : null;
  }

  initEvents() {
    const content = this.getContentEl();
    if (!content) return;

    content.addEventListener('click', (e) => {
      if (e.target && e.target.tagName === 'IMG') {
        const imgs = this.getImages();
        const idx = imgs.indexOf(e.target);
        if (idx !== -1) {
          this.togglePanel(true, idx);
        }
      }
    });
  }

  togglePanel(show, selectIdx = null) {
    const panel = this.getPanelEl();
    const bar = this.getBarEl();
    if (!panel) return;

    if (show) {
      panel.classList.remove('hidden');
      if (bar) bar.classList.add('!opacity-100');
      this.selectLogo(selectIdx !== null ? selectIdx : this.selectedIdx);
    } else {
      panel.classList.add('hidden');
      if (bar) bar.classList.remove('!opacity-100');
      this.clearHighlight();
    }
  }

  clearHighlight() {
    this.getImages().forEach(img => img.classList.remove('kop-img-selected'));
  }

  selectLogo(idx) {
    this.selectedIdx = idx;
    const imgs = this.getImages();
    this.clearHighlight();

    const btnL = document.getElementById('btnTargetLeft_' + this.uid);
    const btnR = document.getElementById('btnTargetRight_' + this.uid);
    if (btnL && btnR) {
      btnL.className = idx === 0
        ? 'px-2.5 py-1 rounded-md font-bold text-[11px] bg-primary text-white cursor-pointer transition-colors'
        : 'px-2.5 py-1 rounded-md font-bold text-[11px] bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 cursor-pointer transition-colors';
      btnR.className = idx === 1
        ? 'px-2.5 py-1 rounded-md font-bold text-[11px] bg-primary text-white cursor-pointer transition-colors'
        : 'px-2.5 py-1 rounded-md font-bold text-[11px] bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 cursor-pointer transition-colors';
    }

    const img = imgs[idx];
    if (img) {
      img.classList.add('kop-img-selected');
      this.syncControlsFromElement(img);
    }
  }

  syncControlsFromElement(img) {
    const cell = img.closest('td');
    const h = parseInt(img.style.height) || img.offsetHeight || 78;
    const rngSize = document.getElementById('rngLogoSize_' + this.uid);
    const lblSize = document.getElementById('lblLogoSize_' + this.uid);
    if (rngSize) rngSize.value = Math.min(130, Math.max(36, h));
    if (lblSize) lblSize.textContent = h + 'px';

    const chkVis = document.getElementById('chkLogoVisible_' + this.uid);
    if (chkVis) chkVis.checked = img.style.display !== 'none';

    if (cell) {
      const cw = parseInt(cell.style.width) || cell.offsetWidth || 85;
      const rngCol = document.getElementById('rngColWidth_' + this.uid);
      const lblCol = document.getElementById('lblColWidth_' + this.uid);
      if (rngCol) rngCol.value = Math.min(140, Math.max(55, cw));
      if (lblCol) lblCol.textContent = cw + 'px';
    }

    const ox = parseInt(img.style.left) || 0;
    const oy = parseInt(img.style.top) || 0;
    const lblOff = document.getElementById('lblOffset_' + this.uid);
    if (lblOff) lblOff.textContent = `${ox}, ${oy} px`;
  }

  setSize(px) {
    const img = this.getSelectedImg();
    if (!img) return;
    img.style.height = px + 'px';
    img.style.width = 'auto';
    img.style.objectFit = 'contain';
    const lbl = document.getElementById('lblLogoSize_' + this.uid);
    if (lbl) lbl.textContent = px + 'px';
  }

  equalizeSizes() {
    const imgs = this.getImages();
    const cur = this.getSelectedImg();
    const targetH = cur ? (parseInt(cur.style.height) || 78) : 78;
    imgs.forEach(im => {
      im.style.height = targetH + 'px';
      im.style.width = 'auto';
      im.style.objectFit = 'contain';
    });
    const lbl = document.getElementById('lblLogoSize_' + this.uid);
    if (lbl) lbl.textContent = targetH + 'px';
  }

  setVisible(show) {
    const img = this.getSelectedImg();
    if (!img) return;
    img.style.display = show ? 'inline-block' : 'none';
  }

  setCellAlign(align) {
    const img = this.getSelectedImg();
    const cell = this.getSelectedCell();
    if (!cell || !img) return;
    img.style.display = img.style.display === 'none' ? 'none' : 'inline-block';
    img.style.margin = '0';
    cell.style.textAlign = align;
  }

  setCellVAlign(valign) {
    const cell = this.getSelectedCell();
    if (cell) cell.style.verticalAlign = valign;
  }

  setColWidth(px) {
    const cell = this.getSelectedCell();
    if (!cell) return;
    cell.style.width = px + 'px';
    const lbl = document.getElementById('lblColWidth_' + this.uid);
    if (lbl) lbl.textContent = px + 'px';
  }

  nudge(dx, dy) {
    const img = this.getSelectedImg();
    if (!img) return;
    img.style.position = 'relative';
    const curX = parseInt(img.style.left) || 0;
    const curY = parseInt(img.style.top) || 0;
    const newX = curX + dx;
    const newY = curY + dy;
    img.style.left = newX + 'px';
    img.style.top = newY + 'px';
    const lbl = document.getElementById('lblOffset_' + this.uid);
    if (lbl) lbl.textContent = `${newX}, ${newY} px`;
  }

  resetOffset() {
    const img = this.getSelectedImg();
    if (!img) return;
    img.style.left = '0px';
    img.style.top = '0px';
    const lbl = document.getElementById('lblOffset_' + this.uid);
    if (lbl) lbl.textContent = '0, 0 px';
  }

  swapLogos() {
    const imgs = this.getImages();
    if (imgs.length < 2) return;
    const src0 = imgs[0].src;
    const alt0 = imgs[0].alt;
    imgs[0].src = imgs[1].src;
    imgs[0].alt = imgs[1].alt;
    imgs[1].src = src0;
    imgs[1].alt = alt0;
  }

  setTextAlign(align) {
    const el = this.getContentEl();
    if (!el) return;
    const tds = el.querySelectorAll('td');
    // Kolom tengah adalah td yang tidak punya img langsung (atau td index 1 pada 3-kolom)
    tds.forEach(td => {
      if (!td.querySelector('img')) {
        td.style.textAlign = align;
      }
    });
  }

  setDividerStyle(mode) {
    const el = this.getContentEl();
    if (!el) return;
    // Hapus divider lama (div dengan background #000 atau class kop-divider)
    el.querySelectorAll('.kop-divider, div[style*="background: #000"], div[style*="background:#000"], div[style*="background: rgb(0, 0, 0)"]').forEach(d => {
      if (!d.textContent.trim()) d.remove();
    });
    if (mode === 'double') {
      el.insertAdjacentHTML('beforeend', '<div class="kop-divider" style="height: 2px; background: #000; margin-top: 6px;"></div><div class="kop-divider" style="height: 1px; background: #000; margin-top: 2px;"></div>');
    } else if (mode === 'single') {
      el.insertAdjacentHTML('beforeend', '<div class="kop-divider" style="height: 2px; background: #000; margin-top: 6px;"></div>');
    }
  }

  triggerUpload() {
    const input = document.getElementById('kopFile_' + this.uid);
    if (input) input.click();
  }

  handleUpload(input) {
    const file = input.files[0];
    if (!file) return;
    if (file.size > 2 * 1024 * 1024) {
      alert('Ukuran file logo maksimal 2MB.');
      input.value = '';
      return;
    }
    const reader = new FileReader();
    reader.onload = (e) => {
      const img = this.getSelectedImg() || this.getImages()[0];
      if (img) {
        img.src = e.target.result;
        img.style.display = 'inline-block';
        this.syncControlsFromElement(img);
      }
    };
    reader.readAsDataURL(file);
    input.value = '';
  }

  resetDefault() {
    if (confirm('Kembalikan format kop surat ke standar resmi SDN Sawahan IV/343?')) {
      const el = this.getContentEl();
      if (el) {
        el.innerHTML = this.defaultHtml;
        this.selectLogo(0);
        const selDiv = document.getElementById('selDivider_' + this.uid);
        if (selDiv) selDiv.value = 'double';
      }
    }
  }

  getCleanHtml() {
    const el = this.getContentEl();
    if (!el) return '';
    const clone = el.cloneNode(true);
    clone.querySelectorAll('.kop-img-selected').forEach(node => {
      node.classList.remove('kop-img-selected');
    });
    return clone.innerHTML;
  }
};
</script>
@endonce

<script>
document.addEventListener('DOMContentLoaded', function() {
  window['kopEditor_{{ $uid }}'] = new window.KopSuratEditor('{{ $uid }}', '{{ $contentId }}');
});
</script>
