<?php $__env->startSection('title', 'Presensi Guru'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Presensi Guru</h1>
      <p><?php echo e($isAdmin ? 'Pantau kehadiran seluruh guru & input manual bila diperlukan' : 'Catat kehadiran harian Anda dengan validasi lokasi GPS'); ?></p>
    </div>
    <?php if($isAdmin): ?>
      <a href="<?php echo e(route('portal.presensi-guru.rekap')); ?>" class="ph-tag" style="text-decoration:none">📊 Rekap Bulanan</a>
    <?php endif; ?>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<?php if(! $isAdmin): ?>
  
  <div class="card" style="max-width:480px">
    <?php if($absenHariIni): ?>
      <div style="text-align:center;padding:20px">
        <div style="font-size:40px;margin-bottom:10px">✅</div>
        <h3 style="margin-bottom:6px">Anda Sudah Absen Hari Ini</h3>
        <p style="color:var(--text-muted);font-size:13px">
          Jam masuk: <strong><?php echo e($absenHariIni->jam_masuk ? \Carbon\Carbon::parse($absenHariIni->jam_masuk)->format('H:i') : '-'); ?></strong> WIB
          <?php if($absenHariIni->jarak_meter !== null): ?>
            · Jarak dari sekolah: <strong><?php echo e($absenHariIni->jarak_meter); ?>m</strong>
          <?php endif; ?>
        </p>
        <span class="pill" style="background:#e8f8f0;color:#1a7a4a;margin-top:8px;display:inline-block"><?php echo e($absenHariIni->status); ?></span>
      </div>
    <?php else: ?>
      <div id="absenBox" style="text-align:center;padding:20px">
        <div style="font-size:40px;margin-bottom:10px">📍</div>
        <h3 style="margin-bottom:6px">Presensi Harian</h3>
        <p style="color:var(--text-muted);font-size:13px;margin-bottom:20px">
          Presensi hanya bisa dilakukan dalam radius <strong><?php echo e($pengaturan->radius_meter); ?> meter</strong> dari sekolah.
        </p>
        <button id="btnAbsen" onclick="mulaiAbsen()" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:12px 32px;font-size:13px;font-weight:700;cursor:pointer">
          📍 Absen Sekarang
        </button>
        <div id="statusAbsen" style="margin-top:16px;font-size:13px"></div>
      </div>
    <?php endif; ?>
  </div>

  <div class="card">
    <div class="card-header"><h3>🗓️ Riwayat Kehadiran Saya (30 hari terakhir)</h3></div>
    <table class="mini-table">
      <thead><tr><th>Tanggal</th><th>Jam Masuk</th><th>Status</th><th>Jarak</th><th>Keterangan</th></tr></thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td><?php echo e($r->tanggal->translatedFormat('d M Y')); ?></td>
            <td><?php echo e($r->jam_masuk ? \Carbon\Carbon::parse($r->jam_masuk)->format('H:i') : '-'); ?></td>
            <td>
              <?php $warna = ['Hadir'=>'#1a7a4a','Izin'=>'#8a5a00','Sakit'=>'#1a5276','Alpa'=>'#8a1a1a'][$r->status] ?? '#000' ?>
              <span class="pill" style="background:<?php echo e($warna); ?>1a;color:<?php echo e($warna); ?>"><?php echo e($r->status); ?></span>
            </td>
            <td><?php echo e($r->jarak_meter !== null ? $r->jarak_meter.'m' : '-'); ?></td>
            <td><?php echo e($r->keterangan ?: ($r->diinput_oleh ? 'Diinput admin' : '-')); ?></td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="5" style="text-align:center;color:var(--text-muted)">Belum ada riwayat kehadiran.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <script>
  function mulaiAbsen() {
      const btn = document.getElementById('btnAbsen');
      const status = document.getElementById('statusAbsen');
      btn.disabled = true;
      status.innerHTML = '📡 Mengambil lokasi GPS...';

      if (!navigator.geolocation) {
          status.innerHTML = '<span style="color:var(--danger)">Browser tidak mendukung GPS.</span>';
          btn.disabled = false;
          return;
      }

      navigator.geolocation.getCurrentPosition(function (pos) {
          fetch('<?php echo e(route("portal.presensi-guru.absen")); ?>', {
              method: 'POST',
              headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                  'Accept': 'application/json',
              },
              body: JSON.stringify({
                  latitude: pos.coords.latitude,
                  longitude: pos.coords.longitude,
              }),
          })
          .then(r => r.json().then(data => ({ ok: r.ok, data })))
          .then(({ ok, data }) => {
              if (ok && data.sukses) {
                  status.innerHTML = '<span style="color:#1a7a4a">✅ ' + data.pesan + ' Jam ' + data.jam + ', jarak ' + data.jarak + 'm.</span>';
                  setTimeout(() => location.reload(), 1200);
              } else {
                  let pesan = '❌ ' + data.pesan;
                  if (data.jarak !== undefined) pesan += ' (Jarak Anda: ' + data.jarak + 'm, radius diizinkan: ' + data.radius + 'm)';
                  status.innerHTML = '<span style="color:var(--danger)">' + pesan + '</span>';
                  btn.disabled = false;
              }
          })
          .catch(() => {
              status.innerHTML = '<span style="color:var(--danger)">Gagal menghubungi server. Coba lagi.</span>';
              btn.disabled = false;
          });
      }, function () {
          status.innerHTML = '<span style="color:var(--danger)">Gagal mengambil lokasi. Pastikan GPS/izin lokasi browser diaktifkan.</span>';
          btn.disabled = false;
      }, { enableHighAccuracy: true, timeout: 10000 });
  }
  </script>

<?php else: ?>
  
  <div class="card">
    <form method="GET" action="<?php echo e(route('portal.presensi-guru.index')); ?>" style="margin-bottom:16px">
      <input type="date" name="tanggal" value="<?php echo e($tanggal->format('Y-m-d')); ?>" onchange="this.form.submit()"
             style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px">
    </form>

    <table class="mini-table">
      <thead><tr><th>Nama Guru</th><th>Status</th><th>Jam Masuk</th><th>Jarak</th><th>Sumber</th><th>Ubah Manual</th></tr></thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $daftarGuru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <?php $k = $kehadiranHariIni->get($g->id) ?>
          <tr>
            <td><?php echo e($g->nama_lengkap); ?></td>
            <td>
              <?php if($k): ?>
                <?php $warna = ['Hadir'=>'#1a7a4a','Izin'=>'#8a5a00','Sakit'=>'#1a5276','Alpa'=>'#8a1a1a'][$k->status] ?? '#000' ?>
                <span class="pill" style="background:<?php echo e($warna); ?>1a;color:<?php echo e($warna); ?>"><?php echo e($k->status); ?></span>
              <?php else: ?>
                <span class="pill" style="background:#f1f1f1;color:var(--text-muted)">Belum Presensi</span>
              <?php endif; ?>
            </td>
            <td><?php echo e($k && $k->jam_masuk ? \Carbon\Carbon::parse($k->jam_masuk)->format('H:i') : '-'); ?></td>
            <td><?php echo e($k && $k->jarak_meter !== null ? $k->jarak_meter.'m' : '-'); ?></td>
            <td><?php echo e($k ? ($k->diinput_oleh ? 'Manual Admin' : 'GPS Mandiri') : '-'); ?></td>
            <td>
              <form method="POST" action="<?php echo e(route('portal.presensi-guru.manual')); ?>" style="display:flex;gap:6px;align-items:center">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="guru_id" value="<?php echo e($g->id); ?>">
                <input type="hidden" name="tanggal" value="<?php echo e($tanggal->format('Y-m-d')); ?>">
                <select name="status" style="border:1px solid var(--border);border-radius:6px;padding:4px;font-size:11px">
                  <option value="Hadir" <?php echo e($k && $k->status=='Hadir' ? 'selected' : ''); ?>>Hadir</option>
                  <option value="Izin" <?php echo e($k && $k->status=='Izin' ? 'selected' : ''); ?>>Izin</option>
                  <option value="Sakit" <?php echo e($k && $k->status=='Sakit' ? 'selected' : ''); ?>>Sakit</option>
                  <option value="Alpa" <?php echo e($k && $k->status=='Alpa' ? 'selected' : ''); ?>>Alpa</option>
                </select>
                <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:6px;padding:4px 10px;font-size:11px;cursor:pointer">Set</button>
              </form>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="6" style="text-align:center;color:var(--text-muted)">Belum ada data guru aktif.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views\internal\presensi-guru\index.blade.php ENDPATH**/ ?>