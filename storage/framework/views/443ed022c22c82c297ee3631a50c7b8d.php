

<?php $__env->startSection('title', 'Berita - SDN Sawahan 4'); ?>

<?php $__env->startSection('content'); ?>
<?php
  $ikonKategori = [
    'Akademik' => '📚', 'Prestasi' => '🏆', 'Kegiatan' => '🌱', 'Seni & Budaya' => '🎨',
    'Pengumuman' => '📢', 'Peringatan Hari Besar' => '🎌', 'Ekstrakurikuler' => '⚡',
  ];
?>

<div style="background:var(--secondary);padding:40px 24px;text-align:center;margin-bottom:32px">
  <div style="color:#fff;font-size:24px;font-weight:800;margin-bottom:8px">Semua Berita</div>
  <div style="color:rgba(255,255,255,.7);font-size:13px">Informasi & Kegiatan Terkini SDN Sawahan 4</div>
</div>

<div style="max-width:1200px;margin:0 auto;padding:0 24px 40px">
  <div style="display:grid;grid-template-columns:2fr 1fr;gap:24px">
    <div>
      <?php $__empty_1 = true; $__currentLoopData = $berita; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div style="background:#fff;border:1px solid var(--gray2);border-radius:12px;padding:20px;margin-bottom:14px;display:flex;gap:16px">
          <div style="width:70px;height:70px;flex-shrink:0;background:var(--sec-lt);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:28px">
            <?php echo e($ikonKategori[$b->kategori] ?? '📰'); ?>

          </div>
          <div style="flex:1">
            <span style="background:var(--primary);color:var(--third);font-size:10px;font-weight:700;padding:3px 10px;border-radius:6px;text-transform:uppercase"><?php echo e($b->kategori); ?></span>
            <div style="font-size:16px;font-weight:700;margin:8px 0 4px;color:var(--text)"><?php echo e($b->judul); ?></div>
            <div style="font-size:11px;color:var(--text3);margin-bottom:8px">📅 dibuat pada <?php echo e($b->created_at->translatedFormat('d M Y')); ?></div>
            <p style="font-size:12px;color:var(--text2);line-height:1.7;margin-bottom:8px"><?php echo e(Str::limit(strip_tags($b->isi), 160)); ?></p>
            <button type="button" onclick="document.getElementById('modalBerita<?php echo e($b->id); ?>').style.display='flex'"
                    style="background:none;border:none;color:var(--third);font-size:12px;font-weight:600;cursor:pointer;padding:0">🌐 Read More</button>
          </div>
        </div>

        
        <div id="modalBerita<?php echo e($b->id); ?>" style="display:none;position:fixed;inset:0;background:rgba(11,31,54,.6);z-index:999;align-items:center;justify-content:center;padding:20px">
          <div style="background:var(--secondary);border-radius:14px;max-width:520px;width:100%;max-height:85vh;overflow-y:auto;position:relative">
            <button type="button" onclick="document.getElementById('modalBerita<?php echo e($b->id); ?>').style.display='none'"
                    style="position:absolute;top:16px;right:16px;background:rgba(255,255,255,.15);border:none;color:#fff;width:32px;height:32px;border-radius:8px;font-size:16px;cursor:pointer">✕</button>
            <div style="padding:28px 28px 20px">
              <span style="background:rgba(255,255,255,.15);color:#fff;font-size:10px;font-weight:700;padding:4px 12px;border-radius:6px;text-transform:uppercase"><?php echo e($b->kategori); ?></span>
              <div style="font-size:40px;margin:16px 0"><?php echo e($ikonKategori[$b->kategori] ?? '📰'); ?></div>
              <div style="color:#fff;font-size:20px;font-weight:800;margin-bottom:6px"><?php echo e($b->judul); ?></div>
              <div style="color:rgba(255,255,255,.6);font-size:12px">📅 <?php echo e($b->created_at->translatedFormat('d F Y')); ?></div>
            </div>
            <?php if($b->gambar): ?>
              <img src="<?php echo e(asset('storage/' . $b->gambar)); ?>" style="width:100%;display:block">
            <?php endif; ?>
            <div style="background:#fff;padding:24px 28px;border-radius:0 0 14px 14px;font-size:13px;color:var(--text2);line-height:1.8">
              <?php echo nl2br(e($b->isi)); ?>

            </div>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p style="color:var(--text3)">Belum ada berita yang cocok dengan pencarian.</p>
      <?php endif; ?>

      <div><?php echo e($berita->links()); ?></div>
    </div>

    <div>
      <div style="background:#fff;border:1px solid var(--gray2);border-radius:12px;padding:18px;margin-bottom:16px">
        <div style="font-size:13px;font-weight:700;margin-bottom:12px">Cari Berita</div>
        <form method="GET" action="<?php echo e(route('berita.index')); ?>" style="display:flex;gap:8px">
          <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Kata kunci..."
                 style="flex:1;border:1.5px solid var(--gray2);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:12px;outline:none">
          <button type="submit" style="background:var(--secondary);color:#fff;border:none;border-radius:8px;padding:8px 14px;font-size:13px;cursor:pointer">🔍</button>
        </form>
      </div>

      <div style="background:#fff;border:1px solid var(--gray2);border-radius:12px;padding:18px">
        <div style="font-size:13px;font-weight:700;margin-bottom:12px">Kategori</div>
        <?php $__currentLoopData = $ikonKategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $namaKategori => $ikon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <a href="<?php echo e(route('berita.index', ['kategori' => $namaKategori])); ?>"
             style="display:flex;justify-content:space-between;align-items:center;font-size:12px;color:<?php echo e(request('kategori') == $namaKategori ? 'var(--secondary)' : 'var(--text2)'); ?>;font-weight:<?php echo e(request('kategori') == $namaKategori ? '700' : '400'); ?>;padding:8px 0;text-decoration:none;border-bottom:1px solid var(--gray1)">
            <span><?php echo e($ikon); ?> <?php echo e($namaKategori); ?></span>
            <span style="background:var(--gray2);color:var(--text3);font-size:10px;padding:2px 8px;border-radius:10px"><?php echo e($kategoriCounts[$namaKategori] ?? 0); ?></span>
          </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/public/berita_index.blade.php ENDPATH**/ ?>