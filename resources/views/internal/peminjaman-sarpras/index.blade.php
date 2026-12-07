@extends('layouts.internal')

@section('title', 'Peminjaman Sarpras')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Peminjaman Sarana Prasarana</h1>
      <p>Catat peminjaman barang oleh guru</p>
    </div>
    <a href="{{ route('portal.sarpras.index') }}" class="ph-tag" style="text-decoration:none;display:inline-flex;align-items:center;gap:5px"><iconify-icon icon="lucide:package"></iconify-icon> Kembali ke Inventaris</a>
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div class="card" style="max-width:580px">
  <div class="card-header">
    <h3 style="font-size:15px;font-weight:700">Catat Peminjaman Baru</h3>
  </div>

  <form method="POST" action="{{ route('portal.peminjaman-sarpras.store') }}">
    @csrf

    <!-- BARIS 1: KATEGORI & CARI/PILIH BARANG DENGAN AUTOCOMPLETE DROPDOWN -->
    <div style="display:grid;grid-template-columns:1fr 1.3fr;gap:12px;margin-bottom:14px">
      
      <!-- 1. Dropdown Kategori -->
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Kategori</label>
        <select id="pilihKategori" onchange="filterDanTampilkanDropdown()"
                style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:12px;background:#fff;cursor:pointer">
          <option value="">Semua Kategori</option>
          @foreach($daftarKategori as $kat)
            <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
          @endforeach
        </select>
      </div>

      <!-- 2. Searchable Input Barang + Dropdown List -->
      <div style="position:relative">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Pilih Barang *</label>
        
        <!-- Input Text Pencarian -->
        <input type="text" id="inputCariBarang" placeholder="Ketik nama barang..." autocomplete="off" required
               onfocus="tampilkanDropdown()" oninput="filterDanTampilkanDropdown()"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:12px;background:#fff">
        
        <!-- Hidden input untuk kirim ID barang ke controller -->
        <input type="hidden" name="sarpras_id" id="sarprasIdDipilih" required>

        <!-- Dropdown Box Hasil Barang (Muncul saat nulis/fokus) -->
        <div id="boxDropdownBarang" 
             style="display:none;position:absolute;top:100%;left:0;right:0;max-height:220px;overflow-y:auto;background:#fff;border:1px solid #0288d1;border-radius:8px;box-shadow:0 8px 20px rgba(0,0,0,0.15);z-index:99;margin-top:4px">
          <!-- Item barang akan dirender oleh JavaScript di sini -->
        </div>

        <small id="statusPilihan" style="font-size:11px;color:#10b981;display:none;margin-top:4px;font-weight:600;align-items:center;gap:4px"><iconify-icon icon="lucide:check"></iconify-icon> Barang sudah dipilih</small>
      </div>
    </div>

    <!-- BARIS 2: TANGGAL PINJAM -->
    <div style="margin-bottom:14px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Pinjam *</label>
      <input type="date" name="tgl_pinjam" value="{{ now()->format('Y-m-d') }}" required
             min="2000-01-01" max="{{ now()->format('Y-m-d') }}"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:12px">
    </div>

    <!-- BARIS 3: KETERANGAN -->
    <div style="margin-bottom:18px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Keterangan</label>
      <input type="text" name="keterangan" placeholder="Contoh: dipakai untuk acara perpisahan"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-family:inherit;font-size:12px">
    </div>

    <!-- TOMBOL SIMPAN -->
    <button type="submit" 
            style="display:inline-flex;align-items:center;gap:6px;background:#0288d1;color:#fff;border:none;border-radius:10px;padding:10px 22px;font-size:12px;font-weight:700;box-shadow:0 4px 12px rgba(2,136,209,0.3);cursor:pointer">
      Catat Peminjaman
    </button>
  </form>
</div>

<div class="card">
  <div class="card-header"><h3>Daftar Peminjaman</h3></div>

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

<!-- DATA BARANG & SCRIPT DROPDOWN INTERAKTIF -->
<script>
  // Data barang dari PHP
  const dataSemuaBarang = [
    @foreach($daftarBarang as $b)
      {
        id: {{ $b->id }},
        nama: "{{ addslashes($b->nama_barang) }}",
        merk: "{{ addslashes($b->merk ?? '') }}",
        kategori_id: "{{ $b->kategori_id }}",
        kategori_nama: "{{ addslashes($b->kategori->nama_kategori ?? '-') }}",
        unit: {{ $b->jumlah_unit }}
      },
    @endforeach
  ];

  const boxDropdown = document.getElementById('boxDropdownBarang');
  const inputCari = document.getElementById('inputCariBarang');
  const hiddenId = document.getElementById('sarprasIdDipilih');
  const statusPilihan = document.getElementById('statusPilihan');
  const selectKategori = document.getElementById('pilihKategori');

  function tampilkanDropdown() {
    filterDanTampilkanDropdown();
  }

  function filterDanTampilkanDropdown() {
    const katId = selectKategori.value;
    const kataKunci = inputCari.value.toLowerCase().trim();

    // Filter data
    const hasil = dataSemuaBarang.filter(b => {
      const matchKategori = !katId || b.kategori_id === katId;
      const textGabung = (b.nama + ' ' + b.merk).toLowerCase();
      const matchCari = !kataKunci || textGabung.includes(kataKunci);
      return matchKategori && matchCari;
    });

    // Render list
    if (hasil.length === 0) {
      boxDropdown.innerHTML = '<div style="padding:10px 12px;font-size:12px;color:#94a3b8;text-align:center">Barang tidak ditemukan</div>';
    } else {
      boxDropdown.innerHTML = hasil.map(b => `
        <div onclick="pilihBarangItem(${b.id}, '${b.nama}', '${b.merk}', '${b.kategori_nama}')"
             style="padding:9px 12px;border-bottom:1px solid #f1f5f9;cursor:pointer;font-size:12px;display:flex;justify-content:space-between;align-items:center;"
             onmouseover="this.style.background='#f0f9ff'" onmouseout="this.style.background='#fff'">
          <div>
            <strong style="color:#0f172a">${b.nama}</strong>
            ${b.merk ? `<span style="color:#64748b;font-size:11px">(${b.merk})</span>` : ''}
          </div>
          <span style="font-size:10px;background:#e0f2fe;color:#0369a1;padding:2px 8px;border-radius:6px;font-weight:600">
            ${b.kategori_nama}
          </span>
        </div>
      `).join('');
    }

    boxDropdown.style.display = 'block';
  }

  function pilihBarangItem(id, nama, merk, kategori) {
    inputCari.value = nama + (merk ? ' (' + merk + ')' : '');
    hiddenId.value = id;
    boxDropdown.style.display = 'none';
    statusPilihan.style.display = 'block';
  }

  // Jika user mengetik ulang, reset id terpilih sampai memilih dari list
  inputCari.addEventListener('input', function() {
    hiddenId.value = '';
    statusPilihan.style.display = 'none';
  });

  // Tutup dropdown saat klik di luar
  document.addEventListener('click', function(e) {
    if (!e.target.closest('#inputCariBarang') && !e.target.closest('#boxDropdownBarang')) {
      boxDropdown.style.display = 'none';
    }
  });
</script>
@endsection
