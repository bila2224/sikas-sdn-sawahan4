@extends('layouts.internal')

@section('title', 'Data Prestasi Siswa')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>🏆 Data Prestasi Siswa</h1>
      <p>Kelola catatan prestasi akademik dan non-akademik siswa</p>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px">{{ session('error') }}</div>
@endif

<div style="display:flex;gap:8px;margin-bottom:16px">
  <a href="{{ route('portal.prestasi.import.form') }}" class="ph-tag" style="text-decoration:none">⬆️ Import Excel</a>
  <button type="button" onclick="document.getElementById('modalExportPrestasi').style.display='flex'" class="ph-tag" style="border:none;cursor:pointer">⬇️ Export Excel</button>
  <a href="{{ route('portal.prestasi.create') }}" class="ph-tag" style="text-decoration:none;background:var(--primary);color:#fff">+ Tambah Prestasi</a>
</div>

<div class="card">
  <form method="GET" action="{{ route('portal.prestasi.index') }}">
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:10px">
      <select name="kelas_id" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
        <option value="">Semua Kelas</option>
        @foreach($daftarKelas as $k)
          <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>Kelas {{ \App\Models\Prestasi::keRomawi($k->tingkat) }} — {{ $k->tingkat }}{{ $k->rombel }}</option>
        @endforeach
      </select>
      <select name="jenis" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
        <option value="">Semua Jenis</option>
        @foreach($daftarJenis as $j)
          <option value="{{ $j }}" {{ request('jenis') == $j ? 'selected' : '' }}>{{ $j }}</option>
        @endforeach
      </select>
      <select name="tingkat" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px">
        <option value="">Semua Tingkat</option>
        @foreach($daftarTingkat as $t)
          <option value="{{ $t }}" {{ request('tingkat') == $t ? 'selected' : '' }}>{{ $t }}</option>
        @endforeach
      </select>
    </div>
    <input type="text" name="q" value="{{ request('q') }}" placeholder="🔍 Cari nama siswa..." onkeyup="if(event.key==='Enter')this.form.submit()"
           style="width:100%;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-family:inherit;font-size:13px">
  </form>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(4,1fr)">
  <div class="stat-card" style="text-align:center;justify-content:center">
    <div><div class="sc-val">{{ $totalPrestasi }}</div><div class="sc-lbl">Total Prestasi</div></div>
  </div>
  <div class="stat-card" style="text-align:center;justify-content:center">
    <div><div class="sc-val" style="color:#c0782e">{{ $totalAkademik }}</div><div class="sc-lbl">Akademik</div></div>
  </div>
  <div class="stat-card" style="text-align:center;justify-content:center">
    <div><div class="sc-val" style="color:#1a7a4a">{{ $totalNonAkademik }}</div><div class="sc-lbl">Non-Akademik</div></div>
  </div>
  <div class="stat-card" style="text-align:center;justify-content:center">
    <div><div class="sc-val" style="color:#6a3d9a">{{ $totalKabKotaKeatas }}</div><div class="sc-lbl">Kab/Kota+</div></div>
  </div>
</div>

<div class="card">
  <table class="mini-table">
    <thead>
      <tr><th>Nama Siswa</th><th>Kelas</th><th>Lomba / Kejuaraan</th><th>Jenis</th><th>Tingkat</th><th>Peringkat</th><th>Tahun</th><th>Foto</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      @forelse($prestasi as $p)
        @php
          $warnaJenis = ['Akademik' => ['#fef3e2','#c0782e'], 'Non-Akademik' => ['#e8f8f0','#1a7a4a'], 'Olahraga' => ['#f3e8fd','#6a3d9a']][$p->jenis] ?? ['#eee','#666'];
          $medali = ['Juara 1' => '🥇', 'Juara 2' => '🥈', 'Juara 3' => '🥉'][$p->peringkat] ?? '🎗️';
        @endphp
        <tr>
          <td>{{ $p->siswa->nama_lengkap ?? '-' }}</td>
          <td>{{ $p->kelas ? \App\Models\Prestasi::keRomawi($p->kelas->tingkat) : '-' }}</td>
          <td>{{ $p->nama_prestasi }}</td>
          <td><span class="pill" style="background:{{ $warnaJenis[0] }};color:{{ $warnaJenis[1] }}">{{ $p->jenis }}</span></td>
          <td>{{ $p->tingkat }}</td>
          <td>{{ $medali }} {{ $p->peringkat }}</td>
          <td>{{ optional($p->tanggal)->format('Y') ?: '-' }}</td>
          <td>
            @if(! empty($p->foto_piala) || ! empty($p->foto_sertifikat))
              <div style="display:flex;gap:4px;align-items:center">
                @if(! empty($p->foto_piala))
                  <a href="{{ asset('storage/' . $p->foto_piala) }}" target="_blank" title="Foto Murid + Piala">
                    <img src="{{ asset('storage/' . $p->foto_piala) }}" alt="Foto Piala" style="width:28px;height:28px;border-radius:6px;object-fit:cover">
                  </a>
                @endif
                @if(! empty($p->foto_sertifikat))
                  <a href="{{ asset('storage/' . $p->foto_sertifikat) }}" target="_blank" title="Foto Sertifikat">
                    <img src="{{ asset('storage/' . $p->foto_sertifikat) }}" alt="Foto Sertifikat" style="width:28px;height:28px;border-radius:6px;object-fit:cover">
                  </a>
                @endif
              </div>
            @else
              —
            @endif
          </td>
          <td>
            <a href="{{ route('portal.prestasi.edit', $p->id) }}" title="Edit" style="margin-right:6px;text-decoration:none">✏️</a>
            <form method="POST" action="{{ route('portal.prestasi.destroy', $p->id) }}" style="display:inline" onsubmit="return confirm('Hapus data prestasi ini?')">
              @csrf @method('DELETE')
              <button type="submit" title="Hapus" style="background:none;border:none;cursor:pointer;padding:0">🗑️</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="9" style="text-align:center;color:var(--text-muted)">Belum ada data prestasi. Klik "+ Tambah Prestasi" atau "Import Excel" untuk mulai.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

{{-- ============ MODAL EXPORT ============ --}}
<div id="modalExportPrestasi" style="display:none;position:fixed;inset:0;background:rgba(11,31,54,.55);z-index:999;align-items:center;justify-content:center;padding:20px">
  <div style="background:#fff;border-radius:14px;max-width:460px;width:100%;padding:28px;position:relative">
    <div style="font-size:16px;font-weight:800;margin-bottom:4px">🏆 Export Prestasi ke Excel</div>
    <p style="font-size:12px;color:var(--text-muted);margin-bottom:20px">Pilih kolom yang ingin disertakan dalam file Excel:</p>

    <form method="GET" action="{{ route('portal.prestasi.export') }}">
      @if(request('jenis'))<input type="hidden" name="jenis" value="{{ request('jenis') }}">@endif
      @if(request('tingkat'))<input type="hidden" name="tingkat" value="{{ request('tingkat') }}">@endif
      @if(request('kelas_id'))<input type="hidden" name="kelas_id" value="{{ request('kelas_id') }}">@endif

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:20px">
        @foreach(['nama_siswa' => 'Nama Siswa', 'kelas' => 'Kelas', 'nama_lomba' => 'Nama Lomba', 'jenis' => 'Jenis Prestasi', 'tingkat' => 'Tingkat', 'peringkat' => 'Peringkat', 'tahun' => 'Tahun', 'keterangan' => 'Keterangan'] as $key => $label)
          <label style="display:flex;align-items:center;gap:8px;font-size:13px">
            <input type="checkbox" name="kolom[]" value="{{ $key }}" {{ $key !== 'keterangan' ? 'checked' : '' }}> {{ $label }}
          </label>
        @endforeach
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px">
        <button type="button" onclick="document.getElementById('modalExportPrestasi').style.display='none'" style="background:#eee;color:var(--text-main);border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:600;cursor:pointer">Batal</button>
        <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:700;cursor:pointer">📥 Download Excel</button>
      </div>
    </form>
  </div>
</div>
@endsection
