@extends('layouts.internal')

@section('title', 'Detail Barang')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>{{ $sarpras->nama_barang }}</h1>
      <p>{{ $sarpras->kategori->nama_kategori ?? '-' }} · {{ $sarpras->merk ?: '-' }}</p>
    </div>
    <a href="{{ route('portal.sarpras.edit', $sarpras->id) }}" class="ph-tag" style="text-decoration:none;display:inline-flex;align-items:center;gap:5px"><iconify-icon icon="lucide:pencil"></iconify-icon> Update Data</a>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:clipboard-list" style="color:var(--primary)"></iconify-icon> Spesifikasi Barang</h3></div>
  @if($sarpras->foto_path)
    <img src="{{ asset('storage/' . $sarpras->foto_path) }}" style="max-width:200px;border-radius:10px;margin-bottom:16px">
  @endif
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;font-size:13px">
    <div><strong>Kondisi:</strong> {{ $sarpras->kondisi }}</div>
    <div><strong>Jumlah Unit:</strong> {{ $sarpras->jumlah_unit }}</div>
    <div><strong>Tanggal Pengadaan:</strong> {{ optional($sarpras->tgl_pengadaan)->translatedFormat('d F Y') ?: '-' }}</div>
    <div style="grid-column:1/-1"><strong>Spesifikasi:</strong> {{ $sarpras->spesifikasi ?: '-' }}</div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:handshake" style="color:var(--primary)"></iconify-icon> Riwayat Peminjaman</h3></div>
  <table class="mini-table">
    <thead><tr><th>Peminjam</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th></tr></thead>
    <tbody>
      @forelse($sarpras->peminjaman as $p)
        <tr>
          <td>{{ $p->guru->nama_lengkap ?? '-' }}</td>
          <td>{{ $p->tgl_pinjam->translatedFormat('d M Y') }}</td>
          <td>{{ $p->tgl_kembali ? $p->tgl_kembali->translatedFormat('d M Y') : '-' }}</td>
          <td>
            @if($p->status == 'dipinjam')
              <span class="pill" style="background:#fef3e2;color:#8a5a00">Dipinjam</span>
            @else
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a">Dikembalikan</span>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="4" style="text-align:center;color:var(--text-muted)">Belum pernah dipinjam.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
