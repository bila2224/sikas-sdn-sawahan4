@extends('layouts.internal')

@section('title', 'Template Surat')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>📄 Template Surat</h1>
      <p>Kelola template surat resmi sekolah per kategori</p>
    </div>
    <div style="display:flex;gap:8px">
      <a href="{{ route('portal.surat-template.create') }}" class="ph-tag" style="text-decoration:none;background:var(--primary);color:#fff">+ Template Baru</a>
      <a href="{{ route('portal.surat.pilih-template') }}" class="ph-tag" style="text-decoration:none;background:#4a7a95;color:#fff">+ Buat Surat</a>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div style="display:grid;grid-template-columns:repeat(6,1fr);gap:12px;margin-bottom:20px">
  <a href="{{ route('portal.surat-template.index') }}" style="text-decoration:none;background:#fff;border:2px solid {{ ! $kategoriDipilih ? 'var(--primary)' : 'var(--border)' }};border-radius:10px;padding:16px">
    <div style="font-size:22px;margin-bottom:6px">📁</div>
    <div style="font-size:13px;font-weight:700;color:var(--text-main)">Semua Kategori</div>
    <div style="font-size:11px;color:var(--text-muted)">{{ $totalSemua }} template</div>
  </a>
  @foreach($daftarKategori as $kat)
    <a href="{{ route('portal.surat-template.index', ['kategori' => $kat]) }}" style="text-decoration:none;background:#fff;border:2px solid {{ $kategoriDipilih == $kat ? 'var(--primary)' : 'var(--border)' }};border-radius:10px;padding:16px">
      <div style="font-size:22px;margin-bottom:6px">📄</div>
      <div style="font-size:13px;font-weight:700;color:var(--text-main)">{{ $kat }}</div>
      <div style="font-size:11px;color:var(--text-muted)">{{ $jumlahPerKategori[$kat] ?? 0 }} template</div>
    </a>
  @endforeach
</div>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px">
  @forelse($templates as $t)
    <div class="card" style="margin-bottom:0">
      <div style="font-size:14px;font-weight:700;margin-bottom:8px">{{ $t->judul }}</div>
      <span class="pill" style="background:var(--primary-light);color:var(--primary)">📄 {{ $t->kategori }}</span>
      <div style="font-size:11px;color:var(--text-muted);margin-top:10px;margin-bottom:14px">Diperbarui: {{ $t->updated_at->translatedFormat('d M Y') }}</div>

      <div style="display:flex;gap:6px">
        <a href="{{ route('portal.surat.buat', $t->id) }}" style="flex:1;background:var(--primary);color:#fff;border-radius:6px;padding:8px;font-size:12px;font-weight:700;text-align:center;text-decoration:none">📝 Gunakan</a>
        <a href="{{ route('portal.surat-template.edit', $t->id) }}" title="Edit" style="background:#f5f0ff;border-radius:6px;width:34px;display:flex;align-items:center;justify-content:center;text-decoration:none">✏️</a>
        <a href="{{ route('portal.surat-template.download', $t->id) }}" title="Download .docx" style="background:#eef;border-radius:6px;width:34px;display:flex;align-items:center;justify-content:center;text-decoration:none">⬇️</a>
        <form method="POST" action="{{ route('portal.surat-template.destroy', $t->id) }}" onsubmit="return confirm('Hapus template ini?')">
          @csrf @method('DELETE')
          <button type="submit" title="Hapus" style="background:#fde8e8;border:none;border-radius:6px;width:34px;height:100%;cursor:pointer">🗑️</button>
        </form>
      </div>
    </div>
  @empty
    <div class="card" style="grid-column:1/-1;text-align:center;color:var(--text-muted);padding:40px">
      Belum ada template di kategori ini.
    </div>
  @endforelse
</div>
@endsection
