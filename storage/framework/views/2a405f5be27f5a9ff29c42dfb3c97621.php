<?php $__env->startSection('title', 'Data Prestasi Siswa'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>🏆 Data Prestasi Siswa</h1>
      <p>Kelola catatan prestasi akademik dan non-akademik siswa</p>
    </div>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px"><?php echo e(session('error')); ?></div>
<?php endif; ?>

<div style="display:flex;gap:8px;margin-bottom:16px">
  <a href="<?php echo e(route('portal.prestasi.import.form')); ?>" class="ph-tag" style="text-decoration:none">⬆️ Import Excel</a>
  <button type="button" onclick="document.getElementById('modalExportPrestasi').style.display='flex'" class="ph-tag" style="border:none;cursor:pointer">⬇️ Export Excel</button>
  <a href="<?php echo e(route('portal.prestasi.create')); ?>" class="ph-tag" style="text-decoration:none;background:var(--primary);color:#fff">+ Tambah Prestasi</a>
</div>

<div class="card">
  <form method="GET" action="<?php echo e(route('portal.prestasi.index')); ?>">
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:10px">
      <select name="kelas_id" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
        <option value="">Semua Kelas</option>
        <?php $__currentLoopData = $daftarKelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($k->id); ?>" <?php echo e(request('kelas_id') == $k->id ? 'selected' : ''); ?>>Kelas <?php echo e(\App\Models\Prestasi::keRomawi($k->tingkat)); ?> — <?php echo e($k->tingkat); ?><?php echo e($k->rombel); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
      <select name="jenis" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
        <option value="">Semua Jenis</option>
        <?php $__currentLoopData = $daftarJenis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($j); ?>" <?php echo e(request('jenis') == $j ? 'selected' : ''); ?>><?php echo e($j); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
      <select name="tingkat" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
        <option value="">Semua Tingkat</option>
        <?php $__currentLoopData = $daftarTingkat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($t); ?>" <?php echo e(request('tingkat') == $t ? 'selected' : ''); ?>><?php echo e($t); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="🔍 Cari nama siswa..." onkeyup="if(event.key==='Enter')this.form.submit()"
           style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-family:inherit;font-size:13px">
  </form>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(4,1fr)">
  <div class="stat-card" style="text-align:center;justify-content:center">
    <div><div class="sc-val"><?php echo e($totalPrestasi); ?></div><div class="sc-lbl">Total Prestasi</div></div>
  </div>
  <div class="stat-card" style="text-align:center;justify-content:center">
    <div><div class="sc-val" style="color:#c0782e"><?php echo e($totalAkademik); ?></div><div class="sc-lbl">Akademik</div></div>
  </div>
  <div class="stat-card" style="text-align:center;justify-content:center">
    <div><div class="sc-val" style="color:#1a7a4a"><?php echo e($totalNonAkademik); ?></div><div class="sc-lbl">Non-Akademik</div></div>
  </div>
  <div class="stat-card" style="text-align:center;justify-content:center">
    <div><div class="sc-val" style="color:#6a3d9a"><?php echo e($totalKabKotaKeatas); ?></div><div class="sc-lbl">Kab/Kota+</div></div>
  </div>
</div>

<div class="card">
  <table class="mini-table">
    <thead>
      <tr><th>Nama Siswa</th><th>Kelas</th><th>Lomba / Kejuaraan</th><th>Jenis</th><th>Tingkat</th><th>Peringkat</th><th>Tahun</th><th>Pembimbing</th><th>Foto</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $prestasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
          $warnaJenis = ['Akademik' => ['#fef3e2','#c0782e'], 'Non-Akademik' => ['#e8f8f0','#1a7a4a'], 'Olahraga' => ['#f3e8fd','#6a3d9a']][$p->jenis] ?? ['#eee','#666'];
          $medali = ['Juara 1' => '🥇', 'Juara 2' => '🥈', 'Juara 3' => '🥉'][$p->peringkat] ?? '🎗️';
        ?>
        <tr>
          <td><?php echo e($p->siswa->nama_lengkap ?? '-'); ?></td>
          <td><?php echo e($p->kelas ? \App\Models\Prestasi::keRomawi($p->kelas->tingkat) : '-'); ?></td>
          <td><?php echo e($p->nama_prestasi); ?></td>
          <td><span class="pill" style="background:<?php echo e($warnaJenis[0]); ?>;color:<?php echo e($warnaJenis[1]); ?>"><?php echo e($p->jenis); ?></span></td>
          <td><?php echo e($p->tingkat); ?></td>
          <td><?php echo e($medali); ?> <?php echo e($p->peringkat); ?></td>
          <td><?php echo e(optional($p->tanggal)->format('Y') ?: '-'); ?></td>
          <td><?php echo e($p->nama_pembimbing ?: '-'); ?></td>
          <td>
            <?php if(! empty($p->foto_bukti)): ?>
              <img src="<?php echo e(asset('storage/' . $p->foto_bukti[0])); ?>" style="width:28px;height:28px;border-radius:6px;object-fit:cover">
              <?php if(count($p->foto_bukti) > 1): ?><small>+<?php echo e(count($p->foto_bukti) - 1); ?></small><?php endif; ?>
            <?php else: ?>
              —
            <?php endif; ?>
          </td>
          <td>
            <a href="<?php echo e(route('portal.prestasi.edit', $p->id)); ?>" title="Edit" style="margin-right:6px;text-decoration:none">✏️</a>
            <form method="POST" action="<?php echo e(route('portal.prestasi.destroy', $p->id)); ?>" style="display:inline" onsubmit="return confirm('Hapus data prestasi ini?')">
              <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button type="submit" title="Hapus" style="background:none;border:none;cursor:pointer;padding:0">🗑️</button>
            </form>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="10" style="text-align:center;color:var(--text-muted)">Belum ada data prestasi. Klik "+ Tambah Prestasi" atau "Import Excel" untuk mulai.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>


<div id="modalExportPrestasi" style="display:none;position:fixed;inset:0;background:rgba(11,31,54,.55);z-index:999;align-items:center;justify-content:center;padding:20px">
  <div style="background:#fff;border-radius:14px;max-width:460px;width:100%;padding:28px;position:relative">
    <div style="font-size:16px;font-weight:800;margin-bottom:4px">🏆 Export Prestasi ke Excel</div>
    <p style="font-size:12px;color:var(--text-muted);margin-bottom:20px">Pilih kolom yang ingin disertakan dalam file Excel:</p>

    <form method="GET" action="<?php echo e(route('portal.prestasi.export')); ?>">
      <?php if(request('jenis')): ?><input type="hidden" name="jenis" value="<?php echo e(request('jenis')); ?>"><?php endif; ?>
      <?php if(request('tingkat')): ?><input type="hidden" name="tingkat" value="<?php echo e(request('tingkat')); ?>"><?php endif; ?>
      <?php if(request('kelas_id')): ?><input type="hidden" name="kelas_id" value="<?php echo e(request('kelas_id')); ?>"><?php endif; ?>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:20px">
        <?php $__currentLoopData = ['nama_siswa' => 'Nama Siswa', 'kelas' => 'Kelas', 'nama_lomba' => 'Nama Lomba', 'jenis' => 'Jenis Prestasi', 'tingkat' => 'Tingkat', 'peringkat' => 'Peringkat', 'tahun' => 'Tahun', 'pembimbing' => 'Pembimbing', 'keterangan' => 'Keterangan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <label style="display:flex;align-items:center;gap:8px;font-size:13px">
            <input type="checkbox" name="kolom[]" value="<?php echo e($key); ?>" <?php echo e($key !== 'keterangan' ? 'checked' : ''); ?>> <?php echo e($label); ?>

          </label>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px">
        <button type="button" onclick="document.getElementById('modalExportPrestasi').style.display='none'" style="background:#eee;color:var(--text-main);border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:600;cursor:pointer">Batal</button>
        <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700;cursor:pointer">📥 Download Excel</button>
      </div>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/prestasi/index.blade.php ENDPATH**/ ?>