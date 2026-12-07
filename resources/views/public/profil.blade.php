@extends('layouts.public')

@section('title', 'Profil Satuan Pendidikan - SDN Sawahan IV/343 Surabaya')

@section('content')

<!-- ========================================================
     HERO / TITLE BANNER
======================================================== -->
<section class="relative w-full overflow-hidden bg-slate-950 text-white py-14 sm:py-20 border-b border-border-ice-subtle">
  <!-- Background Image with Overlay -->
  <div class="absolute inset-0 z-0">
    <img src="{{ asset('images/profil-hero.jpg') }}" alt="SDN Sawahan IV Surabaya" class="w-full h-full object-cover brightness-105" style="object-position: center 85%;" />
    <!-- Gradien ekstra tipis agar foto cerah maksimal dan sisi kiri (guru) tidak gelap -->
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/40 via-slate-950/15 to-transparent"></div>
  </div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    <!-- Breadcrumb & Badges -->
    <div class="flex items-center gap-2 flex-wrap mb-4">
      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-900/80 backdrop-blur-md text-sky-400 font-bold text-xs uppercase border border-sky-500/30 shadow-md">
        <span class="material-symbols-outlined text-[15px]">verified</span>
        Terakreditasi A (Unggul)
      </span>
      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-900/80 backdrop-blur-md text-emerald-400 font-bold text-xs uppercase border border-emerald-500/30 shadow-md">
        <span class="material-symbols-outlined text-[15px]">school</span>
        NPSN: 20553954
      </span>
      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-900/80 backdrop-blur-md text-slate-200 font-bold text-xs uppercase border border-white/20 shadow-md">
        <span class="material-symbols-outlined text-[15px]">history_edu</span>
        Berdiri Sejak 1970
      </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
      <div class="lg:col-span-8 flex flex-col gap-3">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight drop-shadow-[0_2px_12px_rgba(0,0,0,0.95)]">
          Profil Satuan Pendidikan <br/>
          <span class="text-sky-300 drop-shadow-[0_2px_8px_rgba(0,0,0,0.9)]">SDN Sawahan IV/343 Surabaya</span>
        </h1>
        <p class="text-sm sm:text-base text-white font-medium leading-relaxed max-w-3xl drop-shadow-[0_2px_8px_rgba(0,0,0,0.95)]">
          Lembaga pendidikan dasar negeri unggulan di jantung Kecamatan Sawahan yang berdedikasi membentuk generasi bertakwa, berdaya saing global, berkarakter Profil Pelajar Pancasila, dan berbudaya lingkungan hidup Adiwiyata.
        </p>
      </div>

      <!-- Metric Highlights Bento -->
      <div class="lg:col-span-4 grid grid-cols-2 gap-3">
        <div class="bg-slate-900/75 hover:bg-slate-900/90 backdrop-blur-md p-4 rounded-2xl flex flex-col gap-1 shadow-lg border border-white/15 hover:border-sky-400 transition-all">
          <span class="material-symbols-outlined text-sky-400 text-3xl">workspace_premium</span>
          <span class="font-extrabold text-base text-white">Akreditasi A</span>
          <span class="text-[11px] text-slate-300">BAN S/M Kemendikbud</span>
        </div>
        <div class="bg-slate-900/75 hover:bg-slate-900/90 backdrop-blur-md p-4 rounded-2xl flex flex-col gap-1 shadow-lg border border-white/15 hover:border-emerald-400 transition-all">
          <span class="material-symbols-outlined text-emerald-400 text-3xl">eco</span>
          <span class="font-extrabold text-base text-white">Adiwiyata</span>
          <span class="text-[11px] text-emerald-300 font-medium">Budaya Lingkungan</span>
        </div>
        <div class="bg-slate-900/75 hover:bg-slate-900/90 backdrop-blur-md p-4 rounded-2xl flex flex-col gap-1 shadow-lg border border-white/15 hover:border-amber-400 transition-all">
          <span class="material-symbols-outlined text-amber-400 text-3xl">groups</span>
          <span class="font-extrabold text-base text-white">1970</span>
          <span class="text-[11px] text-slate-300">Dedikasi 54+ Tahun</span>
        </div>
        <div class="bg-slate-900/75 hover:bg-slate-900/90 backdrop-blur-md p-4 rounded-2xl flex flex-col gap-1 shadow-lg border border-white/15 hover:border-sky-400 transition-all">
          <span class="material-symbols-outlined text-sky-400 text-3xl">domain</span>
          <span class="font-extrabold text-base text-white">Negeri</span>
          <span class="text-[11px] text-slate-300">Pemkot Surabaya</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========================================================
     KARTU IDENTITAS RESMI SEKOLAH
======================================================== -->
<section class="py-12 bg-surface-container-low border-b border-border-ice-subtle">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-border-ice-subtle">
      <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-6">
        <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center font-bold">
          <span class="material-symbols-outlined text-[22px]">badge</span>
        </div>
        <div>
          <h3 class="font-bold text-base text-on-surface">Data Pokok Pendidikan (Dapodik)</h3>
          <p class="text-xs text-slate-500">Informasi identitas resmi SDN Sawahan IV/343 Surabaya</p>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 text-xs">
        <div class="space-y-1 p-3.5 rounded-xl bg-surface-ice-soft border border-border-ice-subtle/70">
          <span class="text-slate-500 font-medium block">Nomor Pokok Sekolah Nasional (NPSN)</span>
          <span class="font-bold text-sm text-on-surface font-mono">20553954</span>
        </div>
        <div class="space-y-1 p-3.5 rounded-xl bg-surface-ice-soft border border-border-ice-subtle/70">
          <span class="text-slate-500 font-medium block">Bentuk Pendidikan &amp; Status</span>
          <span class="font-bold text-sm text-on-surface">Sekolah Dasar (SD) • Negeri</span>
        </div>
        <div class="space-y-1 p-3.5 rounded-xl bg-surface-ice-soft border border-border-ice-subtle/70">
          <span class="text-slate-500 font-medium block">Peringkat Akreditasi</span>
          <span class="font-bold text-sm text-tertiary">A (Unggul)</span>
        </div>
        <div class="space-y-1 p-3.5 rounded-xl bg-surface-ice-soft border border-border-ice-subtle/70">
          <span class="text-slate-500 font-medium block">Alamat Sekolah</span>
          <span class="font-bold text-sm text-on-surface">Jl. Kedung Anyar VII/58, Sawahan</span>
        </div>
        <div class="space-y-1 p-3.5 rounded-xl bg-surface-ice-soft border border-border-ice-subtle/70">
          <span class="text-slate-500 font-medium block">Kecamatan &amp; Kota</span>
          <span class="font-bold text-sm text-on-surface">Kec. Sawahan, Kota Surabaya, Jatim 60252</span>
        </div>
        <div class="space-y-1 p-3.5 rounded-xl bg-surface-ice-soft border border-border-ice-subtle/70">
          <span class="text-slate-500 font-medium block">Naungan Instansi</span>
          <span class="font-bold text-sm text-on-surface">Dinas Pendidikan Kota Surabaya</span>
        </div>
      </div>

      <!-- Video Profil Sekolah if Available -->
      @if(isset($videoEmbedUrl) && $videoEmbedUrl)
        <div class="mt-8 pt-6 border-t border-slate-100">
          <div class="flex items-center gap-2 mb-3">
            <span class="material-symbols-outlined text-primary text-xl">smart_display</span>
            <span class="text-xs font-bold text-on-surface uppercase tracking-wider">Video Profil Resmi Satuan Pendidikan</span>
          </div>
          <div class="relative pt-[56.25%] max-w-3xl rounded-2xl overflow-hidden shadow-md bg-slate-900 border border-border-ice-subtle">
            <iframe src="{{ $videoEmbedUrl }}" title="Video Profil Resmi Sekolah" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen class="absolute inset-0 w-full h-full border-0"></iframe>
          </div>
        </div>
      @endif
    </div>
  </div>
</section>

<!-- ========================================================
     SEJARAH & TENTANG KAMI
======================================================== -->
<section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
    <div class="lg:col-span-7 space-y-5">
      <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-ice-soft border border-border-ice-subtle text-primary font-bold text-xs uppercase tracking-wider">
        <span class="material-symbols-outlined text-[16px]">history</span>
        Sejarah &amp; Perjalanan Sekolah
      </div>
      <h2 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
        Dedikasi Mencerdaskan Anak Bangsa Sejak Tahun 1970
      </h2>
      <div class="text-sm text-slate-700 leading-relaxed space-y-4">
        <p>
          {{ $profil->isi ?? 'SD Negeri Sawahan 4 merupakan sekolah dasar negeri yang berlokasi strategis di Kecamatan Sawahan, Kota Surabaya. Berdiri sejak tahun 1970, sekolah ini secara konsisten mencetak ribuan lulusan berkualitas yang melanjutkan ke jenjang pendidikan menengah favorit di Kota Pahlawan.' }}
        </p>
        <p>
          Didukung oleh tenaga pendidik profesional bersertifikasi, kurikulum Merdeka yang inovatif, dan manajemen sekolah yang transparan, SDN Sawahan IV/343 berkomitmen memberikan pelayanan pendidikan terbaik tanpa diskriminasi.
        </p>
      </div>

      <!-- Nilai Inti Sekolah -->
      <div class="pt-4 grid grid-cols-3 gap-3 text-center">
        <div class="p-4 rounded-2xl bg-white border border-border-ice-subtle shadow-xs flex flex-col items-center">
          <iconify-icon icon="lucide:sprout" class="text-2xl text-primary"></iconify-icon>
          <h4 class="font-bold text-xs text-on-surface mt-1">Berbudi</h4>
          <p class="text-[10px] text-slate-500 mt-0.5">Akhlak &amp; Karakter Mulia</p>
        </div>
        <div class="p-4 rounded-2xl bg-white border border-border-ice-subtle shadow-xs flex flex-col items-center">
          <iconify-icon icon="lucide:leaf" class="text-2xl text-tertiary"></iconify-icon>
          <h4 class="font-bold text-xs text-on-surface mt-1">Berbudaya</h4>
          <p class="text-[10px] text-slate-500 mt-0.5">Peduli Lingkungan Hidup</p>
        </div>
        <div class="p-4 rounded-2xl bg-white border border-border-ice-subtle shadow-xs flex flex-col items-center">
          <iconify-icon icon="lucide:trophy" class="text-2xl text-amber-500"></iconify-icon>
          <h4 class="font-bold text-xs text-on-surface mt-1">Berprestasi</h4>
          <p class="text-[10px] text-slate-500 mt-0.5">Akademik &amp; Non-Akademik</p>
        </div>
      </div>
    </div>

    <!-- Visi & Misi Box -->
    <div id="visi-misi" class="lg:col-span-5 space-y-6 scroll-mt-28">
      <!-- Visi Card -->
      <div class="p-6 rounded-3xl bg-gradient-to-br from-primary to-shield-sky-vibrant text-white shadow-lg">
        <div class="flex items-center gap-2 font-bold text-sm text-accent-star-gold mb-3">
          <span class="material-symbols-outlined text-[20px]">visibility</span>
          <span>VISI SEKOLAH</span>
        </div>
        <blockquote class="text-sm sm:text-base font-bold leading-relaxed">
          "{{ $visi ?? 'Terwujudnya peserta didik SDN Sawahan 4 yang berkarakter, berprestasi, dan berwawasan lingkungan' }}"
        </blockquote>
      </div>

      <!-- Misi Card -->
      <div class="p-6 rounded-3xl bg-white border border-border-ice-subtle shadow-md">
        <div class="flex items-center gap-2 font-bold text-sm text-primary mb-4 pb-2 border-b border-slate-100">
          <span class="material-symbols-outlined text-[20px]">flag</span>
          <span>MISI SEKOLAH</span>
        </div>
        <ol class="space-y-3 text-xs sm:text-sm text-slate-700 leading-relaxed list-decimal pl-4">
          @foreach($misi as $poin)
            <li class="pl-1">{{ $poin }}</li>
          @endforeach
        </ol>
      </div>
    </div>
  </div>
</section>

<!-- ========================================================
     SARANA & FASILITAS UNGGULAN
======================================================== -->
<section class="py-16 bg-gradient-to-b from-surface-ice-soft to-white border-t border-border-ice-subtle scroll-mt-24" id="fasilitas">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-12">
      <h2 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
        Fasilitas Penunjang Pembelajaran Berkelanjutan
      </h2>
      <p class="text-xs sm:text-sm text-slate-600 mt-2">
        Mendukung kenyamanan, keselamatan, dan efektivitas proses belajar mengajar anak.
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <div class="bg-white rounded-3xl p-5 border border-border-ice-subtle shadow-sm hover:border-primary transition-all flex flex-col gap-3 group">
        <div class="w-full h-40 rounded-2xl overflow-hidden bg-slate-100 border border-border-ice-subtle/60">
          <img src="{{ asset('images/fasilitas/greenhouse.jpg') }}" alt="Green House & Biopori" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"/>
        </div>
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-lg bg-emerald-50 text-tertiary flex items-center justify-center font-bold shrink-0">
            <span class="material-symbols-outlined text-[20px]">eco</span>
          </div>
          <h4 class="font-bold text-sm text-on-surface">Green House &amp; Biopori</h4>
        </div>
        <p class="text-xs text-slate-600 leading-relaxed">Laboratorium alam terbuka pembibitan toga, hidroponik, dan konservasi tanah resapan air hujan.</p>
      </div>

      <div class="bg-white rounded-3xl p-5 border border-border-ice-subtle shadow-sm hover:border-primary transition-all flex flex-col gap-3 group">
        <div class="w-full h-40 rounded-2xl overflow-hidden bg-slate-100 border border-border-ice-subtle/60">
          <img src="{{ asset('images/fasilitas/perpustakaan.jpg') }}" alt="Perpustakaan Ramah Anak" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"/>
        </div>
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-lg bg-amber-50 text-[#f59e0b] flex items-center justify-center font-bold shrink-0">
            <span class="material-symbols-outlined text-[20px]">local_library</span>
          </div>
          <h4 class="font-bold text-sm text-on-surface">Perpustakaan Ramah Anak</h4>
        </div>
        <p class="text-xs text-slate-600 leading-relaxed">Koleksi buku fiksi, non-fiksi, ensiklopedia edukatif, dan pojok baca interaktif yang nyaman.</p>
      </div>

      <div class="bg-white rounded-3xl p-5 border border-border-ice-subtle shadow-sm hover:border-primary transition-all flex flex-col gap-3 group">
        <div class="w-full h-40 rounded-2xl overflow-hidden bg-slate-100 border border-border-ice-subtle/60">
          <img src="{{ asset('images/fasilitas/lapangan.jpg') }}" alt="Lapangan Olahraga & Upacara" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"/>
        </div>
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-lg bg-indigo-50 text-secondary flex items-center justify-center font-bold shrink-0">
            <span class="material-symbols-outlined text-[20px]">sports_soccer</span>
          </div>
          <h4 class="font-bold text-sm text-on-surface">Lapangan Olahraga &amp; Upacara</h4>
        </div>
        <p class="text-xs text-slate-600 leading-relaxed">Area terbuka luas untuk upacara bendera, senam bersama, ekstrakurikuler futsal, dan pentas seni.</p>
      </div>

      <div class="bg-white rounded-3xl p-5 border border-border-ice-subtle shadow-sm hover:border-primary transition-all flex flex-col gap-3 group">
        <div class="w-full h-40 rounded-2xl overflow-hidden bg-slate-100 border border-border-ice-subtle/60">
          <img src="{{ asset('images/fasilitas/kantin-sehat.jpg') }}" alt="Kantin Sehat" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"/>
        </div>
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-500 flex items-center justify-center font-bold shrink-0">
            <span class="material-symbols-outlined text-[20px]">restaurant</span>
          </div>
          <h4 class="font-bold text-sm text-on-surface">Kantin Sehat</h4>
        </div>
        <p class="text-xs text-slate-600 leading-relaxed">Penyediaan aneka makanan dan jajanan bergizi seimbang, higienis, serta ramah anak bebas bahan berbahaya.</p>
      </div>
    </div>
  </div>
</section>

@endsection
