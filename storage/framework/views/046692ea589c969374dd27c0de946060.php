<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'SDN Sawahan 4 Surabaya'); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/public.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

    <nav>
      <div class="nav-inner">
        <a class="nav-logo" href="<?php echo e(route('home')); ?>">
          <div class="logo-circle" style="background:transparent;border:none;padding:0">
            <img src="<?php echo e(asset('images/logo-sekolah.png')); ?>" style="width:44px;height:44px;object-fit:contain;display:block" alt="Logo">
          </div>
          <div class="logo-text">
            <strong>SDN Sawahan 4</strong>
            <small>Kec. Sawahan, Kota Surabaya</small>
          </div>
        </a>
        <div class="nav-links">
          <a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Beranda</a>
          <div class="nav-item">
            <a href="#" onclick="toggleProfilMenu(event);return false" id="navProfilItem">Profil<span class="nav-drop-caret">▾</span></a>
            <div class="nav-dropdown" id="profilDropdownMenu">
              <div onclick="window.location.href='<?php echo e(route('profil')); ?>'">Visi &amp; Misi</div>
              <div onclick="window.location.href='<?php echo e(route('guru.index')); ?>'">Guru &amp; Tenaga Kependidikan</div>
            </div>
          </div>
          <a href="<?php echo e(route('berita.index')); ?>" class="<?php echo e(request()->routeIs('berita.*') ? 'active' : ''); ?>">Berita</a>
          <a href="<?php echo e(route('alumni.index')); ?>" class="<?php echo e(request()->routeIs('alumni.*') ? 'active' : ''); ?>">Alumni</a>
        </div>

        <?php if(auth()->guard()->check()): ?>
          <div style="margin-left:auto;display:flex;align-items:center;gap:8px">
            <span style="color:#fff;font-size:11px;font-weight:600;background:rgba(255,255,255,.15);padding:4px 10px;border-radius:8px"><?php echo e(auth()->user()->nama); ?></span>
            <a href="<?php echo e(route('portal.dashboard')); ?>" title="Portal Internal" style="background:rgba(255,255,255,.15);border:none;color:#fff;width:34px;height:34px;border-radius:10px;font-size:15px;text-decoration:none;display:flex;align-items:center;justify-content:center">🏠</a>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
              <?php echo csrf_field(); ?>
              <button type="submit" title="Keluar" style="background:rgba(231,76,60,.8);border:none;color:#fff;width:34px;height:34px;border-radius:10px;font-size:15px;cursor:pointer">🚪</button>
            </form>
          </div>
        <?php else: ?>
          <a href="<?php echo e(route('login')); ?>" title="Masuk Portal Guru & Admin"
             style="margin-left:auto;background:transparent;border:1.5px solid rgba(255,255,255,.3);color:#fff;width:38px;height:38px;border-radius:10px;font-size:16px;text-decoration:none;display:flex;align-items:center;justify-content:center">🔒</a>
        <?php endif; ?>
      </div>
    </nav>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer>
      <div class="foot-inner">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start;margin-bottom:24px">
          <div>
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px">
              <div class="foot-logo" style="background:transparent;border:none;padding:0">
                <img src="<?php echo e(asset('images/logo-sekolah.png')); ?>" style="width:56px;height:56px;object-fit:contain;display:block" alt="Logo">
              </div>
              <div>
                <strong style="font-size:16px;font-weight:800;color:#fff">Tentang Kami</strong>
                <div style="font-size:11px;color:rgba(255,255,255,.5)">SDN Sawahan 4 Surabaya</div>
              </div>
            </div>
            <p style="font-size:12px;color:rgba(255,255,255,.55);line-height:1.9;margin-bottom:16px">
              SD Negeri Sawahan 4 berlokasi di Jl. Kedung Anyar VII/58, Kec. Sawahan, Kota Surabaya 60252, Jawa Timur. Berdiri sejak 1970, sekolah ini telah mendidik ribuan siswa dengan tenaga pengajar profesional dan meraih Akreditasi A.<br><br>
              📞 031-5470382 &nbsp;·&nbsp; ✉️ sdnsawahan4@gmail.com<br>
              🕒 Senin–Jumat, 07:00–14:00 WIB
            </p>
            <div style="display:flex;gap:10px">
              <a href="https://www.instagram.com/sdnsawahan4surabaya" target="_blank" title="Instagram" style="width:40px;height:40px;background:linear-gradient(135deg,#833ab4,#fd1d1d,#fcb045);border-radius:10px;display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:20px">📸</a>
              <a href="https://tiktok.com" target="_blank" title="TikTok" style="width:40px;height:40px;background:#010101;border-radius:10px;display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:20px">🎵</a>
              <a href="https://youtube.com" target="_blank" title="YouTube" style="width:40px;height:40px;background:#FF0000;border-radius:10px;display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:20px">▶️</a>
            </div>
          </div>
          <div>
            <strong style="display:block;font-size:13px;font-weight:700;color:#fff;margin-bottom:12px">📍 Lokasi SDN Sawahan 4 Surabaya</strong>
            <div style="border-radius:12px;overflow:hidden;border:2px solid rgba(255,255,255,.12)">
              <iframe src="https://maps.google.com/maps?q=-7.267812794745,112.71796731477&z=16&output=embed"
                width="100%" height="220" style="border:0;display:block" allowfullscreen="" loading="lazy"></iframe>
            </div>
            <a href="https://maps.google.com/?q=SD+Negeri+Sawahan+4+Surabaya" target="_blank" style="display:inline-block;margin-top:10px;color:#7dd3fc;font-size:12px;font-weight:600;text-decoration:none">🗺️ Buka di Google Maps →</a>
          </div>
        </div>
        <div class="foot-bottom">
          <span>© <?php echo e(date('Y')); ?> SD Negeri Sawahan 4 — Kec. Sawahan, Kota Surabaya</span>
          <span>Kepala Sekolah: Dian Nurtjahjaning Pantjawati · Operator: Rizqi Amelia Wardani</span>
        </div>
      </div>
    </footer>

    <script>
    function toggleProfilMenu(e){
        e.stopPropagation();
        document.getElementById('profilDropdownMenu').classList.toggle('open');
    }
    document.addEventListener('click', function(){
        document.getElementById('profilDropdownMenu')?.classList.remove('open');
    });
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH E:\sikas-sdn-sawahan4-FULL\sikas-sdn-sawahan4\resources\views/layouts/public.blade.php ENDPATH**/ ?>