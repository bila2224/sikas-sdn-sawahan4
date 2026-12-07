@extends('layouts.internal')

@section('title', 'Import Data Prestasi')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Import Data Prestasi</h1>
      <p>Tambahkan banyak data prestasi sekaligus lewat file CSV/Excel</p>
    </div>
  </div>
</div>

@if(session('error'))
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px">{{ session('error') }}</div>
@endif

<div class="card" style="max-width:560px">
  <div style="background:#fef3e2;color:#8a5a00;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:20px;display:flex;align-items:flex-start;gap:8px">
    <iconify-icon icon="lucide:pin" style="font-size:15px;margin-top:2px;flex-shrink:0"></iconify-icon>
    <span>Pastikan format file sesuai template. Kolom yang dibutuhkan: <strong>nis, nama_prestasi, jenis, tingkat, penyelenggara, peringkat, tanggal, keterangan</strong>.
    Siswa dicocokkan berdasarkan NIS yang sudah terdaftar di Data Siswa.</span>
  </div>

  <a href="{{ route('portal.prestasi.import.template') }}" style="display:inline-flex;align-items:center;gap:6px;color:var(--primary);font-size:13px;font-weight:600;text-decoration:none;margin-bottom:20px">
    <iconify-icon icon="lucide:download"></iconify-icon> Unduh Template CSV
  </a>

  <form method="POST" action="{{ route('portal.prestasi.import') }}" enctype="multipart/form-data">
    @csrf
    <div style="margin-bottom:20px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Upload File (.csv) *</label>
      <input type="file" name="file" accept=".csv,.txt" required
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      @error('file') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      <small style="color:var(--text-muted);display:block;margin-top:6px">Maksimal 2 MB. Simpan file Excel sebagai "CSV UTF-8 (Comma delimited)" sebelum upload.</small>
    </div>

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px"><iconify-icon icon="lucide:upload"></iconify-icon> Proses Import</button>
    <a href="{{ route('portal.prestasi.index') }}" style="margin-left:8px;color:var(--text-muted);font-size:13px;text-decoration:none">Batal</a>
  </form>
</div>
@endsection
