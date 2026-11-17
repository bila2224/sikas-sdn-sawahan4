@extends('layouts.internal')

@section('title', 'Peminjaman Sarpras')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Peminjaman Sarana Prasarana</h1>
      <p>Catat peminjaman barang oleh guru</p>
    </div>
    <a href="{{ route('portal.sarpras.index') }}" class="ph-tag" style="text-decoration:none">📦 Kembali ke Inventaris</a>
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div class="card" style="max-width:560px">
  <div class="card-header"><h3>+ Catat Peminjaman Baru</h3></div>
  <form method="POST" action="{{ route('portal.peminjaman-sarpras.store') }}">
    @csrf
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Barang *</label>
        <select name="sarpras_id" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">- Pilih Barang -</option>
          @foreach($daftarBarang as $b)
            <option value="{{ $b->id }}">{{ $b->nama_barang }} ({{ $b->kategori->nama_kategori ?? '-' }})</option>
          @endforeach
        </select>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Pinjam *</label>
        <input type="date" name="tgl_pinjam" value="{{ now()->format('Y-m-d') }}" required
               min="2000-01-01" max="{{ now()->format('Y-m-d') }}"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      </div>
    </div>
    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Keterangan</label>
      <input type="text" name="keterangan" placeholder="Contoh: dipakai untuk acara perpisahan"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
    </div>
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Catat Peminjaman</button>
  </form>
</div>

<div class="card">
  <div class="card-header"><h3>📋 Daftar Peminjaman</h3></div>

  <form method="GET" action="{{ route('portal.peminjaman-sarpras.index') }}" style="margin-bottom:16px">
    <select name="status" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      <option value="">Semua Status</option>
      <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Sedang Dipinjam</option>
      <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Sudah Dikembalikan</option>
    </select>
  </form>

  <table class="mini-table">
    <thead><tr><th>Barang</th><th>Peminjam</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse($peminjaman as $p)
        <tr>
          <td>{{ $p->sarpras->nama_barang ?? '-' }}</td>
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
          <td>
            @if($p->status == 'dipinjam')
              <form method="POST" action="{{ route('portal.peminjaman-sarpras.kembalikan', $p->id) }}" style="display:inline;margin-right:8px">
                @csrf @method('PATCH')
                <button type="submit" style="color:#1a7a4a;font-size:12px;background:none;border:none;cursor:pointer;padding:0">Tandai Kembali</button>
              </form>
            @endif
            <form method="POST" action="{{ route('portal.peminjaman-sarpras.destroy', $p->id) }}" style="display:inline" onsubmit="return confirm('Hapus data peminjaman ini?')">
              @csrf @method('DELETE')
              <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" style="text-align:center;color:var(--text-muted)">Belum ada data peminjaman.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:16px">{{ $peminjaman->links() }}</div>
</div>
@endsection
