@extends('layouts.public')

@section('title', 'Warta Berita & Agenda - SDN Sawahan IV/343 Surabaya')

@section('content')

@php
  $ikonKategori = [
    'Akademik' => 'school', 'Prestasi' => 'military_tech', 'Kegiatan' => 'eco',
    'Seni & Budaya' => 'palette', 'Pengumuman' => 'campaign', 
    'Peringatan Hari Besar' => 'flag', 'Ekstrakurikuler' => 'bolt',
  ];
@endphp

<!-- ========================================================
     HEADER & BREADCRUMB
======================================================== -->
<section class="relative w-full bg-gradient-to-b from-[#0288d1]/15 via-surface-ice-soft to-background overflow-hidden py-12 sm:py-16 border-b border-border-ice-subtle">
  <div class="absolute -top-32 -right-24 w-96 h-96 rounded-full bg-[#0288d1]/10 blur-3xl pointer-events-none"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    <div class="flex items-center gap-2 text-on-surface-variant text-xs font-bold uppercase tracking-wider mb-3">
      <span class="inline-flex items-center gap-1 text-[#0288d1]">
        <span class="material-symbols-outlined text-[16px]">campaign</span>
        Kanal Publikasi
      </span>
      <span>•</span>
      <span>SDN Sawahan IV/343 Surabaya</span>
    </div>

    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
      <div class="max-w-3xl">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-on-surface tracking-tight">
          Warta Informasi &amp; <span class="text-[#0288d1]">Agenda Terkini</span>
        </h1>
        <p class="text-sm sm:text-base text-slate-600 mt-2 leading-relaxed">
          Pusat dokumentasi kegiatan belajar mengajar, pengumuman kedinasan, program Adiwiyata mandiri, serta pencapaian prestasi siswa SDN Sawahan IV/343 Surabaya.
        </p>
      </div>

      <div class="inline-flex items-center gap-3 px-4 py-2 bg-white/90 backdrop-blur border border-border-ice-subtle rounded-2xl shadow-sm self-start lg:self-auto">
        <span class="material-symbols-outlined text-primary text-[20px]">calendar_today</span>
        <div class="flex flex-col text-xs">
          <span class="text-[10px] text-slate-500 font-bold uppercase">Tanggal Hari Ini</span>
          <span class="font-bold text-on-surface">{{ now()->translatedFormat('l, d F Y') }}</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========================================================
     CONTENT & SIDEBAR GRID
======================================================== -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    
    <!-- MAIN NEWS FEED (Col 8) -->
    <div class="lg:col-span-8 space-y-6">
      
      <!-- Category Filter Pills Bar -->
      <div class="bg-white p-3.5 rounded-2xl border border-border-ice-subtle shadow-sm flex items-center gap-2 overflow-x-auto scrollbar-none">
        <a href="{{ route('berita.index', array_filter(['q' => request('q')])) }}"
           class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all shrink-0 {{ !request('kategori') ? 'bg-[#0288d1] text-white shadow-sm' : 'bg-surface-ice-soft text-slate-700 hover:bg-surface-ice-light border border-border-ice-subtle' }}">
          Semua Kategori
        </a>
        @foreach($ikonKategori as $kat => $ik)
          <a href="{{ route('berita.index', array_filter(['q' => request('q'), 'kategori' => $kat])) }}"
             class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all shrink-0 flex items-center gap-1.5 {{ request('kategori') === $kat ? 'bg-[#0288d1] text-white shadow-sm' : 'bg-surface-ice-soft text-slate-700 hover:bg-surface-ice-light border border-border-ice-subtle' }}">
            <span class="material-symbols-outlined text-[15px]">{{ $ik }}</span>
            <span>{{ $kat }}</span>
          </a>
        @endforeach
      </div>

      <!-- Articles List -->
      <div class="space-y-4">
        @forelse($berita as $b)
          <article class="bg-white rounded-3xl p-5 border border-border-ice-subtle shadow-sm hover:shadow-md hover:border-primary transition-all flex flex-col sm:flex-row gap-5 group">
            
            <!-- Thumbnail / Category Visual -->
            @if($b->gambar)
              <div class="w-full sm:w-48 h-40 rounded-2xl overflow-hidden bg-slate-100 shrink-0">
                <img src="{{ asset('storage/' . $b->gambar) }}" alt="{{ $b->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"/>
              </div>
            @else
              <div class="w-full sm:w-48 h-40 rounded-2xl bg-gradient-to-br from-surface-ice-light to-surface-container flex items-center justify-center text-primary shrink-0">
                <span class="material-symbols-outlined text-5xl opacity-40">
                  {{ $ikonKategori[$b->kategori] ?? 'newspaper' }}
                </span>
              </div>
            @endif

            <!-- Content Area -->
            <div class="flex-1 flex flex-col justify-between">
              <div>
                <div class="flex items-center gap-2 mb-2 flex-wrap">
                  <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-surface-ice-soft text-primary border border-border-ice-subtle">
                    <span class="material-symbols-outlined text-[12px]">{{ $ikonKategori[$b->kategori] ?? 'label' }}</span>
                    {{ $b->kategori }}
                  </span>
                  <span class="text-[11px] text-slate-400">•</span>
                  <span class="text-[11px] text-slate-500 font-medium">
                    {{ $b->created_at->translatedFormat('d F Y') }}
                  </span>
                </div>

                <h2 class="text-base sm:text-lg font-extrabold text-on-surface group-hover:text-primary transition-colors leading-snug mb-2">
                  {{ $b->judul }}
                </h2>

                <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed mb-3">
                  {{ $b->ringkasan ?? Str::limit(strip_tags($b->isi), 180) }}
                </p>
              </div>

              <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                <button type="button" onclick="openModalBerita('{{ $b->id }}')" 
                        class="text-xs font-bold text-primary hover:underline flex items-center gap-1 cursor-pointer">
                  <span>Baca Selengkapnya</span>
                  <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                </button>
                <a href="{{ route('berita.show', $b->slug) }}" class="text-[11px] text-slate-400 hover:text-slate-600 inline-flex items-center gap-1" title="Buka Halaman Utuh">
                  <iconify-icon icon="lucide:link"></iconify-icon> Permalink
                </a>
              </div>
            </div>

          </article>

          <!-- Modal Popup Detail Berita -->
          <div id="modalBerita{{ $b->id }}" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-hidden shadow-2xl flex flex-col border border-border-ice-subtle animate-in fade-in zoom-in duration-200">
              
              <!-- Modal Header -->
              <div class="p-6 bg-gradient-to-r from-primary to-shield-sky-vibrant text-white relative">
                <button type="button" onclick="closeModalBerita('{{ $b->id }}')" 
                        class="absolute top-5 right-5 w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 text-white flex items-center justify-center transition-colors">
                  <span class="material-symbols-outlined text-sm">close</span>
                </button>
                <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold bg-white/20 backdrop-blur-sm text-white uppercase tracking-wider mb-3">
                  {{ $b->kategori }}
                </span>
                <h3 class="text-xl sm:text-2xl font-extrabold leading-snug drop-shadow-sm">{{ $b->judul }}</h3>
                <p class="text-xs text-white/80 mt-2 flex items-center gap-2">
                  <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                  {{ $b->created_at->translatedFormat('d F Y') }}
                </p>
              </div>

              <!-- Modal Image if available -->
              @if($b->gambar)
                <div class="w-full max-h-72 overflow-hidden bg-slate-100">
                  <img src="{{ asset('storage/' . $b->gambar) }}" alt="{{ $b->judul }}" class="w-full h-full object-cover"/>
                </div>
              @endif

              <!-- Modal Body -->
              <div class="p-6 sm:p-8 overflow-y-auto text-sm text-slate-700 leading-relaxed space-y-4">
                {!! nl2br(e($b->isi)) !!}
              </div>

              <!-- Modal Footer -->
              <div class="p-4 bg-surface-ice-soft border-t border-border-ice-subtle flex justify-end">
                <button type="button" onclick="closeModalBerita('{{ $b->id }}')" 
                        class="px-5 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold transition-colors">
                  Tutup
                </button>
              </div>

            </div>
          </div>
        @empty
          <div class="p-12 text-center bg-white rounded-3xl border border-dashed border-slate-300">
            <span class="material-symbols-outlined text-4xl text-slate-400 mb-2 block">feed</span>
            <p class="font-bold text-sm text-slate-600">Tidak ada berita yang ditemukan.</p>
            <p class="text-xs text-slate-400 mt-1">Silakan coba kata kunci atau filter kategori lainnya.</p>
          </div>
        @endforelse
      </div>

      <!-- Pagination -->
      <div class="pt-4 flex justify-center">
        {{ $berita->links() }}
      </div>

    </div>

    <!-- SIDEBAR (Col 4) -->
    <div class="lg:col-span-4 space-y-6">
      
      <!-- Search Widget -->
      <div class="bg-white p-6 rounded-3xl border border-border-ice-subtle shadow-sm">
        <h3 class="text-sm font-bold text-on-surface uppercase tracking-wider mb-4 flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-[18px]">search</span>
          Pencarian Warta
        </h3>
        <form method="GET" action="{{ route('berita.index') }}" class="flex gap-2">
          @if(request('kategori'))
            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
          @endif
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Ketik kata kunci..."
                 class="flex-1 px-4 py-2.5 bg-surface-ice-soft border border-border-ice-subtle rounded-xl text-xs text-on-surface placeholder:text-slate-400 focus:outline-none focus:border-primary focus:bg-white"/>
          <button type="submit" class="px-4 py-2.5 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold transition-colors shadow-xs">
            Cari
          </button>
        </form>
      </div>

      <!-- Category Distribution Widget -->
      <div class="bg-white p-6 rounded-3xl border border-border-ice-subtle shadow-sm">
        <h3 class="text-sm font-bold text-on-surface uppercase tracking-wider mb-4 flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-[18px]">category</span>
          Kategori Berita
        </h3>
        <div class="space-y-1 text-xs">
          @foreach($ikonKategori as $namaKat => $ikon)
            <a href="{{ route('berita.index', ['kategori' => $namaKat]) }}"
               class="flex items-center justify-between p-2.5 rounded-xl transition-colors {{ request('kategori') === $namaKat ? 'bg-primary text-white font-bold' : 'hover:bg-surface-ice-soft text-slate-700' }}">
              <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[16px]">{{ $ikon }}</span>
                <span>{{ $namaKat }}</span>
              </div>
              <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ request('kategori') === $namaKat ? 'bg-white/20 text-white' : 'bg-surface-ice-soft text-slate-500' }}">
                {{ $kategoriCounts[$namaKat] ?? 0 }}
              </span>
            </a>
          @endforeach
        </div>
      </div>

      <!-- School Agenda Quick Banner -->
      <div class="bg-gradient-to-br from-primary to-primary-dark p-6 rounded-3xl text-white shadow-md">
        <div class="w-10 h-10 rounded-2xl bg-white/20 flex items-center justify-center mb-3">
          <span class="material-symbols-outlined text-accent-star-gold text-[20px]">notifications_active</span>
        </div>
        <h4 class="font-extrabold text-base mb-1">Informasi Publik Sekolah</h4>
        <p class="text-xs text-white/90 leading-relaxed mb-4">
          Semua pengumuman resmi dan surat edaran wali murid diterbitkan melalui laman warta ini secara berkala.
        </p>
        <a href="tel:0315470382" class="inline-flex items-center gap-2 text-xs font-bold text-accent-star-gold hover:underline">
          <span>Hubungi Sekretariat Sekolah</span>
          <span class="material-symbols-outlined text-[14px]">call</span>
        </a>
      </div>

    </div>

  </div>
</section>

@endsection

@push('scripts')
<script>
  function openModalBerita(id) {
    const modal = document.getElementById('modalBerita' + id);
    if (modal) {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }
  }

  function closeModalBerita(id) {
    const modal = document.getElementById('modalBerita' + id);
    if (modal) {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }
  }

  window.addEventListener('click', (e) => {
    if (e.target.id && e.target.id.startsWith('modalBerita')) {
      e.target.classList.add('hidden');
      e.target.classList.remove('flex');
    }
  });
</script>
@endpush
