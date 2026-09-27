<?php $__env->startSection('title', 'Rekap Presensi'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('internal.presensi._tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
    <p style="font-size:12px;color:var(--text-muted);margin:0">Ringkasan kehadiran per kelas — pilih tanggal untuk melihat rekap hari tersebut</p>
    <div style="display:flex;gap:8px;align-items:center">
      <form method="GET" action="<?php echo e(route('portal.presensi.rekap')); ?>">
        <input type="date" name="tanggal" value="<?php echo e($tanggal->format('Y-m-d')); ?>" onchange="this.form.submit()"
               style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px">
      </form>
      <a href="<?php echo e(route('portal.presensi.rekap')); ?>" class="ph-tag" style="text-decoration:none">📅 Hari Ini</a>
      <button type="button" onclick="document.getElementById('modalExport').style.display='flex'" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:9px 16px;font-size:12px;font-weight:700;cursor:pointer">⬇️ Export Excel</button>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
  <?php $__currentLoopData = $ringkasanKelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card" style="margin-bottom:0">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
        <strong>Kelas <?php echo e($r->kelas->tingkat); ?><?php echo e($r->kelas->rombel); ?></strong>
        <?php if($r->sudahInput): ?>
          <span class="pill" style="background:#e8f8f0;color:#1a7a4a">Sudah diinput</span>
        <?php else: ?>
          <span class="pill" style="background:#f1f1f1;color:var(--text-muted)">Belum diinput</span>
        <?php endif; ?>
      </div>

      <?php if($r->sudahInput): ?>
        <div style="display:flex;gap:14px;font-size:12px;color:var(--text-muted);margin-bottom:10px">
          <span>🟢 <?php echo e($r->hadir); ?></span>
          <span>🟠 <?php echo e($r->sakit); ?></span>
          <span>🔵 <?php echo e($r->izin); ?></span>
          <span>🔴 <?php echo e($r->alpa); ?></span>
        </div>
      <?php else: ?>
        <p style="font-size:12px;color:var(--text-muted);margin-bottom:10px">
          📩 Absensi tanggal <?php echo e($tanggal->translatedFormat('d M Y')); ?> belum diinput guru kelas <?php echo e($r->kelas->tingkat); ?><?php echo e($r->kelas->rombel); ?>.
        </p>
      <?php endif; ?>

      <a href="<?php echo e(route('portal.presensi.index', ['kelas_id' => $r->kelas->id, 'tanggal' => $tanggal->format('Y-m-d')])); ?>"
         style="display:inline-block;background:<?php echo e($r->sudahInput ? '#eee' : 'var(--primary)'); ?>;color:<?php echo e($r->sudahInput ? 'var(--text-main)' : '#fff'); ?>;border-radius:8px;padding:7px 16px;font-size:12px;font-weight:600;text-decoration:none">
        <?php echo e($r->sudahInput ? '✏️ Lihat/Ubah' : '📝 Input Sekarang'); ?>

      </a>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<div id="modalExport" style="display:none;position:fixed;inset:0;background:rgba(11,31,54,.55);z-index:999;align-items:center;justify-content:center;padding:20px">
  <div style="background:#fff;border-radius:14px;max-width:460px;width:100%;padding:28px;position:relative">
    <button type="button" onclick="document.getElementById('modalExport').style.display='none'"
            style="position:absolute;top:16px;right:16px;background:none;border:none;font-size:16px;cursor:pointer;color:var(--text-muted)">✕</button>

    <div style="font-size:16px;font-weight:800;margin-bottom:4px">⬇️ Export Rekap Absensi</div>
    <p style="font-size:12px;color:var(--text-muted);margin-bottom:20px">Pilih periode bulan dan cakupan data yang ingin diexport ke Excel</p>

    <form method="GET" action="<?php echo e(route('portal.presensi.export')); ?>">
      <label style="font-size:12px;font-weight:700;display:block;margin-bottom:8px">📅 Periode Rekap</label>
      <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
        <input type="month" name="bulan_awal" value="<?php echo e(now()->startOfYear()->format('Y-m')); ?>" required style="flex:1;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:13px">
        <span style="font-size:12px;color:var(--text-muted)">s/d</span>
        <input type="month" name="bulan_akhir" value="<?php echo e(now()->format('Y-m')); ?>" required style="flex:1;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:13px">
      </div>
      <small style="color:var(--text-muted);display:block;margin-bottom:18px">Rekap dijumlahkan dari seluruh tanggal yang sudah diinput dalam rentang bulan ini.</small>

      <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:16px">
        <label style="display:flex;align-items:center;gap:8px;font-size:13px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;cursor:pointer">
          <input type="radio" name="cakupan" value="satu_kelas" checked onchange="toggleCakupan()"> Satu kelas tertentu
        </label>
        <label style="display:flex;align-items:center;gap:8px;font-size:13px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;cursor:pointer">
          <input type="radio" name="cakupan" value="satu_tingkat" onchange="toggleCakupan()"> Satu tingkat kelas (cth: semua Kelas 1)
        </label>
        <label style="display:flex;align-items:center;gap:8px;font-size:13px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;cursor:pointer">
          <input type="radio" name="cakupan" value="semua_kelas" onchange="toggleCakupan()"> Seluruh kelas (1A–6F)
        </label>
      </div>

      <div id="wrapPilihKelas" style="margin-bottom:16px">
        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Pilih Kelas</label>
        <select name="kelas_id" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px">
          <?php $__currentLoopData = $daftarKelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($k->id); ?>">Kelas <?php echo e($k->tingkat); ?><?php echo e($k->rombel); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>

      <div id="wrapPilihTingkat" style="display:none;margin-bottom:16px">
        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Pilih Tingkat</label>
        <select name="tingkat" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px">
          <?php $__currentLoopData = range(1,6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($t); ?>">Kelas <?php echo e($t); ?> (semua rombel)</option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>

      <label style="display:flex;align-items:center;gap:8px;font-size:12px;margin-bottom:20px">
        <input type="checkbox" name="rekap_per_siswa" value="1" checked> Sertakan rekap per siswa (Hadir/Alpha/Sakit/Izin selama periode)
      </label>

      <div style="display:flex;justify-content:flex-end;gap:10px">
        <button type="button" onclick="document.getElementById('modalExport').style.display='none'" style="background:#eee;color:var(--text-main);border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:600;cursor:pointer">Batal</button>
        <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700;cursor:pointer">⬇️ Download Excel</button>
      </div>
    </form>
  </div>
</div>

<script>
function toggleCakupan() {
    const cakupan = document.querySelector('input[name="cakupan"]:checked').value;
    document.getElementById('wrapPilihKelas').style.display = cakupan === 'satu_kelas' ? 'block' : 'none';
    document.getElementById('wrapPilihTingkat').style.display = cakupan === 'satu_tingkat' ? 'block' : 'none';
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\sikas-sdn-sawahan4-FULL\sikas-sdn-sawahan4\resources\views/internal/presensi/rekap.blade.php ENDPATH**/ ?>