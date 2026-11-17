<?php $__env->startSection('title', 'Laporan & Izin'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('internal.portal-guru._tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<?php if($bisaApprove): ?>
  <div class="page-header">
    <div class="ph-row"><div><h1>📊 Laporan & Monitoring Guru</h1><p><?php echo e(now()->translatedFormat('l, d F Y')); ?></p></div></div>
  </div>

  <div class="stats-grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat-card"><div class="sc-icon" style="background:#e8f8f0">✅</div><div><div class="sc-val"><?php echo e($kehadiranHariIni->where('status','Hadir')->count()); ?></div><div class="sc-lbl">Guru Hadir dari <?php echo e($daftarGuru->count()); ?> guru</div></div></div>
    <div class="stat-card"><div class="sc-icon" style="background:#fef3e2">📝</div><div><div class="sc-val"><?php echo e($izinPending->count()); ?></div><div class="sc-lbl">Dokumen Izin Masuk (menunggu)</div></div></div>
    <div class="stat-card"><div class="sc-icon" style="background:#fde8e8">⚠️</div><div><div class="sc-val"><?php echo e($daftarGuru->count() - $kehadiranHariIni->count()); ?></div><div class="sc-lbl">Guru Tidak Hadir (tanpa keterangan)</div></div></div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
    <div class="card">
      <div class="card-header"><h3>📋 Kehadiran Guru Hari Ini</h3></div>
      <table class="mini-table">
        <thead><tr><th>Nama Guru</th><th>Jabatan</th><th>Status</th></tr></thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $daftarGuru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php $k = $kehadiranHariIni->get($g->id) ?>
            <tr>
              <td><?php echo e($g->nama_lengkap); ?></td>
              <td><?php echo e($g->jabatan); ?></td>
              <td>
                <?php if($k): ?>
                  <span class="pill" style="background:<?php echo e(['Hadir'=>'#e8f8f0','Izin'=>'#fef3e2','Sakit'=>'#e6f1fb','Alpa'=>'#fde8e8'][$k->status]); ?>"><?php echo e($k->status); ?></span>
                <?php else: ?>
                  <span class="pill" style="background:#f1f1f1;color:var(--text-muted)">Belum Presensi</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="3" style="text-align:center;color:var(--text-muted)">Belum ada data guru.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="card">
      <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
        <h3 style="margin:0">📊 Rekap Kehadiran <?php echo e(\Carbon\Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y')); ?></h3>
        <form method="GET" action="<?php echo e(route('portal.guru.laporan-izin')); ?>" style="display:flex;gap:6px;align-items:center">
          <input type="hidden" name="tanggal" value="<?php echo e($tanggal->format('Y-m-d')); ?>">
          <select name="bulan" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:6px;padding:4px 8px;font-size:12px;font-weight:600;background:#fff">
            <?php $__currentLoopData = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $namaBln): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($idx + 1); ?>" <?php echo e($bulan == ($idx + 1) ? 'selected' : ''); ?>><?php echo e($namaBln); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <select name="tahun" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:6px;padding:4px 8px;font-size:12px;font-weight:600;background:#fff">
            <?php for($th = now()->year; $th >= 2000; $th--): ?>
              <option value="<?php echo e($th); ?>" <?php echo e($tahun == $th ? 'selected' : ''); ?>><?php echo e($th); ?></option>
            <?php endfor; ?>
          </select>
        </form>
      </div>
      <table class="mini-table">
        <thead><tr><th>Nama Guru</th><th>Hadir</th><th>Izin</th><th>Alpa</th><th>%</th></tr></thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $rekapGuru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td><?php echo e($r->guru->nama_lengkap); ?></td>
              <td><?php echo e($r->hadir); ?></td>
              <td><?php echo e($r->izin); ?></td>
              <td><?php echo e($r->alpa); ?></td>
              <td><span class="pill" style="background:<?php echo e($r->persen >= 90 ? '#e8f8f0' : '#fef3e2'); ?>;color:<?php echo e($r->persen >= 90 ? '#1a7a4a' : '#8a5a00'); ?>"><?php echo e($r->persen); ?>%</span></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" style="text-align:center;color:var(--text-muted)">Belum ada data.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3>📝 Surat Izin Masuk <span class="pill" style="background:var(--primary-light);color:var(--primary)"><?php echo e($izinPending->count()); ?> dokumen</span></h3></div>
    <?php $__empty_1 = true; $__currentLoopData = $izinPending; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid var(--border);flex-wrap:wrap;gap:10px">
        <div>
          <div style="font-weight:700;font-size:13px"><?php echo e($i->guru->nama_lengkap); ?></div>
          <small style="color:var(--text-muted)"><?php echo e($i->guru->jabatan); ?> · <?php echo e($i->tgl_mulai->translatedFormat('d M Y')); ?> · <?php echo e($i->jenis_izin); ?> — <?php echo e(\Illuminate\Support\Str::limit($i->alasan, 60)); ?></small>
        </div>
        <div style="display:flex;gap:6px">
          <?php if($i->file_pendukung): ?>
            <a href="<?php echo e(route('portal.izin-guru.download', $i->id)); ?>" style="background:#eee;color:var(--text-main);border-radius:6px;padding:6px 12px;font-size:11px;font-weight:600;text-decoration:none">📎 Download Surat</a>
          <?php endif; ?>
          <form method="POST" action="<?php echo e(route('portal.izin-guru.setujui', $i->id)); ?>" style="display:inline">
            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <button type="submit" style="background:#27ae60;color:#fff;border:none;border-radius:6px;padding:6px 12px;font-size:11px;font-weight:600;cursor:pointer">✅ Setujui</button>
          </form>
          <button type="button" onclick="document.getElementById('tolakIzin<?php echo e($i->id); ?>').style.display='block'" style="background:var(--danger);color:#fff;border:none;border-radius:6px;padding:6px 12px;font-size:11px;font-weight:600;cursor:pointer">✕ Tolak</button>
        </div>
        <div id="tolakIzin<?php echo e($i->id); ?>" style="display:none;width:100%;background:#fde8e8;border-radius:8px;padding:10px;margin-top:6px">
          <form method="POST" action="<?php echo e(route('portal.izin-guru.tolak', $i->id)); ?>">
            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <textarea name="catatan_approval" placeholder="Alasan penolakan..." required rows="2" style="width:100%;border:1px solid var(--border);border-radius:6px;padding:6px;font-size:12px;margin-bottom:6px"></textarea>
            <button type="submit" style="background:var(--danger);color:#fff;border:none;border-radius:6px;padding:5px 14px;font-size:11px;cursor:pointer">Kirim Penolakan</button>
          </form>
        </div>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <p style="color:var(--text-muted);text-align:center;padding:20px">Tidak ada pengajuan izin yang menunggu.</p>
    <?php endif; ?>
  </div>

<?php else: ?>
  <div class="page-header">
    <div class="ph-row"><div><h1>📊 Riwayat Izin Saya</h1><p>Ajukan izin lewat tab Kehadiran → "Lapor Tidak Masuk"</p></div></div>
  </div>

  <div class="card">
    <table class="mini-table">
      <thead><tr><th>Jenis</th><th>Tanggal</th><th>Alasan</th><th>Status</th></tr></thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $izinSaya; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td><?php echo e($i->jenis_izin); ?></td>
            <td><?php echo e($i->tgl_mulai->translatedFormat('d M Y')); ?> - <?php echo e($i->tgl_selesai->translatedFormat('d M Y')); ?></td>
            <td><?php echo e(\Illuminate\Support\Str::limit($i->alasan, 50)); ?></td>
            <td>
              <?php if($i->status_approval == 'disetujui'): ?><span class="pill" style="background:#e8f8f0;color:#1a7a4a">✅ Disetujui</span>
              <?php elseif($i->status_approval == 'ditolak'): ?><span class="pill" style="background:#fde8e8;color:#8a1a1a">❌ Ditolak</span>
              <?php else: ?><span class="pill" style="background:#fef3e2;color:#8a5a00">⏳ Menunggu</span><?php endif; ?>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="4" style="text-align:center;color:var(--text-muted)">Belum ada pengajuan izin.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views/internal/portal-guru/laporan-izin.blade.php ENDPATH**/ ?>