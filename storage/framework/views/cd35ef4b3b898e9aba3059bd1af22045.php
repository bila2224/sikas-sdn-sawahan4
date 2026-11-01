

<?php $__env->startSection('title', 'Alumni - SDN Sawahan 4'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:1200px;margin:0 auto;padding:40px 24px">

  <div style="background:#fff;border-radius:14px;padding:24px;margin-bottom:20px;border:1px solid var(--gray2)">
    <div style="font-size:20px;font-weight:800;color:var(--text)">👥 Data Alumni SDN Sawahan 4</div>
    <div style="font-size:12px;color:var(--text3);margin-top:4px">Profil Lulusan · NISN · Sekolah Lanjutan</div>
  </div>

  <form method="GET" action="<?php echo e(route('alumni.index')); ?>" style="display:flex;gap:8px;margin-bottom:16px">
    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama atau NISN..."
           style="flex:1;border:1.5px solid var(--gray2);border-radius:8px;padding:10px 14px;font-family:inherit;font-size:13px;outline:none">
    <select name="angkatan" onchange="this.form.submit()" style="border:1.5px solid var(--gray2);border-radius:8px;padding:10px 14px;font-size:13px">
      <option value="">Semua Angkatan</option>
      <?php $__currentLoopData = $daftarAngkatan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $th): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($th); ?>" <?php echo e(request('angkatan') == $th ? 'selected' : ''); ?>><?php echo e($th); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
  </form>

  <div style="font-size:12px;color:var(--text3);margin-bottom:16px">Menampilkan <?php echo e($alumni->total()); ?> alumni</div>

  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px">
    <?php $__empty_1 = true; $__currentLoopData = $alumni; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <?php $siswa = $a->siswa ?>
      <div style="background:#fff;border-radius:12px;border:1px solid var(--gray2);overflow:hidden">
        <div style="background:linear-gradient(135deg,var(--sec-lt),var(--sec-mid));height:90px;position:relative;display:flex;align-items:center;justify-content:center">
          <span style="position:absolute;top:8px;right:8px;background:rgba(11,31,54,.75);color:#fff;font-size:10px;font-weight:700;padding:3px 10px;border-radius:10px"><?php echo e($a->angkatan); ?></span>
          <span style="font-size:36px"><?php echo e(optional($siswa)->jenis_kelamin == 'L' ? '👦' : '👧'); ?></span>
        </div>
        <div style="padding:14px">
          <div style="font-size:13px;font-weight:700;color:var(--text);margin-bottom:2px"><?php echo e($siswa->nama_lengkap ?? '-'); ?></div>
          <div style="font-size:10px;color:var(--text3);margin-bottom:8px">NISN: <?php echo e($siswa->nisn ?? '-'); ?></div>
          <span style="display:inline-block;background:var(--sec-lt);color:var(--secondary);font-size:10px;font-weight:600;padding:4px 10px;border-radius:6px;margin-bottom:8px"><?php echo e($a->sekolah_lanjut ?: 'Sekolah lanjutan belum diisi'); ?></span>
          <div style="font-size:11px;color:#1a7a4a;font-weight:600;margin-bottom:8px">✅ Diterima</div>
          <button type="button" onclick="document.getElementById('modalAlumni<?php echo e($a->id); ?>').style.display='flex'"
                  style="background:none;border:none;color:var(--third);font-size:11px;font-weight:600;cursor:pointer;padding:0">🔍 Klik untuk detail</button>
        </div>
      </div>

      <div id="modalAlumni<?php echo e($a->id); ?>" style="display:none;position:fixed;inset:0;background:rgba(11,31,54,.6);z-index:999;align-items:center;justify-content:center;padding:20px">
        <div style="background:#fff;border-radius:14px;max-width:420px;width:100%;max-height:85vh;overflow-y:auto;position:relative;padding:32px 28px">
          <button type="button" onclick="document.getElementById('modalAlumni<?php echo e($a->id); ?>').style.display='none'"
                  style="position:absolute;top:16px;right:16px;background:var(--gray1);border:none;color:var(--text2);width:30px;height:30px;border-radius:8px;font-size:15px;cursor:pointer">✕</button>

          <div style="text-align:center;margin-bottom:20px">
            <div style="width:72px;height:72px;border-radius:50%;background:var(--sec-lt);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:34px">
              <?php echo e(optional($siswa)->jenis_kelamin == 'L' ? '👦' : '👧'); ?>

            </div>
            <div style="font-size:18px;font-weight:800;color:var(--text)"><?php echo e($siswa->nama_lengkap ?? '-'); ?></div>
            <div style="font-size:12px;color:var(--third)">NISN: <?php echo e($siswa->nisn ?? '-'); ?> · Angkatan <?php echo e($a->angkatan); ?></div>
          </div>

          <table style="width:100%;font-size:13px;border-collapse:collapse">
            <tr>
              <td style="padding:8px 0;font-weight:700;color:var(--text);width:130px;vertical-align:top">Nama</td>
              <td style="padding:8px 0;color:var(--text3)">: <?php echo e($siswa->nama_lengkap ?? '-'); ?></td>
            </tr>
            <tr style="border-top:1px solid var(--gray1)">
              <td style="padding:8px 0;font-weight:700;color:var(--text);vertical-align:top">NIS</td>
              <td style="padding:8px 0;color:var(--text3)">: <?php echo e($siswa->nis ?? '-'); ?></td>
            </tr>
            <tr style="border-top:1px solid var(--gray1)">
              <td style="padding:8px 0;font-weight:700;color:var(--text);vertical-align:top">Cita-cita</td>
              <td style="padding:8px 0;color:var(--text3)">: <?php echo e($a->cita_cita ?: '-'); ?></td>
            </tr>
            <tr style="border-top:1px solid var(--gray1)">
              <td style="padding:8px 0;font-weight:700;color:var(--text);vertical-align:top">Tahun Lulus</td>
              <td style="padding:8px 0;color:var(--text3)">: <?php echo e($a->angkatan); ?></td>
            </tr>
            <tr style="border-top:1px solid var(--gray1)">
              <td style="padding:8px 0;font-weight:700;color:var(--text);vertical-align:top">Melanjutkan<br>Sekolah Di</td>
              <td style="padding:8px 0;color:var(--text3)">: <?php echo e($a->sekolah_lanjut ?: '-'); ?></td>
            </tr>
            <tr style="border-top:1px solid var(--gray1)">
              <td style="padding:8px 0;font-weight:700;color:var(--text);vertical-align:top">Ijazah</td>
              <td style="padding:8px 0;color:var(--text3)">
                <?php if(optional($siswa)->ijazah): ?>
                  : <span style="color:#1a7a4a;font-weight:600">Tersedia</span>
                <?php else: ?>
                  : -
                <?php endif; ?>
              </td>
            </tr>
          </table>
        </div>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <p style="color:var(--text3);grid-column:1/-1">Belum ada data alumni.</p>
    <?php endif; ?>
  </div>

  <div style="margin-top:24px"><?php echo e($alumni->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/public/alumni_index.blade.php ENDPATH**/ ?>