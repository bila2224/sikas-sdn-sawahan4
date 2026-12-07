@extends('layouts.internal')

@section('title', 'Detail Siswa')

@section('content')
@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div class="page-header">
  <div class="ph-row">
    <div style="display:flex;align-items:center;gap:14px">
      <div style="width:56px;height:56px;border-radius:12px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0">
        @if($siswa->foto)
          <img src="{{ asset('storage/' . $siswa->foto) }}" style="width:100%;height:100%;object-fit:cover">
        @else
          <iconify-icon icon="lucide:user" style="font-size:26px;color:var(--primary)"></iconify-icon>
        @endif
      </div>
      <div>
        <h1>{{ $siswa->nama_lengkap }}</h1>
        <p>NIS {{ $siswa->nis }} · NISN {{ $siswa->nisn }}{{ $siswa->nik ? ' · NIK '.$siswa->nik : '' }}</p>
      </div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
      <a href="{{ route('portal.siswa.index') }}"
         class="ph-tag"
         style="text-decoration:none;display:inline-flex;align-items:center;gap:4px">
        <span class="material-symbols-outlined" style="font-size:16px">arrow_back</span>
        <span>Kembali ke Daftar Siswa</span>
      </a>
      <button type="button"
              onclick="bukaModalRiwayatKelas({{ \Illuminate\Support\Js::from(\App\Http\Controllers\Internal\SiswaController::riwayatModalData($siswa)) }})"
              class="ph-tag"
              style="border:none;cursor:pointer;background:#eef4ff;color:#0b4d8c;font-weight:700;display:inline-flex;align-items:center;gap:5px">
        <iconify-icon icon="lucide:history"></iconify-icon> Riwayat Kelas ({{ $siswa->riwayatKelas->count() }})
      </button>
      <a href="{{ route('portal.siswa.edit', $siswa->id) }}" class="ph-tag" style="text-decoration:none;display:inline-flex;align-items:center;gap:5px"><iconify-icon icon="lucide:pencil"></iconify-icon> Edit Data</a>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:clipboard-list" style="color:var(--primary)"></iconify-icon> Data Diri</h3></div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;font-size:13px">
    <div><strong>Jenis Kelamin:</strong> {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
    <div><strong>Agama:</strong> {{ $siswa->agama ?: '-' }}</div>
    <div><strong>Kelas:</strong> {{ $siswa->kelas ? $siswa->kelas->tingkat . $siswa->kelas->rombel : '-' }}</div>
    <div><strong>Tempat, Tgl Lahir:</strong> {{ $siswa->tempat_lahir }}, {{ optional($siswa->tanggal_lahir)->translatedFormat('d F Y') }}</div>
    <div><strong>Status:</strong> {{ \App\Http\Controllers\Internal\SiswaController::labelStatus($siswa->status) }}</div>
    <div><strong>Bantuan GAMIS:</strong> 
      @if($siswa->is_penerima_gamis)
        <span class="pill" style="background:#f3e8fd;color:#6a3d9a;font-weight:700;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:gift"></iconify-icon> Penerima Bantuan GAMIS</span>
      @else
        <span class="pill" style="background:#f1f5f9;color:#64748b">Bukan Penerima</span>
      @endif
    </div>

    @if(in_array($siswa->status, ['mutasi_masuk', 'mutasi_keluar']))
      @if($siswa->tanggal_mutasi)
        <div><strong>Tanggal Mutasi:</strong> {{ $siswa->tanggal_mutasi->translatedFormat('d F Y') }}</div>
      @endif
      @if($siswa->status === 'mutasi_masuk' && $siswa->sekolah_asal)
        <div><strong>Sekolah Asal:</strong> {{ $siswa->sekolah_asal }}</div>
      @endif
      @if($siswa->status === 'mutasi_keluar' && $siswa->sekolah_tujuan)
        <div><strong>Sekolah Tujuan:</strong> {{ $siswa->sekolah_tujuan }}</div>
      @endif
      @if($siswa->keterangan_mutasi)
        <div style="grid-column:1/-1"><strong>Keterangan Mutasi:</strong> {{ $siswa->keterangan_mutasi }}</div>
      @endif
    @elseif($siswa->status === 'nonaktif' && $siswa->keterangan_mutasi)
      <div style="grid-column:1/-1"><strong>Keterangan Tidak Aktif:</strong> {{ $siswa->keterangan_mutasi }}</div>
    @endif

    <div style="grid-column:1/-1"><strong>Alamat:</strong> {{ $siswa->alamat }}</div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:users" style="color:var(--primary)"></iconify-icon> Wali Murid</h3></div>
  <p style="font-size:11px;color:var(--text-muted);margin:-6px 0 12px">Wali murid utama bisa juga diedit langsung dari halaman Edit Data Siswa. Di sini kamu bisa menambahkan lebih dari satu wali kalau perlu.</p>
  <table class="mini-table">
    <thead><tr><th>Nama</th><th>NIK</th><th>Hubungan</th><th>No. Telp</th><th>No. WhatsApp</th><th>Pekerjaan</th><th>Email</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse($siswa->waliMurid as $w)
        <tr>
          <td>{{ $w->nama_wali }}</td>
          <td>{{ $w->nik ?: '-' }}</td>
          <td>{{ $w->hubungan }}</td>
          <td>{{ $w->no_telp ?: '-' }}</td>
          <td>{{ $w->no_wa ?: '-' }}</td>
          <td>{{ $w->pekerjaan ?: '-' }}</td>
          <td>{{ $w->email ?: '-' }}</td>
          <td>
            <button type="button" onclick="document.getElementById('editWali{{ $w->id }}').style.display='block'" style="color:var(--primary);font-size:12px;background:none;border:none;cursor:pointer;padding:0;margin-right:8px">Edit</button>
            <form method="POST" action="{{ route('portal.siswa.wali-murid.destroy', [$siswa->id, $w->id]) }}" style="display:inline" onsubmit="return confirm('Hapus data wali murid ini?')">
              @csrf @method('DELETE')
              <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
            </form>

            <div id="editWali{{ $w->id }}" style="display:none;margin-top:12px;padding:14px;background:var(--primary-light);border-radius:8px;text-align:left">
              <form method="POST" action="{{ route('portal.siswa.wali-murid.update', [$siswa->id, $w->id]) }}">
                @csrf @method('PUT')
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px">
                  <input type="text" name="nama_wali" value="{{ $w->nama_wali }}" placeholder="Nama Wali" required style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
                  <input type="text" name="nik" value="{{ $w->nik }}" placeholder="NIK Wali Murid" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
                  <select name="hubungan" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
                    @foreach(['Ayah','Ibu','Wali Lain'] as $h)
                      <option value="{{ $h }}" {{ $w->hubungan == $h ? 'selected' : '' }}>{{ $h }}</option>
                    @endforeach
                  </select>
                  <input type="text" name="no_telp" value="{{ $w->no_telp }}" placeholder="08xxxxxxxxxx" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
                  <input type="text" name="no_wa" value="{{ $w->no_wa }}" placeholder="08xxxxxxxxxx" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
                  <input type="text" name="pekerjaan" value="{{ $w->pekerjaan }}" placeholder="Pekerjaan" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
                  <input type="text" name="email" value="{{ $w->email }}" placeholder="Email (opsional)" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px;grid-column:1/-1">
                </div>
                <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:6px;padding:6px 16px;font-size:12px;font-weight:600;cursor:pointer">Simpan</button>
                <button type="button" onclick="document.getElementById('editWali{{ $w->id }}').style.display='none'" style="background:#eee;border:none;border-radius:6px;padding:6px 16px;font-size:12px;cursor:pointer">Batal</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="8" style="text-align:center;color:var(--text-muted)">Belum ada data wali murid.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border)">
    <div style="font-size:13px;font-weight:700;margin-bottom:10px">+ Tambah Wali Murid</div>
    <form method="POST" action="{{ route('portal.siswa.wali-murid.store', $siswa->id) }}">
      @csrf
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-bottom:10px">
        <input type="text" name="nama_wali" placeholder="Nama Wali *" required style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
        <input type="text" name="nik" placeholder="NIK Wali Murid" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
        <select name="hubungan" required style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
          <option value="">- Hubungan -</option>
          <option value="Ayah">Ayah</option>
          <option value="Ibu">Ibu</option>
          <option value="Wali Lain">Wali Lain</option>
        </select>
        <input type="text" name="pekerjaan" placeholder="Pekerjaan" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
        <input type="text" name="no_telp" placeholder="08xxxxxxxxxx" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
        <input type="text" name="no_wa" placeholder="08xxxxxxxxxx" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
        <input type="text" name="email" placeholder="Email (opsional)" style="border:1px solid var(--border);border-radius:6px;padding:8px;font-size:12px">
      </div>
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:6px;padding:8px 20px;font-size:12px;font-weight:600;cursor:pointer">Tambah Wali Murid</button>
    </form>
  </div>
</div>

@include('internal._siswa_riwayat_modal', ['showDetailLink' => false])
@endsection
