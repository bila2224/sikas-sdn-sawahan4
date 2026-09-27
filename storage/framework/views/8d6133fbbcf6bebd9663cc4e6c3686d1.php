<?php $__env->startSection('title', 'Presensi Siswa'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('internal.presensi._tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:10px;margin-bottom:16px">
    <p style="font-size:12px;color:var(--text-muted);margin:0">Pilih kelas, tandai siswa hadir, lalu simpan. Siswa tidak dicentang = tidak hadir.</p>
    <div style="text-align:right">
      <span class="ph-tag" style="display:inline-block;margin-bottom:6px">📅 <?php echo e($tanggal->translatedFormat('d M Y')); ?></span><br>
      <form method="GET" action="<?php echo e(route('portal.presensi.index')); ?>">
        <?php if($kelasDipilih): ?><input type="hidden" name="kelas_id" value="<?php echo e($kelasDipilih->id); ?>"><?php endif; ?>
        <input type="date" name="tanggal" value="<?php echo e($tanggal->format('Y-m-d')); ?>" onchange="this.form.submit()"
               style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px">
      </form>
    </div>
  </div>

  <label style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;display:block;margin-bottom:8px">Pilih Kelas</label>
  <form method="GET" action="<?php echo e(route('portal.presensi.index')); ?>">
    <input type="hidden" name="tanggal" value="<?php echo e($tanggal->format('Y-m-d')); ?>">
    <select name="kelas_id" onchange="this.form.submit()" style="width:100%;max-width:280px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:14px;font-weight:600">
      <?php $__empty_1 = true; $__currentLoopData = $daftarKelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <option value="<?php echo e($k->id); ?>" <?php echo e(optional($kelasDipilih)->id == $k->id ? 'selected' : ''); ?>>Kelas <?php echo e($k->tingkat); ?><?php echo e($k->rombel); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <option value="">Belum ada kelas</option>
      <?php endif; ?>
    </select>
  </form>
</div>

<?php if(! $kelasDipilih): ?>
  <div class="card" style="text-align:center;padding:40px;color:var(--text-muted)">
    Belum ada kelas. Buat kelas dulu di menu <a href="<?php echo e(route('portal.kelas.index')); ?>">Kelola Kelas</a>.
  </div>
<?php elseif($siswa->isEmpty()): ?>
  <div class="card" style="text-align:center;padding:40px;color:var(--text-muted)">
    Belum ada siswa aktif di kelas <?php echo e($kelasDipilih->tingkat); ?><?php echo e($kelasDipilih->rombel); ?>.
  </div>
<?php else: ?>
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;flex-wrap:wrap;gap:8px">
      <div>
        <strong>Kelas <?php echo e($kelasDipilih->tingkat); ?><?php echo e($kelasDipilih->rombel); ?></strong>
        <span style="color:var(--text-muted);font-size:12px"> · <?php echo e($siswa->count()); ?> siswa terdaftar</span>
      </div>
      <div style="display:flex;gap:8px">
        <button type="button" onclick="tandaiSemuaHadir()" style="background:#1a7a4a;color:#fff;border:none;border-radius:8px;padding:6px 14px;font-size:12px;font-weight:600;cursor:pointer">✅ Semua Hadir</button>
        <button type="button" onclick="resetPresensi()" style="background:#eee;color:var(--text-main);border:none;border-radius:8px;padding:6px 14px;font-size:12px;font-weight:600;cursor:pointer">↺ Reset</button>
      </div>
    </div>

    <div style="display:flex;gap:16px;font-size:12px;margin-bottom:16px;padding:10px 0;border-bottom:1px solid var(--border)">
      <span>🟢 Hadir: <b id="countHadir">0</b></span>
      <span>🔴 Alpha: <b id="countAlpa">0</b></span>
      <span>🟠 Sakit: <b id="countSakit">0</b></span>
      <span>🔵 Izin: <b id="countIzin">0</b></span>
    </div>

    <form method="POST" action="<?php echo e(route('portal.presensi.store')); ?>" id="formPresensi">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="kelas_id" value="<?php echo e($kelasDipilih->id); ?>">
      <input type="hidden" name="tanggal" value="<?php echo e($tanggal->format('Y-m-d')); ?>">
      <input type="hidden" name="tahun_ajaran_id" value="<?php echo e($tahunAjaranAktif->id ?? ''); ?>">

      <?php if(! $tahunAjaranAktif): ?>
        <div style="background:#fde8e8;color:#8a1a1a;padding:10px 14px;border-radius:8px;font-size:12px;margin-bottom:16px">
          ⚠️ Belum ada tahun ajaran aktif. Aktifkan dulu di <a href="<?php echo e(route('portal.tahun-ajaran.index')); ?>">Kelola Tahun Ajaran</a>.
        </div>
      <?php endif; ?>

      <table class="mini-table">
        <tbody>
          <?php $__currentLoopData = $siswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $existing = $presensiHariIni->get($s->id) ?>
            <tr>
              <td style="width:24px;color:var(--text-muted);font-size:12px"><?php echo e($i + 1); ?></td>
              <td style="width:30px">
                <input type="checkbox" class="chk-hadir" data-idx="<?php echo e($i); ?>"
                       <?php echo e(! $existing || $existing->status == 'Hadir' ? 'checked' : ''); ?>

                       onchange="ubahCheckbox(<?php echo e($i); ?>)" style="width:16px;height:16px">
              </td>
              <td>
                <div style="display:flex;align-items:center;gap:8px">
                  <span style="font-size:20px">🧒</span>
                  <div>
                    <div style="font-weight:600;font-size:13px"><?php echo e($s->nama_lengkap); ?></div>
                    <small style="color:var(--text-muted)">NIS: <?php echo e($s->nis); ?></small>
                  </div>
                </div>
              </td>
              <td style="width:150px;text-align:right">
                <input type="hidden" name="presensi[<?php echo e($i); ?>][siswa_id]" value="<?php echo e($s->id); ?>">
                <select name="presensi[<?php echo e($i); ?>][status]" id="status-<?php echo e($i); ?>" class="select-status" data-idx="<?php echo e($i); ?>" onchange="hitungUlang()"
                        style="border:1px solid var(--border);border-radius:6px;padding:6px 10px;font-size:12px;font-weight:600">
                  <?php $__currentLoopData = ['Hadir' => '✅', 'Sakit' => '🟠', 'Izin' => '🔵', 'Alpa' => '🔴']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status => $ikon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($status); ?>" <?php echo e((old("presensi.$i.status", $existing->status ?? 'Hadir')) == $status ? 'selected' : ''); ?>><?php echo e($ikon); ?> <?php echo e($status); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>

      <button type="submit" style="margin-top:16px;background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer" <?php echo e($tahunAjaranAktif ? '' : 'disabled'); ?>>
        💾 Simpan Presensi
      </button>
    </form>
  </div>
<?php endif; ?>

<script>
function ubahCheckbox(idx) {
    const chk = document.querySelector(`.chk-hadir[data-idx="${idx}"]`);
    const select = document.getElementById(`status-${idx}`);
    if (! chk.checked) {
        select.value = 'Alpa';
    } else if (select.value === 'Alpa') {
        select.value = 'Hadir';
    }
    hitungUlang();
}

function tandaiSemuaHadir() {
    document.querySelectorAll('.chk-hadir').forEach(chk => {
        chk.checked = true;
        document.getElementById(`status-${chk.dataset.idx}`).value = 'Hadir';
    });
    hitungUlang();
}

function resetPresensi() {
    document.querySelectorAll('.select-status').forEach(sel => sel.value = 'Hadir');
    document.querySelectorAll('.chk-hadir').forEach(chk => chk.checked = true);
    hitungUlang();
}

function hitungUlang() {
    let hadir = 0, sakit = 0, izin = 0, alpa = 0;
    document.querySelectorAll('.select-status').forEach(sel => {
        const chk = document.querySelector(`.chk-hadir[data-idx="${sel.dataset.idx}"]`);
        chk.checked = sel.value !== 'Alpa' ? chk.checked : false;
        if (sel.value === 'Hadir') hadir++;
        else if (sel.value === 'Sakit') sakit++;
        else if (sel.value === 'Izin') izin++;
        else alpa++;
    });
    document.getElementById('countHadir').textContent = hadir;
    document.getElementById('countSakit').textContent = sakit;
    document.getElementById('countIzin').textContent = izin;
    document.getElementById('countAlpa').textContent = alpa;
}

document.addEventListener('DOMContentLoaded', hitungUlang);
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\sikas-sdn-sawahan4-FULL\sikas-sdn-sawahan4\resources\views/internal/presensi/index.blade.php ENDPATH**/ ?>