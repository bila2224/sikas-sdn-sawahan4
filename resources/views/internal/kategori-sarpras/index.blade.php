@extends('layouts.internal')

@section('title', 'Kategori Sarpras')

@section('content')
<div class="page-header">
  <div class="ph-row"><div><h1>Kategori Sarana Prasarana</h1></div></div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px">{{ session('error') }}</div>
@endif

<div class="card" style="max-width:520px">
  <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:tags" style="color:var(--primary)"></iconify-icon> Daftar Kategori</h3></div>

  <form method="POST" action="{{ route('portal.kategori-sarpras.store') }}" style="display:flex;gap:8px;margin-bottom:16px">
    @csrf
    <input type="text" name="nama_kategori" placeholder="Nama kategori baru..." required
           style="flex:1;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:13px">
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:8px 20px;font-size:13px;font-weight:600;cursor:pointer">Tambah</button>
  </form>

  <table class="mini-table">
    <thead><tr><th>Nama Kategori</th><th>Jumlah Barang</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse($kategori as $k)
        <tr>
          <td>
            <form method="POST" action="{{ route('portal.kategori-sarpras.update', $k->id) }}" style="display:flex;gap:6px">
              @csrf @method('PUT')
              <input type="text" name="nama_kategori" value="{{ $k->nama_kategori }}" style="border:1px solid transparent;border-radius:6px;padding:4px 6px;font-size:13px;background:transparent" onfocus="this.style.border='1px solid var(--border)'">
              <button type="submit" style="color:var(--primary);font-size:11px;background:none;border:none;cursor:pointer">Simpan</button>
            </form>
          </td>
          <td>{{ $k->sarpras_count }}</td>
          <td>
            <form method="POST" action="{{ route('portal.kategori-sarpras.destroy', $k->id) }}" onsubmit="return confirm('Hapus kategori ini?')">
              @csrf @method('DELETE')
              <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="3" style="text-align:center;color:var(--text-muted)">Belum ada kategori.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
