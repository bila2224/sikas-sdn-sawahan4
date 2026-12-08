@extends('layouts.internal')

@section('title', 'Template Surat — SIKAS')

@section('content')
<div class="space-y-6">

  <!-- Header Breadcrumb & Actions -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200/80 pb-4">
    <div>
      <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Tata Naskah Dinas Elektronik</div>
      <h1 class="text-2xl font-black tracking-tight text-slate-800 flex items-center gap-2">
        <iconify-icon icon="lucide:file-text" class="text-primary text-3xl"></iconify-icon>
        TEMPLATE SURAT
      </h1>
      <p class="text-xs text-slate-500 mt-1">Kelola format template surat resmi sekolah, ukuran kertas, dan naskah dinas</p>
    </div>
    <div class="flex items-center gap-2 flex-wrap">
      <a href="{{ route('portal.surat-template.create') }}" 
         class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-primary text-white hover:bg-primary-dark shadow-sm transition-all">
        <iconify-icon icon="lucide:plus-circle" class="text-base"></iconify-icon>
        Template Baru
      </a>
      <a href="{{ route('portal.surat.pilih-template') }}" 
         class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-white text-slate-700 border border-slate-200 hover:border-primary hover:text-primary shadow-xs transition-all">
        <iconify-icon icon="lucide:file-plus-2" class="text-base"></iconify-icon>
        Buat Surat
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

  <!-- Category Filter Cards -->
  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-3">
    <a href="{{ route('portal.surat-template.index') }}" 
       class="bg-white rounded-xl p-4 border transition-all text-center block shadow-2xs hover:shadow-xs {{ ! $kategoriDipilih ? 'border-primary ring-2 ring-primary/10' : 'border-slate-200 hover:border-slate-300' }}">
      <div class="w-10 h-10 rounded-lg bg-sky-50 text-primary flex items-center justify-center mx-auto mb-2">
        <iconify-icon icon="lucide:folder-open" class="text-2xl"></iconify-icon>
      </div>
      <div class="text-xs font-bold text-slate-800 truncate">Semua Kategori</div>
      <div class="text-[11px] text-slate-400 mt-0.5">{{ $totalSemua }} template</div>
    </a>
    @foreach($daftarKategori as $kat)
      <a href="{{ route('portal.surat-template.index', ['kategori' => $kat]) }}" 
         class="bg-white rounded-xl p-4 border transition-all text-center block shadow-2xs hover:shadow-xs {{ $kategoriDipilih == $kat ? 'border-primary ring-2 ring-primary/10' : 'border-slate-200 hover:border-slate-300' }}">
        <div class="w-10 h-10 rounded-lg {{ $kategoriDipilih == $kat ? 'bg-primary text-white' : 'bg-slate-50 text-slate-600' }} flex items-center justify-center mx-auto mb-2 transition-colors">
          <iconify-icon icon="{{ $categoryIcons[$kat] ?? 'lucide:file-text' }}" class="text-2xl"></iconify-icon>
        </div>
        <div class="text-xs font-bold text-slate-800 truncate" title="{{ $kat }}">{{ $kat }}</div>
        <div class="text-[11px] text-slate-400 mt-0.5">{{ $jumlahPerKategori[$kat] ?? 0 }} template</div>
      </a>
    @endforeach
  </div>

  <!-- Template Cards Grid -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($templates as $t)
      <div class="bg-white rounded-xl border border-slate-200/90 hover:border-slate-300 p-5 shadow-2xs flex flex-col justify-between transition-all">
        <div>
          <div class="flex items-start justify-between gap-2 mb-2">
            <h3 class="text-sm font-bold text-slate-800 leading-snug">{{ $t->judul }}</h3>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200/60 shrink-0">
              <iconify-icon icon="tabler:dimensions" class="text-xs"></iconify-icon>
              {{ $t->ukuran_kertas ?? 'A4' }}
            </span>
          </div>

          <div class="flex items-center gap-1.5 flex-wrap mb-4">
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-sky-50 text-primary border border-sky-100">
              <iconify-icon icon="lucide:tag" class="text-xs"></iconify-icon>
              {{ $t->kategori }}
            </span>
            <span class="text-[11px] text-slate-400">
              &bull; Diperbarui {{ $t->updated_at->translatedFormat('d M Y') }}
            </span>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-2 pt-3 border-t border-slate-100">
          <a href="{{ route('portal.surat.buat', $t->id) }}" 
             class="flex-1 inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg text-xs font-bold bg-primary text-white hover:bg-primary-dark transition-colors shadow-2xs">
            <iconify-icon icon="lucide:file-edit" class="text-base"></iconify-icon>
            Buat Naskah
          </a>
          
          <a href="{{ route('portal.surat-template.edit', $t->id) }}" 
             title="Edit Template" 
             class="p-2 text-slate-600 hover:text-purple-700 hover:bg-purple-50 rounded-lg border border-slate-200 hover:border-purple-200 transition-colors">
            <iconify-icon icon="lucide:pencil" class="text-base"></iconify-icon>
          </a>

          <a href="{{ route('portal.surat-template.download', $t->id) }}" 
             title="Download Berkas .doc" 
             class="p-2 text-slate-600 hover:text-blue-700 hover:bg-blue-50 rounded-lg border border-slate-200 hover:border-blue-200 transition-colors">
            <iconify-icon icon="lucide:download" class="text-base"></iconify-icon>
          </a>

          <form method="POST" action="{{ route('portal.surat-template.destroy', $t->id) }}" 
                onsubmit="return confirm('Hapus template ini?')">
            @csrf @method('DELETE')
            <button type="submit" 
                    title="Hapus Template" 
                    class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg border border-slate-200 hover:border-rose-200 transition-colors cursor-pointer">
              <iconify-icon icon="lucide:trash-2" class="text-base"></iconify-icon>
            </button>
          </form>
        </div>
      </div>
    @empty
      <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-12 text-center">
        <iconify-icon icon="lucide:file-text" class="text-slate-300 text-5xl mb-2"></iconify-icon>
        <h3 class="text-base font-bold text-slate-700">Belum Ada Template Surat</h3>
        <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">Silakan buat template surat dinas baru untuk kategori ini.</p>
        <div class="mt-4">
          <a href="{{ route('portal.surat-template.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white text-xs font-bold rounded-xl shadow-sm hover:bg-primary-dark">
            <iconify-icon icon="lucide:plus-circle" class="text-base"></iconify-icon>
            Tambah Template Baru
          </a>
        </div>
      </div>
    @endforelse
  </div>

</div>
@endsection
