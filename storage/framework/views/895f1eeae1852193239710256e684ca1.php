<?php $__env->startSection('title', 'Data Siswa'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>👥 Data Siswa</h1>
      <p>Kelola data siswa, riwayat kelas, dan proses kenaikan kelas — SDN Sawahan 4</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <a href="<?php echo e(route('portal.siswa.import.form')); ?>" class="ph-tag" style="text-decoration:none;background:#eef4ff;color:#0b4d8c;border:1px solid #b9ddf5;font-weight:700">📥 Import Siswa (CSV/Excel)</a>
      <a href="<?php echo e(route('portal.siswa.export', request()->query())); ?>" class="ph-tag" style="text-decoration:none">⬇️ Export</a>
      <a href="<?php echo e(route('portal.siswa.create')); ?>" class="ph-tag" style="text-decoration:none;background:var(--primary);color:#fff">+ Tambah Siswa</a>
    </div>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<?php echo $__env->make('internal._siswa_tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="sc-icon" style="background:#e6f1fb;">🎓</div>
    <div>
      <div class="sc-val"><?php echo e($totalAktif); ?></div>
      <div class="sc-lbl">Total Siswa Aktif</div>
      <small style="color:#1a7a4a">↑ <?php echo e($siswaBaruTahunIni); ?> siswa baru tahun ini</small>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#e8f8f0;">🏫</div>
    <div>
      <div class="sc-val"><?php echo e($totalKelas); ?></div>
      <div class="sc-lbl">Kelas Aktif</div>
      <small style="color:var(--text-muted)"><?php echo e($kelasRentang); ?></small>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fef3e2;">📱</div>
    <div>
      <div class="sc-val"><?php echo e($totalPunyaWa); ?></div>
      <div class="sc-lbl">No. WhatsApp Terdaftar</div>
      <small style="color:<?php echo e($totalBelumWa > 0 ? '#c0392b' : 'var(--text-muted)'); ?>">⚠️ <?php echo e($totalBelumWa); ?> belum terdaftar</small>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fde8e8;">⚠️</div>
    <div>
      <div class="sc-val"><?php echo e($totalTinggalKelas); ?></div>
      <div class="sc-lbl">Tinggal Kelas</div>
      <small style="color:#c0392b">Perlu perhatian</small>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3>📋 Daftar Semua Siswa</h3>
  </div>

  <form method="GET" action="<?php echo e(route('portal.siswa.index')); ?>" style="margin-bottom:16px">
    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="🔍 Cari nama atau NIS..."
           style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px;margin-bottom:10px">

    <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:10px">
      <select name="kelas_id" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Semua Kelas (1A–6F)</option>
        <?php $__currentLoopData = range(1, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php $kelasTingkat = $daftarKelas->where('tingkat', $t); ?>
          <?php if($kelasTingkat->isNotEmpty()): ?>
            <optgroup label="── Kelas <?php echo e($t); ?> ──">
              <?php $__currentLoopData = $kelasTingkat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($k->id); ?>" <?php echo e(request('kelas_id') == $k->id ? 'selected' : ''); ?>>
                  Kelas <?php echo e($k->tingkat); ?><?php echo e($k->rombel); ?>

                </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </optgroup>
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
      <select name="status" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Semua Status</option>
        <option value="aktif" <?php echo e(request('status') == 'aktif' ? 'selected' : ''); ?>>Aktif</option>
        <option value="tinggal_kelas" <?php echo e(request('status') == 'tinggal_kelas' ? 'selected' : ''); ?>>Tinggal Kelas</option>
        <option value="lulus" <?php echo e(request('status') == 'lulus' ? 'selected' : ''); ?>>Alumni</option>
        <option value="nonaktif" <?php echo e(request('status') == 'nonaktif' ? 'selected' : ''); ?>>Tidak Aktif</option>
      </select>
      <select name="gamis" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Semua Bantuan GAMIS</option>
        <option value="ya" <?php echo e(request('gamis') == 'ya' ? 'selected' : ''); ?>>🎁 Penerima GAMIS</option>
        <option value="tidak" <?php echo e(request('gamis') == 'tidak' ? 'selected' : ''); ?>>Bukan Penerima</option>
      </select>
      <select name="mutasi" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Semua Mutasi</option>
        <option value="mutasi_masuk" <?php echo e(request('mutasi') == 'mutasi_masuk' ? 'selected' : ''); ?>>Mutasi Masuk</option>
        <option value="mutasi_keluar" <?php echo e(request('mutasi') == 'mutasi_keluar' ? 'selected' : ''); ?>>Mutasi Keluar</option>
      </select>
      <select name="jk" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Semua JK</option>
        <option value="L" <?php echo e(request('jk') == 'L' ? 'selected' : ''); ?>>Laki-laki</option>
        <option value="P" <?php echo e(request('jk') == 'P' ? 'selected' : ''); ?>>Perempuan</option>
      </select>
    </div>
  </form>

  <table class="mini-table">
    <thead>
      <tr><th>Nama Siswa</th><th>NIS / NISN</th><th>Kelas</th><th>JK</th><th>No. WhatsApp Walmur</th><th>Status</th><th>Bantuan GAMIS</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $siswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
          $warnaStatus = [
            'aktif'         => ['#e8f8f0', '#1a7a4a'],
            'mutasi_masuk'  => ['#e6f1fb', '#1a5276'],
            'mutasi_keluar' => ['#fef3e2', '#8a5a00'],
            'lulus'         => ['#fde8e8', '#8a1a1a'],
            'nonaktif'      => ['#f1f1f1', '#6b7280'],
          ][$s->status] ?? ['#f1f1f1', '#6b7280'];
        ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:8px">
              <div style="width:30px;height:30px;border-radius:8px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0">
                <?php if($s->foto): ?>
                  <img src="<?php echo e(asset('storage/' . $s->foto)); ?>" style="width:100%;height:100%;object-fit:cover">
                <?php else: ?>
                  <span style="font-size:14px"><?php echo e($s->jenis_kelamin == 'L' ? '👦' : '👧'); ?></span>
                <?php endif; ?>
              </div>
              <div>
                <div style="font-weight:600"><?php echo e($s->nama_lengkap); ?></div>
                <small style="color:var(--text-muted)">Wali: <?php echo e(optional($s->waliMurid->first())->nama_wali ?? '-'); ?></small>
              </div>
            </div>
          </td>
          <td><?php echo e($s->nis); ?><br><small style="color:var(--text-muted)"><?php echo e($s->nisn); ?></small></td>
          <td><?php echo e($s->kelas ? $s->kelas->tingkat . $s->kelas->rombel : '-'); ?></td>
          <td><?php echo e($s->jenis_kelamin); ?></td>
          <td><?php echo e(optional($s->waliMurid->first())->no_wa ?? '-'); ?></td>
          <td>
            <span class="pill" style="background:<?php echo e($warnaStatus[0]); ?>;color:<?php echo e($warnaStatus[1]); ?>"><?php echo e(\App\Http\Controllers\Internal\SiswaController::labelStatus($s->status)); ?></span>
            <?php if(in_array($s->id, $idSiswaTinggalKelas)): ?>
              <br><span class="pill" style="background:#fde8e8;color:#8a1a1a;margin-top:3px;display:inline-block">🔴 Tinggal Kelas</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if($s->is_penerima_gamis): ?>
              <span class="pill" style="background:#f3e8fd;color:#6a3d9a;font-weight:700;display:inline-flex;align-items:center;gap:4px">
                <span>🎁</span> Penerima GAMIS
              </span>
            <?php else: ?>
              <span class="pill" style="background:#f1f5f9;color:#64748b;font-size:11px">
                Bukan
              </span>
            <?php endif; ?>
          </td>
          <td>
            <a href="<?php echo e(route('portal.siswa.edit', $s->id)); ?>" title="Edit" style="margin-right:6px;text-decoration:none">✏️</a>
            <a href="<?php echo e(route('portal.siswa.show', $s->id)); ?>" title="Detail" style="margin-right:6px;text-decoration:none">👁️</a>
            <form method="POST" action="<?php echo e(route('portal.siswa.destroy', $s->id)); ?>" style="display:inline" onsubmit="return confirm('Hapus data siswa ini?')">
              <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button type="submit" title="Hapus" style="background:none;border:none;cursor:pointer;padding:0">🗑️</button>
            </form>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="8" style="text-align:center;color:var(--text-muted)">Belum ada data siswa. Klik "+ Tambah Siswa" untuk mulai input.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div style="margin-top:16px"><?php echo e($siswa->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views/internal/siswa_index.blade.php ENDPATH**/ ?>