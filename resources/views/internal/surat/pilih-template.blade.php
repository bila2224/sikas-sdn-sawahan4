@extends('layouts.internal')

@section('title', 'Pembuatan Naskah — SIKAS')

@section('content')
<div class="space-y-6">

  <!-- Header Breadcrumb & Actions -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200/80 pb-5">
    <div>
      <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Tata Naskah Dinas Elektronik</div>
      <h1 class="text-2xl font-black tracking-tight text-slate-800 flex items-center gap-2">
        <iconify-icon icon="lucide:file-edit" class="text-primary text-3xl"></iconify-icon>
        PEMBUATAN NASKAH
      </h1>
      <p class="text-xs text-slate-500 mt-1">Pilih jenis naskah atau template surat resmi SDN Sawahan IV/343 yang akan diterbitkan</p>
    </div>
    <div class="flex items-center gap-2 flex-wrap">
      <a href="{{ route('portal.surat.buat-kosong') }}" 
         class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-white text-slate-700 border border-slate-200 hover:border-primary hover:text-primary shadow-xs transition-all">
        <iconify-icon icon="lucide:file-plus" class="text-base"></iconify-icon>
        + Dokumen Kosong
      </a>
      <a href="{{ route('portal.surat-template.index') }}" 
         class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-white text-slate-700 border border-slate-200 hover:border-primary hover:text-primary shadow-xs transition-all">
        <iconify-icon icon="lucide:layers" class="text-base"></iconify-icon>
        Kelola Template
      </a>
      <a href="{{ route('portal.surat.index') }}" 
         class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-primary text-white hover:bg-primary-dark shadow-sm transition-all">
        <iconify-icon icon="lucide:folder-open" class="text-base"></iconify-icon>
        Buka Arsip Surat
      </a>
    </div>
  </div>

  @if(session('success'))
    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
      <iconify-icon icon="lucide:check-circle-2" class="text-emerald-600 text-base"></iconify-icon>
      {{ session('success') }}
    </div>
  @endif

  @php
    $categoryIcons = [
      'Surat Keterangan' => 'lucide:file-text',
      'Surat Permohonan' => 'lucide:mail',
      'Surat Pernyataan' => 'lucide:badge-check',
      'Surat Tugas'      => 'lucide:user-check',
      'Surat Pengantar'  => 'lucide:send',
      'Surat Undangan'   => 'lucide:mail',
    ];
  @endphp

  <!-- Category Filter Chips -->
  <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs select-none">
    <a href="{{ route('portal.surat.pilih-template') }}" 
       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl font-bold transition-all shrink-0 {{ empty($kategoriDipilih) ? 'bg-primary text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:border-slate-300 hover:bg-slate-50' }}">
      <iconify-icon icon="lucide:folder-open" class="text-base"></iconify-icon>
      <span>Semua</span>
      <span class="ml-1 px-1.5 py-0.2 rounded-full text-[10px] {{ empty($kategoriDipilih) ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $totalSemua ?? $templates->count() }}</span>
    </a>
    @foreach($daftarKategori as $kat)
      <a href="{{ route('portal.surat.pilih-template', ['kategori' => $kat]) }}" 
         class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl font-bold transition-all shrink-0 {{ $kategoriDipilih === $kat ? 'bg-primary text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:border-slate-300 hover:bg-slate-50' }}">
        <iconify-icon icon="{{ $categoryIcons[$kat] ?? 'lucide:file-text' }}" class="text-base"></iconify-icon>
        <span>{{ $kat }}</span>
        <span class="ml-1 px-1.5 py-0.2 rounded-full text-[10px] {{ $kategoriDipilih === $kat ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $jumlahPerKategori[$kat] ?? 0 }}</span>
      </a>
    @endforeach
  </div>

  <!-- Template Cards Grid -->
  @if(empty($kategoriDipilih))
    {{-- Tampilan Kelompok Kategori saat Filter = Semua --}}
    @php
      $groupedTemplates = $templates->groupBy('kategori');
    @endphp

    <div class="space-y-7">
      @forelse($groupedTemplates as $kategori => $items)
        <div>
          <div class="flex items-center gap-2 mb-3">
            <iconify-icon icon="{{ $categoryIcons[$kategori] ?? 'lucide:folder' }}" class="text-primary text-xl"></iconify-icon>
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-700">{{ $kategori }}</h2>
            <span class="text-xs text-slate-400 font-semibold">({{ $items->count() }} template)</span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach($items as $t)
              <a href="{{ route('portal.surat.buat', $t->id) }}" 
                 class="group bg-white rounded-xl border border-slate-200/90 hover:border-primary/60 p-4 shadow-2xs hover:shadow-md transition-all duration-200 flex items-center gap-3.5 block relative overflow-hidden">
                
                <!-- Left Document Icon in Blue Box -->
                <div class="w-11 h-11 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 border border-sky-100 group-hover:bg-primary group-hover:text-white group-hover:border-primary transition-all duration-200">
                  <iconify-icon icon="{{ $categoryIcons[$t->kategori] ?? 'lucide:file-text' }}" class="text-2xl"></iconify-icon>
                </div>

                <!-- Right Title & Badges -->
                <div class="min-w-0 flex-1">
                  <div class="font-bold text-slate-800 text-xs sm:text-sm group-hover:text-primary transition-colors leading-snug">
                    {{ $t->judul }}
                  </div>
                  <div class="flex items-center gap-2 mt-1">
                    <span class="inline-flex items-center gap-0.5 px-1.5 py-0.2 rounded text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200/60 shrink-0">
                      <iconify-icon icon="tabler:dimensions" class="text-[11px]"></iconify-icon>
                      {{ $t->ukuran_kertas ?? 'A4' }}
                    </span>
                  </div>
                </div>

                <!-- Subtle Arrow on Hover -->
                <iconify-icon icon="lucide:chevron-right" class="text-slate-300 group-hover:text-primary text-base transition-transform group-hover:translate-x-0.5"></iconify-icon>
              </a>
            @endforeach
          </div>
        </div>
      @empty
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
          <iconify-icon icon="lucide:file-text" class="text-slate-300 text-5xl mb-2"></iconify-icon>
          <h3 class="text-base font-bold text-slate-700">Belum Ada Template Tersedia</h3>
          <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">Anda dapat membuat template surat dinas baru atau langsung memulai dari dokumen kosong.</p>
        </div>
      @endforelse
    </div>

  @else
    {{-- Tampilan Grid Tunggal saat Kategori Dipilih --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
      @forelse($templates as $t)
        <a href="{{ route('portal.surat.buat', $t->id) }}" 
           class="group bg-white rounded-xl border border-slate-200/90 hover:border-primary/60 p-4 shadow-2xs hover:shadow-md transition-all duration-200 flex items-center gap-3.5 block relative overflow-hidden">
          
          <!-- Left Document Icon in Blue Box -->
          <div class="w-11 h-11 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 border border-sky-100 group-hover:bg-primary group-hover:text-white group-hover:border-primary transition-all duration-200">
            <iconify-icon icon="{{ $categoryIcons[$t->kategori] ?? 'lucide:file-text' }}" class="text-2xl"></iconify-icon>
          </div>

          <!-- Right Title & Badges -->
          <div class="min-w-0 flex-1">
            <div class="font-bold text-slate-800 text-xs sm:text-sm group-hover:text-primary transition-colors leading-snug">
              {{ $t->judul }}
            </div>
            <div class="flex items-center gap-2 mt-1">
              <span class="inline-flex items-center gap-0.5 px-1.5 py-0.2 rounded text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200/60 shrink-0">
                <iconify-icon icon="tabler:dimensions" class="text-[11px]"></iconify-icon>
                {{ $t->ukuran_kertas ?? 'A4' }}
              </span>
            </div>
          </div>

          <!-- Subtle Arrow on Hover -->
          <iconify-icon icon="lucide:chevron-right" class="text-slate-300 group-hover:text-primary text-base transition-transform group-hover:translate-x-0.5"></iconify-icon>
        </a>
      @empty
        <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-12 text-center">
          <iconify-icon icon="lucide:file-text" class="text-slate-300 text-5xl mb-2"></iconify-icon>
          <h3 class="text-base font-bold text-slate-700">Belum Ada Template Pada Kategori Ini</h3>
          <p class="text-xs text-slate-400 mt-1">Silakan pilih kategori lain atau tambah template baru.</p>
        </div>
      @endforelse
    </div>
  @endif

  <!-- Dokumen Bebas Card -->
  <div class="mt-6 bg-gradient-to-r from-sky-50 to-indigo-50 border border-sky-100 rounded-2xl p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
    <div class="flex items-center gap-3">
      <div class="w-12 h-12 rounded-xl bg-white text-primary flex items-center justify-center shadow-2xs border border-sky-100 shrink-0">
        <iconify-icon icon="lucide:file-plus-2" class="text-2xl"></iconify-icon>
      </div>
      <div>
        <div class="text-sm font-bold text-slate-800">Butuh Format Surat Khusus di Luar Daftar?</div>
        <div class="text-xs text-slate-500 mt-0.5">Mulai dari kertas kosong dengan editor lengkap dan kop surat resmi SDN Sawahan IV/343 Surabaya.</div>
      </div>
    </div>
    <a href="{{ route('portal.surat.buat-kosong') }}" class="px-5 py-2.5 bg-primary text-white text-xs font-bold rounded-xl hover:bg-primary-dark shadow-sm shrink-0 flex items-center gap-2">
      <iconify-icon icon="lucide:file-pen-line" class="text-base"></iconify-icon>
      Tulis Surat Bebas
    </a>
  </div>

</div>
@endsection
