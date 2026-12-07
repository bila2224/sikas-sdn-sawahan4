@extends('layouts.internal')

@section('title', 'Sarana Prasarana')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Sarana &amp; Prasarana</h1>
      <p>Kelola inventaris barang, kondisi, dan peminjaman</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <a href="{{ route('portal.kategori-sarpras.index') }}" class="ph-tag" style="text-decoration:none;display:inline-flex;align-items:center;gap:5px"><iconify-icon icon="lucide:tags"></iconify-icon> Kategori</a>
      <a href="{{ route('portal.peminjaman-sarpras.index') }}" class="ph-tag" style="text-decoration:none;display:inline-flex;align-items:center;gap:5px"><iconify-icon icon="lucide:handshake"></iconify-icon> Peminjaman</a>
      <a href="{{ route('portal.sarpras.import.form') }}" class="ph-tag" style="text-decoration:none;display:inline-flex;align-items:center;gap:5px"><iconify-icon icon="lucide:upload"></iconify-icon> Import Excel</a>
      <a href="{{ route('portal.sarpras.export.form') }}" class="ph-tag" style="text-decoration:none;display:inline-flex;align-items:center;gap:5px"><iconify-icon icon="lucide:download"></iconify-icon> Export Excel</a>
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
    <div class="sc-icon" style="background:#e6f1fb;color:#0288d1;"><iconify-icon icon="lucide:package"></iconify-icon></div>
    <div><div class="sc-val">{{ $totalBarang }}</div><div class="sc-lbl">Total Barang</div></div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#e8f8f0;color:#16a34a;"><iconify-icon icon="lucide:tags"></iconify-icon></div>
    <div><div class="sc-val">{{ $totalKategori }}</div><div class="sc-lbl">Kategori</div></div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fef3e2;color:#d97706;"><iconify-icon icon="lucide:wrench"></iconify-icon></div>
    <div><div class="sc-val">{{ $totalRusak }}</div><div class="sc-lbl">Kondisi Rusak</div></div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fde8e8;color:#dc2626;"><iconify-icon icon="lucide:x-circle"></iconify-icon></div>
    <div><div class="sc-val">{{ $totalHilang }}</div><div class="sc-lbl">Hilang</div></div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:clipboard-list" style="color:var(--primary)"></iconify-icon> Daftar Inventaris Barang</h3>
    <button type="button" onclick="document.getElementById('modalTambahBarang').classList.remove('hidden')" 
        class="inline-flex items-center gap-1.5 bg-[#0288d1] hover:bg-[#0277bd] active:scale-95 text-white font-bold text-xs px-4 py-2 rounded-xl shadow-md shadow-[#0288d1]/30 transition-all cursor-pointer">
  <span class="text-base font-extrabold">+</span>
  <span>Tambah Barang</span>
  </button>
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

<!-- MODAL POP-UP TAMBAH BARANG -->
<div id="modalTambahBarang" class="hidden" style="position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;display:flex;align-items:center;justify-content:center;padding:16px;">
  <div style="background:#fff;border-radius:16px;max-width:540px;width:100%;max-height:90vh;overflow-y:auto;padding:24px;box-shadow:0 10px 25px rgba(0,0,0,0.2);">
    
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
      <h3 style="margin:0;font-size:16px;font-weight:700">Tambah Barang Baru</h3>
      <button type="button" onclick="document.getElementById('modalTambahBarang').classList.add('hidden')" 
              style="background:none;border:none;font-size:20px;cursor:pointer;color:#888">&times;</button>
    </div>

    <form method="POST" action="{{ route('portal.sarpras.store') }}" enctype="multipart/form-data">
      @csrf

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px">
        <!-- Input Kategori Gabungan (Dropdown + Input Bebas via Datalist) -->
        <!-- Input Kategori Pintar -->
      <div>
        <label style="font-size:11px;font-weight:600;display:block;margin-bottom:4px">Kategori *</label>

        <select id="pilihKategori" name="kategori_id" onchange="toggleKategoriBaru(this.value)" required
                style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px;background:#fff;cursor:pointer">
          <option value="">- Pilih Kategori -</option>
          @foreach($daftarKategori as $k)
            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
          @endforeach
          <option value="baru" style="font-weight:bold;color:#0288d1;">+ Ketik Kategori Baru...</option>
        </select>

        <!-- Input ini otomatis muncul HANYA jika user memilih opsi "Ketik Kategori Baru" -->
        <div id="kolomKategoriBaru" style="display:none;margin-top:6px">
          <input type="text" id="inputKategoriBaru" name="kategori_baru" placeholder="Tulis nama kategori baru..."
                 style="width:100%;border:1px solid #0288d1;border-radius:8px;padding:7px 10px;font-size:12px;background:#f0f9ff">
          <small style="font-size:10px;color:#0288d1">Kategori baru akan otomatis dibuat.</small>
        </div>
      </div>

      <script>
        function toggleKategoriBaru(val) {
          const box = document.getElementById('kolomKategoriBaru');
          const input = document.getElementById('inputKategoriBaru');
          if (val === 'baru') {
            box.style.display = 'block';
            input.required = true;
            input.focus();
          } else {
            box.style.display = 'none';
            input.required = false;
            input.value = '';
          }
        }
      </script>

        <div>
          <label style="font-size:11px;font-weight:600;display:block;margin-bottom:4px">Nama Barang *</label>
          <input type="text" name="nama_barang" placeholder="Contoh: Proyektor" required
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px">
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-bottom:12px">
        <div>
          <label style="font-size:11px;font-weight:600;display:block;margin-bottom:4px">Merk</label>
          <input type="text" name="merk" placeholder="Contoh: Epson"
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px">
        </div>
        <div>
          <label style="font-size:11px;font-weight:600;display:block;margin-bottom:4px">Kondisi *</label>
          <select name="kondisi" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px">
            <option value="Bagus" selected>Bagus</option>
            <option value="Rusak">Rusak</option>
            <option value="Hilang">Hilang</option>
          </select>
        </div>
        <div>
          <label style="font-size:11px;font-weight:600;display:block;margin-bottom:4px">Jumlah Unit *</label>
          <input type="number" name="jumlah_unit" value="1" min="1" required
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px">
        </div>
      </div>

      <div style="margin-bottom:12px">
        <label style="font-size:11px;font-weight:600;display:block;margin-bottom:4px">Tanggal Pengadaan</label>
        <input type="date" name="tgl_pengadaan" max="{{ now()->format('Y-m-d') }}"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px">
      </div>

      <div style="margin-bottom:12px">
        <label style="font-size:11px;font-weight:600;display:block;margin-bottom:4px">Spesifikasi (Opsional)</label>
        <textarea name="spesifikasi" rows="2" placeholder="Catatan/spesifikasi barang..."
                  style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px"></textarea>
      </div>

      <div style="margin-bottom:16px">
        <label style="font-size:11px;font-weight:600;display:block;margin-bottom:4px">Foto Barang</label>
        <input type="file" name="foto" accept="image/*"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:6px 10px;font-size:11px">
      </div>

      <div style="display:flex;justify-content:flex-end;gap:8px">
        <button type="button" onclick="document.getElementById('modalTambahBarang').classList.add('hidden')" 
                style="background:#f1f5f9;color:#475569;border:none;border-radius:8px;padding:8px 16px;font-size:12px;font-weight:600;cursor:pointer">Batal</button>
        <button type="submit" 
                style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:8px 20px;font-size:12px;font-weight:700;cursor:pointer">Simpan Barang</button>
      </div>
    </form>
  </div>
</div>

<style>
  #modalTambahBarang.hidden { display: none !important; }
</style>
@endsection
