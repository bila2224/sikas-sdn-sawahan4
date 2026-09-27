<?php $__env->startSection('title', isset($prestasi) ? 'Edit Prestasi' : 'Tambah Prestasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1><?php echo e(isset($prestasi) ? '✏️ Edit Prestasi' : '+ Tambah Prestasi'); ?></h1>
      <p>Isi formulir data prestasi siswa</p>
    </div>
    <a href="<?php echo e(route('portal.prestasi.index')); ?>" class="ph-tag" style="text-decoration:none">← Kembali</a>
  </div>
</div>

<div class="card" style="max-width:700px">
  <form method="POST" action="<?php echo e(isset($prestasi) ? route('portal.prestasi.update', $prestasi->id) : route('portal.prestasi.store')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php if(isset($prestasi)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Siswa *</label>
        <select name="siswa_id" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">— Pilih Siswa —</option>
          <?php $__currentLoopData = $daftarSiswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($s->id); ?>" <?php echo e(old('siswa_id', $prestasi->siswa_id ?? '') == $s->id ? 'selected' : ''); ?>><?php echo e($s->nama_lengkap); ?> (<?php echo e($s->nis); ?>)</option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['siswa_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Kelas *</label>
        <select name="kelas_id" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">— Pilih Kelas —</option>
          <?php $__currentLoopData = $daftarKelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($k->id); ?>" <?php echo e(old('kelas_id', $prestasi->kelas_id ?? '') == $k->id ? 'selected' : ''); ?>>Kelas <?php echo e(\App\Models\Prestasi::keRomawi($k->tingkat)); ?> — <?php echo e($k->tingkat); ?><?php echo e($k->rombel); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <small style="color:var(--text-muted)">Kelas siswa saat meraih prestasi ini (bisa beda dari kelas sekarang).</small>
      </div>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Lomba / Kejuaraan *</label>
      <input type="text" name="nama_prestasi" value="<?php echo e(old('nama_prestasi', $prestasi->nama_prestasi ?? '')); ?>" required placeholder="cth: Olimpiade IPA Tingkat Kota"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      <?php $__errorArgs = ['nama_prestasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jenis Prestasi *</label>
        <select name="jenis" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">— Pilih Jenis —</option>
          <?php $__currentLoopData = $daftarJenis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($j); ?>" <?php echo e(old('jenis', $prestasi->jenis ?? '') == $j ? 'selected' : ''); ?>><?php echo e($j); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['jenis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tingkat *</label>
        <select name="tingkat" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">— Pilih Tingkat —</option>
          <?php $__currentLoopData = $daftarTingkat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($t); ?>" <?php echo e(old('tingkat', $prestasi->tingkat ?? '') == $t ? 'selected' : ''); ?>><?php echo e($t); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['tingkat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Peringkat *</label>
        <select name="peringkat" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">— Pilih —</option>
          <?php $__currentLoopData = $daftarPeringkat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($pr); ?>" <?php echo e(old('peringkat', $prestasi->peringkat ?? '') == $pr ? 'selected' : ''); ?>><?php echo e($pr); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['peringkat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun</label>
        <input type="number" name="tanggal_tahun_bantu" id="tanggal_tahun_bantu" value="<?php echo e(old('tanggal_tahun_bantu', isset($prestasi->tanggal) ? $prestasi->tanggal->format('Y') : date('Y'))); ?>"
               placeholder="2025" min="2000" max="2100" onchange="document.getElementById('tanggal').value = this.value + '-01-01'"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <input type="hidden" name="tanggal" id="tanggal" value="<?php echo e(old('tanggal', isset($prestasi->tanggal) ? $prestasi->tanggal->format('Y-m-d') : date('Y') . '-01-01')); ?>">
      </div>
    </div>

    <?php if(! isset($prestasi)): ?>
      <input type="hidden" name="tahun_ajaran_id" value="<?php echo e(old('tahun_ajaran_id', optional($tahunAjaranAktif)->id)); ?>">
    <?php else: ?>
      <input type="hidden" name="tahun_ajaran_id" value="<?php echo e($prestasi->tahun_ajaran_id); ?>">
    <?php endif; ?>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Pembimbing</label>
      <input type="text" name="nama_pembimbing" value="<?php echo e(old('nama_pembimbing', $prestasi->nama_pembimbing ?? '')); ?>" placeholder="Nama guru pembimbing"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
    </div>

    <div style="margin-bottom:20px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Keterangan</label>
      <textarea name="keterangan" rows="3" placeholder="Keterangan tambahan (opsional)"
                style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px"><?php echo e(old('keterangan', $prestasi->keterangan ?? '')); ?></textarea>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px">Foto Sertifikat / Bukti Prestasi <?php echo e(isset($prestasi) ? '' : '*'); ?></label>
      <small style="color:var(--text-muted);display:block;margin-bottom:8px">Minimal 1 foto, maksimal 5 foto · Format JPG/PNG · Maks. 3MB per foto</small>

      <label for="inputFoto" style="display:block;border:2px dashed var(--border);border-radius:10px;padding:32px;text-align:center;cursor:pointer">
        <div style="font-size:28px;margin-bottom:8px">📸</div>
        <div style="font-size:13px;font-weight:600">Klik untuk upload foto sertifikat</div>
        <div id="labelJumlahFoto" style="font-size:11px;color:var(--text-muted);margin-top:4px">0 / 5 foto dipilih</div>
      </label>
      <input type="file" name="foto_bukti[]" id="inputFoto" accept="image/jpeg,image/png" multiple <?php echo e(isset($prestasi) ? '' : 'required'); ?>

             style="display:none" onchange="document.getElementById('labelJumlahFoto').textContent = this.files.length + ' / 5 foto dipilih'">
      <?php $__errorArgs = ['foto_bukti'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

      <?php if(isset($prestasi) && ! empty($prestasi->foto_bukti)): ?>
        <div style="display:flex;gap:8px;margin-top:12px;flex-wrap:wrap">
          <?php $__currentLoopData = $prestasi->foto_bukti; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $foto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <img src="<?php echo e(asset('storage/' . $foto)); ?>" style="width:60px;height:60px;border-radius:8px;object-fit:cover">
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <small style="color:var(--text-muted)">Upload foto baru akan menggantikan semua foto lama.</small>
      <?php endif; ?>
    </div>

    <div style="display:flex;gap:10px">
      <a href="<?php echo e(route('portal.prestasi.index')); ?>" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">💾 Simpan Prestasi</button>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\sikas-sdn-sawahan4-FULL\sikas-sdn-sawahan4\resources\views/internal/prestasi/form.blade.php ENDPATH**/ ?>