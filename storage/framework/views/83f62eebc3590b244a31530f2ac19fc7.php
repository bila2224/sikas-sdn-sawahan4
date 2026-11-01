<?php $__env->startSection('title', 'Kehadiran Saya'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('internal.portal-guru._tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if($errors->any()): ?>
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px"><?php echo e($errors->first()); ?></div>
<?php endif; ?>

<div class="page-header">
  <div class="ph-row"><div><h1>📅 Kehadiran Saya</h1><p>Rekap dan input kehadiran — <?php echo e(\Carbon\Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y')); ?></p></div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1.3fr;gap:16px">
  <div class="card">
    <?php if($absenHariIni): ?>
      <div style="text-align:center;padding:16px">
        <div style="font-size:32px;margin-bottom:8px">✅</div>
        <div style="font-weight:700">Anda sudah presensi hari ini</div>
        <small style="color:var(--text-muted)">Status: <?php echo e($absenHariIni->status); ?></small>
      </div>
    <?php else: ?>
      <div style="text-align:center;padding:12px;margin-bottom:16px">
        <button id="btnAbsen" onclick="mulaiAbsen()" style="background:var(--primary-deep);color:#fff;border:none;border-radius:8px;padding:12px 28px;font-size:13px;font-weight:700;cursor:pointer">📍 Presensi Sekarang (GPS)</button>
        <div id="statusAbsen" style="margin-top:10px;font-size:12px"></div>
      </div>
    <?php endif; ?>

    <div class="card-header"><h3>🚫 Lapor Tidak Masuk Hari Ini</h3></div>
    <form method="POST" action="<?php echo e(route('portal.izin-guru.store')); ?>" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="dari_kehadiran" value="1">
      <div style="margin-bottom:12px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal</label>
        <input type="date" name="tgl_mulai" value="<?php echo e(now()->format('Y-m-d')); ?>" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px">
        <input type="hidden" name="tgl_selesai" value="<?php echo e(now()->format('Y-m-d')); ?>">
      </div>
      <div style="margin-bottom:12px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Alasan Tidak Masuk</label>
        <select name="jenis_izin" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px">
          <option value="Sakit">Sakit</option>
          <option value="Izin Pribadi">Izin Pribadi</option>
          <option value="Cuti">Cuti</option>
          <option value="Dinas Luar">Dinas Luar</option>
          <option value="Lainnya">Lainnya</option>
        </select>
      </div>
      <div style="margin-bottom:12px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Keterangan Tambahan</label>
        <textarea name="alasan" rows="2" required placeholder="Tuliskan keterangan..." style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:13px"></textarea>
      </div>
      <label for="fileIzinHariIni" style="display:block;border:2px dashed var(--border);border-radius:8px;padding:16px;text-align:center;cursor:pointer;margin-bottom:14px">
        <div style="font-size:12px;font-weight:600">📎 Klik untuk upload surat</div>
        <small style="color:var(--text-muted)">PDF, JPG — Maks. 5MB</small>
      </label>
      <input type="file" name="file_pendukung" id="fileIzinHariIni" accept=".pdf,.jpg,.jpeg,.png" style="display:none">

      <button type="submit" style="width:100%;background:#27ae60;color:#fff;border:none;border-radius:8px;padding:10px;font-size:13px;font-weight:700;cursor:pointer">✅ Kirim Laporan Tidak Masuk</button>
    </form>
  </div>

  <div class="card">
    <div class="card-header"><h3>📅 Rekap <?php echo e(\Carbon\Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y')); ?></h3></div>
    <div style="display:flex;gap:10px;margin-bottom:16px">
      <div style="flex:1;background:#e8f8f0;border-radius:8px;padding:12px;text-align:center"><div style="font-size:20px;font-weight:800;color:#1a7a4a"><?php echo e($rekap['hadir']); ?></div><small>Hadir</small></div>
      <div style="flex:1;background:#fef3e2;border-radius:8px;padding:12px;text-align:center"><div style="font-size:20px;font-weight:800;color:#8a5a00"><?php echo e($rekap['izin']); ?></div><small>Izin</small></div>
      <div style="flex:1;background:#fde8e8;border-radius:8px;padding:12px;text-align:center"><div style="font-size:20px;font-weight:800;color:#8a1a1a"><?php echo e($rekap['alpa']); ?></div><small>Alpha</small></div>
    </div>

    <?php
      $tanggalAwal = \Carbon\Carbon::createFromDate($tahun, $bulan, 1);
      $offset = $tanggalAwal->dayOfWeekIso - 1; // Senin = 0
      $jumlahHari = $tanggalAwal->daysInMonth;
      $warnaStatus = ['Hadir' => '#e8f8f0', 'Izin' => '#fef3e2', 'Sakit' => '#e6f1fb', 'Alpa' => '#fde8e8'];
    ?>
    <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px;font-size:11px;text-align:center;color:var(--text-muted);margin-bottom:6px">
      <?php $__currentLoopData = ['Sen','Sel','Rab','Kam','Jum','Sab','Min']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hari): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($hari); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px">
      <?php for($i = 0; $i < $offset; $i++): ?><div></div><?php endfor; ?>
      <?php for($tgl = 1; $tgl <= $jumlahHari; $tgl++): ?>
        <?php
          $tglStr = sprintf('%04d-%02d-%02d', $tahun, $bulan, $tgl);
          $data = $kehadiranBulan->get($tglStr);
          $isToday = $tglStr === now()->format('Y-m-d');
        ?>
        <div style="aspect-ratio:1;display:flex;align-items:center;justify-content:center;border-radius:6px;font-size:12px;font-weight:600;
                    background:<?php echo e($isToday ? 'var(--primary-deep)' : ($data ? $warnaStatus[$data->status] ?? '#f5f5f5' : '#f5f5f5')); ?>;
                    color:<?php echo e($isToday ? '#fff' : 'var(--text-main)'); ?>">
          <?php echo e($tgl); ?>

        </div>
      <?php endfor; ?>
    </div>
  </div>
</div>

<script>
function mulaiAbsen() {
    const btn = document.getElementById('btnAbsen');
    const status = document.getElementById('statusAbsen');
    btn.disabled = true;
    status.innerHTML = '📡 Mengambil lokasi GPS...';

    navigator.geolocation.getCurrentPosition(function (pos) {
        fetch('<?php echo e(route("portal.presensi-guru.absen")); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Accept': 'application/json' },
            body: JSON.stringify({ latitude: pos.coords.latitude, longitude: pos.coords.longitude }),
        })
        .then(r => r.json().then(data => ({ ok: r.ok, data })))
        .then(({ ok, data }) => {
            if (ok && data.sukses) {
                status.innerHTML = '<span style="color:#1a7a4a">✅ ' + data.pesan + '</span>';
                setTimeout(() => location.reload(), 1000);
            } else {
                status.innerHTML = '<span style="color:var(--danger)">❌ ' + data.pesan + '</span>';
                btn.disabled = false;
            }
        });
    }, function () {
        status.innerHTML = '<span style="color:var(--danger)">Gagal ambil lokasi. Aktifkan GPS/izin lokasi browser.</span>';
        btn.disabled = false;
    }, { enableHighAccuracy: true, timeout: 10000 });
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/portal-guru/kehadiran.blade.php ENDPATH**/ ?>