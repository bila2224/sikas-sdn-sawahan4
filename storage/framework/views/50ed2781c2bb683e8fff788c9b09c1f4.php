<?php $__env->startSection('title', $suratId ? 'Edit Isi Surat' : 'Buat Surat — Editor'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1 class="flex items-center gap-2"><span class="material-symbols-outlined text-primary"><?php echo e($suratId ? 'edit' : 'edit_document'); ?></span> <?php echo e($suratId ? 'Edit Isi Surat' : 'Editor Surat'); ?></h1>
      <p><?php echo e($suratId ? 'Nomor: '.$meta['no_surat'] : 'Cek & edit isi surat sebelum diarsipkan — nanti masih bisa diedit lagi kalau perlu'); ?></p>
    </div>
    <a href="<?php echo e($suratId ? route('portal.surat.cetak', $suratId) : route('portal.surat.pilih-template')); ?>" class="btn btn-ghost" style="text-decoration:none"><span class="material-symbols-outlined" style="font-size:16px;vertical-align:middle">arrow_back</span> Batal</a>
  </div>
</div>


<div class="card" style="padding:10px 16px">
  <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;border-bottom:1px solid var(--border);padding-bottom:10px;margin-bottom:10px">
    <button type="button" onclick="document.execCommand('bold')" title="Bold" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;font-weight:700;cursor:pointer">B</button>
    <button type="button" onclick="document.execCommand('italic')" title="Italic" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;font-style:italic;cursor:pointer">I</button>
    <button type="button" onclick="document.execCommand('underline')" title="Underline" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;text-decoration:underline;cursor:pointer">U</button>
    <span style="width:1px;background:var(--border);margin:2px 4px"></span>
    <button type="button" onclick="document.execCommand('justifyLeft')" title="Rata Kiri" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer;display:inline-flex;align-items:center;justify-content:center"><span class="material-symbols-outlined" style="font-size:18px">format_align_left</span></button>
    <button type="button" onclick="document.execCommand('justifyCenter')" title="Rata Tengah" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer;display:inline-flex;align-items:center;justify-content:center"><span class="material-symbols-outlined" style="font-size:18px">format_align_center</span></button>
    <button type="button" onclick="document.execCommand('justifyRight')" title="Rata Kanan" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer;display:inline-flex;align-items:center;justify-content:center"><span class="material-symbols-outlined" style="font-size:18px">format_align_right</span></button>
    <button type="button" onclick="document.execCommand('justifyFull')" title="Rata Kanan-Kiri" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer;display:inline-flex;align-items:center;justify-content:center"><span class="material-symbols-outlined" style="font-size:18px">format_align_justify</span></button>
    <span style="width:1px;background:var(--border);margin:2px 4px"></span>
    <button type="button" onclick="document.execCommand('insertOrderedList')" title="List Nomor" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer;display:inline-flex;align-items:center;justify-content:center"><span class="material-symbols-outlined" style="font-size:18px">format_list_numbered</span></button>
    <button type="button" onclick="document.execCommand('insertUnorderedList')" title="List Poin" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer;display:inline-flex;align-items:center;justify-content:center"><span class="material-symbols-outlined" style="font-size:18px">format_list_bulleted</span></button>
    <span style="width:1px;background:var(--border);margin:2px 4px"></span>
    <select onchange="if(this.value){document.execCommand('fontSize', false, this.value); this.value=''}" title="Ukuran Font" style="height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;font-size:11px;cursor:pointer">
      <option value="">Ukuran</option>
      <option value="2">Kecil</option>
      <option value="3">Normal</option>
      <option value="4">Sedang</option>
      <option value="5">Besar</option>
      <option value="6">Judul</option>
    </select>
    <span style="width:1px;background:var(--border);margin:2px 4px"></span>
    <button type="button" onclick="sisipkanTabelSurat()" title="Sisip Tabel" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer;display:inline-flex;align-items:center;justify-content:center"><span class="material-symbols-outlined" style="font-size:18px">table_chart</span></button>
    <button type="button" onclick="document.getElementById('inGambarSurat').click()" title="Sisip Gambar / Logo" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer;display:inline-flex;align-items:center;justify-content:center"><span class="material-symbols-outlined" style="font-size:18px">image</span></button>
    <input type="file" id="inGambarSurat" accept="image/*" style="display:none" onchange="sisipkanGambarSurat(this)">
    <span style="width:1px;background:var(--border);margin:2px 4px"></span>
    <button type="button" onclick="document.execCommand('undo')" title="Undo" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer;display:inline-flex;align-items:center;justify-content:center"><span class="material-symbols-outlined" style="font-size:18px">undo</span></button>
    <button type="button" onclick="document.execCommand('redo')" title="Redo" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer;display:inline-flex;align-items:center;justify-content:center"><span class="material-symbols-outlined" style="font-size:18px">redo</span></button>
    <button type="button" onclick="document.execCommand('removeFormat')" title="Bersihkan Format" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer;font-size:11px"><span class="material-symbols-outlined" style="font-size:18px">format_clear</span></button>
  </div>

  
  <div style="background:#e9edf2;padding:32px;border-radius:8px">
    <div style="background:#fff;max-width:700px;margin:0 auto;padding:40px;min-height:500px;box-shadow:0 2px 10px rgba(0,0,0,.08)">
      <div style="text-align:center;border-bottom:2px solid #000;padding-bottom:10px;margin-bottom:20px">
        <div style="font-weight:800;font-size:15px">SEKOLAH DASAR NEGERI SAWAHAN 4 SURABAYA</div>
        <div style="font-size:11px;color:#c0782e">Jl. Kedung Anyar VII/58, Kec. Sawahan, Kota Surabaya, Jawa Timur 60252 — Telp. 031-5470382</div>
        <div style="font-size:11px;color:#1a5276">Email: sdnsawahan4@gmail.com</div>
      </div>
      <div style="text-align:center;margin-bottom:20px">
        <div style="font-size:13px;font-weight:700;text-decoration:underline"><?php echo e($judulSurat); ?></div>
        <div style="font-size:12px">Nomor: <?php echo e($meta['no_surat']); ?></div>
      </div>

      <div id="editorSuratIsi" contenteditable="true" style="min-height:350px;font-size:13px;line-height:1.7;outline:none">
        <?php echo $isiAwal !== '' ? $isiAwal : '<p>Ketik isi surat di sini...</p>'; ?>

      </div>
    </div>
  </div>
</div>

<form method="POST" action="<?php echo e($suratId ? route('portal.surat.update-isi', $suratId) : route('portal.surat.simpan')); ?>"
      id="formSimpanSurat" onsubmit="document.getElementById('isiHiddenSurat').value = document.getElementById('editorSuratIsi').innerHTML">
  <?php echo csrf_field(); ?>
  <?php if($suratId): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
  <input type="hidden" name="isi" id="isiHiddenSurat">

  <?php if (! ($suratId)): ?>
    <input type="hidden" name="template_id" value="<?php echo e($meta['template_id'] ?? ''); ?>">
    <input type="hidden" name="siswa_id" value="<?php echo e($meta['siswa_id'] ?? ''); ?>">
    <input type="hidden" name="kategori" value="<?php echo e($meta['kategori'] ?? ''); ?>">
    <input type="hidden" name="no_surat" value="<?php echo e($meta['no_surat']); ?>">
    <input type="hidden" name="perihal" value="<?php echo e($meta['perihal']); ?>">
    <input type="hidden" name="ditujukan" value="<?php echo e($meta['ditujukan'] ?? ''); ?>">
    <input type="hidden" name="tgl_surat" value="<?php echo e($meta['tgl_surat']); ?>">
  <?php endif; ?>

  <div style="display:flex;gap:10px;margin-top:16px">
    <a href="<?php echo e($suratId ? route('portal.surat.cetak', $suratId) : route('portal.surat.pilih-template')); ?>" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
      <span class="material-symbols-outlined" style="font-size:18px">save</span>
      <?php echo e($suratId ? 'Simpan Perubahan' : 'Simpan ke Arsip'); ?>

    </button>
  </div>
</form>

<script>
function sisipkanTabelSurat() {
    const html = `<table style="width:100%;border-collapse:collapse;margin:10px 0" border="1">
        <tr><td style="padding:6px 10px;width:35%">Label</td><td style="padding:6px 10px">: isi</td></tr>
        <tr><td style="padding:6px 10px">Label</td><td style="padding:6px 10px">: isi</td></tr>
    </table><p><br></p>`;
    document.getElementById('editorSuratIsi').focus();
    document.execCommand('insertHTML', false, html);
}

function sisipkanGambarSurat(input) {
    const file = input.files[0];
    if (!file) return;
    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran gambar maksimal 2MB.');
        input.value = '';
        return;
    }
    const reader = new FileReader();
    reader.onload = function (e) {
        document.getElementById('editorSuratIsi').focus();
        document.execCommand('insertHTML', false, '<img src="' + e.target.result + '" style="max-width:100%;display:block;margin:10px auto">');
    };
    reader.readAsDataURL(file);
    input.value = '';
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views\internal\surat\edit-isi.blade.php ENDPATH**/ ?>