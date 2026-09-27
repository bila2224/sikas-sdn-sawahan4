@extends('layouts.internal')

@section('title', 'Arsip Surat')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>📁 Arsip Surat</h1>
      <p>Daftar seluruh surat yang pernah dibuat dan diterbitkan</p>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div style="display:flex;gap:8px;margin-bottom:16px">
  <button type="button" onclick="document.getElementById('modalUploadLama').style.display='flex'" class="ph-tag" style="border:none;cursor:pointer">📤 Upload Surat Lama</button>
  <a href="{{ route('portal.surat.pilih-template') }}" class="ph-tag" style="text-decoration:none;background:var(--primary);color:#fff">+ Buat Surat Baru</a>
</div>

<div class="card">
  <form method="GET" action="{{ route('portal.surat.index') }}">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="🔍 Cari nomor surat / nama..."
           style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px;margin-bottom:10px">

    <select name="kategori" onchange="this.form.submit()" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;margin-bottom:10px">
      <option value="">Semua Kategori</option>
      @foreach($daftarKategori as $kat)
        <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
      @endforeach
    </select>

    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
      <input type="date" name="tgl_awal" value="{{ request('tgl_awal') }}" style="flex:1;min-width:150px;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
      <span style="font-size:12px;color:var(--text-muted)">s/d</span>
      <input type="date" name="tgl_akhir" value="{{ request('tgl_akhir') }}" style="flex:1;min-width:150px;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
      @if(request('tgl_awal') || request('tgl_akhir'))
        <a href="{{ route('portal.surat.index', request()->except(['tgl_awal','tgl_akhir'])) }}" title="Hapus filter tanggal" style="background:#eee;border-radius:8px;width:36px;height:36px;display:flex;align-items:center;justify-content:center;text-decoration:none;color:var(--text-main)">✕</a>
      @endif
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:9px 14px;font-size:12px;font-weight:600;cursor:pointer">Filter</button>
      <a href="{{ route('portal.surat.export', request()->query()) }}" style="background:#2b579a;color:#fff;border-radius:8px;padding:9px 16px;font-size:12px;font-weight:700;text-decoration:none">⬇️ Export</a>
    </div>
  </form>
</div>

<div class="card">
  <table class="mini-table">
    <thead><tr><th>Nomor Surat</th><th>Kategori</th><th>Sumber</th><th>Perihal</th><th>Tanggal</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse($surat as $s)
        <tr>
          <td style="font-weight:600">{{ $s->no_surat }}</td>
          <td><span class="pill" style="background:var(--primary-light);color:var(--primary)">📄 {{ $s->kategori ?: $s->jenis_surat }}</span></td>
          <td>
            @if($s->sumber === 'upload')
              <span class="pill" style="background:#fef3e2;color:#8a5a00">📤 Upload Manual</span>
            @else
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a">🖨️ Generate Template</span>
            @endif
          </td>
          <td>{{ $s->perihal }}</td>
          <td>{{ optional($s->tgl_surat)->translatedFormat('d M Y') }}</td>
          <td>
            @if($s->sumber === 'upload')
              <a href="{{ route('portal.surat.download-upload', $s->id) }}" style="color:var(--primary);font-size:12px;text-decoration:none;margin-right:8px">Download</a>
            @else
              <a href="{{ route('portal.surat.cetak', $s->id) }}" target="_blank" style="color:var(--primary);font-size:12px;text-decoration:none;margin-right:8px">🖨️ PDF</a>
              <a href="{{ route('portal.surat.download-word', $s->id) }}" style="color:#2b579a;font-size:12px;text-decoration:none;margin-right:8px">⬇️ Word</a>
              <a href="{{ route('portal.surat.edit-isi', $s->id) }}" style="color:var(--text-muted);font-size:12px;text-decoration:none;margin-right:8px">✏️ Edit</a>
            @endif
            <form method="POST" action="{{ route('portal.surat.destroy', $s->id) }}" style="display:inline" onsubmit="return confirm('Hapus surat ini dari arsip?')">
              @csrf @method('DELETE')
              <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" style="text-align:center;color:var(--text-muted)">Belum ada surat di arsip.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:16px">{{ $surat->links() }}</div>
</div>

{{-- ============ MODAL UPLOAD SURAT LAMA ============ --}}
<div id="modalUploadLama" style="display:none;position:fixed;inset:0;background:rgba(11,31,54,.55);z-index:999;align-items:center;justify-content:center;padding:20px">
  <div style="background:#fff;border-radius:14px;max-width:440px;width:100%;padding:28px;position:relative;max-height:90vh;overflow-y:auto">
    <div style="font-size:16px;font-weight:800;margin-bottom:4px">📤 Upload Surat Lama</div>
    <p style="font-size:12px;color:var(--text-muted);margin-bottom:20px">Untuk surat yang sudah pernah dibuat manual (di luar sistem) dan ingin ikut diarsipkan di sini.</p>

    <form method="POST" action="{{ route('portal.surat.upload-lama') }}" enctype="multipart/form-data">
      @csrf

      <div style="margin-bottom:14px">
        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Kategori Surat *</label>
        <select name="kategori" id="kategoriUpload" required onchange="isiNomorOtomatis()" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
          <option value="">— Pilih Kategori —</option>
          @foreach($daftarKategori as $kat)
            <option value="{{ $kat }}">{{ $kat }}</option>
          @endforeach
        </select>
      </div>

      <div style="margin-bottom:14px">
        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Nomor Surat *</label>
        <input type="text" name="no_surat" id="noSuratUpload" required placeholder="cth: 001/SDN.SWH4/VII/2026"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-family:inherit;font-size:13px">
        <small style="color:var(--text-muted)">Terisi otomatis begitu kategori dipilih, tetap bisa diedit manual.</small>
      </div>

      <div style="margin-bottom:14px">
        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Tanggal Surat *</label>
        <input type="date" name="tgl_surat" required value="{{ now()->format('Y-m-d') }}" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
      </div>

      <div style="margin-bottom:14px">
        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Perihal *</label>
        <input type="text" name="perihal" required placeholder="cth: Surat Keterangan Siswa Aktif - Ahmad Fauzi"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-family:inherit;font-size:13px">
      </div>

      <div style="margin-bottom:14px">
        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Ditujukan Kepada</label>
        <input type="text" name="ditujukan" placeholder="cth: Nama siswa / guru / pihak terkait"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-family:inherit;font-size:13px">
      </div>

      <div style="margin-bottom:20px">
        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">File Surat *</label>
        <label for="fileSuratUpload" style="display:block;border:2px dashed var(--border);border-radius:10px;padding:24px;text-align:center;cursor:pointer">
          <div style="font-size:24px;margin-bottom:6px">📄</div>
          <div style="font-size:12px;font-weight:600" id="labelFileUpload">Klik untuk pilih file (PDF/DOCX)</div>
          <div style="font-size:11px;color:var(--text-muted);margin-top:2px">Maks. 5MB</div>
        </label>
        <input type="file" name="file" id="fileSuratUpload" accept=".pdf,.doc,.docx" required style="display:none"
               onchange="document.getElementById('labelFileUpload').textContent = this.files[0]?.name || 'Klik untuk pilih file (PDF/DOCX)'">
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px">
        <button type="button" onclick="document.getElementById('modalUploadLama').style.display='none'" style="background:#eee;color:var(--text-main);border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:600;cursor:pointer">Batal</button>
        <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700;cursor:pointer">💾 Simpan ke Arsip</button>
      </div>
    </form>
  </div>
</div>

<script>
// Isi nomor surat otomatis dengan pola sederhana saat kategori dipilih — tetap bisa diedit manual
function isiNomorOtomatis() {
    const kategori = document.getElementById('kategoriUpload').value;
    const input = document.getElementById('noSuratUpload');
    if (kategori && ! input.value) {
        const bulan = new Date().getMonth() + 1;
        const romawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][bulan - 1];
        input.value = '001/SDN.SW4-VI/' + romawi + '/' + new Date().getFullYear();
    }
}
</script>
@endsection
