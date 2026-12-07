@extends('layouts.internal')

@section('title', 'Kelas & Tahun Ajaran')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Kelas &amp; Tahun Ajaran</h1>
      <p>Atur rombongan belajar, wali kelas, serta kelola tahun ajaran &amp; semester aktif sekolah</p>
    </div>
    <div>
      @if($tab === 'kelas')
        <a class="btn-primary" href="{{ route('portal.kelas.create') }}" style="background:#0288d1;color:#fff;border-radius:8px;padding:9px 18px;font-size:13px;font-weight:700;text-decoration:none">+ Tambah Rombel Kelas</a>
      @else
        <button type="button" onclick="toggleFormTambahTa()" style="background:#0288d1;color:#fff;border:none;border-radius:8px;padding:9px 18px;font-size:13px;font-weight:700;cursor:pointer">+ Tambah Tahun Ajaran</button>
      @endif
    </div>
  </div>
</div>

{{-- 2-Tab Navigation --}}
<div class="flex items-center gap-2 p-1.5 bg-white border border-[#b9ddf5]/70 rounded-2xl shadow-xs overflow-x-auto mb-5" style="max-width:460px">
  <a href="{{ route('portal.kelas.index', ['tab' => 'kelas']) }}"
     class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm whitespace-nowrap transition-all {{ $tab === 'kelas' ? 'bg-[#0288d1] text-white shadow-sm' : 'text-slate-600 hover:text-[#0288d1] hover:bg-sky-50' }}">
    <span class="material-symbols-outlined text-lg">meeting_room</span>
    <span>Rombel Kelas</span>
  </a>
  <a href="{{ route('portal.kelas.index', ['tab' => 'tahun-ajaran']) }}"
     class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm whitespace-nowrap transition-all {{ $tab === 'tahun-ajaran' ? 'bg-[#0288d1] text-white shadow-sm' : 'text-slate-600 hover:text-[#0288d1] hover:bg-sky-50' }}">
    <span class="material-symbols-outlined text-lg">calendar_month</span>
    <span>Tahun Ajaran</span>
    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $tab === 'tahun-ajaran' ? 'bg-white/20 text-white' : 'bg-sky-100 text-[#0288d1]' }}">
      {{ $tahunAjaranList->count() }}
    </span>
  </a>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px;border-radius:10px">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px;border-radius:10px">{{ session('error') }}</div>
@endif

@if($tab === 'kelas')
  {{-- ==================== TAB 1: ROMBEL KELAS ==================== --}}
  <div class="card" style="border-radius:12px;margin-bottom:16px">
    <form method="GET" action="{{ route('portal.kelas.index') }}" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
      <input type="hidden" name="tab" value="kelas">
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
        <label style="font-size:12px;font-weight:700;color:var(--text-muted)">Tahun Ajaran:</label>
        <select name="tahun_ajaran_id" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px;font-weight:600">
          @foreach($tahunAjaranList as $ta)
            <option value="{{ $ta->id }}" {{ $taId == $ta->id ? 'selected' : '' }}>
              {{ $ta->nama }} ({{ $ta->semester }}) {{ $ta->status == 'aktif' ? '(Aktif)' : '' }}
            </option>
          @endforeach
        </select>

        <label style="font-size:12px;font-weight:700;color:var(--text-muted);margin-left:8px">Tingkat:</label>
        <select name="tingkat" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px">
          <option value="">Semua Tingkat (1 - 6)</option>
          @foreach(range(1, 6) as $t)
            <option value="{{ $t }}" {{ request('tingkat') == $t ? 'selected' : '' }}>Kelas {{ $t }}</option>
          @endforeach
        </select>
      </div>

      <div style="font-size:12px;color:var(--text-muted)">
        Total Ditemukan: <strong>{{ $kelas->count() }}</strong> rombel kelas
      </div>
    </form>
  </div>

  <div class="card" style="border-radius:12px">
    <div class="card-header">
      <h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:school" style="color:var(--primary)"></iconify-icon> Daftar Rombongan Belajar</h3>
      <a class="card-link" href="{{ route('portal.kelas.create') }}">+ Tambah Kelas</a>
    </div>

    <div style="overflow-x:auto">
      <table class="mini-table" style="width:100%">
        <thead>
          <tr>
            <th style="width:100px">Kelas</th>
            <th>Wali Kelas</th>
            <th>Tahun Ajaran</th>
            <th style="text-align:center">Jumlah Siswa</th>
            <th style="text-align:right">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($kelas as $k)
            <tr>
              <td>
                <span style="font-size:14px;font-weight:800;color:#0288d1;background:#eef4ff;padding:4px 10px;border-radius:6px;border:1px solid #d0e2ff">
                  Kelas {{ $k->tingkat }}{{ $k->rombel }}
                </span>
              </td>
              <td>
                @if($k->waliKelas)
                  <div style="font-weight:700;color:var(--text-main)">{{ $k->waliKelas->nama_lengkap }}</div>
                  <small style="color:var(--text-muted)">NIP: {{ $k->waliKelas->nip ?? '-' }}</small>
                @else
                  <span style="color:#e67e22;font-style:italic;font-size:12px;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:alert-triangle"></iconify-icon> Belum ditentukan</span>
                @endif
              </td>
              <td>{{ $k->tahunAjaran->nama }} ({{ $k->tahunAjaran->semester }})</td>
              <td style="text-align:center">
                <span class="pill" style="background:#e8f8f0;color:#1a7a4a;font-weight:700">
                  {{ $k->siswa_count }} siswa
                </span>
              </td>
              <td style="text-align:right">
                <a href="{{ route('portal.kelas.edit', $k->id) }}"
                   style="color:var(--primary);font-size:12px;font-weight:700;text-decoration:none;margin-right:10px">
                  Edit
                </a>
                <form method="POST" action="{{ route('portal.kelas.destroy', $k->id) }}" style="display:inline" onsubmit="return confirm('Hapus rombel kelas ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" style="color:var(--danger);font-size:12px;font-weight:700;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:30px">Belum ada kelas untuk kriteria yang dipilih.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@else
  {{-- ==================== TAB 2: TAHUN AJARAN ==================== --}}
  @php
    $bukaFormTa = $errors->has('nama') || $errors->has('semester') || request()->boolean('tambah_ta');
  @endphp

  <div id="formTambahTaCard" class="card" style="border-radius:12px;margin-bottom:16px;{{ $bukaFormTa ? '' : 'display:none;' }}">
    <div class="card-header">
      <h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:plus-circle" style="color:var(--primary)"></iconify-icon> Tambah Tahun Ajaran Baru</h3>
      <button type="button" onclick="toggleFormTambahTa(false)" style="background:none;border:none;color:var(--text-muted);font-size:12px;font-weight:700;cursor:pointer">Tutup</button>
    </div>

    <form method="POST" action="{{ route('portal.tahun-ajaran.store') }}">
      @csrf
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Ajaran *</label>
          <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: 2026/2027" required
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
          @error('nama') <small style="color:var(--danger)">{{ $message }}</small> @enderror
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Semester *</label>
          <select name="semester" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
            <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
          </select>
          @error('semester') <small style="color:var(--danger)">{{ $message }}</small> @enderror
        </div>
      </div>

      <small style="color:var(--text-muted);display:block;margin-bottom:14px">
        Tahun ajaran baru tersimpan berstatus nonaktif. Klik tombol <strong>Aktifkan</strong> pada tabel di bawah setelah disimpan.
      </small>

      <div style="display:flex;gap:10px">
        <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:9px 20px;font-size:13px;font-weight:700;cursor:pointer">Simpan Tahun Ajaran</button>
        <button type="button" onclick="toggleFormTambahTa(false)" style="background:#eee;color:var(--text-main);border:none;border-radius:8px;padding:9px 20px;font-size:13px;font-weight:700;cursor:pointer">Batal</button>
      </div>
    </form>
  </div>

  <div class="card" style="border-radius:12px">
    <div class="card-header">
      <h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:calendar" style="color:var(--primary)"></iconify-icon> Daftar Tahun Ajaran</h3>
      <button type="button" onclick="toggleFormTambahTa(true)" class="card-link" style="background:none;border:none;cursor:pointer">+ Tambah Tahun Ajaran</button>
    </div>

    <div style="overflow-x:auto">
      <table class="mini-table" style="width:100%">
        <thead>
          <tr>
            <th>Tahun Ajaran</th>
            <th>Semester</th>
            <th style="text-align:center">Rombel Kelas</th>
            <th>Status</th>
            <th style="text-align:right">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($tahunAjaranList as $ta)
            <tr>
              <td style="font-weight:700;color:var(--text-main)">{{ $ta->nama }}</td>
              <td>{{ $ta->semester }}</td>
              <td style="text-align:center">
                <a href="{{ route('portal.kelas.index', ['tab' => 'kelas', 'tahun_ajaran_id' => $ta->id]) }}"
                   class="pill" style="background:#eef4ff;color:#0288d1;font-weight:700;text-decoration:none">
                  {{ $ta->kelas_count }} kelas
                </a>
              </td>
              <td>
                @if($ta->status === 'aktif')
                  <span class="pill" style="background:#e8f8f0;color:#1a7a4a;font-weight:700">Aktif</span>
                @else
                  <span class="pill" style="background:#f1f5f9;color:var(--text-muted)">Nonaktif</span>
                @endif
              </td>
              <td style="text-align:right">
                @if($ta->status !== 'aktif')
                  <form method="POST" action="{{ route('portal.tahun-ajaran.aktifkan', $ta->id) }}" style="display:inline" onsubmit="return confirm('Aktifkan tahun ajaran {{ $ta->nama }} ({{ $ta->semester }})?')">
                    @csrf @method('PATCH')
                    <button type="submit" style="color:var(--primary);font-size:12px;font-weight:700;background:none;border:none;cursor:pointer;padding:0;margin-right:12px">Aktifkan</button>
                  </form>
                  <form method="POST" action="{{ route('portal.tahun-ajaran.destroy', $ta->id) }}" style="display:inline" onsubmit="return confirm('Hapus tahun ajaran ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" style="color:var(--danger);font-size:12px;font-weight:700;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
                  </form>
                @else
                  <span style="color:var(--text-muted);font-size:12px">Sedang digunakan</span>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:30px">Belum ada tahun ajaran.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <script>
    function toggleFormTambahTa(forceShow) {
      const card = document.getElementById('formTambahTaCard');
      if (!card) return;
      const shouldShow = typeof forceShow === 'boolean' ? forceShow : card.style.display === 'none';
      card.style.display = shouldShow ? 'block' : 'none';
      if (shouldShow) {
        const input = card.querySelector('input[name="nama"]');
        if (input) input.focus();
      }
    }
  </script>
@endif
@endsection
