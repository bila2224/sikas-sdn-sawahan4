<?php $__env->startSection('title', 'Modul Ajar Saya'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('internal.portal-guru._tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="page-header">
  <div class="ph-row"><div><h1>📚 Modul Ajar Saya</h1><p>Upload dan kelola modul ajar per mata pelajaran</p></div></div>
</div>

<div class="card">
  <div class="card-header"><h3>⬆️ Upload Modul Ajar Baru</h3></div>
  <form method="POST" action="<?php echo e(route('portal.guru.modul-ajar.store')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:14px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Mata Pelajaran</label>
        <input type="text" name="mapel" required placeholder="cth: Matematika" list="listMapel"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-family:inherit;font-size:13px">
        <datalist id="listMapel">
          <?php $__currentLoopData = $daftarMapel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($m); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </datalist>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Kelas / Semester</label>
        <div style="display:flex;gap:8px">
          <select name="kelas_id" style="flex:1;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
            <option value="">Kelas</option>
            <?php $__currentLoopData = $daftarKelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k->id); ?>"><?php echo e($k->tingkat); ?><?php echo e($k->rombel); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <select name="semester" style="flex:1;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
            <option value="Semester 1">Semester 1</option>
            <option value="Semester 2">Semester 2</option>
          </select>
        </div>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:14px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Modul</label>
        <input type="text" name="nama_modul" required placeholder="Contoh: Modul Pecahan Desimal..." style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-family:inherit;font-size:13px">
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Topik / Bab</label>
        <input type="text" name="topik_bab" placeholder="Bab 4 — Geometri..." style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-family:inherit;font-size:13px">
      </div>
    </div>

    <label for="fileModul" style="display:block;border:2px dashed var(--border);border-radius:10px;padding:28px;text-align:center;cursor:pointer;margin-bottom:14px">
      <div style="font-size:26px;margin-bottom:6px">📁</div>
      <div style="font-size:13px;font-weight:600" id="labelFileModul">Klik untuk pilih file modul ajar</div>
      <small style="color:var(--text-muted)">PDF, DOCX, PPT — Maks. 20MB</small>
    </label>
    <input type="file" name="file" id="fileModul" accept=".pdf,.doc,.docx,.ppt,.pptx" required style="display:none"
           onchange="document.getElementById('labelFileModul').textContent = this.files[0]?.name || 'Klik untuk pilih file modul ajar'">

    <div style="display:flex;gap:8px">
      <button type="submit" style="background:var(--primary-deep);color:#fff;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700;cursor:pointer">📤 Upload Modul</button>
      <button type="reset" style="background:#eee;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:600;cursor:pointer">Batal</button>
    </div>
  </form>
</div>

<div class="card">
  <div class="card-header"><h3>📄 Modul Ajar Saya (<?php echo e($modulAjar->count()); ?>)</h3></div>
  <table class="mini-table">
    <thead><tr><th>Nama Modul</th><th>Mapel</th><th>Kelas</th><th>Semester</th><th>Tgl Upload</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $modulAjar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><?php echo e($m->nama_modul); ?><?php echo e($m->topik_bab ? ' — '.$m->topik_bab : ''); ?></td>
          <td><span class="pill" style="background:var(--primary-light);color:var(--primary)"><?php echo e($m->mapel); ?></span></td>
          <td><?php echo e($m->kelas ? $m->kelas->tingkat . $m->kelas->rombel : '-'); ?></td>
          <td><?php echo e($m->semester ?: '-'); ?></td>
          <td><?php echo e($m->created_at->format('d M Y')); ?></td>
          <td>
            <a href="<?php echo e(route('portal.guru.modul-ajar.download', $m->id)); ?>" title="Download" style="margin-right:8px;text-decoration:none">⬇️</a>
            <form method="POST" action="<?php echo e(route('portal.guru.modul-ajar.destroy', $m->id)); ?>" style="display:inline" onsubmit="return confirm('Hapus modul ajar ini?')">
              <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button type="submit" style="background:none;border:none;cursor:pointer;padding:0">🗑️</button>
            </form>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" style="text-align:center;color:var(--text-muted)">Belum ada modul ajar yang diupload.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/portal-guru/modul-ajar.blade.php ENDPATH**/ ?>