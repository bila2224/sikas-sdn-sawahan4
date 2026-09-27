<?php $__env->startSection('title', 'Beranda - SDN Sawahan 4 Surabaya'); ?>

<?php $__env->startSection('content'); ?>

<!-- HERO -->
<div class="hero">
  <div class="hero-bg-photo"></div>
  <div class="hero-inner">
    <div class="hero-left">
      <div class="hero-badge"><?php echo e($heroBadge); ?></div>
      <h1><?php echo e($heroJudul); ?></h1>
      <p class="hero-desc"><?php echo e($heroDeskripsi); ?></p>
      <div class="hero-stats">
        <div class="hstat"><div class="hstat-num"><?php echo e(number_format($totalSiswa)); ?></div><div class="hstat-label">Siswa Aktif</div></div>
        <div class="hstat"><div class="hstat-num"><?php echo e($totalGuru); ?></div><div class="hstat-label">Guru</div></div>
        <div class="hstat"><div class="hstat-num">A</div><div class="hstat-label">Akreditasi</div></div>
        <div class="hstat"><div class="hstat-num">1970</div><div class="hstat-label">Berdiri</div></div>
      </div>
    </div>
  </div>
</div>

<div class="page-container" style="max-width:1200px;margin:0 auto;padding:0 24px">

  <!-- PROFIL RINGKAS -->
  <div style="padding:40px 0 32px;border-bottom:1px solid var(--gray2)">
    <div style="font-size:22px;font-weight:800;color:var(--text);margin-bottom:24px">Profil SDN Sawahan 4</div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start">
      <div>
        <?php if($videoEmbedUrl): ?>
          <div style="position:relative;padding-top:56.25%;border-radius:12px;overflow:hidden;margin-bottom:16px;background:#000">
            <iframe src="<?php echo e($videoEmbedUrl); ?>" title="Video Profil Sekolah" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen
                    style="position:absolute;top:0;left:0;width:100%;height:100%"></iframe>
          </div>
        <?php endif; ?>
        <p style="font-size:13px;color:var(--text2);line-height:1.9"><?php echo e($profil->isi ?? 'SD Negeri Sawahan 4 merupakan sekolah dasar negeri yang berlokasi di Kecamatan Sawahan, Kota Surabaya. Berdiri sejak tahun 1970, sekolah ini telah mendidik ribuan siswa dengan tenaga pengajar profesional dan berhasil meraih Akreditasi A.'); ?></p>
      </div>
      <div style="display:flex;flex-direction:column;gap:16px">
        <div style="background:#fff;border-radius:12px;border:1px solid var(--gray2);padding:28px 24px;text-align:center">
          <div style="font-size:15px;font-weight:700;margin-bottom:10px">Visi</div>
          <p style="font-size:12px;color:var(--text2);line-height:1.8"><?php echo e($visi ?? 'Terwujudnya peserta didik yang berkarakter, berprestasi, dan berwawasan lingkungan'); ?></p>
        </div>
        <div style="background:#fff;border-radius:12px;border:1px solid var(--gray2);padding:28px 24px">
          <div style="font-size:15px;font-weight:700;margin-bottom:10px;text-align:center">Misi</div>
          <ol style="padding-left:18px;font-size:12px;color:var(--text2);line-height:1.9">
            <?php $__currentLoopData = $misi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $poin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li><?php echo e($poin); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- GURU PREVIEW -->
  <div style="padding:40px 0 32px;border-bottom:1px solid var(--gray2)">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
      <div style="font-size:22px;font-weight:800;color:var(--text)">Guru <em style="color:var(--third);font-style:normal">dan Tenaga Kependidikan</em></div>
      <a href="<?php echo e(route('guru.index')); ?>" style="color:var(--third);font-size:13px;font-weight:600;text-decoration:none">Tampilkan Semua →</a>
    </div>
    <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:14px">
      <?php $__currentLoopData = $guruPreview; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div style="background:var(--secondary);color:#fff;border-radius:12px;padding:16px 12px;text-align:center">
          <div style="width:48px;height:48px;border-radius:50%;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;margin:0 auto 8px;font-weight:700"><?php echo e(strtoupper(substr($g->nama_lengkap,0,1))); ?></div>
          <div style="font-size:12px;font-weight:600"><?php echo e($g->nama_lengkap); ?></div>
          <div style="font-size:10px;opacity:.7"><?php echo e($g->jabatan); ?></div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>

  <!-- BERITA TERKINI -->
  <div style="padding:40px 0 32px;border-bottom:1px solid var(--gray2)">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
      <div style="font-size:22px;font-weight:800;color:var(--text)">Berita <em style="color:var(--third);font-style:normal">Terkini</em></div>
      <a href="<?php echo e(route('berita.index')); ?>" style="color:var(--third);font-size:13px;font-weight:600;text-decoration:none">Lihat Semua →</a>
    </div>
    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:16px">
      <?php
        $ikonKategori = [
          'Akademik' => '📚', 'Prestasi' => '🏆', 'Kegiatan' => '🌱', 'Seni & Budaya' => '🎨',
          'Pengumuman' => '📢', 'Peringatan Hari Besar' => '🎌', 'Ekstrakurikuler' => '⚡',
        ];
      ?>
      <?php $__empty_1 = true; $__currentLoopData = $beritaTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a href="<?php echo e(route('berita.show', $b->slug)); ?>" class="ncard" style="text-decoration:none;color:inherit">
          <div class="ncard-img"><?php echo e($ikonKategori[$b->kategori] ?? '📰'); ?><span class="ncard-cat"><?php echo e($b->kategori); ?></span></div>
          <div class="ncard-body">
            <div class="ncard-title"><?php echo e($b->judul); ?></div>
            <div class="ncard-date">📅 <?php echo e($b->created_at->translatedFormat('d M Y')); ?></div>
          </div>
        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p style="color:var(--text3);font-size:13px">Belum ada berita.</p>
      <?php endif; ?>
    </div>
  </div>

  <!-- ALUMNI PREVIEW -->
  <div id="homeAlumni" style="padding:40px 0 32px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
      <div style="font-size:22px;font-weight:800;color:var(--text)">👥 Data Alumni SDN Sawahan 4</div>
      <a href="<?php echo e(route('alumni.index')); ?>" style="color:var(--third);font-size:13px;font-weight:600;text-decoration:none">Lihat Semua →</a>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px">
      <?php $__empty_1 = true; $__currentLoopData = $alumniPreview; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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
            <button type="button" onclick="document.getElementById('modalAlumniHome<?php echo e($a->id); ?>').style.display='flex'"
                    style="background:none;border:none;color:var(--third);font-size:11px;font-weight:600;cursor:pointer;padding:0">🔍 Klik untuk detail</button>
          </div>
        </div>

        <div id="modalAlumniHome<?php echo e($a->id); ?>" style="display:none;position:fixed;inset:0;background:rgba(11,31,54,.6);z-index:999;align-items:center;justify-content:center;padding:20px">
          <div style="background:#fff;border-radius:14px;max-width:420px;width:100%;max-height:85vh;overflow-y:auto;position:relative;padding:32px 28px">
            <button type="button" onclick="document.getElementById('modalAlumniHome<?php echo e($a->id); ?>').style.display='none'"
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
        <p style="color:var(--text3);font-size:13px">Belum ada data alumni yang dipublikasikan.</p>
      <?php endif; ?>
    </div>
  </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\sikas-sdn-sawahan4-FULL\sikas-sdn-sawahan4\resources\views/public/home.blade.php ENDPATH**/ ?>