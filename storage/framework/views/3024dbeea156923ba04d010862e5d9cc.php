<?php $__env->startSection('title', 'Presensi Siswa Tiap Kelas'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('internal.presensi._tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px;border-radius:12px;margin-bottom:16px;display:flex;align-items:center;gap:10px">
    <span style="font-size:18px">✅</span>
    <div><?php echo e(session('success')); ?></div>
  </div>
<?php endif; ?>


<div class="card" style="border-radius:14px;box-shadow:0 2px 8px rgba(0,0,0,0.04);margin-bottom:16px">
  <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:16px">
    <div>
      <h2 style="font-size:16px;font-weight:800;color:var(--text-main);margin:0 0 4px">📋 Presensi Kehadiran Siswa Per Kelas</h2>
      <p style="font-size:12px;color:var(--text-muted);margin:0">
        Pilih kelas dan tanggal presensi. Guru wali kelas dapat langsung mengabsen siswa binaannya tiap hari.
      </p>
    </div>
    <div style="text-align:right">
      <div style="display:flex;align-items:center;gap:6px;justify-content:flex-end;margin-bottom:6px">
        <?php
          $prevDate = $tanggal->copy()->subDay();
          $nextDate = $tanggal->copy()->addDay();
        ?>
        <?php if($prevDate->year >= 2000): ?>
          <a href="<?php echo e(route('portal.presensi.index', array_merge(request()->query(), ['tanggal' => $prevDate->format('Y-m-d')]))); ?>" class="ph-tag" style="text-decoration:none;font-size:11px" title="Hari Sebelumnya">◀</a>
        <?php endif; ?>
        <span class="ph-tag" style="font-size:12px">📅 <?php echo e($tanggal->translatedFormat('l, d F Y')); ?></span>
        <?php if($nextDate->lte(now())): ?>
          <a href="<?php echo e(route('portal.presensi.index', array_merge(request()->query(), ['tanggal' => $nextDate->format('Y-m-d')]))); ?>" class="ph-tag" style="text-decoration:none;font-size:11px" title="Hari Berikutnya">▶</a>
        <?php endif; ?>
      </div>
      <form method="GET" action="<?php echo e(route('portal.presensi.index')); ?>" id="formTanggal">
        <?php if($kelasDipilih): ?><input type="hidden" name="kelas_id" value="<?php echo e($kelasDipilih->id); ?>"><?php endif; ?>
        <input type="date" name="tanggal" value="<?php echo e($tanggal->format('Y-m-d')); ?>" onchange="document.getElementById('formTanggal').submit()"
               min="2000-01-01" max="<?php echo e(now()->format('Y-m-d')); ?>"
               style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px;font-weight:600;background:#fff">
      </form>
    </div>
  </div>

  
  <div style="background:#f0f7ff;border:1px solid #cce3ff;border-radius:10px;padding:12px 16px;margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
    <div style="display:flex;align-items:center;gap:10px">
      <span style="font-size:22px">👩‍🏫</span>
      <div>
        <div style="font-size:13px;font-weight:700;color:#0b4d8c">
          Guru Pengabsen: <?php echo e(auth()->user()->nama); ?>

          <span style="font-size:11px;font-weight:500;color:#558bbd">(<?php echo e(auth()->user()->role->nama_role); ?>)</span>
        </div>
        <?php if($kelasWaliLogin): ?>
          <div style="font-size:12px;color:#0b4d8c">
            Wali Kelas Resmi: <strong>Kelas <?php echo e($kelasWaliLogin->tingkat); ?><?php echo e($kelasWaliLogin->rombel); ?></strong>
            <?php if($kelasDipilih && $kelasDipilih->id === $kelasWaliLogin->id): ?>
              <span class="pill" style="background:#27ae60;color:#fff;font-size:10px;padding:2px 8px;margin-left:6px">⭐ Kelas Binaan Anda</span>
            <?php else: ?>
              <a href="<?php echo e(route('portal.presensi.index', ['kelas_id' => $kelasWaliLogin->id, 'tanggal' => $tanggal->format('Y-m-d')])); ?>" 
                 style="display:inline-block;margin-left:8px;color:#0288d1;font-weight:700;text-decoration:underline">
                Buka Kelas Saya (<?php echo e($kelasWaliLogin->tingkat); ?><?php echo e($kelasWaliLogin->rombel); ?>) →
              </a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <div>
      <span style="font-size:12px;color:var(--text-muted)">Tahun Ajaran: <strong><?php echo e($tahunAjaranAktif->nama ?? '-'); ?> (<?php echo e($tahunAjaranAktif->semester ?? '-'); ?>)</strong></span>
    </div>
  </div>

  
  <div style="margin-bottom:12px">
    <label style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;display:block;margin-bottom:8px">
      Pilih Rombel Kelas (Kelas 1 A–F s/d Kelas 6 A–F)
    </label>
    
    
    <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:10px">
      <?php $__currentLoopData = range(1, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
          $isTingkatAktif = $kelasDipilih && $kelasDipilih->tingkat == $t;
          $kelasPertamaTingkat = $daftarKelas->firstWhere('tingkat', $t);
        ?>
        <a href="<?php echo e($kelasPertamaTingkat ? route('portal.presensi.index', ['kelas_id' => $kelasPertamaTingkat->id, 'tanggal' => $tanggal->format('Y-m-d')]) : '#'); ?>"
           style="padding:6px 14px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;transition:all .15s;
                  <?php echo e($isTingkatAktif ? 'background:#0288d1;color:#fff;box-shadow:0 2px 6px rgba(2,136,209,0.3)' : 'background:#eef4ff;color:#0b4d8c;border:1px solid #d0e2ff'); ?>">
          Kelas <?php echo e($t); ?>

        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <?php if($kelasDipilih): ?>
      <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;background:#f8faff;padding:8px 12px;border-radius:10px;border:1px solid #e0ecff">
        <span style="font-size:12px;font-weight:700;color:#0b4d8c;margin-right:6px">Rombel Kelas <?php echo e($kelasDipilih->tingkat); ?>:</span>
        <?php
          $rombelTingkatIni = $daftarKelas->where('tingkat', $kelasDipilih->tingkat);
        ?>
        <?php $__currentLoopData = $rombelTingkatIni; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $isRombelAktif = $kelasDipilih->id == $k->id;
            $isKelasBinaan = $kelasWaliLogin && $kelasWaliLogin->id == $k->id;
          ?>
          <a href="<?php echo e(route('portal.presensi.index', ['kelas_id' => $k->id, 'tanggal' => $tanggal->format('Y-m-d')])); ?>"
             title="Wali: <?php echo e($k->waliKelas ? $k->waliKelas->nama_lengkap : 'Belum ditentukan'); ?>"
             style="padding:5px 12px;border-radius:6px;font-size:12px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:4px;
                    <?php echo e($isRombelAktif ? 'background:#1a7a4a;color:#fff' : 'background:#fff;color:var(--text-main);border:1px solid var(--border)'); ?>">
            <?php echo e($k->tingkat); ?><?php echo e($k->rombel); ?>

            <?php if($isKelasBinaan): ?><span style="font-size:10px">⭐</span><?php endif; ?>
          </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    <?php endif; ?>

    
    <div style="margin-top:12px">
      <form method="GET" action="<?php echo e(route('portal.presensi.index')); ?>" id="formSelectKelas">
        <input type="hidden" name="tanggal" value="<?php echo e($tanggal->format('Y-m-d')); ?>">
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
          <label style="font-size:12px;color:var(--text-muted);font-weight:600">Atau pilih dari daftar lengkap:</label>
          <select name="kelas_id" onchange="document.getElementById('formSelectKelas').submit()" 
                  style="width:100%;max-width:420px;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px;font-weight:600;background:#fff">
            <?php $__currentLoopData = range(1, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php $kelasTingkat = $daftarKelas->where('tingkat', $t); ?>
              <?php if($kelasTingkat->isNotEmpty()): ?>
                <optgroup label="── Tingkat Kelas <?php echo e($t); ?> (Rombel A–F) ──">
                  <?php $__currentLoopData = $kelasTingkat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $wali = $k->waliKelas ? $k->waliKelas->nama_lengkap : 'Belum Ada Wali'; ?>
                    <option value="<?php echo e($k->id); ?>" <?php echo e(optional($kelasDipilih)->id == $k->id ? 'selected' : ''); ?>>
                      Kelas <?php echo e($k->tingkat); ?><?php echo e($k->rombel); ?> — Wali: <?php echo e($wali); ?> <?php echo e(($kelasWaliLogin && $kelasWaliLogin->id == $k->id) ? ' (Kelas Saya)' : ''); ?>

                    </option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </optgroup>
              <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
      </form>
    </div>
  </div>
</div>

<?php if(! $kelasDipilih): ?>
  <div class="card" style="text-align:center;padding:40px;color:var(--text-muted)">
    Belum ada kelas aktif. Silakan buat atau aktifkan kelas di menu <a href="<?php echo e(route('portal.kelas.index')); ?>">Kelola Kelas</a>.
  </div>
<?php elseif($siswa->isEmpty()): ?>
  <div class="card" style="text-align:center;padding:40px;color:var(--text-muted);border-radius:12px">
    <div style="font-size:36px;margin-bottom:8px">🧒</div>
    <div style="font-weight:700;font-size:15px;color:var(--text-main);margin-bottom:4px">Belum Ada Siswa Terdaftar</div>
    <p style="font-size:13px;margin:0 0 16px">Belum ada siswa berstatus aktif di Kelas <?php echo e($kelasDipilih->tingkat); ?><?php echo e($kelasDipilih->rombel); ?>.</p>
    <a href="<?php echo e(route('portal.siswa.create')); ?>" style="background:var(--primary);color:#fff;border-radius:8px;padding:8px 18px;font-size:12px;font-weight:700;text-decoration:none">
      + Tambah Siswa ke Kelas <?php echo e($kelasDipilih->tingkat); ?><?php echo e($kelasDipilih->rombel); ?>

    </a>
  </div>
<?php else: ?>
  
  <div class="card" style="border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,0.04)">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:10px">
      <div>
        <div style="display:flex;align-items:center;gap:8px">
          <span style="font-size:22px">🏫</span>
          <div>
            <h2 style="font-size:17px;font-weight:800;margin:0;color:var(--text-main)">
              Presensi Kelas <?php echo e($kelasDipilih->tingkat); ?><?php echo e($kelasDipilih->rombel); ?>

            </h2>
            <div style="font-size:12px;color:var(--text-muted)">
              Wali Kelas: <strong><?php echo e($kelasDipilih->waliKelas ? $kelasDipilih->waliKelas->nama_lengkap : 'Belum ditentukan'); ?></strong>
              · Total <strong><?php echo e($siswa->count()); ?></strong> siswa terdaftar
            </div>
          </div>
        </div>
      </div>
      <div style="display:flex;gap:8px;align-items:center">
        <?php if($presensiHariIni->isNotEmpty()): ?>
          <span class="pill" style="background:#e8f8f0;color:#1a7a4a;font-weight:700;font-size:11px">
            ✓ Sudah Tersimpan Hari Ini
          </span>
        <?php else: ?>
          <span class="pill" style="background:#fff3cd;color:#856404;font-weight:700;font-size:11px">
            ⏳ Belum Disimpan Hari Ini
          </span>
        <?php endif; ?>
        <button type="button" onclick="tandaiSemuaHadir()" style="background:#1a7a4a;color:#fff;border:none;border-radius:8px;padding:8px 16px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
          <span>✅</span> Semua Hadir
        </button>
        <button type="button" onclick="resetPresensi()" style="background:#eee;color:var(--text-main);border:none;border-radius:8px;padding:8px 14px;font-size:12px;font-weight:600;cursor:pointer">
          ↺ Reset
        </button>
      </div>
    </div>

    
    <div style="display:flex;gap:14px;font-size:13px;margin-bottom:16px;padding:12px 16px;background:#f8faff;border:1px solid #e2edff;border-radius:10px;flex-wrap:wrap">
      <span style="display:flex;align-items:center;gap:6px">🟢 <strong>Hadir:</strong> <span id="countHadir" style="font-weight:800;color:#1a7a4a">0</span></span>
      <span style="display:flex;align-items:center;gap:6px">🟠 <strong>Sakit:</strong> <span id="countSakit" style="font-weight:800;color:#e67e22">0</span></span>
      <span style="display:flex;align-items:center;gap:6px">🔵 <strong>Izin:</strong> <span id="countIzin" style="font-weight:800;color:#2980b9">0</span></span>
      <span style="display:flex;align-items:center;gap:6px">🔴 <strong>Alpha:</strong> <span id="countAlpa" style="font-weight:800;color:#c0392b">0</span></span>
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

      <div style="overflow-x:auto">
        <table class="mini-table" style="width:100%;border-collapse:collapse">
          <thead>
            <tr style="background:#f4f6fa;border-bottom:2px solid var(--border);text-align:left;font-size:12px;color:var(--text-muted)">
              <th style="padding:10px 12px;width:30px">No</th>
              <th style="padding:10px 12px;width:40px;text-align:center">Hadir</th>
              <th style="padding:10px 12px">Nama Siswa & NIS</th>
              <th style="padding:10px 12px;width:80px;text-align:center">JK</th>
              <th style="padding:10px 12px;width:150px">Status Presensi</th>
              <th style="padding:10px 12px;width:240px">Keterangan / Catatan</th>
            </tr>
          </thead>
          <tbody>
            <?php $__currentLoopData = $siswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php 
                $existing = $presensiHariIni->get($s->id);
                $statusCurrent = old("presensi.$i.status", $existing->status ?? 'Hadir');
                $keteranganCurrent = old("presensi.$i.keterangan", $existing->keterangan ?? '');
              ?>
              <tr style="border-bottom:1px solid #edf0f5;transition:background .15s" onmouseover="this.style.background='#fafcff'" onmouseout="this.style.background='transparent'">
                <td style="padding:10px 12px;color:var(--text-muted);font-size:12px"><?php echo e($i + 1); ?></td>
                <td style="padding:10px 12px;text-align:center">
                  <input type="checkbox" class="chk-hadir" data-idx="<?php echo e($i); ?>"
                         <?php echo e($statusCurrent === 'Hadir' ? 'checked' : ''); ?>

                         onchange="ubahCheckbox(<?php echo e($i); ?>)" style="width:18px;height:18px;cursor:pointer">
                </td>
                <td style="padding:10px 12px">
                  <div style="display:flex;align-items:center;gap:10px">
                    <?php if($s->foto): ?>
                      <img src="<?php echo e(asset('storage/' . $s->foto)); ?>" alt="<?php echo e($s->nama_lengkap); ?>" 
                           style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:1px solid #d0e2ff"
                           onerror="this.onerror=null; this.parentNode.innerHTML='<span style=\'display:inline-flex;width:36px;height:36px;border-radius:50%;background:#e0ecff;color:#0288d1;align-items:center;justify-content:center;font-weight:700;font-size:12px\'><?php echo e(strtoupper(substr($s->nama_lengkap, 0, 2))); ?></span>';">
                    <?php else: ?>
                      <span style="display:inline-flex;width:36px;height:36px;border-radius:50%;background:#e0ecff;color:#0288d1;align-items:center;justify-content:center;font-weight:700;font-size:12px;border:1px solid #cce3ff">
                        <?php echo e(strtoupper(substr($s->nama_lengkap, 0, 2))); ?>

                      </span>
                    <?php endif; ?>
                    <div>
                      <div style="font-weight:700;font-size:13px;color:var(--text-main)"><?php echo e($s->nama_lengkap); ?></div>
                      <small style="color:var(--text-muted);font-size:11px">NIS: <?php echo e($s->nis ?? '-'); ?> · NISN: <?php echo e($s->nisn ?? '-'); ?></small>
                    </div>
                  </div>
                </td>
                <td style="padding:10px 12px;text-align:center">
                  <span class="pill" style="font-size:11px;font-weight:600;padding:2px 8px;<?php echo e($s->jenis_kelamin === 'L' ? 'background:#e6f1fb;color:#0b4d8c' : 'background:#fce8f3;color:#9b1a5a'); ?>">
                    <?php echo e($s->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'); ?>

                  </span>
                </td>
                <td style="padding:10px 12px">
                  <input type="hidden" name="presensi[<?php echo e($i); ?>][siswa_id]" value="<?php echo e($s->id); ?>">
                  <select name="presensi[<?php echo e($i); ?>][status]" id="status-<?php echo e($i); ?>" class="select-status" data-idx="<?php echo e($i); ?>" onchange="hitungUlang()"
                          style="width:100%;border:1px solid var(--border);border-radius:6px;padding:6px 10px;font-size:12px;font-weight:700;background:#fff">
                    <?php $__currentLoopData = ['Hadir' => '✅ Hadir', 'Sakit' => '🟠 Sakit', 'Izin' => '🔵 Izin', 'Alpa' => '🔴 Alpa']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($status); ?>" <?php echo e($statusCurrent == $status ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                </td>
                <td style="padding:10px 12px">
                  <input type="text" name="presensi[<?php echo e($i); ?>][keterangan]" value="<?php echo e($keteranganCurrent); ?>" 
                         placeholder="Alasan sakit / izin (opsional)"
                         style="width:100%;border:1px solid var(--border);border-radius:6px;padding:6px 10px;font-size:12px">
                </td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tbody>
        </table>
      </div>

      <div style="margin-top:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;padding-top:14px;border-top:1px solid var(--border)">
        <div style="font-size:12px;color:var(--text-muted)">
          Presensi dicatat atas nama guru yang login: <strong><?php echo e(auth()->user()->nama); ?></strong>.
        </div>
        <button type="submit" style="background:#0288d1;color:#fff;border:none;border-radius:8px;padding:12px 28px;font-size:13px;font-weight:800;cursor:pointer;box-shadow:0 2px 8px rgba(2,136,209,0.3)" <?php echo e($tahunAjaranAktif ? '' : 'disabled'); ?>>
          💾 Simpan Presensi Kelas <?php echo e($kelasDipilih->tingkat); ?><?php echo e($kelasDipilih->rombel); ?>

        </button>
      </div>
    </form>
  </div>
<?php endif; ?>

<script>
function ubahCheckbox(idx) {
    const chk = document.querySelector(`.chk-hadir[data-idx="${idx}"]`);
    const select = document.getElementById(`status-${idx}`);
    if (! chk.checked) {
        if (select.value === 'Hadir') {
            select.value = 'Alpa';
        }
    } else {
        select.value = 'Hadir';
    }
    hitungUlang();
}

function tandaiSemuaHadir() {
    document.querySelectorAll('.chk-hadir').forEach(chk => {
        chk.checked = true;
        const sel = document.getElementById(`status-${chk.dataset.idx}`);
        if (sel) sel.value = 'Hadir';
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
        if (chk) {
            chk.checked = (sel.value === 'Hadir');
        }
        if (sel.value === 'Hadir') hadir++;
        else if (sel.value === 'Sakit') sakit++;
        else if (sel.value === 'Izin') izin++;
        else alpa++;
    });
    const elHadir = document.getElementById('countHadir');
    if (elHadir) elHadir.textContent = hadir;
    const elSakit = document.getElementById('countSakit');
    if (elSakit) elSakit.textContent = sakit;
    const elIzin = document.getElementById('countIzin');
    if (elIzin) elIzin.textContent = izin;
    const elAlpa = document.getElementById('countAlpa');
    if (elAlpa) elAlpa.textContent = alpa;
}

document.addEventListener('DOMContentLoaded', hitungUlang);
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views/internal/presensi/index.blade.php ENDPATH**/ ?>