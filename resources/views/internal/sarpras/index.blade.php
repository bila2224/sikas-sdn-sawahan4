@extends('layouts.internal')

@section('title', 'Sarana Prasarana')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Sarana &amp; Prasarana</h1>
      <p>Kelola inventaris barang, kondisi, dan peminjaman</p>
    </div>
    <div style="display:flex;gap:8px">
      <a href="{{ route('portal.kategori-sarpras.index') }}" class="ph-tag" style="text-decoration:none">🏷️ Kategori</a>
      <a href="{{ route('portal.peminjaman-sarpras.index') }}" class="ph-tag" style="text-decoration:none">🤝 Peminjaman</a>
      <a href="{{ route('portal.sarpras.import.form') }}" class="ph-tag" style="text-decoration:none">⬆️ Import Excel</a>
      <a href="{{ route('portal.sarpras.export.form') }}" class="ph-tag" style="text-decoration:none">⬇️ Export Excel</a>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px">{{ session('error') }}</div>
@endif

<div class="stats-grid">
  <div class="stat-card">
    <div class="sc-icon" style="background:#e6f1fb;">📦</div>
    <div><div class="sc-val">{{ $totalBarang }}</div><div class="sc-lbl">Total Barang</div></div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#e8f8f0;">🏷️</div>
    <div><div class="sc-val">{{ $totalKategori }}</div><div class="sc-lbl">Kategori</div></div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fef3e2;">🔧</div>
    <div><div class="sc-val">{{ $totalRusak }}</div><div class="sc-lbl">Kondisi Rusak</div></div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fde8e8;">❌</div>
    <div><div class="sc-val">{{ $totalHilang }}</div><div class="sc-lbl">Hilang</div></div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3>📋 Daftar Inventaris Barang</h3>
    <a class="card-link" href="{{ route('portal.sarpras.create') }}">+ Tambah Barang</a>
  </div>

  <form method="GET" action="{{ route('portal.sarpras.index') }}" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama barang / merk..."
           style="flex:1;min-width:180px;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:12px">
    <select name="kategori_id" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      <option value="">Semua Kategori</option>
      @foreach($daftarKategori as $k)
        <option value="{{ $k->id }}" {{ request('kategori_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
      @endforeach
    </select>
    <select name="kondisi" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      <option value="">Semua Kondisi</option>
      <option value="Bagus" {{ request('kondisi') == 'Bagus' ? 'selected' : '' }}>Bagus</option>
      <option value="Rusak" {{ request('kondisi') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
      <option value="Hilang" {{ request('kondisi') == 'Hilang' ? 'selected' : '' }}>Hilang</option>
    </select>
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:8px 16px;font-size:12px;font-weight:600;cursor:pointer">Filter</button>
  </form>

  <table class="mini-table">
    <thead><tr><th>Kategori</th><th>Nama Barang</th><th>Merk</th><th>Kondisi</th><th>Tgl Pengadaan</th><th>Unit</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse($sarpras as $s)
        <tr>
          <td>{{ $s->kategori->nama_kategori ?? '-' }}</td>
          <td>{{ $s->nama_barang }}</td>
          <td>{{ $s->merk ?: '-' }}</td>
          <td>
            @php $warnaKondisi = ['Bagus'=>['#e8f8f0','#1a7a4a'],'Rusak'=>['#fef3e2','#8a5a00'],'Hilang'=>['#fde8e8','#8a1a1a']][$s->kondisi] @endphp
            <span class="pill" style="background:{{ $warnaKondisi[0] }};color:{{ $warnaKondisi[1] }}">{{ $s->kondisi }}</span>
          </td>
          <td>{{ optional($s->tgl_pengadaan)->translatedFormat('d M Y') ?: '-' }}</td>
          <td>{{ $s->jumlah_unit }}</td>
          <td>
            <a href="{{ route('portal.sarpras.show', $s->id) }}" style="color:var(--text-muted);font-size:12px;text-decoration:none;margin-right:8px">Detail</a>
            <a href="{{ route('portal.sarpras.edit', $s->id) }}" style="color:var(--primary);font-size:12px;text-decoration:none;margin-right:8px">Edit</a>
            <form method="POST" action="{{ route('portal.sarpras.destroy', $s->id) }}" style="display:inline" onsubmit="return confirm('Hapus barang ini?')">
              @csrf @method('DELETE')
              <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" style="text-align:center;color:var(--text-muted)">Belum ada data barang. Klik "+ Tambah Barang" atau "Import Excel" untuk mulai.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:16px">{{ $sarpras->links() }}</div>
</div>
@endsection
