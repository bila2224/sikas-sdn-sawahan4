<?php $__env->startSection('title', 'Profil SDN Sawahan IV/343 Surabaya - Sekolah Adiwiyata & Berprestasi'); ?>

<?php $__env->startPush('styles'); ?>
<style>
  .slide-item {
    transition: opacity 0.6s cubic-bezier(0.4, 0, 0.2, 1), transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .slide-inactive {
    opacity: 0;
    pointer-events: none;
    transform: scale(0.98);
    position: absolute;
    inset: 0;
  }
  .slide-active {
    opacity: 1;
    pointer-events: auto;
    transform: scale(1);
    position: relative;
  }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<!-- ========================================================
     1. HERO SECTION: PENGENALAN SDN SAWAHAN IV/343 SURABAYA
======================================================== -->
<section class="relative bg-gradient-to-r from-[#007cd4] via-[#0090ea] to-[#005fb8] text-white overflow-hidden shadow-xl" id="hero-slider">
  <!-- Ambient Decorative Lights -->
  <div class="absolute -top-32 -right-32 w-[550px] h-[550px] bg-shield-sky-bright/30 rounded-full blur-3xl pointer-events-none"></div>
  <div class="absolute -bottom-24 -left-20 w-[450px] h-[450px] bg-tertiary/25 rounded-full blur-3xl pointer-events-none"></div>
  <div class="absolute top-1/2 left-1/3 w-72 h-72 bg-accent-star-gold/15 rounded-full blur-2xl pointer-events-none"></div>
  <div class="absolute inset-0 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:28px_28px] opacity-15 pointer-events-none"></div>

  <!-- Hero Container -->
  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 lg:py-24 min-h-[580px] flex items-center">
    
    <!-- SLIDE 1: Identitas Resmi Sekolah -->
    <div class="slide-item slide-active w-full" data-slide="0">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
          
          <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/30 text-xs font-bold text-white shadow-sm">
            <span class="flex h-2 w-2 relative">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-accent-star-gold opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2 w-2 bg-accent-star-gold"></span>
            </span>
            <span>✨ <?php echo e($heroBadge ?? 'SDN Sawahan IV/343 Surabaya — Akreditasi A · NPSN 20553954'); ?></span>
          </div>

          <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.15] drop-shadow-sm">
            <?php echo e($heroJudul ?? 'Sekolah Unggul Berbudi, Berbudaya Lingkungan, dan Berprestasi'); ?>

          </h1>

          <p class="text-base sm:text-lg text-white/90 leading-relaxed max-w-2xl mx-auto lg:mx-0 font-normal">
            <?php echo e($heroDeskripsi ?? 'SD Negeri Sawahan 4 berdiri sejak 1970 di Kecamatan Sawahan, Kota Surabaya. Berkomitmen menyelenggarakan pendidikan dasar inklusif, pembiasaan budaya Adiwiyata, dan keunggulan akademik.'); ?>

          </p>

          <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
            <a class="px-7 py-3.5 rounded-xl bg-white text-primary font-extrabold text-sm shadow-xl shadow-black/20 hover:bg-surface-ice-soft hover:scale-105 transition-all flex items-center gap-2" href="#tentang-sekolah">
              <span>Mengenal Sekolah Kami</span>
              <span class="material-symbols-outlined text-[18px]">arrow_downward</span>
            </a>
            <a class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/40 text-white font-bold text-sm backdrop-blur-sm transition-all flex items-center gap-2" href="<?php echo e(route('profil')); ?>#visi-misi">
              <span class="material-symbols-outlined text-[18px]">flag</span>
              <span>Visi &amp; Misi Sekolah</span>
            </a>
          </div>

          <!-- Micro Highlights -->
          <div class="pt-4 flex flex-wrap items-center justify-center lg:justify-start gap-6 text-xs text-white/90 font-medium">
            <div class="flex items-center gap-1.5">
              <span class="w-5 h-5 rounded-full bg-tertiary flex items-center justify-center text-white text-[10px] font-bold">✓</span>
              <span><strong><?php echo e(number_format($totalSiswa)); ?></strong> Peserta Didik Aktif</span>
            </div>
            <div class="flex items-center gap-1.5">
              <span class="w-5 h-5 rounded-full bg-tertiary flex items-center justify-center text-white text-[10px] font-bold">✓</span>
              <span><strong><?php echo e($totalGuru); ?></strong> Pendidik &amp; Tenaga Kependidikan</span>
            </div>
            <div class="flex items-center gap-1.5">
              <span class="w-5 h-5 rounded-full bg-tertiary flex items-center justify-center text-white text-[10px] font-bold">✓</span>
              <span>Sekolah Adiwiyata Mandiri</span>
            </div>
          </div>
        </div>

        <!-- Slide 1 Graphic Card Mockup -->
        <div class="lg:col-span-5 flex justify-center">
          <div class="relative w-full max-w-sm">
            <div class="absolute -inset-4 bg-white/20 rounded-3xl blur-xl"></div>
            <div class="relative bg-white rounded-3xl p-5 shadow-2xl text-on-surface border-4 border-white/60">
              <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <div class="flex items-center gap-2.5">
                  <img alt="Logo SDN Sawahan 4" class="w-10 h-10 object-contain" src="<?php echo e(asset('images/logo-sekolah.png')); ?>" onerror="this.src='<?php echo e(asset('images/logo-sekolah.jpg')); ?>'"/>
                  <div>
                    <h4 class="font-extrabold text-xs text-on-surface">SDN SAWAHAN IV/343</h4>
                    <p class="text-[10px] text-slate-500">Kec. Sawahan, Kota Surabaya</p>
                  </div>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-adiwiyata-light text-tertiary text-[10px] font-bold flex items-center gap-1">
                  <span class="material-symbols-outlined text-[13px]" style="font-variation-settings: 'FILL' 1;">eco</span>
                  <span>Adiwiyata</span>
                </span>
              </div>
              
              <!-- Profil Singkat Card Inside Mockup -->
              <div class="bg-gradient-to-br from-primary to-shield-sky-bright p-4 rounded-2xl text-white shadow-md mb-3 space-y-2">
                <p class="text-[10px] text-white/80 font-bold uppercase tracking-wider">IDENTITAS SEKOLAH DASAR NEGERI</p>
                <div>
                  <p class="font-extrabold text-base tracking-wide">SDN Sawahan IV Surabaya</p>
                  <p class="text-[11px] text-white/90">NPSN: 20553954 • Akreditasi A (Unggul)</p>
                </div>
                <div class="pt-2 border-t border-white/20 grid grid-cols-2 gap-2 text-[10px]">
                  <div>
                    <span class="text-white/70 block">Bentuk Pendidikan</span>
                    <span class="font-bold">Sekolah Dasar (SD)</span>
                  </div>
                  <div>
                    <span class="text-white/70 block">Kurikulum</span>
                    <span class="font-bold">Kurikulum Merdeka</span>
                  </div>
                </div>
              </div>

              <!-- Nilai Sekolah -->
              <div class="grid grid-cols-3 gap-2 text-center text-[10px] font-bold">
                <div class="p-2 rounded-xl bg-surface-ice-soft border border-border-ice-subtle">
                  <span class="text-base block">🌱</span>
                  <span class="text-on-surface">Berbudi</span>
                </div>
                <div class="p-2 rounded-xl bg-adiwiyata-light border border-green-200">
                  <span class="text-base block">🌿</span>
                  <span class="text-tertiary">Berbudaya</span>
                </div>
                <div class="p-2 rounded-xl bg-amber-50 border border-amber-200">
                  <span class="text-base block">🏆</span>
                  <span class="text-amber-700">Berprestasi</span>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- SLIDE 2: Karakter Adiwiyata & Lingkungan -->
    <div class="slide-item slide-inactive w-full" data-slide="1">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
          <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-tertiary-container/30 backdrop-blur-md border border-white/30 text-xs font-bold text-white shadow-sm">
            <span class="material-symbols-outlined text-[16px] text-adiwiyata-leaf">eco</span>
            <span>Sekolah Berbudaya Lingkungan Hidup (Adiwiyata Mandiri)</span>
          </div>

          <h2 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.15] drop-shadow-sm">
            Membentuk Karakter Cinta Lingkungan Sejak Dini
          </h2>

          <p class="text-base sm:text-lg text-white/90 leading-relaxed max-w-2xl mx-auto lg:mx-0 font-normal">
            SDN Sawahan IV/343 Surabaya menerapkan kurikulum terintegrasi lingkungan melalui Bank Sampah, pembibitan TOGA, Green House, pembuatan kompos organik, dan lubang resapan biopori.
          </p>

          <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
            <a class="px-7 py-3.5 rounded-xl bg-white text-tertiary font-extrabold text-sm shadow-xl shadow-black/20 hover:bg-surface-ice-soft transition-all flex items-center gap-2" href="<?php echo e(route('profil')); ?>#fasilitas">
              <span>Sarana &amp; Fasilitas Lengkap</span>
              <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
            <a class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/40 text-white font-bold text-sm backdrop-blur-sm transition-all flex items-center gap-2" href="<?php echo e(route('berita.index', ['kategori' => 'Kegiatan'])); ?>">
              <span class="material-symbols-outlined text-[18px]">eco</span>
              <span>Aksi Kegiatan Adiwiyata</span>
            </a>
          </div>
        </div>

        <div class="lg:col-span-5 flex justify-center">
          <div class="relative w-full max-w-sm bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/30 text-white shadow-2xl space-y-4">
            <div class="flex items-center gap-3">
              <div class="w-12 h-12 rounded-2xl bg-white text-tertiary flex items-center justify-center font-bold shadow-md">
                <span class="material-symbols-outlined text-3xl">recycling</span>
              </div>
              <div>
                <h4 class="font-extrabold text-base">Aksi Nyata Adiwiyata</h4>
                <p class="text-xs text-white/80">SDN Sawahan IV/343 Surabaya</p>
              </div>
            </div>
            <ul class="space-y-2.5 text-xs text-white/90">
              <li class="flex items-center gap-2 bg-white/10 p-2.5 rounded-xl">
                <span class="material-symbols-outlined text-base text-accent-star-gold">check_circle</span>
                <span>Bank Sampah Siswa Terintegrasi</span>
              </li>
              <li class="flex items-center gap-2 bg-white/10 p-2.5 rounded-xl">
                <span class="material-symbols-outlined text-base text-accent-star-gold">check_circle</span>
                <span>Green House &amp; Budidaya Hidroponik</span>
              </li>
              <li class="flex items-center gap-2 bg-white/10 p-2.5 rounded-xl">
                <span class="material-symbols-outlined text-base text-accent-star-gold">check_circle</span>
                <span>Kebun Tanaman Obat Keluarga (TOGA)</span>
              </li>
              <li class="flex items-center gap-2 bg-white/10 p-2.5 rounded-xl">
                <span class="material-symbols-outlined text-base text-accent-star-gold">check_circle</span>
                <span>Edukasi Nol Sampah Plastik (Zero Waste)</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- SLIDE 3: Suasana Belajar & Keunggulan Akademik -->
    <div class="slide-item slide-inactive w-full" data-slide="2">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
          <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-accent-star-gold/20 backdrop-blur-md border border-white/30 text-xs font-bold text-white shadow-sm">
            <span class="material-symbols-outlined text-[16px] text-accent-star-gold">school</span>
            <span>Lingkungan Belajar Ramah Anak &amp; Terbuka</span>
          </div>

          <h2 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.15] drop-shadow-sm">
            Mendidik dengan Hati, Meraih Prestasi Sejati
          </h2>

          <p class="text-base sm:text-lg text-white/90 leading-relaxed max-w-2xl mx-auto lg:mx-0 font-normal">
            Dengan pendidik bersertifikasi profesional, sarana TIK digital, dan iklim sekolah yang aman menyenangkan, setiap siswa didorong untuk berkembang optimal sesuai minat dan bakatnya.
          </p>

          <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
            <a class="px-7 py-3.5 rounded-xl bg-white text-primary font-extrabold text-sm shadow-xl shadow-black/20 hover:bg-surface-ice-soft transition-all flex items-center gap-2" href="<?php echo e(route('guru.index')); ?>">
              <span>Dewan Guru Kami</span>
              <span class="material-symbols-outlined text-[18px]">groups</span>
            </a>
            <a class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/40 text-white font-bold text-sm backdrop-blur-sm transition-all" href="<?php echo e(route('alumni.index')); ?>">
              Tracer Lulusan Alumni
            </a>
          </div>
        </div>

        <div class="lg:col-span-5 flex justify-center">
          <div class="relative w-full max-w-sm bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/30 text-white shadow-2xl space-y-4">
            <div class="flex items-center gap-3">
              <div class="w-12 h-12 rounded-2xl bg-white text-primary flex items-center justify-center font-bold shadow-md">
                <span class="material-symbols-outlined text-3xl">workspace_premium</span>
              </div>
              <div>
                <h4 class="font-extrabold text-base">Prestasi &amp; Mutu</h4>
                <p class="text-xs text-white/80">SDN Sawahan IV/343 Surabaya</p>
              </div>
            </div>
            <div class="grid grid-cols-2 gap-3 text-center text-xs">
              <div class="bg-white/15 p-3 rounded-2xl">
                <span class="font-extrabold text-2xl text-accent-star-gold block">A</span>
                <span class="text-[11px] text-white/90">Akreditasi BAN S/M</span>
              </div>
              <div class="bg-white/15 p-3 rounded-2xl">
                <span class="font-extrabold text-2xl text-accent-star-gold block">54+</span>
                <span class="text-[11px] text-white/90">Tahun Dedikasi</span>
              </div>
              <div class="bg-white/15 p-3 rounded-2xl">
                <span class="font-extrabold text-2xl text-accent-star-gold block">18</span>
                <span class="text-[11px] text-white/90">Rombongan Belajar</span>
              </div>
              <div class="bg-white/15 p-3 rounded-2xl">
                <span class="font-extrabold text-2xl text-accent-star-gold block">100%</span>
                <span class="text-[11px] text-white/90">Kelulusan Siswa</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- Carousel Indicators & Controls (Positioned comfortably above the floating card) -->
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-14 sm:pb-16 flex items-center justify-between relative z-20">
    <div class="flex items-center gap-2.5 bg-black/20 backdrop-blur-md px-3.5 py-2 rounded-full border border-white/15">
      <button class="carousel-dot w-9 h-2.5 rounded-full bg-white transition-all duration-300" onclick="setSlide(0)" title="Slide 1"></button>
      <button class="carousel-dot w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-white/70 transition-all duration-300" onclick="setSlide(1)" title="Slide 2"></button>
      <button class="carousel-dot w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-white/70 transition-all duration-300" onclick="setSlide(2)" title="Slide 3"></button>
    </div>
    <div class="flex items-center gap-2">
      <button class="w-9 h-9 rounded-full bg-black/20 hover:bg-black/35 backdrop-blur-md border border-white/20 text-white flex items-center justify-center transition-all shadow-sm active:scale-95" onclick="prevSlide()" title="Sebelumnya">
        <span class="material-symbols-outlined text-[18px]">chevron_left</span>
      </button>
      <button class="w-9 h-9 rounded-full bg-black/20 hover:bg-black/35 backdrop-blur-md border border-white/20 text-white flex items-center justify-center transition-all shadow-sm active:scale-95" onclick="nextSlide()" title="Selanjutnya">
        <span class="material-symbols-outlined text-[18px]">chevron_right</span>
      </button>
    </div>
  </div>
</section>

<!-- ========================================================
     2. QUICK HIGHLIGHTS BENTO BAR
======================================================== -->
<section class="relative z-30 -mt-6 sm:-mt-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="bg-white rounded-2xl shadow-xl shadow-slate-900/10 border border-border-ice-subtle p-3 sm:p-5">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
      
      <div class="p-4 rounded-xl bg-surface-ice-soft border border-border-ice-subtle/80 flex items-center gap-3.5">
        <div class="w-12 h-12 rounded-xl bg-primary text-white flex items-center justify-center shrink-0 shadow-sm">
          <span class="material-symbols-outlined text-2xl">verified</span>
        </div>
        <div>
          <span class="text-[11px] text-slate-500 font-semibold block uppercase">Akreditasi Sekolah</span>
          <span class="font-extrabold text-sm sm:text-base text-on-surface">Peringkat A (Unggul)</span>
        </div>
      </div>

      <div class="p-4 rounded-xl bg-adiwiyata-light border border-adiwiyata-leaf/30 flex items-center gap-3.5">
        <div class="w-12 h-12 rounded-xl bg-tertiary text-white flex items-center justify-center shrink-0 shadow-sm">
          <span class="material-symbols-outlined text-2xl">eco</span>
        </div>
        <div>
          <span class="text-[11px] text-tertiary font-semibold block uppercase">Budaya Lingkungan</span>
          <span class="font-extrabold text-sm sm:text-base text-on-surface">Adiwiyata Mandiri</span>
        </div>
      </div>

      <div class="p-4 rounded-xl bg-surface-ice-soft border border-border-ice-subtle/80 flex items-center gap-3.5">
        <div class="w-12 h-12 rounded-xl bg-secondary text-white flex items-center justify-center shrink-0 shadow-sm">
          <span class="material-symbols-outlined text-2xl">history_edu</span>
        </div>
        <div>
          <span class="text-[11px] text-slate-500 font-semibold block uppercase">Berdiri Sejak</span>
          <span class="font-extrabold text-sm sm:text-base text-on-surface">Tahun 1970 (54 Th)</span>
        </div>
      </div>

      <div class="p-4 rounded-xl bg-surface-ice-soft border border-border-ice-subtle/80 flex items-center gap-3.5">
        <div class="w-12 h-12 rounded-xl bg-sky-600 text-white flex items-center justify-center shrink-0 shadow-sm">
          <span class="material-symbols-outlined text-2xl">location_on</span>
        </div>
        <div>
          <span class="text-[11px] text-slate-500 font-semibold block uppercase">Wilayah Satuan</span>
          <span class="font-extrabold text-sm sm:text-base text-on-surface">Kecamatan Sawahan</span>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ========================================================
     3. TENTANG SEKOLAH & SAMBUTAN KEPALA SEKOLAH
======================================================== -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20" id="tentang-sekolah">
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
    
    <!-- Sambutan Kepala Sekolah Card -->
    <div class="lg:col-span-5">
      <div class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-white via-surface-card-cyan to-surface-ice-soft p-6 sm:p-8 border border-border-ice-subtle shadow-md">
        <div class="flex items-center gap-4 mb-5">
          <img src="<?php echo e(asset('images/kepala-sekolah.jpg')); ?>" alt="Dian Nurtjahjaning Pantjawati, M.Pd." 
               class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover shadow-md border-2 border-white shrink-0"/>
          <div>
            <h3 class="font-bold text-base text-on-surface">Dian Nurtjahjaning Pantjawati, M.Pd.</h3>
            <p class="text-xs text-primary font-semibold">Kepala Sekolah SDN Sawahan IV/343</p>
          </div>
        </div>
        <blockquote class="text-xs sm:text-sm text-slate-700 leading-relaxed italic border-l-4 border-primary pl-4 mb-4">
          "Selamat datang di portal informasi SDN Sawahan IV/343 Surabaya. Sekolah kami hadir untuk memberikan ruang tumbuh kembang terbaik bagi setiap anak didik—membentuk akhlakul karimah, ketangguhan belajar, serta kecintaan nyata pada kelestarian lingkungan hidup."
        </blockquote>
        <div class="flex items-center justify-between text-xs text-slate-500 pt-3 border-t border-slate-200">
          <span class="flex items-center gap-1 font-semibold text-tertiary">
            <span class="material-symbols-outlined text-[16px]">verified</span>
            Akreditasi A Unggul
          </span>
          <span>NPSN 20553954</span>
        </div>
      </div>
    </div>

    <!-- Profil Deskripsi & 3 Pilar Karakter -->
    <div class="lg:col-span-7 space-y-6">
      <div>
        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-ice-soft border border-border-ice-subtle text-primary font-bold text-xs uppercase tracking-wider mb-2">
          <span class="material-symbols-outlined text-[15px]">apartment</span>
          Profil SDN Sawahan IV/343 Surabaya
        </div>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
          Pendidikan Berkualitas, Humanis, dan Berbudaya Lingkungan
        </h2>
        <p class="text-sm text-slate-600 leading-relaxed mt-3">
          <?php echo e($profil->isi ?? 'SD Negeri Sawahan 4 berlokasi strategis di Kecamatan Sawahan, Kota Surabaya. Berdiri sejak tahun 1970, sekolah ini secara konsisten mencetak ribuan lulusan berprestasi yang melanjutkan ke jenjang SMP negeri favorit di Kota Pahlawan.'); ?>

        </p>
        <p class="text-sm text-slate-600 leading-relaxed mt-2">
          Melalui implementasi Kurikulum Merdeka dan ekosistem Adiwiyata, seluruh peserta didik dibiasakan untuk berpikir kritis, kreatif, bergotong-royong, serta menjaga bumi sejak bangku sekolah dasar.
        </p>
      </div>

      <!-- Tiga Pilar Karakter -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div class="p-4 rounded-2xl bg-white border border-border-ice-subtle shadow-xs flex flex-col items-center text-center">
          <span class="text-3xl mb-1">🌱</span>
          <h4 class="font-bold text-xs text-on-surface">Berbudi</h4>
          <p class="text-[11px] text-slate-500 mt-1">Santun, religius, berakhlak mulia &amp; ramah anak.</p>
        </div>
        <div class="p-4 rounded-2xl bg-white border border-border-ice-subtle shadow-xs flex flex-col items-center text-center">
          <span class="text-3xl mb-1">🌿</span>
          <h4 class="font-bold text-xs text-tertiary">Berbudaya</h4>
          <p class="text-[11px] text-slate-500 mt-1">Adiwiyata, pilah sampah, hijau &amp; asri.</p>
        </div>
        <div class="p-4 rounded-2xl bg-white border border-border-ice-subtle shadow-xs flex flex-col items-center text-center">
          <span class="text-3xl mb-1">🏆</span>
          <h4 class="font-bold text-xs text-primary">Berprestasi</h4>
          <p class="text-[11px] text-slate-500 mt-1">Juara akademik, seni, pramuka, dan olahraga.</p>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- ========================================================
     4. VISI & MISI SEKOLAH (SHOWCASE BENTO)
======================================================== -->
<section class="py-16 bg-surface-container-low border-y border-border-ice-subtle" id="visi-misi-section">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="text-center max-w-2xl mx-auto mb-12">
      <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-border-ice-subtle text-primary font-bold text-xs uppercase tracking-wider mb-2 shadow-xs">
        <span class="material-symbols-outlined text-[16px]">flag</span>
        Landasan &amp; Arah Satuan Pendidikan
      </div>
      <h2 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
        Visi &amp; Misi SDN Sawahan IV/343 Surabaya
      </h2>
      <p class="text-xs sm:text-sm text-slate-600 mt-2">
        Pedoman bersama dalam mewujudkan layanan pendidikan bermutu tinggi bagi seluruh siswa.
      </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
      
      <!-- Visi Card -->
      <div class="lg:col-span-5 p-8 rounded-3xl bg-gradient-to-br from-primary to-shield-sky-vibrant text-white shadow-xl flex flex-col justify-between">
        <div class="space-y-4">
          <div class="flex items-center gap-2 font-bold text-xs text-accent-star-gold tracking-widest uppercase">
            <span class="material-symbols-outlined text-xl">visibility</span>
            <span>VISI SEKOLAH</span>
          </div>
          <blockquote class="text-xl sm:text-2xl font-extrabold leading-snug">
            "<?php echo e($visi ?? 'Terwujudnya peserta didik SDN Sawahan 4 yang berkarakter, berprestasi, dan berwawasan lingkungan'); ?>"
          </blockquote>
        </div>
        <div class="pt-6 border-t border-white/20 mt-6 flex items-center justify-between text-xs text-white/90">
          <span>Profil Pelajar Pancasila</span>
          <span class="font-bold text-accent-star-gold">Berbudaya Lingkungan ✓</span>
        </div>
      </div>

      <!-- Misi Card -->
      <div class="lg:col-span-7 p-8 rounded-3xl bg-white border border-border-ice-subtle shadow-md flex flex-col justify-between">
        <div class="space-y-4">
          <div class="flex items-center gap-2 font-bold text-xs text-primary tracking-widest uppercase pb-2 border-b border-slate-100">
            <span class="material-symbols-outlined text-xl">task_alt</span>
            <span>MISI SEKOLAH</span>
          </div>
          <ol class="space-y-3 text-xs sm:text-sm text-slate-700 leading-relaxed list-decimal pl-5">
            <?php $__currentLoopData = $misi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $poin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li class="pl-1"><?php echo e($poin); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ol>
        </div>
        <div class="pt-4 border-t border-slate-100 mt-4 flex items-center justify-between text-xs text-slate-500">
          <span>Ditetapkan dalam Rencana Kerja Jangka Menengah (RKJM)</span>
          <a href="<?php echo e(route('profil')); ?>#visi-misi" class="text-primary font-bold hover:underline">Selengkapnya &rarr;</a>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- ========================================================
     5. WARTA BERITA & AGENDA TERKINI
======================================================== -->
<section class="py-16 sm:py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" id="berita-terkini">
  <?php
    $ikonKategori = [
      'Akademik' => 'school', 'Prestasi' => 'military_tech', 'Kegiatan' => 'eco',
      'Seni & Budaya' => 'palette', 'Pengumuman' => 'campaign', 
      'Peringatan Hari Besar' => 'flag', 'Ekstrakurikuler' => 'bolt',
    ];
  ?>

  <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
    <div>
      <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-ice-soft border border-border-ice-subtle text-primary font-bold text-xs uppercase tracking-wider mb-2">
        <span class="material-symbols-outlined text-[16px]">campaign</span>
        Kabar &amp; Warta Sekolah
      </div>
      <h2 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
        Berita &amp; Agenda Terkini
      </h2>
      <p class="text-xs sm:text-sm text-slate-600 mt-1 max-w-xl">
        Mengikuti dinamika kegiatan belajar mengajar, pembiasaan budaya Adiwiyata, dan prestasi terbaru siswa SDN Sawahan IV/343 Surabaya.
      </p>
    </div>

    <a href="<?php echo e(route('berita.index')); ?>" 
       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-border-ice-subtle hover:border-primary text-primary font-bold text-xs shadow-xs hover:shadow transition-all group self-start md:self-auto shrink-0">
      <span>Lihat Seluruh Berita</span>
      <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
    </a>
  </div>

  <?php if($beritaTerbaru && $beritaTerbaru->count() > 0): ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php $__currentLoopData = $beritaTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <article class="bg-white rounded-3xl overflow-hidden border border-border-ice-subtle shadow-xs hover:shadow-md hover:border-primary transition-all flex flex-col group">
          <!-- Thumbnail Image / Category Placeholder -->
          <div class="relative h-44 w-full overflow-hidden bg-slate-100">
            <?php if($b->gambar): ?>
              <img src="<?php echo e(asset('storage/' . $b->gambar)); ?>" alt="<?php echo e($b->judul); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"/>
            <?php else: ?>
              <div class="w-full h-full bg-gradient-to-br from-surface-ice-light to-surface-container flex items-center justify-center text-primary">
                <span class="material-symbols-outlined text-5xl opacity-40">
                  <?php echo e($ikonKategori[$b->kategori] ?? 'newspaper'); ?>

                </span>
              </div>
            <?php endif; ?>
            <div class="absolute top-3 left-3">
              <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-white/90 backdrop-blur-md text-primary shadow-xs">
                <span class="material-symbols-outlined text-[12px]"><?php echo e($ikonKategori[$b->kategori] ?? 'label'); ?></span>
                <?php echo e($b->kategori); ?>

              </span>
            </div>
          </div>

          <!-- Body -->
          <div class="p-5 flex-1 flex flex-col justify-between">
            <div>
              <div class="flex items-center gap-1.5 text-[11px] text-slate-500 mb-2 font-medium">
                <span class="material-symbols-outlined text-[14px] text-slate-400">calendar_today</span>
                <span><?php echo e($b->created_at->translatedFormat('d M Y')); ?></span>
              </div>
              <h3 class="font-bold text-sm text-on-surface group-hover:text-primary transition-colors leading-snug line-clamp-2 mb-2">
                <a href="<?php echo e(route('berita.show', $b->slug)); ?>">
                  <?php echo e($b->judul); ?>

                </a>
              </h3>
              <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                <?php echo e(Str::limit(strip_tags($b->isi), 100)); ?>

              </p>
            </div>

            <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between">
              <a href="<?php echo e(route('berita.show', $b->slug)); ?>" class="text-xs font-bold text-primary group-hover:translate-x-0.5 transition-all inline-flex items-center gap-1">
                <span>Baca Lengkap</span>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  <?php else: ?>
    <div class="p-8 rounded-3xl bg-surface-ice-soft border border-border-ice-subtle text-center max-w-lg mx-auto">
      <span class="material-symbols-outlined text-4xl text-slate-400 mb-2 block">feed</span>
      <h3 class="font-bold text-sm text-on-surface">Belum Ada Warta Terbaru</h3>
      <p class="text-xs text-slate-500 mt-1">Warta informasi dan agenda sekolah akan dipublikasikan secara berkala.</p>
    </div>
  <?php endif; ?>
</section>

<!-- ========================================================
     6. TRACER STUDY & REKAM JEJAK ALUMNI KELULUSAN
======================================================== -->
<section class="py-16 sm:py-20 bg-gradient-to-b from-white via-surface-ice-soft to-white border-t border-border-ice-subtle" id="alumni-lulusan">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
      <div>
        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-100 text-[#0288d1] font-bold text-xs uppercase tracking-wider mb-2">
          <span class="material-symbols-outlined text-[16px]">school</span>
          <span>Tracer Study &amp; Lulusan</span>
        </div>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
          Data Alumni &amp; Rekam Jejak <span class="text-[#0288d1]">Lulusan Siswa</span>
        </h2>
        <p class="text-sm text-slate-600 mt-1">
          Daftar rekam kelulusan siswa kelas 6 yang melanjutkan ke jenjang SMP/MTs beserta jalur masuk seleksi dan arsip pindaian ijazah.
        </p>
      </div>
      <a class="inline-flex items-center gap-1.5 text-xs font-bold text-primary hover:text-primary-dark transition-colors shrink-0" href="<?php echo e(route('alumni.index')); ?>">
        <span>Lihat Semua Direktori Alumni</span>
        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
      </a>
    </div>

    <?php if(isset($alumniTerbaru) && $alumniTerbaru->isNotEmpty()): ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php $__currentLoopData = $alumniTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $siswa = $a->siswa;
            $fotoPath = $a->foto ?: ($siswa->foto ?? null);
            $hasFoto = $fotoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($fotoPath);
            $fotoUrl = $hasFoto ? asset('storage/' . $fotoPath) : null;
          ?>
          <div class="bg-white rounded-3xl overflow-hidden border border-border-ice-subtle shadow-sm hover:shadow-xl hover:border-primary transition-all flex flex-col justify-between group">
            <div>
              <!-- Header Kartu -->
              <div class="p-4 bg-gradient-to-r from-surface-ice-soft to-[#eef4ff] border-b border-border-ice-subtle/70 flex items-center justify-between">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-primary text-white shadow-2xs">
                  Lulusan Th. <?php echo e($a->angkatan); ?>

                </span>
                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-tertiary bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                  <span class="material-symbols-outlined text-[13px]">check_circle</span> Diterima
                </span>
              </div>

              <!-- Body Kartu -->
              <div class="p-5 space-y-4">
                <div class="flex items-center gap-3.5">
                  <!-- Foto Siswa Alumni dengan Fallback Icon -->
                  <div class="relative w-14 h-14 rounded-2xl overflow-hidden shadow-sm shrink-0 bg-gradient-to-br from-primary/10 to-primary/20 border border-border-ice-subtle flex items-center justify-center">
                    <?php if($fotoUrl): ?>
                      <img src="<?php echo e($fotoUrl); ?>" alt="<?php echo e($siswa->nama_lengkap ?? 'Alumni'); ?>" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"/>
                      <div class="w-full h-full hidden items-center justify-center font-extrabold text-primary text-lg bg-sky-50">
                        <?php echo e(strtoupper(substr($siswa->nama_lengkap ?? 'A', 0, 1))); ?>

                      </div>
                    <?php else: ?>
                      <!-- Fallback Icon jika belum ada foto -->
                      <div class="w-full h-full flex items-center justify-center font-extrabold text-primary text-lg bg-sky-50">
                        <?php echo e(strtoupper(substr($siswa->nama_lengkap ?? 'A', 0, 1))); ?>

                      </div>
                    <?php endif; ?>
                  </div>
                  <div class="min-w-0 flex-1">
                    <h3 class="font-extrabold text-sm text-on-surface group-hover:text-primary transition-colors truncate">
                      <?php echo e($siswa->nama_lengkap ?? '-'); ?>

                    </h3>
                    <p class="text-[11px] text-slate-500 font-mono mt-0.5 truncate">
                      NIS: <?php echo e($siswa->nis ?? '-'); ?> • NISN: <?php echo e($siswa->nisn ?? '-'); ?>

                    </p>
                    <p class="text-[10px] text-slate-500 mt-0.5">
                      <?php echo e(optional($siswa)->jenis_kelamin == 'L' ? '👦 Laki-laki' : '👧 Perempuan'); ?>

                    </p>
                  </div>
                </div>

                <div class="space-y-2 text-xs">
                  <!-- Sekolah Lanjutan -->
                  <div class="p-3 rounded-2xl bg-surface-ice-soft border border-border-ice-subtle/60">
                    <span class="text-[10px] font-bold text-slate-400 block uppercase">Melanjutkan ke SMP:</span>
                    <span class="font-bold text-primary text-xs block truncate mt-0.5">
                      <?php echo e($a->sekolah_lanjut ?: 'SMP Lanjutan Belum Diisi'); ?>

                    </span>
                  </div>

                  <!-- Jalur Masuk (Pengganti Cita-cita) -->
                  <div class="p-2.5 rounded-xl bg-sky-50/80 border border-sky-200/70 text-[11px] text-sky-900 flex items-center justify-between">
                    <span class="text-[10px] font-bold text-sky-700 uppercase">Jalur Masuk:</span>
                    <span class="font-extrabold text-sky-800 truncate"><?php echo e($a->jalur_masuk ?: 'Jalur Zonasi'); ?></span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Footer Kartu: Status Pindaian Ijazah & Tombol Modal -->
            <div class="p-4 bg-surface-container-low/40 border-t border-border-ice-subtle/50 flex items-center justify-between">
              <button type="button" onclick="openModalAlumniHome('<?php echo e($a->id); ?>')" 
                      class="text-xs font-bold text-primary hover:text-primary-dark flex items-center gap-1 cursor-pointer">
                <span class="material-symbols-outlined text-[15px]">info</span>
                <span>Rincian Kelulusan</span>
              </button>
              <?php if(optional($siswa)->ijazah): ?>
                <span class="text-[10px] text-tertiary font-bold flex items-center gap-0.5 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200" title="Ijazah Digital Terarsip">
                  <span class="material-symbols-outlined text-[13px]">file_present</span> Ijazah Ada
                </span>
              <?php else: ?>
                <span class="text-[10px] text-slate-400 font-medium">Belum Ada Scan</span>
              <?php endif; ?>
            </div>
          </div>

          <!-- Modal Detail Alumni Home -->
          <div id="modalAlumniHome<?php echo e($a->id); ?>" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl border border-border-ice-subtle animate-in fade-in zoom-in duration-200">
              
              <div class="p-6 bg-gradient-to-r from-primary to-shield-sky-vibrant text-white relative text-center">
                <button type="button" onclick="closeModalAlumniHome('<?php echo e($a->id); ?>')" 
                        class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 text-white flex items-center justify-center transition-colors">
                  <span class="material-symbols-outlined text-sm">close</span>
                </button>
                <div class="w-20 h-20 rounded-full overflow-hidden mx-auto shadow-md border-2 border-white/80 bg-white/20 flex items-center justify-center mb-2">
                  <?php if($fotoUrl): ?>
                    <img src="<?php echo e($fotoUrl); ?>" alt="<?php echo e($siswa->nama_lengkap ?? 'Alumni'); ?>" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"/>
                    <div class="w-full h-full hidden items-center justify-center font-extrabold text-white text-2xl">
                      <?php echo e(strtoupper(substr($siswa->nama_lengkap ?? 'A', 0, 1))); ?>

                    </div>
                  <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center font-extrabold text-white text-2xl">
                      <?php echo e(strtoupper(substr($siswa->nama_lengkap ?? 'A', 0, 1))); ?>

                    </div>
                  <?php endif; ?>
                </div>
                <h3 class="font-extrabold text-lg text-white leading-tight"><?php echo e($siswa->nama_lengkap ?? '-'); ?></h3>
                <p class="text-xs text-white/80 mt-1">NISN: <?php echo e($siswa->nisn ?? '-'); ?> • Lulusan Th. <?php echo e($a->angkatan); ?></p>
              </div>

              <div class="p-6 space-y-3 text-xs">
                <div class="flex justify-between py-2 border-b border-slate-100">
                  <span class="font-bold text-slate-500">Nomor Induk Siswa (NIS)</span>
                  <span class="font-mono text-on-surface font-semibold"><?php echo e($siswa->nis ?? '-'); ?></span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                  <span class="font-bold text-slate-500">Nomor Induk Siswa Nasional (NISN)</span>
                  <span class="font-mono text-on-surface font-semibold"><?php echo e($siswa->nisn ?? '-'); ?></span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                  <span class="font-bold text-slate-500">Jenis Kelamin</span>
                  <span class="text-on-surface font-semibold"><?php echo e(optional($siswa)->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan'); ?></span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                  <span class="font-bold text-slate-500">Tahun Kelulusan</span>
                  <span class="text-on-surface font-semibold">Tahun <?php echo e($a->angkatan); ?></span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                  <span class="font-bold text-slate-500">Melanjutkan ke SMP</span>
                  <span class="font-bold text-primary"><?php echo e($a->sekolah_lanjut ?: '-'); ?></span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                  <span class="font-bold text-slate-500">Jalur Masuk SMP</span>
                  <span class="font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded border border-sky-200"><?php echo e($a->jalur_masuk ?: 'Jalur Zonasi'); ?></span>
                </div>
                <div class="flex justify-between py-2 items-center">
                  <span class="font-bold text-slate-500">Pemindaian Ijazah</span>
                  <div>
                    <?php if(optional($siswa)->ijazah): ?>
                      <a href="<?php echo e(route('alumni.ijazah.preview', $a->id)); ?>" target="_blank" 
                         class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 text-tertiary border border-emerald-200 font-bold text-[11px] hover:bg-emerald-100 transition-colors">
                        <span class="material-symbols-outlined text-[14px]">visibility</span>
                        <span>Lihat Scan Ijazah</span>
                      </a>
                    <?php else: ?>
                      <span class="text-slate-400 font-medium">Belum Ada Pindaian</span>
                    <?php endif; ?>
                  </div>
                </div>
              </div>

              <div class="p-4 bg-surface-ice-soft border-t border-border-ice-subtle flex justify-end">
                <button type="button" onclick="closeModalAlumniHome('<?php echo e($a->id); ?>')" 
                        class="px-5 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold transition-colors">
                  Tutup
                </button>
              </div>

            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    <?php else: ?>
      <div class="p-8 rounded-3xl bg-surface-ice-soft border border-border-ice-subtle text-center max-w-lg mx-auto">
        <span class="material-symbols-outlined text-4xl text-slate-400 mb-2 block">school</span>
        <h3 class="font-bold text-sm text-on-surface">Data Alumni Belum Tersedia</h3>
        <p class="text-xs text-slate-500 mt-1">Data lulusan dan persebaran sekolah lanjutan akan muncul setelah proses kelulusan.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ========================================================
     7. DATA IDENTITAS RESMI SEKOLAH & LOKASI PETA
======================================================== -->
<section class="py-16 bg-surface-card-cyan border-t border-border-ice-subtle" id="lokasi-sekolah">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
      
      <!-- Kolom Data Pokok Sekolah (Dapodik) -->
      <div class="lg:col-span-6 space-y-6">
        <div>
          <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-border-ice-subtle text-primary font-bold text-xs uppercase tracking-wider mb-2">
            <span class="material-symbols-outlined text-[16px]">verified</span>
            Data Pokok Pendidikan (Dapodik)
          </div>
          <h2 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
            Identitas Resmi Satuan Pendidikan
          </h2>
          <p class="text-xs sm:text-sm text-slate-600 mt-1">
            Terdaftar resmi di Kementerian Pendidikan Dasar &amp; Menengah dan Dinas Pendidikan Kota Surabaya.
          </p>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-border-ice-subtle shadow-sm divide-y divide-slate-100 text-xs sm:text-sm">
          <div class="py-3 flex justify-between items-center">
            <span class="text-slate-500 font-medium">Nama Sekolah</span>
            <span class="font-bold text-on-surface">SDN SAWAHAN IV/343</span>
          </div>
          <div class="py-3 flex justify-between items-center">
            <span class="text-slate-500 font-medium">NPSN</span>
            <span class="font-mono font-bold text-primary">20553954</span>
          </div>
          <div class="py-3 flex justify-between items-center">
            <span class="text-slate-500 font-medium">Status &amp; Bentuk</span>
            <span class="font-bold text-on-surface">Negeri &bull; Sekolah Dasar (SD)</span>
          </div>
          <div class="py-3 flex justify-between items-center">
            <span class="text-slate-500 font-medium">Akreditasi BAN-S/M</span>
            <span class="font-bold text-tertiary bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">A (Unggul)</span>
          </div>
          <div class="py-3 flex justify-between items-center">
            <span class="text-slate-500 font-medium">Status Lingkungan</span>
            <span class="font-bold text-tertiary bg-adiwiyata-light px-2.5 py-0.5 rounded-full border border-adiwiyata-leaf/30">Adiwiyata Mandiri</span>
          </div>
          <div class="py-3 flex justify-between items-center">
            <span class="text-slate-500 font-medium">Alamat Lengkap</span>
            <span class="font-semibold text-right text-on-surface max-w-[240px]">Jl. Sawahan Kidul No. 5 / Kedung Anyar VII/58, Surabaya</span>
          </div>
          <div class="py-3 flex justify-between items-center">
            <span class="text-slate-500 font-medium">Nomor Telepon</span>
            <span class="font-mono font-semibold text-on-surface">(031) 5470382</span>
          </div>
        </div>

        <!-- Video Profil Sekolah if Available -->
        <?php if($videoEmbedUrl): ?>
          <div class="rounded-3xl overflow-hidden border border-border-ice-subtle shadow-md bg-white p-3">
            <span class="text-xs font-bold text-on-surface block mb-2 px-1">Tonton Video Profil Sekolah:</span>
            <div class="relative pt-[56.25%] bg-slate-900 rounded-2xl overflow-hidden">
              <iframe src="<?php echo e($videoEmbedUrl); ?>" title="Video Profil Sekolah" 
                      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                      allowfullscreen class="absolute inset-0 w-full h-full border-0"></iframe>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <!-- Kolom Lokasi Google Maps -->
      <div class="lg:col-span-6 space-y-6">
        <div>
          <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-border-ice-subtle text-primary font-bold text-xs uppercase tracking-wider mb-2">
            <span class="material-symbols-outlined text-[16px]">map</span>
            Lokasi &amp; Akses Sekolah
          </div>
          <h2 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
            Denah &amp; Lokasi Fisik Sekolah
          </h2>
          <p class="text-xs sm:text-sm text-slate-600 mt-1">
            Berada di pusat kota Surabaya yang mudah diakses transportasi umum dan jalur aman sekolah.
          </p>
        </div>

        <div class="rounded-3xl overflow-hidden border border-border-ice-subtle shadow-md bg-white p-2">
          <div class="h-[380px] w-full rounded-2xl overflow-hidden relative">
            <iframe 
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.708892414705!2d112.7289569!3d-7.2739414!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fb921f08e92f%3A0xc47bcf0b3684a86!2sSDN%20Sawahan%20IV%20Surabaya!5e0!3m2!1sid!2sid!4v1711200000000!5m2!1sid!2sid" 
              class="w-full h-full border-0" 
              allowfullscreen="" 
              loading="lazy" 
              referrerpolicy="no-referrer-when-downgrade" 
              title="Peta Lokasi SDN Sawahan IV Surabaya">
            </iframe>
          </div>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-border-ice-subtle flex items-start gap-3 shadow-xs">
          <span class="material-symbols-outlined text-primary text-2xl shrink-0 mt-0.5">pin_drop</span>
          <div class="text-xs leading-relaxed text-slate-600">
            <strong class="text-on-surface block mb-0.5">Akses Masuk &amp; Jam Pelayanan Sekolah:</strong>
            Senin &ndash; Jumat: 06.30 &ndash; 15.00 WIB &bull; Pelayanan Tata Usaha &amp; Pengaduan Masyarakat di Ruang Front Office TU.
          </div>
        </div>
      </div>

    </div>

  </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  let currentSlide = 0;
  const slides = document.querySelectorAll('.slide-item');
  const dots = document.querySelectorAll('.carousel-dot');
  let autoSlideTimer;

  function updateSlide(index) {
    if (!slides.length) return;
    
    slides.forEach((slide, i) => {
      if (i === index) {
        slide.classList.remove('slide-inactive');
        slide.classList.add('slide-active');
      } else {
        slide.classList.remove('slide-active');
        slide.classList.add('slide-inactive');
      }
    });

    dots.forEach((dot, i) => {
      if (i === index) {
        dot.classList.remove('w-2.5', 'bg-white/40');
        dot.classList.add('w-9', 'bg-white');
      } else {
        dot.classList.remove('w-9', 'bg-white');
        dot.classList.add('w-2.5', 'bg-white/40');
      }
    });

    currentSlide = index;
  }

  function nextSlide() {
    let next = (currentSlide + 1) % slides.length;
    updateSlide(next);
    resetTimer();
  }

  function prevSlide() {
    let prev = (currentSlide - 1 + slides.length) % slides.length;
    updateSlide(prev);
    resetTimer();
  }

  function setSlide(index) {
    updateSlide(index);
    resetTimer();
  }

  function resetTimer() {
    clearInterval(autoSlideTimer);
    autoSlideTimer = setInterval(nextSlide, 7000);
  }

  document.addEventListener('DOMContentLoaded', () => {
    resetTimer();
  });

  function openModalAlumniHome(id) {
    const modal = document.getElementById('modalAlumniHome' + id);
    if (modal) {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }
  }

  function closeModalAlumniHome(id) {
    const modal = document.getElementById('modalAlumniHome' + id);
    if (modal) {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }
  }

  window.addEventListener('click', (e) => {
    if (e.target.id && e.target.id.startsWith('modalAlumniHome')) {
      e.target.classList.add('hidden');
      e.target.classList.remove('flex');
    }
  });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/public/home.blade.php ENDPATH**/ ?>