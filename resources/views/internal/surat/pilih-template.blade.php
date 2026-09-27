@extends('layouts.internal')

@section('title', 'Buat Surat')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Buat Surat Baru</h1>
      <p>Pilih template surat yang akan digunakan</p>
    </div>
  </div>
</div>

<div class="card">
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px">
    <a href="{{ route('portal.surat.buat-kosong') }}" style="text-decoration:none;color:inherit;border:2px dashed var(--primary);border-radius:10px;padding:16px;display:block;background:var(--primary-light);transition:.15s" onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
      <div style="font-size:24px;margin-bottom:8px">📄✨</div>
      <div style="font-size:13px;font-weight:700;color:var(--primary)">Mulai dari Dokumen Kosong</div>
      <div style="font-size:11px;color:var(--text-muted);margin-top:2px">Tulis surat dari nol, tanpa template</div>
    </a>
    @foreach($templates as $t)
      <a href="{{ route('portal.surat.buat', $t->id) }}" style="text-decoration:none;color:inherit;border:1px solid var(--border);border-radius:10px;padding:16px;display:block;transition:.15s" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
        <div style="font-size:24px;margin-bottom:8px">📄</div>
        <div style="font-size:13px;font-weight:700">{{ $t->judul }}</div>
      </a>
    @endforeach
  </div>
  @if($templates->isEmpty())
    <p style="text-align:center;padding:16px 0 0;color:var(--text-muted);font-size:12px">Belum ada template surat. Kamu tetap bisa mulai dari dokumen kosong di atas, atau buat template dulu di <a href="{{ route('portal.surat-template.index') }}">Template Surat</a>.</p>
  @endif
</div>
@endsection
