<?php $__env->startSection('title', 'Kehadiran Saya'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('internal.portal-guru._tabs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px;border-radius:10px;margin-bottom:14px"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(isset($errors) && $errors->any()): ?>
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px;border-radius:10px;margin-bottom:14px"><?php echo e($errors->first()); ?></div>
<?php endif; ?>

<?php
  $currCarbon = \Carbon\Carbon::createFromDate($tahun, $bulan, 1);
  $prevCarbon = $currCarbon->copy()->subMonth();
  $nextCarbon = $currCarbon->copy()->addMonth();
  $tahunSekarang = now()->year;
  $tglHariIniStr = now()->format('Y-m-d');
  $tglAwalBulan = $currCarbon->copy()->startOfMonth();
  $offset = $tglAwalBulan->dayOfWeekIso - 1; // Senin = 0
  $jumlahHari = $currCarbon->daysInMonth;
  $warnaStatus = [
      'Hadir' => '#e8f8f0',
      'Izin'  => '#fef3e2',
      'Sakit' => '#e6f1fb',
      'Alpa'  => '#fde8e8',
  ];
?>

<div class="page-header" style="margin-bottom:16px">
  <div class="ph-row" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
    <div>
      <h1 style="display:flex;align-items:center;gap:8px">
        <span>📅</span> Kehadiran Guru & Kalender Rekap
      </h1>
      <p style="margin:2px 0 0">
        <?php echo e($guru->nama_lengkap); ?> (<?php echo e($guru->jabatan); ?>) &bull; Rekap bulan <strong><?php echo e($currCarbon->translatedFormat('F Y')); ?></strong> (Aktif 2000 &mdash; <?php echo e($tahunSekarang); ?>)
      </p>
    </div>

    <?php if($isAdminOrKepsek && $daftarGuru->count() > 1): ?>
      <form method="GET" action="<?php echo e(route('portal.guru.kehadiran')); ?>" style="display:flex;align-items:center;gap:8px">
        <input type="hidden" name="bulan" value="<?php echo e($bulan); ?>">
        <input type="hidden" name="tahun" value="<?php echo e($tahun); ?>">
        <label style="font-size:12px;font-weight:700;color:var(--text-muted)">Pilih Guru:</label>
        <select name="guru_id" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:6px 12px;font-size:12px;font-weight:600;background:#fff">
          <?php $__currentLoopData = $daftarGuru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($g->id); ?>" <?php echo e($guru->id == $g->id ? 'selected' : ''); ?>><?php echo e($g->nama_lengkap); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </form>
    <?php endif; ?>
  </div>
</div>

<div style="display:grid;grid-template-columns:1.05fr 1.35fr;gap:18px;align-items:start">
  
  
  <div style="display:flex;flex-direction:column;gap:16px">
    
    
    <div class="card" style="border-radius:12px">
      <?php if($absenHariIni): ?>
        <div style="text-align:center;padding:12px">
          <div style="font-size:30px;margin-bottom:6px">✅</div>
          <div style="font-weight:800;font-size:14px;color:var(--text-main)">Tercatat Hadir Hari Ini</div>
          <small style="color:var(--text-muted)">
            Status: <strong><?php echo e($absenHariIni->status); ?></strong> &bull; Jam: <?php echo e($absenHariIni->jam_masuk ? \Carbon\Carbon::parse($absenHariIni->jam_masuk)->format('H:i') : '-'); ?> &bull; <?php echo e($absenHariIni->jarak_meter !== null ? $absenHariIni->jarak_meter.'m dari sekolah' : 'GPS valid'); ?>

          </small>
        </div>
      <?php else: ?>
        <div style="text-align:center;padding:10px">
          <button id="btnAbsen" onclick="mulaiAbsen()" 
                  style="background:var(--primary-deep);color:#fff;border:none;border-radius:8px;padding:11px 24px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;box-shadow:0 2px 6px rgba(2,136,209,0.3)">
            <span>📍</span> Presensi Sekarang (GPS Hari Ini)
          </button>
          <div id="statusAbsen" style="margin-top:8px;font-size:12px"></div>
        </div>
      <?php endif; ?>
    </div>

    
    <div class="card" style="border-radius:12px">
      <div style="background:#f0f7ff;border:1px solid #cce3ff;border-radius:10px;padding:12px 14px;margin-bottom:16px">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px">
          <span style="font-size:11px;font-weight:800;color:#0b4d8c;text-transform:uppercase;letter-spacing:0.5px">📅 Tanggal Kalender Dipilih</span>
          <span id="badgeStatusTerpilih" class="pill" style="font-size:11px;background:#f1f1f1;color:var(--text-muted)">
            <?php echo e($absenHariIni ? $absenHariIni->status : 'Belum Ada Presensi'); ?>

          </span>
        </div>
        <div id="lblTanggalTerpilihText" style="font-size:15px;font-weight:800;color:var(--text-main);margin-bottom:4px">
          <?php echo e(now()->translatedFormat('l, d F Y')); ?>

        </div>
        <div id="infoStatusTerpilih" style="font-size:11px;color:var(--text-muted)">
          <?php if($absenHariIni): ?>
            <strong>Tercatat:</strong> <?php echo e($absenHariIni->status); ?> (<?php echo e($absenHariIni->jam_masuk ? \Carbon\Carbon::parse($absenHariIni->jam_masuk)->format('H:i') : '-'); ?>). Klik tanggal lain di kalender (tahun 2000 s/d sekarang) untuk melihat atau mengedit.
          <?php else: ?>
            Belum ada catatan presensi pada tanggal ini. Klik tanggal mana pun di kalender sebelah kanan untuk memilih & mengedit.
          <?php endif; ?>
        </div>
      </div>

      
      <?php if($isAdminOrKepsek): ?>
        <div style="border-bottom:1px dashed #d0d7de;padding-bottom:16px;margin-bottom:16px">
          <div style="display:flex;align-items:center;gap:6px;margin-bottom:8px">
            <span style="font-size:14px">⚡</span>
            <h4 style="margin:0;font-size:13px;font-weight:800;color:var(--primary-deep)">Edit Status Langsung (Akses Admin)</h4>
          </div>
          <p style="font-size:11px;color:var(--text-muted);margin:0 0 10px">
            Ubah status kehadiran guru ini untuk tanggal terpilih secara langsung (tersimpan di rekap).
          </p>

          <form method="POST" action="<?php echo e(route('portal.presensi-guru.manual')); ?>" style="display:flex;flex-direction:column;gap:10px">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="guru_id" value="<?php echo e($guru->id); ?>">
            <input type="hidden" name="tanggal" id="inputTglAdmin" value="<?php echo e(now()->format('Y-m-d')); ?>">

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
              <div>
                <label style="font-size:11px;font-weight:700;display:block;margin-bottom:4px">Status Kehadiran</label>
                <select name="status" id="selAdminStatus" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px;font-weight:600">
                  <option value="Hadir">Hadir</option>
                  <option value="Izin">Izin</option>
                  <option value="Sakit">Sakit</option>
                  <option value="Alpa">Alpa</option>
                </select>
              </div>
              <div>
                <label style="font-size:11px;font-weight:700;display:block;margin-bottom:4px">Keterangan (Opsional)</label>
                <input type="text" name="keterangan" id="inputAdminKet" placeholder="Catatan admin..."
                       style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px">
              </div>
            </div>

            <button type="submit" style="background:#0288d1;color:#fff;border:none;border-radius:8px;padding:9px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:6px">
              <span>💾</span> Simpan Perubahan Presensi (Admin)
            </button>
          </form>
        </div>
      <?php endif; ?>

      
      <div>
        <div class="card-header" style="padding:0 0 10px;margin-bottom:12px;border-bottom:1px solid var(--border)">
          <h3 style="font-size:14px;font-weight:800;margin:0">🚫 Form Izin / Lapor Ketidakhadiran</h3>
        </div>

        <form method="POST" action="<?php echo e(route('portal.izin-guru.store')); ?>" enctype="multipart/form-data">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="dari_kehadiran" value="1">
          
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px">
            <div>
              <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px">Tanggal Mulai *</label>
              <input type="date" name="tgl_mulai" id="inputTglMulai" value="<?php echo e(now()->format('Y-m-d')); ?>" 
                     min="2000-01-01" max="<?php echo e(now()->format('Y-m-d')); ?>" required 
                     onchange="syncTanggalManual(this.value)"
                     style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px;font-weight:600">
            </div>
            <div>
              <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px">Tanggal Selesai *</label>
              <input type="date" name="tgl_selesai" id="inputTglSelesai" value="<?php echo e(now()->format('Y-m-d')); ?>" 
                     min="2000-01-01" max="<?php echo e(now()->format('Y-m-d')); ?>" required
                     style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px;font-weight:600">
            </div>
          </div>

          <div style="margin-bottom:12px">
            <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px">Jenis Alasan *</label>
            <select name="jenis_izin" id="inputJenisIzin" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px">
              <option value="Sakit">Sakit</option>
              <option value="Izin Pribadi">Izin Pribadi</option>
              <option value="Cuti">Cuti</option>
              <option value="Dinas Luar">Dinas Luar</option>
              <option value="Lainnya">Lainnya</option>
            </select>
          </div>

          <div style="margin-bottom:12px">
            <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px">Keterangan / Alasan Lengkap *</label>
            <textarea name="alasan" id="inputAlasan" rows="2" required placeholder="Tuliskan alasan / keterangan lengkap..." 
                      style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-family:inherit;font-size:12px"></textarea>
          </div>

          <label for="fileIzinHariIni" style="display:block;border:2px dashed var(--border);border-radius:8px;padding:12px;text-align:center;cursor:pointer;margin-bottom:14px;background:#fafbfc">
            <div style="font-size:12px;font-weight:600">📎 Upload Surat / Bukti (Opsional)</div>
            <small style="color:var(--text-muted)">PDF, JPG, PNG &mdash; Maks. 3MB</small>
          </label>
          <input type="file" name="file_pendukung" id="fileIzinHariIni" accept=".pdf,.jpg,.jpeg,.png" style="display:none">

          <button type="submit" style="width:100%;background:#27ae60;color:#fff;border:none;border-radius:8px;padding:10px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:6px">
            <span>✅</span> Kirim Permohonan / Laporan
          </button>
        </form>
      </div>

    </div>

  </div>

  
  <div class="card" style="border-radius:12px">
    
    
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:14px;padding-bottom:12px;border-bottom:1px solid var(--border)">
      <div>
        <h3 style="margin:0 0 2px;font-size:15px;font-weight:800;color:var(--text-main);display:flex;align-items:center;gap:6px">
          <span>📅</span> <?php echo e($currCarbon->translatedFormat('F Y')); ?>

        </h3>
        <p style="margin:0;font-size:11px;color:var(--text-muted)">
          Pilih bulan & tahun (2000 &mdash; <?php echo e($tahunSekarang); ?>), klik tanggal untuk mengedit.
        </p>
      </div>

      
      <form method="GET" action="<?php echo e(route('portal.guru.kehadiran')); ?>" id="formFilterBulanTahun" style="display:flex;align-items:center;gap:6px;flex-wrap:wrap">
        <?php if($isAdminOrKepsek && $guru): ?>
          <input type="hidden" name="guru_id" value="<?php echo e($guru->id); ?>">
        <?php endif; ?>

        
        <?php if($prevCarbon->year >= 2000): ?>
          <a href="<?php echo e(route('portal.guru.kehadiran', array_merge(request()->query(), ['bulan' => $prevCarbon->month, 'tahun' => $prevCarbon->year]))); ?>" 
             style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid var(--border);background:#fff;color:var(--text-main);text-decoration:none;font-size:11px;font-weight:bold"
             title="Bulan Sebelumnya (<?php echo e($prevCarbon->translatedFormat('F Y')); ?>)">◀</a>
        <?php else: ?>
          <span style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid #eee;background:#fafafa;color:#ccc;font-size:11px">◀</span>
        <?php endif; ?>

        
        <select name="bulan" onchange="document.getElementById('formFilterBulanTahun').submit()" 
                style="border:1px solid var(--border);border-radius:6px;padding:5px 8px;font-size:12px;font-weight:700;background:#fff;cursor:pointer">
          <?php $__currentLoopData = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $namaBln): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($idx + 1); ?>" <?php echo e($bulan == ($idx + 1) ? 'selected' : ''); ?>><?php echo e($namaBln); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        
        <select name="tahun" onchange="document.getElementById('formFilterBulanTahun').submit()" 
                style="border:1px solid var(--border);border-radius:6px;padding:5px 8px;font-size:12px;font-weight:700;background:#fff;cursor:pointer">
          <?php for($th = $tahunSekarang; $th >= 2000; $th--): ?>
            <option value="<?php echo e($th); ?>" <?php echo e($tahun == $th ? 'selected' : ''); ?>><?php echo e($th); ?></option>
          <?php endfor; ?>
        </select>

        
        <?php if($nextCarbon->startOfMonth()->lte(now()->endOfMonth())): ?>
          <a href="<?php echo e(route('portal.guru.kehadiran', array_merge(request()->query(), ['bulan' => $nextCarbon->month, 'tahun' => $nextCarbon->year]))); ?>" 
             style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid var(--border);background:#fff;color:var(--text-main);text-decoration:none;font-size:11px;font-weight:bold"
             title="Bulan Berikutnya (<?php echo e($nextCarbon->translatedFormat('F Y')); ?>)">▶</a>
        <?php else: ?>
          <span style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid #eee;background:#fafafa;color:#ccc;font-size:11px">▶</span>
        <?php endif; ?>

        
        <?php if($bulan != now()->month || $tahun != $tahunSekarang): ?>
          <a href="<?php echo e(route('portal.guru.kehadiran', $isAdminOrKepsek && $guru ? ['guru_id' => $guru->id] : [])); ?>" 
             style="font-size:11px;font-weight:700;padding:5px 9px;background:#eef6fc;color:var(--primary-deep);border-radius:6px;text-decoration:none;border:1px solid #b9ddf5">
            ↺ Bulan Ini
          </a>
        <?php endif; ?>
      </form>
    </div>

    
    <div style="display:flex;gap:8px;margin-bottom:14px">
      <div style="flex:1;background:#e8f8f0;border:1px solid #c6f6d5;border-radius:8px;padding:8px;text-align:center">
        <div style="font-size:18px;font-weight:800;color:#1a7a4a"><?php echo e($rekap['hadir']); ?></div>
        <small style="font-size:11px;font-weight:600;color:#1a7a4a">Hadir</small>
      </div>
      <div style="flex:1;background:#fef3e2;border:1px solid #feebc8;border-radius:8px;padding:8px;text-align:center">
        <div style="font-size:18px;font-weight:800;color:#8a5a00"><?php echo e($rekap['izin']); ?></div>
        <small style="font-size:11px;font-weight:600;color:#8a5a00">Izin</small>
      </div>
      <div style="flex:1;background:#e6f1fb;border:1px solid #bee3f8;border-radius:8px;padding:8px;text-align:center">
        <div style="font-size:18px;font-weight:800;color:#1a5276"><?php echo e($rekap['sakit']); ?></div>
        <small style="font-size:11px;font-weight:600;color:#1a5276">Sakit</small>
      </div>
      <div style="flex:1;background:#fde8e8;border:1px solid #fed7d7;border-radius:8px;padding:8px;text-align:center">
        <div style="font-size:18px;font-weight:800;color:#8a1a1a"><?php echo e($rekap['alpa']); ?></div>
        <small style="font-size:11px;font-weight:600;color:#8a1a1a">Alpa</small>
      </div>
    </div>

    
    <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px;font-size:11px;text-align:center;font-weight:700;color:var(--text-muted);margin-bottom:8px">
      <?php $__currentLoopData = ['Sen','Sel','Rab','Kam','Jum','Sab','Min']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hari): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div style="padding:4px 0"><?php echo e($hari); ?></div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px" id="gridKalender">
      
      <?php for($i = 0; $i < $offset; $i++): ?>
        <div style="aspect-ratio:1;background:#fafbfc;border:1px dashed #edf2f7;border-radius:8px"></div>
      <?php endfor; ?>

      
      <?php for($tgl = 1; $tgl <= $jumlahHari; $tgl++): ?>
        <?php
          $tglStr = sprintf('%04d-%02d-%02d', $tahun, $bulan, $tgl);
          $data = $kehadiranBulan->get($tglStr);
          $isToday = $tglStr === $tglHariIniStr;
          $st = $data ? $data->status : '';
          $ket = $data ? ($data->keterangan ?? '') : '';
          $jam = ($data && $data->jam_masuk) ? \Carbon\Carbon::parse($data->jam_masuk)->format('H:i') : '';
          $badgeColor = [
              'Hadir' => ['bg' => '#1a7a4a', 'lbl' => '✓ Hadir'],
              'Izin'  => ['bg' => '#8a5a00', 'lbl' => '⚠️ Izin'],
              'Sakit' => ['bg' => '#1a5276', 'lbl' => '🏥 Sakit'],
              'Alpa'  => ['bg' => '#8a1a1a', 'lbl' => '✕ Alpa'],
          ];
        ?>

        <div class="cal-day-cell" id="cal-day-<?php echo e($tglStr); ?>" 
             data-tgl="<?php echo e($tglStr); ?>"
             data-status="<?php echo e($st); ?>"
             data-keterangan="<?php echo e($ket); ?>"
             data-jam="<?php echo e($jam); ?>"
             onclick="pilihTanggal('<?php echo e($tglStr); ?>', '<?php echo e($st); ?>', '<?php echo e(addslashes($ket)); ?>', '<?php echo e($jam); ?>')"
             title="<?php echo e($tglStr); ?>: <?php echo e($st ?: 'Belum ada presensi'); ?><?php echo e($jam ? ' (' . $jam . ')' : ''); ?><?php echo e($ket ? ' - ' . $ket : ''); ?> (Klik untuk edit/pilih)"
             style="aspect-ratio:1;display:flex;flex-direction:column;align-items:center;justify-content:center;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;position:relative;transition:all 0.15s ease;user-select:none;
                    background:<?php echo e($data ? $warnaStatus[$data->status] ?? '#f5f5f5' : '#fcfcfc'); ?>;
                    color:<?php echo e($data ? '#1a202c' : 'var(--text-muted)'); ?>;
                    border:<?php echo e($isToday ? '2px solid var(--primary-deep)' : '1px solid #e2e8f0'); ?>">
          
          <span style="font-size:<?php echo e($isToday ? '13px' : '12px'); ?>;font-weight:<?php echo e($isToday ? '800' : '700'); ?>;color:<?php echo e($isToday ? 'var(--primary-deep)' : 'inherit'); ?>">
            <?php echo e($tgl); ?>

          </span>

          <?php if($st): ?>
            <span style="font-size:8px;font-weight:800;margin-top:2px;padding:1px 3px;border-radius:3px;background:<?php echo e($badgeColor[$st]['bg'] ?? '#555'); ?>;color:#fff;line-height:1">
              <?php echo e($st === 'Hadir' ? '✓' : substr($st, 0, 1)); ?>

            </span>
          <?php elseif($isToday): ?>
            <span style="font-size:8px;font-weight:700;color:var(--primary-deep);margin-top:2px">Hari Ini</span>
          <?php endif; ?>
        </div>
      <?php endfor; ?>
    </div>

    
    <div style="display:flex;align-items:center;justify-content:space-between;margin-top:14px;padding-top:10px;border-top:1px solid #edf2f7;font-size:11px;color:var(--text-muted);flex-wrap:wrap;gap:8px">
      <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
        <span style="display:inline-flex;align-items:center;gap:4px">
          <span style="width:10px;height:10px;background:#e8f8f0;border:1px solid #a3d9b8;border-radius:3px"></span> Hadir
        </span>
        <span style="display:inline-flex;align-items:center;gap:4px">
          <span style="width:10px;height:10px;background:#fef3e2;border:1px solid #fbd38d;border-radius:3px"></span> Izin
        </span>
        <span style="display:inline-flex;align-items:center;gap:4px">
          <span style="width:10px;height:10px;background:#e6f1fb;border:1px solid #bee3f8;border-radius:3px"></span> Sakit
        </span>
        <span style="display:inline-flex;align-items:center;gap:4px">
          <span style="width:10px;height:10px;background:#fde8e8;border:1px solid #feb2b2;border-radius:3px"></span> Alpa
        </span>
      </div>
      <span style="font-style:italic">💡 Klik tanggal di atas untuk mengedit / lapor kehadiran</span>
    </div>

  </div>

</div>

<style>
.cal-day-cell:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(0,0,0,0.08);
  border-color: #0288d1 !important;
}
.cal-day-cell.selected {
  outline: 3px solid #0288d1 !important;
  box-shadow: 0 0 10px rgba(2,136,209,0.35) !important;
}
</style>

<script>
function pilihTanggal(tglStr, status, keterangan, jam) {
    // Reset active border on all cells
    document.querySelectorAll('.cal-day-cell').forEach(el => {
        el.classList.remove('selected');
    });

    // Highlight selected cell
    const cell = document.getElementById('cal-day-' + tglStr);
    if (cell) {
        cell.classList.add('selected');
    }

    // Sync input dates on forms
    const inTglMulai = document.getElementById('inputTglMulai');
    if (inTglMulai) inTglMulai.value = tglStr;
    const inTglSelesai = document.getElementById('inputTglSelesai');
    if (inTglSelesai) inTglSelesai.value = tglStr;
    const inTglAdmin = document.getElementById('inputTglAdmin');
    if (inTglAdmin) inTglAdmin.value = tglStr;

    // Format human-readable date
    const parts = tglStr.split('-');
    const dt = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const dateFormatted = dt.toLocaleDateString('id-ID', options);
    
    document.getElementById('lblTanggalTerpilihText').innerText = dateFormatted;

    const badge = document.getElementById('badgeStatusTerpilih');
    const info = document.getElementById('infoStatusTerpilih');

    if (status) {
        badge.innerText = status + (jam ? ' (' + jam + ')' : '');
        const colors = {
            'Hadir': { bg: '#e8f8f0', c: '#1a7a4a' },
            'Izin':  { bg: '#fef3e2', c: '#8a5a00' },
            'Sakit': { bg: '#e6f1fb', c: '#1a5276' },
            'Alpa':  { bg: '#fde8e8', c: '#8a1a1a' }
        };
        const stCol = colors[status] || { bg: '#f1f1f1', c: '#333' };
        badge.style.background = stCol.bg;
        badge.style.color = stCol.c;
        info.innerHTML = `<strong>Tercatat:</strong> ${status}${jam ? ' pukul ' + jam : ''}${keterangan ? ' &bull; ' + keterangan : ''}. Anda dapat mengedit / memperbarui status tanggal ini.`;
        
        // Sync status select if admin form is visible
        const selAdminStatus = document.getElementById('selAdminStatus');
        if (selAdminStatus) {
            selAdminStatus.value = status;
        }
        const inAdminKet = document.getElementById('inputAdminKet');
        if (inAdminKet && keterangan) {
            inAdminKet.value = keterangan;
        }

        // Sync izin select if it matches
        const inputJenisIzin = document.getElementById('inputJenisIzin');
        if (inputJenisIzin && (status === 'Sakit' || status === 'Izin')) {
            inputJenisIzin.value = status === 'Sakit' ? 'Sakit' : 'Izin Pribadi';
        }
    } else {
        badge.innerText = 'Belum Ada Presensi';
        badge.style.background = '#f1f1f1';
        badge.style.color = 'var(--text-muted)';
        info.innerText = 'Belum ada catatan presensi pada tanggal ini. Isi form di bawah untuk mencatat atau melaporkan kehadiran.';
    }
}

function syncTanggalManual(tglStr) {
    if (!tglStr) return;
    const cell = document.getElementById('cal-day-' + tglStr);
    if (cell) {
        const st = cell.getAttribute('data-status') || '';
        const ket = cell.getAttribute('data-keterangan') || '';
        const jam = cell.getAttribute('data-jam') || '';
        pilihTanggal(tglStr, st, ket, jam);
    } else {
        // Date is in a different month
        const parts = tglStr.split('-');
        const inTglSelesai = document.getElementById('inputTglSelesai');
        if (inTglSelesai) inTglSelesai.value = tglStr;
        const inTglAdmin = document.getElementById('inputTglAdmin');
        if (inTglAdmin) inTglAdmin.value = tglStr;

        const dt = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('lblTanggalTerpilihText').innerText = dt.toLocaleDateString('id-ID', options);
        document.getElementById('badgeStatusTerpilih').innerText = 'Tanggal di luar bulan aktif';
        document.getElementById('badgeStatusTerpilih').style.background = '#fef3e2';
        document.getElementById('badgeStatusTerpilih').style.color = '#8a5a00';
        document.getElementById('infoStatusTerpilih').innerHTML = `Tanggal ini berada di luar kalender bulan aktif. <a href="?bulan=${parseInt(parts[1])}&tahun=${parts[0]}" style="color:var(--primary-deep);font-weight:700;text-decoration:underline">Buka kalender ${parts[1]}/${parts[0]}</a>`;
    }
}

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

// Initial selection of today on page load
document.addEventListener('DOMContentLoaded', function () {
    const todayStr = '<?php echo e($tglHariIniStr); ?>';
    const cellToday = document.getElementById('cal-day-' + todayStr);
    if (cellToday) {
        cellToday.classList.add('selected');
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views/internal/portal-guru/kehadiran.blade.php ENDPATH**/ ?>