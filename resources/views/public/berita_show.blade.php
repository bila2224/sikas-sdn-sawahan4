@extends('layouts.public')

@section('title', $berita->judul . ' - SDN Sawahan IV/343 Surabaya')

@section('content')

<!-- ========================================================
     ARTICLE HEADER & BREADCRUMB
======================================================== -->
<section class="bg-gradient-to-b from-surface-ice-light to-background py-8 border-b border-border-ice-subtle">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-4">
      <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
      <span>/</span>
      <a href="{{ route('berita.index') }}" class="hover:text-primary transition-colors">Berita</a>
      <span>/</span>
      <span class="text-primary truncate">{{ $berita->kategori }}</span>
    </nav>

    <!-- Meta Badge -->
    <div class="flex items-center gap-3 mb-3">
      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-primary text-white shadow-xs">
        {{ $berita->kategori }}
      </span>
      <span class="text-xs text-slate-500 flex items-center gap-1">
        <iconify-icon icon="lucide:calendar" class="text-[14px]"></iconify-icon>
        {{ $berita->created_at->translatedFormat('l, d F Y') }}
      </span>
    </div>

    <!-- Title -->
    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-on-surface tracking-tight leading-snug">
      {{ $berita->judul }}
    </h1>
  </div>
</section>

<!-- ========================================================
     ARTICLE CONTENT
======================================================== -->
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
  <article class="bg-white rounded-3xl p-6 sm:p-10 border border-border-ice-subtle shadow-sm space-y-6">
    
    <!-- Hero Image if exists -->
    @if($berita->gambar)
      <div class="rounded-2xl overflow-hidden border border-border-ice-subtle shadow-xs">
        <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full max-h-[460px] object-cover"/>
      </div>
    @endif

    <!-- Content Text -->
    <div class="text-base text-slate-800 leading-relaxed space-y-4 font-normal">
      {!! nl2br(e($berita->isi)) !!}
    </div>

    <!-- Article Footer / Navigation -->
    <div class="pt-8 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-surface-ice-soft hover:bg-surface-ice-light text-primary font-bold text-xs transition-colors border border-border-ice-subtle">
        <iconify-icon icon="lucide:arrow-left" class="text-[16px]"></iconify-icon>
        <span>Kembali ke Semua Warta</span>
      </a>

      <div class="flex items-center gap-2 text-xs text-slate-500">
        <span>Publikasi Resmi SDN Sawahan IV/343</span>
      </div>
    </div>

  </article>
</section>

@endsection
