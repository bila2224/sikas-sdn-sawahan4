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

<div class="card" style="max-width:620px">
  <div class="card-header">
    <h3 style="font-size:15px;font-weight:700">Catat Peminjaman Baru</h3>
  </div>

  <form method="POST" action="{{ route('portal.peminjaman-sarpras.store') }}">
    @csrf

    <!-- FITUR FILTER KATEGORI & PENCARIAN BARANG -->
    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:12px 14px;margin-bottom:16px">
      <div style="font-size:11px;font-weight:700;color:#64748b;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px">
        🔍 Filter &amp; Cari Barang
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
        <!-- Filter Kategori -->
        <div>
          <select id="filterKategori" onchange="filterBarang()" 
                  style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px;background:#fff">
            <option value="">Semua Kategori</option>
            @foreach($daftarKategori as $kat)
              <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
            @endforeach
          </select>
        </div>

        <!-- Kolom Search Cepat -->
        <div>
          <input type="text" id="cariNamaBarang" oninput="filterBarang()" placeholder="Ketik nama / merk..."
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px;background:#fff">
        </div>
      </div>
    </div>

    <!-- PILIH BARANG & TANGGAL -->
    <div style="display:grid;grid-template-columns:1.3fr 1fr;gap:14px;margin-bottom:14px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Pinjam *</label>
        <input type="date" name="tgl_pinjam" value="{{ now()->format('Y-m-d') }}" required
               min="2000-01-01" max="{{ now()->format('Y-m-d') }}"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:12px">
      </div>
    </div>

    <!-- KETERANGAN -->
    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Keterangan</label>
      <input type="text" name="keterangan" placeholder="Contoh: dipakai untuk acara perpisahan"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-family:inherit;font-size:12px">
    </div>

    <button type="submit" 
            style="background:#0288d1;color:#fff;border:none;border-radius:10px;padding:10px 22px;font-size:12px;font-weight:700;box-shadow:0 4px 12px rgba(2,136,209,0.3);cursor:pointer">
      Catat Peminjaman
    </button>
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

<script>
  function filterBarang() {
    const kategori = document.getElementById('filterKategori').value;
    const kataKunci = document.getElementById('cariNamaBarang').value.toLowerCase().trim();
    const select = document.getElementById('selectBarang');
    const options = select.querySelectorAll('.opt-barang');
    const info = document.getElementById('infoBarang');

    let totalTampil = 0;

    options.forEach(opt => {
      const matchKategori = !kategori || opt.dataset.kategori === kategori;
      const matchSearch   = !kataKunci || opt.dataset.search.includes(kataKunci);

      if (matchKategori && matchSearch) {
        opt.hidden = false;
        opt.disabled = false;
        totalTampil++;
      } else {
        opt.hidden = true;
        opt.disabled = true;
      }
    });

    // Reset pilihan jika opsi yang sedang aktif tersembunyi
    if (select.selectedOptions[0] && select.selectedOptions[0].disabled) {
      select.value = '';
    }

    info.innerText = `Menampilkan ${totalTampil} barang yang cocok`;
  }
</script>
@endsection
