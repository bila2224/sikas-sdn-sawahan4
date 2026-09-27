<?php $__env->startSection('title', isset($template) ? 'Edit Template Surat' : 'Tambah Template Surat'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1><?php echo e(isset($template) ? '✏️ Edit Template Surat' : '📄 Buat Template Baru'); ?></h1>
      <p>Susun isi surat, lalu sisipkan placeholder untuk data yang berubah-ubah</p>
    </div>
    <a href="<?php echo e(route('portal.surat-template.index')); ?>" class="ph-tag" style="text-decoration:none">← Kembali</a>
  </div>
</div>

<?php if(session('info')): ?>
  <div class="card" style="background:#e6f1fb;border:1px solid #a9cce3;color:#1a5276;padding:14px 18px;font-size:13px">ℹ️ <?php echo e(session('info')); ?></div>
<?php endif; ?>


<div class="card">
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
    <div>
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Template *</label>
      <input type="text" form="formTemplate" name="judul" id="judulTemplate" value="<?php echo e(old('judul', $template->judul ?? '')); ?>" required placeholder="cth: Surat Keterangan Siswa Aktif (Umum)"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      <?php $__errorArgs = ['judul'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div>
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Kategori Surat *</label>
      <input type="text" form="formTemplate" name="kategori" list="listKategori" value="<?php echo e(old('kategori', $template->kategori ?? '')); ?>" required placeholder="cth: Surat Keterangan Siswa Aktif"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      <datalist id="listKategori">
        <?php $__currentLoopData = $daftarKategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($kat); ?>">
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </datalist>
      <?php $__errorArgs = ['kategori'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
  </div>

  <div style="border-top:1px dashed var(--border);padding-top:16px;display:flex;align-items:center;gap:12px">
    <label for="uploadDocx" style="background:var(--primary-light);color:var(--primary);border-radius:8px;padding:9px 16px;font-size:12px;font-weight:700;cursor:pointer">📤 Upload Dokumen Word (.docx)</label>
    <input type="file" form="formTemplate" name="file_docx" id="uploadDocx" accept=".docx" style="display:none" onchange="this.form.submit()">
    <small style="color:var(--text-muted)">Isi surat akan diganti dengan isi dokumen yang diupload — bisa diedit lagi setelahnya di kertas di bawah.</small>
  </div>
</div>


<div class="card" style="padding:10px 16px">
  <div style="display:flex;gap:6px;flex-wrap:wrap;border-bottom:1px solid var(--border);padding-bottom:10px;margin-bottom:10px">
    <button type="button" onclick="document.execCommand('bold')" title="Bold" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;font-weight:700;cursor:pointer">B</button>
    <button type="button" onclick="document.execCommand('italic')" title="Italic" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;font-style:italic;cursor:pointer">I</button>
    <button type="button" onclick="document.execCommand('underline')" title="Underline" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;text-decoration:underline;cursor:pointer">U</button>
    <span style="width:1px;background:var(--border);margin:2px 4px"></span>
    <button type="button" onclick="document.execCommand('justifyLeft')" title="Rata Kiri" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer">⬅️</button>
    <button type="button" onclick="document.execCommand('justifyCenter')" title="Rata Tengah" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer">↔️</button>
    <button type="button" onclick="document.execCommand('justifyRight')" title="Rata Kanan" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer">➡️</button>
    <button type="button" onclick="document.execCommand('justifyFull')" title="Rata Kanan-Kiri" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer">☰</button>
    <span style="width:1px;background:var(--border);margin:2px 4px"></span>
    <button type="button" onclick="document.execCommand('insertOrderedList')" title="List Nomor" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer">1.</button>
    <button type="button" onclick="document.execCommand('insertUnorderedList')" title="List Poin" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer">•≡</button>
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
    <button type="button" onclick="sisipkanTabel()" title="Sisip Tabel" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer">▦</button>
    <button type="button" onclick="document.getElementById('inGambarTemplate').click()" title="Sisip Gambar / Logo" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer">🖼️</button>
    <input type="file" id="inGambarTemplate" accept="image/*" style="display:none" onchange="sisipkanGambarTemplate(this)">
    <button type="button" onclick="document.execCommand('undo')" title="Undo" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer">↺</button>
    <button type="button" onclick="document.execCommand('redo')" title="Redo" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer">↻</button>
    <button type="button" onclick="document.execCommand('removeFormat')" title="Bersihkan Format" style="width:32px;height:32px;border:1px solid var(--border);border-radius:6px;background:#fff;cursor:pointer;font-size:11px">Tx</button>
  </div>

  <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:16px">
    <?php $__currentLoopData = $token; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kode => $keterangan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <button type="button" onclick="sisipkanToken('<?php echo e($kode); ?>')" title="<?php echo e($keterangan); ?>"
              style="background:var(--primary-light);color:var(--primary);border:1px solid var(--border);border-radius:20px;padding:5px 12px;font-size:11px;font-weight:600;cursor:pointer;font-family:'Courier New',monospace">
        <?php echo e($kode); ?>

      </button>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
  <small style="color:var(--text-muted);display:block;margin-bottom:16px">Selain daftar di atas, kamu juga bisa ketik token custom sendiri, misalnya <code>{{nama_lomba}}</code> — nanti otomatis jadi kolom isian tambahan saat Buat Surat.</small>

  
  <div style="background:#e9edf2;padding:32px;border-radius:8px">
    <div style="background:#fff;max-width:700px;margin:0 auto;padding:40px;min-height:500px;box-shadow:0 2px 10px rgba(0,0,0,.08)">
      <div style="text-align:center;border-bottom:2px solid #000;padding-bottom:10px;margin-bottom:20px">
        <div style="font-weight:800;font-size:15px">SEKOLAH DASAR NEGERI SAWAHAN 4 SURABAYA</div>
        <div style="font-size:11px;color:#c0782e">Jl. Sawahan IV No. 1, Kec. Sawahan, Kota Surabaya, Jawa Timur — Telp. (031) 5345678</div>
        <div style="font-size:11px;color:#1a5276">Email: sdnsawahan4sby@gmail.com</div>
      </div>

      <div id="editorSurat" contenteditable="true" style="min-height:350px;font-size:13px;line-height:1.7;outline:none">
        <?php echo old('isi', $template->isi ?? 'Ketik isi surat di sini, lalu sisipkan placeholder dari daftar di atas kertas ini...'); ?>

      </div>
    </div>
  </div>
</div>

<form method="POST" action="<?php echo e(isset($template) ? route('portal.surat-template.update', $template->id) : route('portal.surat-template.store')); ?>" enctype="multipart/form-data" id="formTemplate" onsubmit="document.getElementById('isiHidden').value = document.getElementById('editorSurat').innerHTML">
  <?php echo csrf_field(); ?>
  <?php if(isset($template)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
  <input type="hidden" name="isi" id="isiHidden">

  <div style="display:flex;gap:10px;margin-top:16px">
    <button type="button" onclick="window.location='<?php echo e(route('portal.surat-template.index')); ?>'" style="background:#eee;color:var(--text-main);border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Batal</button>
    <a href="<?php echo e(isset($template) ? route('portal.surat-template.download', $template->id) : '#'); ?>" onclick="<?php echo e(isset($template) ? '' : 'alert(\'Simpan template dulu sebelum bisa didownload.\');return false;'); ?>"
       style="background:#2b579a;color:#fff;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">⬇️ Download .docx</a>
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">💾 Simpan Template</button>
  </div>
</form>

<script>
function sisipkanToken(token) {
    document.getElementById('editorSurat').focus();
    document.execCommand('insertText', false, token);
}

function sisipkanTabel() {
    const html = `<table style="width:100%;border-collapse:collapse;margin:10px 0" border="1">
        <tr><td style="padding:6px 10px;width:35%">Label</td><td style="padding:6px 10px">: isi</td></tr>
        <tr><td style="padding:6px 10px">Label</td><td style="padding:6px 10px">: isi</td></tr>
    </table><p><br></p>`;
    document.getElementById('editorSurat').focus();
    document.execCommand('insertHTML', false, html);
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
    reader.onload = function (e) {
        document.getElementById('editorSurat').focus();
        document.execCommand('insertHTML', false, '<img src="' + e.target.result + '" style="max-width:100%;display:block;margin:10px auto">');
    };
    reader.readAsDataURL(file);
    input.value = '';
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\sikas-sdn-sawahan4-FULL\sikas-sdn-sawahan4\resources\views/internal/surat-template/form.blade.php ENDPATH**/ ?>