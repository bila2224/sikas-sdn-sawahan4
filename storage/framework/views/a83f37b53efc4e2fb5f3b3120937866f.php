<?php $__env->startSection('title', 'Rekap Presensi Siswa'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('internal.presensi._tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<div class="card" style="border-radius:14px;box-shadow:0 2px 8px rgba(0,0,0,0.04);margin-bottom:16px">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
    <div>
      <h2 style="font-size:16px;font-weight:800;color:var(--text-main);margin:0 0 4px">📊 Monitoring & Rekap Presensi Siswa</h2>
      <p style="font-size:12px;color:var(--text-muted);margin:0">
        Status input harian 36 rombel (Kelas 1 A–F s/d 6 A–F) serta daftar siswa tidak masuk per tanggal.
      </p>
    </div>
    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
      <form method="GET" action="<?php echo e(route('portal.presensi.rekap')); ?>" id="formTglRekap">
        <input type="date" name="tanggal" value="<?php echo e($tanggal->format('Y-m-d')); ?>" onchange="document.getElementById('formTglRekap').submit()"
               min="2000-01-01" max="<?php echo e(now()->format('Y-m-d')); ?>"
               style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px;font-weight:600;background:#fff">
      </form>
      <a href="<?php echo e(route('portal.presensi.rekap')); ?>" class="ph-tag" style="text-decoration:none;font-size:12px">📅 Hari Ini</a>
      <button type="button" onclick="document.getElementById('modalExport').style.display='flex'" 
              style="background:#0288d1;color:#fff;border:none;border-radius:8px;padding:9px 18px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(2,136,209,0.3)">
        <span>📊</span> Export Spreadsheet (1–12 Bulan)
      </button>
    </div>
  </div>

  <?php
    $totalKelasCount = $ringkasanKelas->count();
    $sudahInputCount = $ringkasanKelas->where('sudahInput', true)->count();
    $belumInputCount = $totalKelasCount - $sudahInputCount;
    $persenInput = $totalKelasCount > 0 ? round(($sudahInputCount / $totalKelasCount) * 100) : 0;
  ?>

  
  <div style="margin-top:16px;padding:12px 16px;background:#f8faff;border-radius:10px;border:1px solid #e0ecff;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
    <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap">
      <span style="font-size:24px">🏫</span>
      <div>
        <div style="font-size:13px;font-weight:800;color:#0b4d8c">
          Progress Presensi: <?php echo e($sudahInputCount); ?> dari <?php echo e($totalKelasCount); ?> Kelas Sudah Diisi (<?php echo e($persenInput); ?>%)
        </div>
        <div style="font-size:12px;color:var(--text-muted)">
          Tanggal: <strong><?php echo e($tanggal->translatedFormat('l, d F Y')); ?></strong> · Tahun Ajaran: <strong><?php echo e($tahunAjaranAktif->nama ?? '-'); ?></strong>
        </div>
      </div>
    </div>
    <div style="display:flex;gap:10px">
      <span class="pill" style="background:#e8f8f0;color:#1a7a4a;font-weight:700">✓ Sudah: <?php echo e($sudahInputCount); ?></span>
      <span class="pill" style="background:#fde8e8;color:#8a1a1a;font-weight:700">⚠️ Belum: <?php echo e($belumInputCount); ?></span>
    </div>
  </div>
</div>




<div class="card" style="border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,0.04);margin-bottom:16px;border:1px solid <?php echo e($totalTidakMasuk > 0 ? '#fed7d7' : '#c6f6d5'); ?>">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:10px">
    <div style="display:flex;align-items:center;gap:10px">
      <span style="font-size:24px"><?php echo e($totalTidakMasuk > 0 ? '🚨' : '🎉'); ?></span>
      <div>
        <h3 style="font-size:16px;font-weight:800;margin:0;color:var(--text-main)">
          Rekapan Siswa Tidak Masuk — <?php echo e($tanggal->translatedFormat('d F Y')); ?>

        </h3>
        <p style="font-size:12px;color:var(--text-muted);margin:2px 0 0">
          Daftar siswa yang tercatat Sakit, Izin, atau Alpha dari kelas yang sudah diabsen hari ini.
        </p>
      </div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <span class="pill" style="background:#fee2e2;color:#991b1b;font-weight:800">
        Total Tidak Masuk: <?php echo e($totalTidakMasuk); ?> Siswa
      </span>
      <span class="pill" style="background:#ffedd5;color:#9a3412;font-weight:700">
        🟠 Sakit: <?php echo e($totalSakit); ?>

      </span>
      <span class="pill" style="background:#e0f2fe;color:#075985;font-weight:700">
        🔵 Izin: <?php echo e($totalIzin); ?>

      </span>
      <span class="pill" style="background:#fef2f2;color:#b91c1c;font-weight:700">
        🔴 Alpha: <?php echo e($totalAlpa); ?>

      </span>
    </div>
  </div>

  <?php if($totalTidakMasuk === 0): ?>
    <div style="background:#f0faf4;border:1px solid #b8e6cc;border-radius:10px;padding:20px;text-align:center;color:#1a7a4a">
      <div style="font-size:32px;margin-bottom:4px">🌟</div>
      <div style="font-weight:800;font-size:14px">Nihil Siswa Tidak Masuk</div>
      <p style="font-size:12px;margin:2px 0 0;color:var(--text-muted)">
        Tidak ada siswa yang tercatat sakit, izin, atau alpa pada tanggal <?php echo e($tanggal->translatedFormat('d F Y')); ?>.
      </p>
    </div>
  <?php else: ?>
    
    <div style="display:flex;gap:8px;margin-bottom:12px;flex-wrap:wrap">
      <button type="button" onclick="filterTidakMasuk('semua')" class="btn-tm-filter active" data-f="semua"
              style="padding:5px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:1px solid #0288d1;background:#0288d1;color:#fff">
        Semua (<?php echo e($totalTidakMasuk); ?>)
      </button>
      <button type="button" onclick="filterTidakMasuk('Sakit')" class="btn-tm-filter" data-f="Sakit"
              style="padding:5px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:1px solid #fed7aa;background:#fff7ed;color:#c2410c">
        🟠 Sakit (<?php echo e($totalSakit); ?>)
      </button>
      <button type="button" onclick="filterTidakMasuk('Izin')" class="btn-tm-filter" data-f="Izin"
              style="padding:5px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:1px solid #bae6fd;background:#f0f9ff;color:#0284c7">
        🔵 Izin (<?php echo e($totalIzin); ?>)
      </button>
      <button type="button" onclick="filterTidakMasuk('Alpa')" class="btn-tm-filter" data-f="Alpa"
              style="padding:5px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:1px solid #fecaca;background:#fef2f2;color:#dc2626">
        🔴 Alpha (<?php echo e($totalAlpa); ?>)
      </button>
    </div>

    <div style="overflow-x:auto">
      <table class="mini-table" style="width:100%;border-collapse:collapse;font-size:12px">
        <thead>
          <tr style="background:#f8fafc;border-bottom:2px solid var(--border);text-align:left;color:var(--text-muted)">
            <th style="padding:10px;width:30px">No</th>
            <th style="padding:10px;width:80px">Kelas</th>
            <th style="padding:10px">Nama Siswa & NIS</th>
            <th style="padding:10px;width:110px;text-align:center">Status</th>
            <th style="padding:10px">Alasan / Keterangan</th>
            <th style="padding:10px">Orang Tua / No. WhatsApp</th>
            <th style="padding:10px">Guru Pencatat</th>
          </tr>
        </thead>
        <tbody>
          <?php $__currentLoopData = $siswaTidakMasuk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $tm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $s = $tm->siswa;
              $wali = $s ? $s->waliMurid->first() : null;
              $badgeBg = match($tm->status) {
                'Sakit' => '#ffedd5',
                'Izin' => '#e0f2fe',
                default => '#fee2e2',
              };
              $badgeColor = match($tm->status) {
                'Sakit' => '#9a3412',
                'Izin' => '#075985',
                default => '#991b1b',
              };
            ?>
            <tr class="row-tm-item" data-status="<?php echo e($tm->status); ?>" style="border-bottom:1px solid #edf2f7;transition:background .15s" onmouseover="this.style.background='#fafcff'" onmouseout="this.style.background='transparent'">
              <td style="padding:10px;color:var(--text-muted)"><?php echo e($i + 1); ?></td>
              <td style="padding:10px">
                <span style="font-weight:800;color:#0288d1;background:#eef4ff;padding:3px 8px;border-radius:6px;border:1px solid #d0e2ff">
                  <?php echo e($tm->kelas ? $tm->kelas->tingkat . $tm->kelas->rombel : '-'); ?>

                </span>
              </td>
              <td style="padding:10px">
                <div style="font-weight:700;color:var(--text-main)"><?php echo e($s ? $s->nama_lengkap : '-'); ?></div>
                <small style="color:var(--text-muted)">NIS: <?php echo e($s ? $s->nis : '-'); ?> · <?php echo e($s && $s->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'); ?></small>
              </td>
              <td style="padding:10px;text-align:center">
                <span class="pill" style="background:<?php echo e($badgeBg); ?>;color:<?php echo e($badgeColor); ?>;font-weight:800;padding:3px 10px;font-size:11px">
                  <?php echo e($tm->status === 'Sakit' ? '🟠 Sakit' : ($tm->status === 'Izin' ? '🔵 Izin' : '🔴 Alpha')); ?>

                </span>
              </td>
              <td style="padding:10px">
                <?php if($tm->keterangan): ?>
                  <span style="font-style:italic;color:var(--text-main)">"<?php echo e($tm->keterangan); ?>"</span>
                <?php else: ?>
                  <span style="color:var(--text-muted);font-style:italic">- Tanpa keterangan rinci -</span>
                <?php endif; ?>
              </td>
              <td style="padding:10px">
                <?php if($wali): ?>
                  <div style="font-weight:600"><?php echo e($wali->nama_wali); ?> <small style="color:var(--text-muted)">(<?php echo e($wali->hubungan); ?>)</small></div>
                  <?php if($wali->no_wa): ?>
                    <?php
                      $waClean = preg_replace('/[^0-9]/', '', $wali->no_wa);
                      if (str_starts_with($waClean, '0')) {
                          $waClean = '62' . substr($waClean, 1);
                      }
                    ?>
                    <a href="https://wa.me/<?php echo e($waClean); ?>?text=Halo%20Bapak%2FIbu%20<?php echo e(urlencode($wali->nama_wali)); ?>%2C%20kami%20dari%20SDN%20Sawahan%204%20Surabaya%20mengonfirmasi%20kehadiran%20<?php echo e(urlencode($s->nama_lengkap)); ?>%20hari%20ini." 
                       target="_blank" style="color:#1a7a4a;font-size:11px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:4px">
                      <span>💬 WA: <?php echo e($wali->no_wa); ?></span>
                    </a>
                  <?php else: ?>
                    <small style="color:var(--text-muted)">No WA belum ada</small>
                  <?php endif; ?>
                <?php else: ?>
                  <small style="color:var(--text-muted)">Belum ada data wali</small>
                <?php endif; ?>
              </td>
              <td style="padding:10px;color:var(--text-muted)">
                <?php echo e($tm->pencatat ? $tm->pencatat->nama : ($tm->kelas && $tm->kelas->waliKelas ? $tm->kelas->waliKelas->nama_lengkap : '-')); ?>

              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>




<div class="card" style="border-radius:14px;box-shadow:0 2px 8px rgba(0,0,0,0.04);margin-bottom:16px">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:12px">
    <h3 style="font-size:15px;font-weight:800;margin:0;color:var(--text-main)">
      🏫 Status Input Absensi per Rombel Kelas (1A–6F)
    </h3>
    
    <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center">
      <button type="button" onclick="filterTingkat('semua')" class="btn-tingkat active" data-t="semua"
              style="padding:5px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:1px solid #0288d1;background:#0288d1;color:#fff">
        Semua (<?php echo e($totalKelasCount); ?>)
      </button>
      <?php $__currentLoopData = range(1, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
          $kelasTingkat = $ringkasanKelas->filter(fn($r) => $r->kelas->tingkat == $t);
          $sudahTingkat = $kelasTingkat->where('sudahInput', true)->count();
        ?>
        <button type="button" onclick="filterTingkat('<?php echo e($t); ?>')" class="btn-tingkat" data-t="<?php echo e($t); ?>"
                style="padding:5px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:1px solid #d0e2ff;background:#eef4ff;color:#0b4d8c">
          Kelas <?php echo e($t); ?> (<?php echo e($sudahTingkat); ?>/<?php echo e($kelasTingkat->count()); ?>)
        </button>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>

  
  <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(280px, 1fr));gap:14px" id="gridKelas">
    <?php $__currentLoopData = $ringkasanKelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="card card-kelas-item" data-tingkat="<?php echo e($r->kelas->tingkat); ?>" 
           style="margin-bottom:0;border-radius:12px;box-shadow:0 1px 6px rgba(0,0,0,0.03);border:1px solid <?php echo e($r->sudahInput ? '#b8e6cc' : '#f0d0d0'); ?>;background:<?php echo e($r->sudahInput ? '#fafefb' : '#fff'); ?>">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
          <div style="display:flex;align-items:center;gap:6px">
            <span style="font-size:18px">🏫</span>
            <strong style="font-size:15px;color:var(--text-main)">Kelas <?php echo e($r->kelas->tingkat); ?><?php echo e($r->kelas->rombel); ?></strong>
          </div>
          <?php if($r->sudahInput): ?>
            <span class="pill" style="background:#e8f8f0;color:#1a7a4a;font-weight:700;font-size:11px">✓ Sudah Diisi</span>
          <?php else: ?>
            <span class="pill" style="background:#fde8e8;color:#8a1a1a;font-weight:700;font-size:11px">⏳ Belum Diisi</span>
          <?php endif; ?>
        </div>

        <div style="font-size:12px;color:var(--text-muted);margin-bottom:10px">
          Wali: <strong style="color:var(--text-main)"><?php echo e($r->kelas->waliKelas ? $r->kelas->waliKelas->nama_lengkap : 'Belum Ada Wali'); ?></strong>
        </div>

        <?php if($r->sudahInput): ?>
          <div style="display:flex;gap:10px;font-size:12px;color:var(--text-muted);margin-bottom:14px;background:#f0faf4;padding:8px 10px;border-radius:8px">
            <span>🟢 <b><?php echo e($r->hadir); ?></b> Hdr</span>
            <span>🟠 <b><?php echo e($r->sakit); ?></b> Skt</span>
            <span>🔵 <b><?php echo e($r->izin); ?></b> Izn</span>
            <span>🔴 <b><?php echo e($r->alpa); ?></b> Alp</span>
          </div>
        <?php else: ?>
          <p style="font-size:12px;color:var(--text-muted);margin:0 0 14px;min-height:36px">
            Absensi belum diinput oleh guru kelas <?php echo e($r->kelas->tingkat); ?><?php echo e($r->kelas->rombel); ?>.
          </p>
        <?php endif; ?>

        <div style="display:flex;justify-content:space-between;align-items:center">
          <a href="<?php echo e(route('portal.presensi.index', ['kelas_id' => $r->kelas->id, 'tanggal' => $tanggal->format('Y-m-d')])); ?>"
             style="display:inline-block;background:<?php echo e($r->sudahInput ? '#edf2f7' : '#0288d1'); ?>;color:<?php echo e($r->sudahInput ? 'var(--text-main)' : '#fff'); ?>;border-radius:8px;padding:7px 16px;font-size:12px;font-weight:700;text-decoration:none">
            <?php echo e($r->sudahInput ? '✏️ Lihat / Ubah' : '📝 Input Presensi'); ?>

          </a>
          <?php if($kelasWaliLogin && $kelasWaliLogin->id === $r->kelas->id): ?>
            <span style="font-size:11px;font-weight:700;color:#27ae60">⭐ Kelas Anda</span>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</div>




<div id="modalExport" style="display:none;position:fixed;inset:0;background:rgba(11,31,54,.6);z-index:999;align-items:center;justify-content:center;padding:20px;backdrop-blur:2px">
  <div style="background:#fff;border-radius:16px;max-width:540px;width:100%;padding:28px;position:relative;box-shadow:0 12px 30px rgba(0,0,0,0.25);max-height:90vh;overflow-y:auto">
    <button type="button" onclick="document.getElementById('modalExport').style.display='none'"
            style="position:absolute;top:18px;right:18px;background:none;border:none;font-size:20px;cursor:pointer;color:var(--text-muted)">✕</button>

    <div style="font-size:18px;font-weight:800;color:var(--text-main);margin-bottom:4px">📊 Export Data Absensi ke Spreadsheet</div>
    <p style="font-size:12px;color:var(--text-muted);margin-bottom:18px">
      Unduh rekapan presensi siswa untuk rentang 1 s/d 12 bulan sesuai kelas yang diinginkan.
    </p>

    <form method="GET" action="<?php echo e(route('portal.presensi.export')); ?>">
      
      <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">📅 Rentang Periode Bulan (1–12 Bulan)</label>
      
      <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:10px">
        <button type="button" onclick="setPresetBulan(1)" 
                style="padding:4px 10px;font-size:11px;font-weight:600;background:#f0f4f8;border:1px solid #d0dbe5;border-radius:6px;cursor:pointer">
          1 Bulan Ini
        </button>
        <button type="button" onclick="setPresetSemester(1)" 
                style="padding:4px 10px;font-size:11px;font-weight:600;background:#f0f4f8;border:1px solid #d0dbe5;border-radius:6px;cursor:pointer">
          Semester Ganjil (6 Bln)
        </button>
        <button type="button" onclick="setPresetSemester(2)" 
                style="padding:4px 10px;font-size:11px;font-weight:600;background:#f0f4f8;border:1px solid #d0dbe5;border-radius:6px;cursor:pointer">
          Semester Genap (6 Bln)
        </button>
        <button type="button" onclick="setPreset1Tahun()" 
                style="padding:4px 10px;font-size:11px;font-weight:600;background:#eef4ff;border:1px solid #b9ddf5;color:#0b4d8c;border-radius:6px;cursor:pointer">
          1 Tahun Penuh (12 Bln)
        </button>
      </div>

      <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
        <input type="month" id="inBulanAwal" name="bulan_awal" value="<?php echo e(now()->startOfYear()->format('Y-m')); ?>" required 
               min="2000-01" max="<?php echo e(now()->format('Y-m')); ?>"
               style="flex:1;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px;font-weight:600">
        <span style="font-size:12px;color:var(--text-muted);font-weight:700">s/d</span>
        <input type="month" id="inBulanAkhir" name="bulan_akhir" value="<?php echo e(now()->format('Y-m')); ?>" required 
               min="2000-01" max="<?php echo e(now()->format('Y-m')); ?>"
               style="flex:1;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px;font-weight:600">
      </div>
      <small style="color:var(--text-muted);display:block;margin-bottom:18px">Data akan diakumulasikan sepanjang rentang bulan tersebut.</small>

      
      <label style="font-size:12px;font-weight:700;display:block;margin-bottom:8px">🏫 Pilihan Rombel Kelas</label>
      <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:14px">
        <label style="display:flex;align-items:center;gap:10px;font-size:13px;border:1px solid var(--border);border-radius:8px;padding:10px 14px;cursor:pointer;background:#f8fafc">
          <input type="radio" name="cakupan" value="satu_kelas" checked onchange="toggleCakupan()"> 
          <div>
            <strong>Satu Rombel Kelas Tertentu</strong>
            <small style="display:block;color:var(--text-muted)">Pilih salah satu rombel (cth: Kelas 3A, 1F, dll)</small>
          </div>
        </label>
        <label style="display:flex;align-items:center;gap:10px;font-size:13px;border:1px solid var(--border);border-radius:8px;padding:10px 14px;cursor:pointer;background:#f8fafc">
          <input type="radio" name="cakupan" value="satu_tingkat" onchange="toggleCakupan()"> 
          <div>
            <strong>Satu Tingkat Kelas</strong>
            <small style="display:block;color:var(--text-muted)">Seluruh rombel A s/d F di tingkat tersebut (cth: semua kelas 3)</small>
          </div>
        </label>
        <label style="display:flex;align-items:center;gap:10px;font-size:13px;border:1px solid var(--border);border-radius:8px;padding:10px 14px;cursor:pointer;background:#f8fafc">
          <input type="radio" name="cakupan" value="semua_kelas" onchange="toggleCakupan()"> 
          <div>
            <strong>Seluruh Sekolah (Kelas 1A s/d 6F)</strong>
            <small style="display:block;color:var(--text-muted)">Total seluruh 36 rombel aktif</small>
          </div>
        </label>
      </div>

      
      <div id="wrapPilihKelas" style="margin-bottom:16px">
        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Pilih Rombel Kelas</label>
        <select name="kelas_id" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;font-weight:600">
          <?php $__currentLoopData = range(1, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <optgroup label="── Kelas <?php echo e($t); ?> (Rombel A–F) ──">
              <?php $__currentLoopData = $daftarKelas->where('tingkat', $t); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $isKelasSaya = $kelasWaliLogin && $kelasWaliLogin->id === $k->id; ?>
                <option value="<?php echo e($k->id); ?>" <?php echo e($isKelasSaya ? 'selected' : ''); ?>>
                  Kelas <?php echo e($k->tingkat); ?><?php echo e($k->rombel); ?> (Wali: <?php echo e($k->waliKelas ? $k->waliKelas->nama_lengkap : 'Belum Ada'); ?>) <?php echo e($isKelasSaya ? '⭐ [Kelas Anda]' : ''); ?>

                </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </optgroup>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>

      
      <div id="wrapPilihTingkat" style="display:none;margin-bottom:16px">
        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Pilih Tingkat Kelas</label>
        <select name="tingkat" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;font-weight:600">
          <?php $__currentLoopData = range(1, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($t); ?>">Tingkat Kelas <?php echo e($t); ?> (Seluruh Rombel 1A s/d 1F)</option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>

      
      <label style="font-size:12px;font-weight:700;display:block;margin-bottom:8px">📄 Format Data Spreadsheet yang Diinginkan</label>
      <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:20px">
        <label style="display:flex;align-items:start;gap:10px;font-size:12px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;cursor:pointer">
          <input type="radio" name="jenis_laporan" value="rekap_kehadiran" checked style="margin-top:2px">
          <div>
            <strong>1. Rekapitulasi Kehadiran Siswa (H / S / I / A & % Kehadiran)</strong>
            <small style="display:block;color:var(--text-muted)">Rekap akumulatif per siswa: Total Hadir, Sakit, Izin, Alpha, dan Persentase Kehadiran.</small>
          </div>
        </label>
        <label style="display:flex;align-items:start;gap:10px;font-size:12px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;cursor:pointer">
          <input type="radio" name="jenis_laporan" value="riwayat_tidak_masuk" style="margin-top:2px">
          <div>
            <strong>2. Daftar Rinci Siswa Tidak Masuk & Alasan/Keterangan</strong>
            <small style="display:block;color:var(--text-muted)">Daftar kronologis setiap siswa yang Sakit, Izin, atau Alpha beserta tanggal kejadian dan keterangannya.</small>
          </div>
        </label>
        <label style="display:flex;align-items:start;gap:10px;font-size:12px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;cursor:pointer">
          <input type="radio" name="jenis_laporan" value="rekap_per_kelas" style="margin-top:2px">
          <div>
            <strong>3. Ringkasan Angka Per Rombel Kelas</strong>
            <small style="display:block;color:var(--text-muted)">Tabel ringkas per rombel: Total Hadir, Sakit, Izin, Alpha sekolah.</small>
          </div>
        </label>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:14px;border-top:1px solid var(--border)">
        <button type="button" onclick="document.getElementById('modalExport').style.display='none'" 
                style="background:#eee;color:var(--text-main);border:none;border-radius:8px;padding:10px 18px;font-size:13px;font-weight:600;cursor:pointer">
          Batal
        </button>
        <button type="submit" 
                style="background:#0288d1;color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:800;cursor:pointer;box-shadow:0 2px 8px rgba(2,136,209,0.3)">
          📊 Download Spreadsheet (CSV)
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function filterTidakMasuk(status) {
    document.querySelectorAll('.btn-tm-filter').forEach(b => {
        if (b.dataset.f === status) {
            b.style.background = '#0288d1';
            b.style.color = '#fff';
            b.style.borderColor = '#0288d1';
        } else {
            b.style.background = '#f8fafc';
            b.style.color = 'var(--text-main)';
            b.style.borderColor = 'var(--border)';
        }
    });

    const rows = document.querySelectorAll('.row-tm-item');
    rows.forEach(r => {
        if (status === 'semua' || r.dataset.status === status) {
            r.style.display = '';
        } else {
            r.style.display = 'none';
        }
    });
}

function filterTingkat(tingkat) {
    document.querySelectorAll('.btn-tingkat').forEach(b => {
        if (b.dataset.t === String(tingkat)) {
            b.style.background = '#0288d1';
            b.style.color = '#fff';
            b.style.borderColor = '#0288d1';
        } else {
            b.style.background = '#eef4ff';
            b.style.color = '#0b4d8c';
            b.style.borderColor = '#d0e2ff';
        }
    });

    const items = document.querySelectorAll('.card-kelas-item');
    items.forEach(it => {
        if (tingkat === 'semua' || it.dataset.tingkat === String(tingkat)) {
            it.style.display = 'block';
        } else {
            it.style.display = 'none';
        }
    });
}

function toggleCakupan() {
    const cakupan = document.querySelector('input[name="cakupan"]:checked').value;
    document.getElementById('wrapPilihKelas').style.display = cakupan === 'satu_kelas' ? 'block' : 'none';
    document.getElementById('wrapPilihTingkat').style.display = cakupan === 'satu_tingkat' ? 'block' : 'none';
}

function setPresetBulan(jmlBulan) {
    const now = new Date();
    const curYear = now.getFullYear();
    const curMonth = String(now.getMonth() + 1).padStart(2, '0');
    document.getElementById('inBulanAwal').value = `${curYear}-${curMonth}`;
    document.getElementById('inBulanAkhir').value = `${curYear}-${curMonth}`;
}

function setPresetSemester(sem) {
    const now = new Date();
    const curYear = now.getFullYear();
    if (sem === 1) {
        document.getElementById('inBulanAwal').value = `${curYear}-07`;
        document.getElementById('inBulanAkhir').value = `${curYear}-12`;
    } else {
        document.getElementById('inBulanAwal').value = `${curYear}-01`;
        document.getElementById('inBulanAkhir').value = `${curYear}-06`;
    }
}

function setPreset1Tahun() {
    const now = new Date();
    const curYear = now.getFullYear();
    // 1 Tahun Ajaran Penuh (Juli s/d Juni tahun berikutnya atau 12 bulan)
    document.getElementById('inBulanAwal').value = `${curYear}-01`;
    document.getElementById('inBulanAkhir').value = `${curYear}-12`;
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views/internal/presensi/rekap.blade.php ENDPATH**/ ?>