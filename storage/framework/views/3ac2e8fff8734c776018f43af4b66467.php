<?php $__env->startSection('title', isset($mbr) ? 'Edit Data Penerima' : 'Tambah Data Penerima'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>+ Tambah/Edit Data Penerima MBR/GAMIS</h1>
      <p>Pilih siswa penerima bantuan, lalu lengkapi data ukuran yang diisi siswa/wali murid</p>
    </div>
    <a href="<?php echo e(route('portal.mbr.index')); ?>" class="ph-tag" style="text-decoration:none">← Kembali</a>
  </div>
</div>

<form method="POST" action="<?php echo e(isset($mbr) ? route('portal.mbr.update', $mbr->id) : route('portal.mbr.store')); ?>">
  <?php echo csrf_field(); ?>
  <?php if(isset($mbr)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

    <div class="card">
      <div class="card-header"><h3>🧑 Pilih Siswa Penerima</h3></div>

      <div style="margin-bottom:16px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Cari & Pilih Siswa *</label>
        <select name="siswa_id" required <?php echo e(isset($mbr) ? 'disabled' : ''); ?> style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">— Pilih siswa —</option>
          <?php $__currentLoopData = $daftarSiswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($s->id); ?>" <?php echo e(old('siswa_id', $mbr->siswa_id ?? '') == $s->id ? 'selected' : ''); ?>><?php echo e($s->nama_lengkap); ?> (<?php echo e($s->nis); ?>)</option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php if(isset($mbr)): ?><input type="hidden" name="siswa_id" value="<?php echo e($mbr->siswa_id); ?>"><?php endif; ?>
        <?php $__errorArgs = ['siswa_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jenis Bantuan *</label>
          <select name="jenis_bantuan" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="">Pilih...</option>
            <option value="MBR" <?php echo e(old('jenis_bantuan', $mbr->jenis_bantuan ?? '') == 'MBR' ? 'selected' : ''); ?>>MBR</option>
            <option value="GAMIS" <?php echo e(old('jenis_bantuan', $mbr->jenis_bantuan ?? '') == 'GAMIS' ? 'selected' : ''); ?>>GAMIS</option>
          </select>
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Ajaran *</label>
          <input type="text" value="<?php echo e($mbr->tahunAjaran->nama ?? optional($tahunAjaranAktif ?? null)->nama ?? '-'); ?>" disabled
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;background:#f5f5f5">
          <input type="hidden" name="tahun_ajaran_id" value="<?php echo e(old('tahun_ajaran_id', $mbr->tahun_ajaran_id ?? optional($tahunAjaranAktif ?? null)->id)); ?>">
        </div>
      </div>

      <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;border-top:1px solid var(--border);padding-top:16px">Ukuran Sepatu</div>
      <div style="margin-bottom:20px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nomor Sepatu</label>
        <input type="text" name="nomor_sepatu" value="<?php echo e(old('nomor_sepatu', $mbr->nomor_sepatu ?? '')); ?>" placeholder="Contoh: 36"
               style="width:100%;max-width:180px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      </div>

      <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;border-top:1px solid var(--border);padding-top:16px">Ukuran Baju/Atasan</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jenis Lengan</label>
          <select name="jenis_lengan" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="Lengan Panjang" <?php echo e(old('jenis_lengan', $mbr->jenis_lengan ?? 'Lengan Panjang') == 'Lengan Panjang' ? 'selected' : ''); ?>>Lengan Panjang</option>
            <option value="Lengan Pendek" <?php echo e(old('jenis_lengan', $mbr->jenis_lengan ?? '') == 'Lengan Pendek' ? 'selected' : ''); ?>>Lengan Pendek</option>
          </select>
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Ukuran Atasan</label>
          <input type="text" name="ukuran_atasan" value="<?php echo e(old('ukuran_atasan', $mbr->ukuran_atasan ?? '')); ?>" placeholder="S/M/L atau angka"
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        </div>
      </div>

      <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;border-top:1px solid var(--border);padding-top:16px">Ukuran Celana</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jenis Celana</label>
          <select name="jenis_celana" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="Celana Panjang" <?php echo e(old('jenis_celana', $mbr->jenis_celana ?? 'Celana Panjang') == 'Celana Panjang' ? 'selected' : ''); ?>>Celana Panjang</option>
            <option value="Celana Pendek" <?php echo e(old('jenis_celana', $mbr->jenis_celana ?? '') == 'Celana Pendek' ? 'selected' : ''); ?>>Celana Pendek</option>
          </select>
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Ukuran Celana (angka)</label>
          <input type="text" name="ukuran_celana" value="<?php echo e(old('ukuran_celana', $mbr->ukuran_celana ?? '')); ?>" placeholder="Contoh: 26"
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3>👕 Baju Olahraga & Atribut</h3></div>

      <div style="margin-bottom:20px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Ukuran Baju Olahraga *</label>
        <input type="text" name="ukuran_baju_olahraga" value="<?php echo e(old('ukuran_baju_olahraga', $mbr->ukuran_baju_olahraga ?? '')); ?>" placeholder="S/M/L"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      </div>

      <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;border-top:1px solid var(--border);padding-top:16px">Topi & Dasi</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Topi</label>
          <select name="topi_diperlukan" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="1" <?php echo e(old('topi_diperlukan', $mbr->topi_diperlukan ?? true) ? 'selected' : ''); ?>>Perlu</option>
            <option value="0" <?php echo e(! old('topi_diperlukan', $mbr->topi_diperlukan ?? true) ? 'selected' : ''); ?>>Tidak Perlu</option>
          </select>
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Dasi</label>
          <select name="dasi_diperlukan" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="1" <?php echo e(old('dasi_diperlukan', $mbr->dasi_diperlukan ?? true) ? 'selected' : ''); ?>>Perlu</option>
            <option value="0" <?php echo e(! old('dasi_diperlukan', $mbr->dasi_diperlukan ?? true) ? 'selected' : ''); ?>>Tidak Perlu</option>
          </select>
        </div>
      </div>

      <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;border-top:1px solid var(--border);padding-top:16px">Status Penyaluran</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Status</label>
          <select name="status_penyaluran" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="menunggu" <?php echo e(old('status_penyaluran', $mbr->status_penyaluran ?? 'menunggu') == 'menunggu' ? 'selected' : ''); ?>>Menunggu</option>
            <option value="disalurkan" <?php echo e(old('status_penyaluran', $mbr->status_penyaluran ?? '') == 'disalurkan' ? 'selected' : ''); ?>>Disalurkan</option>
          </select>
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Penyaluran</label>
          <input type="date" name="tanggal_penyaluran" value="<?php echo e(old('tanggal_penyaluran', isset($mbr->tanggal_penyaluran) ? $mbr->tanggal_penyaluran->format('Y-m-d') : '')); ?>"
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        </div>
      </div>

      <div style="margin-bottom:20px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Catatan (opsional)</label>
        <textarea name="catatan" rows="4" placeholder="Catatan tambahan terkait bantuan..."
                  style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px"><?php echo e(old('catatan', $mbr->catatan ?? '')); ?></textarea>
      </div>
    </div>
  </div>

  <div style="margin-top:20px;display:flex;justify-content:flex-end;gap:10px">
    <a href="<?php echo e(route('portal.mbr.index')); ?>" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">💾 Simpan Data Penerima</button>
  </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/mbr/form.blade.php ENDPATH**/ ?>