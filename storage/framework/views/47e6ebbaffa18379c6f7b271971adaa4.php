<?php $__env->startSection('title', 'Verifikasi Kenaikan Kelas'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--primary);margin-bottom:4px">
        PROSES KENAIKAN KELAS &bull; TAHAP 2 DARI 4
      </div>
      <h1>Verifikasi Data Siswa</h1>
      <p>
        Dari <strong><?php echo e($tahunAjaranAsal->nama); ?> (<?php echo e($tahunAjaranAsal->semester); ?>)</strong>
        ke <strong><?php echo e($tahunAjaranTujuan->nama); ?> (<?php echo e($tahunAjaranTujuan->semester); ?>)</strong>
        &mdash; Tandai siswa yang tinggal kelas sesuai KKTP (default: naik kelas).
      </p>
    </div>
  </div>
</div>

<div style="background:#e0f2fe;color:#0369a1;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:16px;display:flex;align-items:center;gap:8px;border:1px solid #bae6fd">
  <span class="material-symbols-outlined text-sky-700 text-lg">info</span>
  <span>Siswa kelas 6 yang <strong>naik</strong> akan otomatis dinyatakan <strong>lulus</strong> dan tercatat sebagai data alumni yang tampil di halaman publik.</span>
</div>

<form method="POST" action="<?php echo e(route('portal.kenaikan-kelas.konfirmasi')); ?>">
  <?php echo csrf_field(); ?>
  <input type="hidden" name="tahun_ajaran_asal_id" value="<?php echo e($tahunAjaranAsalId); ?>">
  <input type="hidden" name="tahun_ajaran_tujuan_id" value="<?php echo e($tahunAjaranTujuanId); ?>">

  <?php $__empty_1 = true; $__currentLoopData = $kelasAsal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kelas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card" style="margin-bottom:16px">
      <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
        <h3 style="margin:0;font-size:15px;font-weight:700">
          Kelas <?php echo e($kelas->tingkat); ?><?php echo e($kelas->rombel); ?> <?php echo e($kelas->tingkat >= 6 ? '(Tingkat Akhir)' : ''); ?>

        </h3>
        <span style="font-size:12px;color:var(--text-muted);font-weight:600"><?php echo e($kelas->siswa->count()); ?> siswa</span>
      </div>

      <?php if($kelas->siswa->isEmpty()): ?>
        <div style="color:var(--text-muted);font-size:13px;padding:12px 0">Tidak ada siswa aktif di kelas ini.</div>
      <?php else: ?>
        <table class="mini-table" style="width:100%;margin-top:8px">
          <thead>
            <tr>
              <th style="width:120px">NIS</th>
              <th>Nama Siswa</th>
              <th style="width:260px">Keputusan</th>
            </tr>
          </thead>
          <tbody>
            <?php $__currentLoopData = $kelas->siswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $pilihan = old("keputusan.{$s->id}", $keputusanLama[$s->id] ?? 'naik');
              ?>
              <tr>
                <td style="font-family:monospace"><?php echo e($s->nis); ?></td>
                <td style="font-weight:600"><?php echo e($s->nama_lengkap); ?></td>
                <td>
                  <label style="margin-right:16px;font-size:12px;color:#15803d;font-weight:600;cursor:pointer">
                    <input type="radio" name="keputusan[<?php echo e($s->id); ?>]" value="naik" <?php echo e($pilihan === 'naik' ? 'checked' : ''); ?>>
                    <?php echo e($kelas->tingkat >= 6 ? 'Naik (Lulus)' : 'Naik Kelas'); ?>

                  </label>
                  <label style="font-size:12px;color:#b91c1c;font-weight:600;cursor:pointer">
                    <input type="radio" name="keputusan[<?php echo e($s->id); ?>]" value="tinggal" <?php echo e($pilihan === 'tinggal' ? 'checked' : ''); ?>>
                    Tinggal Kelas
                  </label>
                </td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="card" style="text-align:center;padding:40px;color:var(--text-muted)">
      Tidak ada kelas dengan siswa aktif pada tahun ajaran ini.
    </div>
  <?php endif; ?>

  <div style="display:flex;align-items:center;gap:12px;margin-top:20px;padding-bottom:30px">
    <a href="<?php echo e(route('portal.kenaikan-kelas.start')); ?>" 
       style="background:#f1f5f9;color:var(--text-main);border-radius:8px;padding:10px 20px;font-size:13px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;border:1px solid #e2e8f0">
      <span class="material-symbols-outlined text-base">arrow_back</span>
      Kembali ke Pemilihan Tahun
    </a>

    <?php if($kelasAsal->isNotEmpty()): ?>
      <button type="submit" 
              style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
        Lanjut: Lihat Ringkasan
        <span class="material-symbols-outlined text-base">arrow_forward</span>
      </button>
    <?php endif; ?>
  </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/kenaikan-kelas/verifikasi.blade.php ENDPATH**/ ?>