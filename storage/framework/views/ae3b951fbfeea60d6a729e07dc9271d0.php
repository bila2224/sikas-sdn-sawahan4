<?php $__env->startSection('title', 'Detail Siswa'); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="page-header">
  <div class="ph-row">
    <div style="display:flex;align-items:center;gap:14px">
      <div style="width:56px;height:56px;border-radius:12px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0">
        <?php if($siswa->foto): ?>
          <img src="<?php echo e(asset('storage/' . $siswa->foto)); ?>" style="width:100%;height:100%;object-fit:cover">
        <?php else: ?>
          <span style="font-size:26px">🧒</span>
        <?php endif; ?>
      </div>
      <div>
        <h1><?php echo e($siswa->nama_lengkap); ?></h1>
        <p>NIS <?php echo e($siswa->nis); ?> · NISN <?php echo e($siswa->nisn); ?><?php echo e($siswa->nik ? ' · NIK '.$siswa->nik : ''); ?></p>
      </div>
    </div>
    <a href="<?php echo e(route('portal.siswa.edit', $siswa->id)); ?>" class="ph-tag" style="text-decoration:none">✏️ Edit Data</a>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3>📋 Data Diri</h3></div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;font-size:13px">
    <div><strong>Jenis Kelamin:</strong> <?php echo e($siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan'); ?></div>
    <div><strong>Agama:</strong> <?php echo e($siswa->agama ?: '-'); ?></div>
    <div><strong>Kelas:</strong> <?php echo e($siswa->kelas ? $siswa->kelas->tingkat . $siswa->kelas->rombel : '-'); ?></div>
    <div><strong>Tempat, Tgl Lahir:</strong> <?php echo e($siswa->tempat_lahir); ?>, <?php echo e(optional($siswa->tanggal_lahir)->translatedFormat('d F Y')); ?></div>
    <div><strong>Status:</strong> <?php echo e(\App\Http\Controllers\Internal\SiswaController::labelStatus($siswa->status)); ?></div>

    <?php if(in_array($siswa->status, ['mutasi_masuk', 'mutasi_keluar'])): ?>
      <?php if($siswa->tanggal_mutasi): ?>
        <div><strong>Tanggal Mutasi:</strong> <?php echo e($siswa->tanggal_mutasi->translatedFormat('d F Y')); ?></div>
      <?php endif; ?>
      <?php if($siswa->status === 'mutasi_masuk' && $siswa->sekolah_asal): ?>
        <div><strong>Sekolah Asal:</strong> <?php echo e($siswa->sekolah_asal); ?></div>
      <?php endif; ?>
      <?php if($siswa->status === 'mutasi_keluar' && $siswa->sekolah_tujuan): ?>
        <div><strong>Sekolah Tujuan:</strong> <?php echo e($siswa->sekolah_tujuan); ?></div>
      <?php endif; ?>
      <?php if($siswa->keterangan_mutasi): ?>
        <div style="grid-column:1/-1"><strong>Keterangan Mutasi:</strong> <?php echo e($siswa->keterangan_mutasi); ?></div>
      <?php endif; ?>
    <?php elseif($siswa->status === 'nonaktif' && $siswa->keterangan_mutasi): ?>
      <div style="grid-column:1/-1"><strong>Keterangan Tidak Aktif:</strong> <?php echo e($siswa->keterangan_mutasi); ?></div>
    <?php endif; ?>

    <div style="grid-column:1/-1"><strong>Alamat:</strong> <?php echo e($siswa->alamat); ?></div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3>👨‍👩‍👧 Wali Murid</h3></div>
  <p style="font-size:11px;color:var(--text-muted);margin:-6px 0 12px">Wali murid utama bisa juga diedit langsung dari halaman Edit Data Siswa. Di sini kamu bisa menambahkan lebih dari satu wali kalau perlu.</p>
  <table class="mini-table">
    <thead><tr><th>Nama</th><th>NIK</th><th>Hubungan</th><th>No. Telp</th><th>No. WhatsApp</th><th>Pekerjaan</th><th>Email</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $siswa->waliMurid; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><?php echo e($w->nama_wali); ?></td>
          <td><?php echo e($w->nik ?: '-'); ?></td>
          <td><?php echo e($w->hubungan); ?></td>
          <td><?php echo e($w->no_telp ?: '-'); ?></td>
          <td><?php echo e($w->no_wa ?: '-'); ?></td>
          <td><?php echo e($w->pekerjaan ?: '-'); ?></td>
          <td><?php echo e($w->email ?: '-'); ?></td>
          <td>
            <button type="button" onclick="document.getElementById('editWali<?php echo e($w->id); ?>').style.display='block'" style="color:var(--primary);font-size:12px;background:none;border:none;cursor:pointer;padding:0;margin-right:8px">Edit</button>
            <form method="POST" action="<?php echo e(route('portal.siswa.wali-murid.destroy', [$siswa->id, $w->id])); ?>" style="display:inline" onsubmit="return confirm('Hapus data wali murid ini?')">
              <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
            </form>

            <div id="editWali<?php echo e($w->id); ?>" style="display:none;margin-top:12px;padding:14px;background:var(--primary-light);border-radius:8px;text-align:left">
              <form method="POST" action="<?php echo e(route('portal.siswa.wali-murid.update', [$siswa->id, $w->id])); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px">
                  <input type="text" name="nama_wali" value="<?php echo e($w->nama_wali); ?>" placeholder="Nama Wali" required style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
                  <input type="text" name="nik" value="<?php echo e($w->nik); ?>" placeholder="NIK Wali Murid" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
                  <select name="hubungan" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
                    <?php $__currentLoopData = ['Ayah','Ibu','Wali Lain']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($h); ?>" <?php echo e($w->hubungan == $h ? 'selected' : ''); ?>><?php echo e($h); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                  <input type="text" name="no_telp" value="<?php echo e($w->no_telp); ?>" placeholder="08xxxxxxxxxx" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
                  <input type="text" name="no_wa" value="<?php echo e($w->no_wa); ?>" placeholder="08xxxxxxxxxx" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
                  <input type="text" name="pekerjaan" value="<?php echo e($w->pekerjaan); ?>" placeholder="Pekerjaan" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
                  <input type="text" name="email" value="<?php echo e($w->email); ?>" placeholder="Email (opsional)" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px;grid-column:1/-1">
                </div>
                <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:6px;padding:6px 16px;font-size:12px;font-weight:600;cursor:pointer">Simpan</button>
                <button type="button" onclick="document.getElementById('editWali<?php echo e($w->id); ?>').style.display='none'" style="background:#eee;border:none;border-radius:6px;padding:6px 16px;font-size:12px;cursor:pointer">Batal</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="8" style="text-align:center;color:var(--text-muted)">Belum ada data wali murid.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border)">
    <div style="font-size:13px;font-weight:700;margin-bottom:10px">+ Tambah Wali Murid</div>
    <form method="POST" action="<?php echo e(route('portal.siswa.wali-murid.store', $siswa->id)); ?>">
      <?php echo csrf_field(); ?>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-bottom:10px">
        <input type="text" name="nama_wali" placeholder="Nama Wali *" required style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
        <input type="text" name="nik" placeholder="NIK Wali Murid" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
        <select name="hubungan" required style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
          <option value="">- Hubungan -</option>
          <option value="Ayah">Ayah</option>
          <option value="Ibu">Ibu</option>
          <option value="Wali Lain">Wali Lain</option>
        </select>
        <input type="text" name="pekerjaan" placeholder="Pekerjaan" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
        <input type="text" name="no_telp" placeholder="08xxxxxxxxxx" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
        <input type="text" name="no_wa" placeholder="08xxxxxxxxxx" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
        <input type="text" name="email" placeholder="Email (opsional)" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
      </div>
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:6px;padding:8px 20px;font-size:12px;font-weight:600;cursor:pointer">Tambah Wali Murid</button>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/siswa_show.blade.php ENDPATH**/ ?>