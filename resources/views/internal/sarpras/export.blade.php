@extends('layouts.internal')

@section('title', 'Export Sarpras')

@section('content')
<div class="page-header">
  <div class="ph-row"><div><h1>Export Data Sarpras</h1><p>Atur filter data yang ingin di-export ke Excel</p></div></div>
</div>

<div class="card" style="max-width:480px">
  <form method="GET" action="{{ route('portal.sarpras.export') }}">

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:8px">Kondisi Barang</label>
      <div style="display:flex;gap:16px">
        @foreach(['Bagus','Rusak','Hilang'] as $k)
          <label style="font-size:12px;display:flex;align-items:center;gap:4px">
            <input type="checkbox" name="kondisi[]" value="{{ $k }}" checked> {{ $k }}
          </label>
        @endforeach
      </div>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Kategori Barang</label>
      <select name="kategori_id" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <option value="">Semua Kategori</option>
        @foreach($daftarKategori as $k)
          <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
        @endforeach
      </select>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Pengadaan</label>
      <select name="tahun_pengadaan" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <option value="">Semua Tahun</option>
        @for($th = now()->year; $th >= 2000; $th--)
          <option value="{{ $th }}">{{ $th }}</option>
        @endfor
      </select>
    </div>

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px"><iconify-icon icon="lucide:download"></iconify-icon> Export ke Excel</button>
    <a href="{{ route('portal.sarpras.index') }}" style="margin-left:8px;color:var(--text-muted);font-size:13px;text-decoration:none">Batal</a>
  </form>
</div>
@endsection
