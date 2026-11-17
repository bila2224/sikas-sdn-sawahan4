<?php $__env->startSection('title', 'Data Siswa GAMIS'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>🎁 Data Siswa GAMIS</h1>
      <p>Daftar siswa penerima bantuan seragam & perlengkapan sekolah (Keluarga Miskin - GAMIS) SDN Sawahan 4</p>
    </div>
    <div style="display:flex;gap:8px">
      <span class="ph-tag">📅 Tahun Ajaran <?php echo e($tahunAjaranAktif->nama ?? '-'); ?></span>
      <a href="<?php echo e(route('portal.mbr.export', request()->query())); ?>" class="ph-tag" style="text-decoration:none">⬇️ Export Spreadsheet</a>
      <a href="<?php echo e(route('portal.mbr.create')); ?>" class="ph-tag" style="text-decoration:none;background:var(--primary);color:#fff">+ Tambah Siswa GAMIS</a>
    </div>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="sc-icon" style="background:#f3e8fd;color:#6a3d9a">🎁</div>
    <div>
      <div class="sc-val"><?php echo e($totalPenerima); ?></div>
      <div class="sc-lbl">Total Siswa GAMIS</div>
      <small style="color:var(--text-muted)">Tahun Ajaran <?php echo e($tahunAjaranAktif->nama ?? '-'); ?></small>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#e8f8f0;">✅</div>
    <div>
      <div class="sc-val"><?php echo e($totalUkuranLengkap); ?></div>
      <div class="sc-lbl">Ukuran Sudah Lengkap</div>
      <small style="color:#c0392b"><?php echo e($totalUkuranKosong); ?> belum lengkap</small>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fef3e2;">📦</div>
    <div>
      <div class="sc-val"><?php echo e($totalDisalurkan); ?></div>
      <div class="sc-lbl">Bantuan Disalurkan</div>
      <small style="color:var(--text-muted)"><?php echo e($totalPenerima - $totalDisalurkan); ?> menunggu penyaluran</small>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fde8e8;">⚠️</div>
    <div>
      <div class="sc-val"><?php echo e($totalUkuranKosong); ?></div>
      <div class="sc-lbl">Ukuran Belum Lengkap</div>
      <small style="color:#c0392b">Perlu dilengkapi guru/wali</small>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3>📋 Daftar Siswa Penerima Bantuan GAMIS</h3></div>

  <form method="GET" action="<?php echo e(route('portal.mbr.index')); ?>" style="margin-bottom:16px">
    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="🔍 Cari nama atau NIS siswa GAMIS..."
           style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px;margin-bottom:10px">
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px">
      <select name="kelas_id" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Semua Kelas (1A–6F)</option>
        <?php $__currentLoopData = range(1, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php $kelasTingkat = $daftarKelas->where('tingkat', $t); ?>
          <?php if($kelasTingkat->isNotEmpty()): ?>
            <optgroup label="── Tingkat Kelas <?php echo e($t); ?> ──">
              <?php $__currentLoopData = $kelasTingkat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($k->id); ?>" <?php echo e(request('kelas_id') == $k->id ? 'selected' : ''); ?>>
                  Kelas <?php echo e($k->tingkat); ?><?php echo e($k->rombel); ?>

                </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </optgroup>
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
      <select name="jenis_bantuan" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Semua Kategori</option>
        <option value="GAMIS" <?php echo e(request('jenis_bantuan') == 'GAMIS' ? 'selected' : ''); ?>>GAMIS</option>
        <option value="MBR" <?php echo e(request('jenis_bantuan') == 'MBR' ? 'selected' : ''); ?>>MBR (Lama)</option>
      </select>
      <select name="status_ukuran" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Status Ukuran</option>
        <option value="lengkap" <?php echo e(request('status_ukuran') == 'lengkap' ? 'selected' : ''); ?>>Lengkap</option>
        <option value="belum" <?php echo e(request('status_ukuran') == 'belum' ? 'selected' : ''); ?>>Belum Lengkap</option>
      </select>
      <select name="status_penyaluran" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Status Penyaluran</option>
        <option value="menunggu" <?php echo e(request('status_penyaluran') == 'menunggu' ? 'selected' : ''); ?>>Menunggu</option>
        <option value="disalurkan" <?php echo e(request('status_penyaluran') == 'disalurkan' ? 'selected' : ''); ?>>Disalurkan</option>
      </select>
    </div>
  </form>

  <table class="mini-table">
    <thead>
      <tr>
        <th>Nama Siswa</th><th>Kelas</th><th>Kategori</th><th>No. Sepatu</th>
        <th>Atasan</th><th>Celana</th><th>Baju Olahraga</th><th>Topi/Dasi</th><th>Status</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $mbr; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td>
            <div style="font-weight:700"><?php echo e($m->siswa->nama_lengkap ?? '-'); ?></div>
            <small style="color:var(--text-muted)">NIS: <?php echo e($m->siswa->nis ?? '-'); ?></small>
          </td>
          <td>
            <span class="pill" style="background:#eef4ff;color:#0b4d8c;font-weight:700">
              <?php echo e($m->siswa && $m->siswa->kelas ? 'Kelas ' . $m->siswa->kelas->tingkat . $m->siswa->kelas->rombel : '-'); ?>

            </span>
          </td>
          <td><span class="pill" style="background:#f3e8fd;color:#6a3d9a;font-weight:700"><?php echo e($m->jenis_bantuan ?: 'GAMIS'); ?></span></td>
          <td><?php echo e($m->nomor_sepatu ?: '-'); ?></td>
          <td>
            <?php echo e($m->jenis_lengan ?: '-'); ?><br>
            <small style="color:var(--text-muted)">Ukuran <?php echo e($m->ukuran_atasan ?: '-'); ?></small>
          </td>
          <td>
            <?php echo e($m->jenis_celana ?: '-'); ?><br>
            <small style="color:var(--text-muted)">Ukuran <?php echo e($m->ukuran_celana ?: '-'); ?></small>
          </td>
          <td><?php echo e($m->ukuran_baju_olahraga ?: '-'); ?></td>
          <td style="text-align:center"><?php echo e(($m->topi_diperlukan || $m->dasi_diperlukan) ? '✅' : '-'); ?></td>
          <td>
            <?php if($m->ukuranLengkap()): ?>
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a">✅ Lengkap</span>
            <?php else: ?>
              <span class="pill" style="background:#fef3e2;color:#8a5a00">⚠️ Belum Lengkap</span>
            <?php endif; ?>
            <br>
            <span class="pill" style="background:<?php echo e($m->status_penyaluran == 'disalurkan' ? '#e8f8f0' : '#fef3e2'); ?>;color:<?php echo e($m->status_penyaluran == 'disalurkan' ? '#1a7a4a' : '#8a5a00'); ?>;margin-top:2px">
              <?php echo e($m->status_penyaluran == 'disalurkan' ? '✅ Disalurkan' : '⏳ Menunggu'); ?>

            </span>
          </td>
          <td>
            <a href="<?php echo e(route('portal.mbr.edit', $m->id)); ?>" title="Edit Ukuran & Data" style="margin-right:6px;text-decoration:none">✏️</a>
            <form method="POST" action="<?php echo e(route('portal.mbr.destroy', $m->id)); ?>" style="display:inline" onsubmit="return confirm('Hapus siswa ini dari daftar penerima GAMIS?')">
              <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button type="submit" title="Hapus dari daftar GAMIS" style="background:none;border:none;cursor:pointer;padding:0">🗑️</button>
            </form>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="10" style="text-align:center;color:var(--text-muted)">Belum ada data siswa penerima bantuan GAMIS. Siswa yang ditandai sebagai penerima GAMIS di Data Siswa otomatis muncul di sini.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div style="margin-top:16px">Menampilkan <?php echo e($mbr->count()); ?> dari <?php echo e($mbr->total()); ?> siswa GAMIS</div>
  <div style="margin-top:8px"><?php echo e($mbr->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views/internal/mbr/index.blade.php ENDPATH**/ ?>