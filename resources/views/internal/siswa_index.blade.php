@extends('layouts.internal')

@section('title', 'Data Siswa')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:users" style="color:var(--primary)"></iconify-icon> Data Siswa</h1>
      <p>Kelola data siswa, riwayat kelas, dan proses kenaikan kelas — SDN Sawahan 4</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <a href="{{ route('portal.siswa.import.form') }}" class="ph-tag" style="text-decoration:none;background:var(--primary);color:#fff;border-color:var(--primary);font-weight:700;display:inline-flex;align-items:center;gap:5px">
        <span class="material-symbols-outlined" style="font-size:15px">upload_file</span>
        <span>Import</span>
      </a>
      <a href="{{ route('portal.siswa.export', request()->query()) }}" class="ph-tag" style="text-decoration:none;background:var(--primary);color:#fff;border-color:var(--primary);font-weight:700;display:inline-flex;align-items:center;gap:5px">
        <span class="material-symbols-outlined" style="font-size:15px">download</span>
        <span>Export</span>
      </a>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

@include('internal._siswa_tabs')

<div class="stats-grid">
  <div class="stat-card">
    <div class="sc-icon" style="background:#e6f1fb;color:#0288d1;"><iconify-icon icon="lucide:graduation-cap"></iconify-icon></div>
    <div>
      <div class="sc-val">{{ $totalAktif }}</div>
      <div class="sc-lbl">Total Siswa Aktif</div>
      <small style="color:#1a7a4a">↑ {{ $siswaBaruTahunIni }} siswa baru tahun ini</small>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#e8f8f0;color:#16a34a;"><iconify-icon icon="lucide:school"></iconify-icon></div>
    <div>
      <div class="sc-val">{{ $totalKelas }}</div>
      <div class="sc-lbl">Kelas Aktif</div>
      <small style="color:var(--text-muted)">{{ $kelasRentang }}</small>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fef3e2;color:#d97706;"><iconify-icon icon="lucide:smartphone"></iconify-icon></div>
    <div>
      <div class="sc-val">{{ $totalPunyaWa }}</div>
      <div class="sc-lbl">No. WhatsApp Terdaftar</div>
      <small style="color:{{ $totalBelumWa > 0 ? '#c0392b' : 'var(--text-muted)' }};display:inline-flex;align-items:center;gap:3px"><iconify-icon icon="lucide:alert-triangle"></iconify-icon> {{ $totalBelumWa }} belum terdaftar</small>
    </div>
  </div>
  <div class="stat-card">
    <div class="sc-icon" style="background:#fde8e8;color:#dc2626;"><iconify-icon icon="lucide:alert-triangle"></iconify-icon></div>
    <div>
      <div class="sc-val">{{ $totalTinggalKelas }}</div>
      <div class="sc-lbl">Tinggal Kelas</div>
      <small style="color:#c0392b">Perlu perhatian</small>
    </div>
  </div>
</div>

@php
  $sortAktif = $sort ?? 'kelas';
  $dirAktif = $dir ?? 'asc';
  $nextDirNama  = ($sortAktif === 'nama'  && $dirAktif === 'asc') ? 'desc' : 'asc';
  $nextDirKelas = ($sortAktif === 'kelas' && $dirAktif === 'asc') ? 'desc' : 'asc';
@endphp

<div class="card">
  <div class="card-header" style="flex-wrap:wrap;gap:10px">
    <h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:clipboard-list" style="color:var(--primary)"></iconify-icon> Daftar Semua Siswa</h3>
    <div style="display:flex;align-items:center;gap:8px">
      <span style="font-size:12px;color:var(--text-muted);font-weight:600">Urutkan:</span>
      <select onchange="ubahUrutanSiswa(this.value)"
              style="border:1px solid var(--border);border-radius:8px;padding:6px 10px;font-size:12px;font-weight:600;background:#fff;color:var(--text-main)">
        <option value="kelas:asc"  {{ $sortAktif === 'kelas' && $dirAktif === 'asc'  ? 'selected' : '' }}>Kelas (1A → 6F) · ASC</option>
        <option value="kelas:desc" {{ $sortAktif === 'kelas' && $dirAktif === 'desc' ? 'selected' : '' }}>Kelas (6F → 1A) · DESC</option>
        <option value="nama:asc"   {{ $sortAktif === 'nama'  && $dirAktif === 'asc'  ? 'selected' : '' }}>Nama Siswa (A → Z) · ASC</option>
        <option value="nama:desc"  {{ $sortAktif === 'nama'  && $dirAktif === 'desc' ? 'selected' : '' }}>Nama Siswa (Z → A) · DESC</option>
      </select>
    </div>
  </div>

  <form id="formFilterSiswa" method="GET" action="{{ route('portal.siswa.index') }}" style="margin-bottom:16px">
    <input type="hidden" name="sort" value="{{ $sortAktif }}">
    <input type="hidden" name="dir" value="{{ $dirAktif }}">
    <div style="position:relative;margin-bottom:10px">
      <iconify-icon icon="lucide:search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:15px;pointer-events:none"></iconify-icon>
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau NIS..."
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px 10px 36px;font-family:inherit;font-size:13px">
    </div>

    <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:10px">
      <select name="kelas_id" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Semua Kelas (1A–6F)</option>
        @foreach(range(1, 6) as $t)
          @php $kelasTingkat = $daftarKelas->where('tingkat', $t); @endphp
          @if($kelasTingkat->isNotEmpty())
            <optgroup label="── Kelas {{ $t }} ──">
              @foreach($kelasTingkat as $k)
                <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                  Kelas {{ $k->tingkat }}{{ $k->rombel }}
                </option>
              @endforeach
            </optgroup>
          @endif
        @endforeach
      </select>
      <select name="status" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Semua Status</option>
        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
        <option value="tinggal_kelas" {{ request('status') == 'tinggal_kelas' ? 'selected' : '' }}>Tinggal Kelas</option>
        <option value="lulus" {{ request('status') == 'lulus' ? 'selected' : '' }}>Alumni</option>
        <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Tidak Aktif</option>
      </select>
      <select name="gamis" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Semua Bantuan GAMIS</option>
        <option value="ya" {{ request('gamis') == 'ya' ? 'selected' : '' }}>Penerima GAMIS</option>
        <option value="tidak" {{ request('gamis') == 'tidak' ? 'selected' : '' }}>Bukan Penerima</option>
      </select>
      <select name="mutasi" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Semua Mutasi</option>
        <option value="mutasi_masuk" {{ request('mutasi') == 'mutasi_masuk' ? 'selected' : '' }}>Mutasi Masuk</option>
        <option value="mutasi_keluar" {{ request('mutasi') == 'mutasi_keluar' ? 'selected' : '' }}>Mutasi Keluar</option>
      </select>
      <select name="jk" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
        <option value="">Semua JK</option>
        <option value="L" {{ request('jk') == 'L' ? 'selected' : '' }}>Laki-laki</option>
        <option value="P" {{ request('jk') == 'P' ? 'selected' : '' }}>Perempuan</option>
      </select>
    </div>
  </form>

  <style>
    .mini-table.siswa-table th,
    .mini-table.siswa-table td {
      padding: 11px 16px;
    }
    .mini-table.siswa-table th:first-child,
    .mini-table.siswa-table td:first-child {
      padding-left: 6px;
    }
    .mini-table.siswa-table th:last-child,
    .mini-table.siswa-table td:last-child {
      padding-right: 6px;
    }
    .mini-table.siswa-table tbody tr:hover {
      background: #f8fbff;
    }
  </style>

  <div style="overflow-x:auto">
  <table class="mini-table siswa-table">
    <thead>
      <tr>
        <th>
          <a href="{{ route('portal.siswa.index', array_merge(request()->except('page'), ['sort' => 'nama', 'dir' => $nextDirNama])) }}"
             title="Urutkan berdasarkan Nama Siswa (ASC/DESC)"
             style="color:inherit;text-decoration:none;display:inline-flex;align-items:center;gap:4px">
            <span>Nama Siswa</span>
            <span style="font-size:12px;font-weight:800;color:{{ $sortAktif === 'nama' ? 'var(--primary)' : 'var(--text-muted)' }};display:inline-flex">
              <iconify-icon icon="{{ $sortAktif === 'nama' ? ($dirAktif === 'asc' ? 'lucide:arrow-up' : 'lucide:arrow-down') : 'lucide:arrow-up-down' }}"></iconify-icon>
            </span>
          </a>
        </th>
        <th>NIS / NISN</th>
        <th style="text-align:center">
          <a href="{{ route('portal.siswa.index', array_merge(request()->except('page'), ['sort' => 'kelas', 'dir' => $nextDirKelas])) }}"
             title="Urutkan berdasarkan Kelas (ASC/DESC)"
             style="color:inherit;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:4px">
            <span>Kelas</span>
            <span style="font-size:12px;font-weight:800;color:{{ $sortAktif === 'kelas' ? 'var(--primary)' : 'var(--text-muted)' }};display:inline-flex">
              <iconify-icon icon="{{ $sortAktif === 'kelas' ? ($dirAktif === 'asc' ? 'lucide:arrow-up' : 'lucide:arrow-down') : 'lucide:arrow-up-down' }}"></iconify-icon>
            </span>
          </a>
        </th>
        <th style="text-align:center">JK</th>
        <th style="white-space:nowrap">No. WhatsApp Walmur</th>
        <th>Status</th>
        <th style="white-space:nowrap">Bantuan GAMIS</th>
        <th style="text-align:center">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($siswa as $s)
        @php
          $warnaStatus = [
            'aktif'         => ['#e8f8f0', '#1a7a4a'],
            'mutasi_masuk'  => ['#e6f1fb', '#1a5276'],
            'mutasi_keluar' => ['#fef3e2', '#8a5a00'],
            'lulus'         => ['#fde8e8', '#8a1a1a'],
            'nonaktif'      => ['#f1f1f1', '#6b7280'],
          ][$s->status] ?? ['#f1f1f1', '#6b7280'];
        @endphp
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:8px">
              <div style="width:30px;height:30px;border-radius:8px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0">
                @if($s->foto)
                  <img src="{{ asset('storage/' . $s->foto) }}" style="width:100%;height:100%;object-fit:cover">
                @else
                  <iconify-icon icon="{{ $s->jenis_kelamin == 'L' ? 'lucide:user' : 'lucide:user-round' }}" style="font-size:15px;color:{{ $s->jenis_kelamin == 'L' ? '#0288d1' : '#db2777' }}"></iconify-icon>
                @endif
              </div>
              <div>
                <div style="font-weight:600">{{ $s->nama_lengkap }}</div>
                <small style="color:var(--text-muted)">Wali: {{ optional($s->waliMurid->first())->nama_wali ?? '-' }}</small>
              </div>
            </div>
          </td>
          <td style="white-space:nowrap">{{ $s->nis }}<br><small style="color:var(--text-muted)">{{ $s->nisn }}</small></td>
          <td style="text-align:center;font-weight:600;white-space:nowrap">{{ $s->kelas ? $s->kelas->tingkat . $s->kelas->rombel : '-' }}</td>
          <td style="text-align:center;font-weight:600">{{ $s->jenis_kelamin }}</td>
          <td style="white-space:nowrap">{{ optional($s->waliMurid->first())->no_wa ?? '-' }}</td>
          <td>
            <span class="pill" style="background:{{ $warnaStatus[0] }};color:{{ $warnaStatus[1] }}">{{ \App\Http\Controllers\Internal\SiswaController::labelStatus($s->status) }}</span>
            @if(in_array($s->id, $idSiswaTinggalKelas))
              <br><span class="pill" style="background:#fde8e8;color:#8a1a1a;margin-top:3px;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:alert-circle"></iconify-icon> Tinggal Kelas</span>
            @endif
          </td>
          <td>
            @if($s->is_penerima_gamis)
              <span class="pill" style="background:#f3e8fd;color:#6a3d9a;font-weight:700;display:inline-flex;align-items:center;gap:4px">
                <iconify-icon icon="lucide:gift"></iconify-icon> Penerima GAMIS
              </span>
            @else
              <span class="pill" style="background:#f1f5f9;color:#64748b;font-size:11px">
                Bukan
              </span>
            @endif
          </td>
          <td style="text-align:center;white-space:nowrap">
            <div style="display:inline-flex;align-items:center;gap:6px">
              <a href="{{ route('portal.siswa.show', $s->id) }}"
                 title="Detail & Edit Siswa"
                 style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:7px;background:#e6f1fb;color:#0288d1;text-decoration:none">
                <span class="material-symbols-outlined" style="font-size:17px">manage_accounts</span>
              </a>
              <button type="button"
                      onclick="bukaModalRiwayatKelas({{ \Illuminate\Support\Js::from(\App\Http\Controllers\Internal\SiswaController::riwayatModalData($s)) }})"
                      title="Riwayat Kelas"
                      style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:7px;background:#eef2ff;color:#4f46e5;border:none;cursor:pointer;padding:0">
                <span class="material-symbols-outlined" style="font-size:17px">timeline</span>
              </button>
              <form method="POST" action="{{ route('portal.siswa.destroy', $s->id) }}" style="display:inline-flex;margin:0" onsubmit="return confirm('Hapus data siswa ini?')">
                @csrf @method('DELETE')
                <button type="submit"
                        title="Hapus Siswa"
                        style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:7px;background:#fde8e8;color:#dc2626;border:none;cursor:pointer;padding:0">
                  <span class="material-symbols-outlined" style="font-size:17px">delete</span>
                </button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="8" style="text-align:center;color:var(--text-muted)">Belum ada data siswa. Klik "+ Tambah Siswa" untuk mulai input.</td></tr>
      @endforelse
    </tbody>
  </table>
  </div>

  <div style="margin-top:16px">{{ $siswa->links() }}</div>
</div>

@include('internal._siswa_riwayat_modal', ['showDetailLink' => true])

<script>
  function ubahUrutanSiswa(val) {
    const parts = val.split(':');
    const form = document.getElementById('formFilterSiswa');
    if (!form || parts.length !== 2) return;
    form.querySelector('input[name="sort"]').value = parts[0];
    form.querySelector('input[name="dir"]').value = parts[1];
    form.submit();
  }
</script>
@endsection
