@extends('layouts.internal')

@section('title', 'Presensi Siswa Tiap Kelas')

@section('content')
@include('internal.presensi._tabs')

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px;border-radius:12px;margin-bottom:16px;display:flex;align-items:center;gap:10px">
    <iconify-icon icon="lucide:check-circle-2" style="font-size:18px;color:#16a34a"></iconify-icon>
    <div>{{ session('success') }}</div>
  </div>
@endif

{{-- FILTER TANGGAL & NAVIGASI KELAS CEPAT --}}
<div class="card" style="border-radius:14px;box-shadow:0 2px 8px rgba(0,0,0,0.04);margin-bottom:16px">
  <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:16px">
    <div>
      <h2 style="font-size:16px;font-weight:800;color:var(--text-main);margin:0 0 4px;display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:clipboard-list" style="color:var(--primary)"></iconify-icon> Presensi Kehadiran Siswa Per Kelas</h2>
      <p style="font-size:12px;color:var(--text-muted);margin:0">
        Pilih kelas dan tanggal presensi. Guru wali kelas dapat langsung mengabsen siswa binaannya tiap hari.
      </p>
    </div>
    <div style="text-align:right">
      <div style="display:flex;align-items:center;gap:6px;justify-content:flex-end;margin-bottom:6px">
        @php
          $prevDate = $tanggal->copy()->subDay();
          $nextDate = $tanggal->copy()->addDay();
        @endphp
        @if($prevDate->year >= 2000)
          <a href="{{ route('portal.presensi.index', array_merge(request()->query(), ['tanggal' => $prevDate->format('Y-m-d')])) }}" class="ph-tag" style="text-decoration:none;font-size:12px;display:inline-flex;align-items:center" title="Hari Sebelumnya"><iconify-icon icon="lucide:chevron-left"></iconify-icon></a>
        @endif
        <span class="ph-tag" style="font-size:12px;display:inline-flex;align-items:center;gap:5px"><iconify-icon icon="lucide:calendar"></iconify-icon> {{ $tanggal->translatedFormat('l, d F Y') }}</span>
        @if($nextDate->lte(now()))
          <a href="{{ route('portal.presensi.index', array_merge(request()->query(), ['tanggal' => $nextDate->format('Y-m-d')])) }}" class="ph-tag" style="text-decoration:none;font-size:12px;display:inline-flex;align-items:center" title="Hari Berikutnya"><iconify-icon icon="lucide:chevron-right"></iconify-icon></a>
        @endif
      </div>
      <form method="GET" action="{{ route('portal.presensi.index') }}" id="formTanggal">
        @if($kelasDipilih)<input type="hidden" name="kelas_id" value="{{ $kelasDipilih->id }}">@endif
        <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}" onchange="document.getElementById('formTanggal').submit()"
               min="2000-01-01" max="{{ now()->format('Y-m-d') }}"
               style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px;font-weight:600;background:#fff">
      </form>
    </div>
  </div>

  {{-- INFO GURU PENGABSEN & KELAS BINAAN --}}
  <div style="background:#f0f7ff;border:1px solid #cce3ff;border-radius:10px;padding:12px 16px;margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
    <div style="display:flex;align-items:center;gap:10px">
      <iconify-icon icon="lucide:user-check" style="font-size:22px;color:#0288d1"></iconify-icon>
      <div>
        <div style="font-size:13px;font-weight:700;color:#0b4d8c">
          Guru Pengabsen: {{ auth()->user()->nama }}
          <span style="font-size:11px;font-weight:500;color:#558bbd">({{ auth()->user()->role->nama_role }})</span>
        </div>
        @if($kelasWaliLogin)
          <div style="font-size:12px;color:#0b4d8c">
            Wali Kelas Resmi: <strong>Kelas {{ $kelasWaliLogin->tingkat }}{{ $kelasWaliLogin->rombel }}</strong>
            @if($kelasDipilih && $kelasDipilih->id === $kelasWaliLogin->id)
              <span class="pill" style="background:#27ae60;color:#fff;font-size:10px;padding:2px 8px;margin-left:6px;display:inline-flex;align-items:center;gap:3px"><iconify-icon icon="lucide:star"></iconify-icon> Kelas Binaan Anda</span>
            @else
              <a href="{{ route('portal.presensi.index', ['kelas_id' => $kelasWaliLogin->id, 'tanggal' => $tanggal->format('Y-m-d')]) }}" 
                 style="display:inline-block;margin-left:8px;color:#0288d1;font-weight:700;text-decoration:underline">
                Buka Kelas Saya ({{ $kelasWaliLogin->tingkat }}{{ $kelasWaliLogin->rombel }}) →
              </a>
            @endif
          </div>
        @endif
      </div>
    </div>
    <div>
      <span style="font-size:12px;color:var(--text-muted)">Tahun Ajaran: <strong>{{ $tahunAjaranAktif->nama ?? '-' }} ({{ $tahunAjaranAktif->semester ?? '-' }})</strong></span>
    </div>
  </div>

  {{-- PILIH TINGKAT & ROMBEL CEPAT (A-F) --}}
  <div style="margin-bottom:12px">
    <label style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;display:block;margin-bottom:8px">
      Pilih Rombel Kelas (Kelas 1 A–F s/d Kelas 6 A–F)
    </label>
    
    {{-- Selector Cepat Tab Tingkat 1 - 6 --}}
    <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:10px">
      @foreach(range(1, 6) as $t)
        @php
          $isTingkatAktif = $kelasDipilih && $kelasDipilih->tingkat == $t;
          $kelasPertamaTingkat = $daftarKelas->firstWhere('tingkat', $t);
        @endphp
        <a href="{{ $kelasPertamaTingkat ? route('portal.presensi.index', ['kelas_id' => $kelasPertamaTingkat->id, 'tanggal' => $tanggal->format('Y-m-d')]) : '#' }}"
           style="padding:6px 14px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;transition:all .15s;
                  {{ $isTingkatAktif ? 'background:#0288d1;color:#fff;box-shadow:0 2px 6px rgba(2,136,209,0.3)' : 'background:#eef4ff;color:#0b4d8c;border:1px solid #d0e2ff' }}">
          Kelas {{ $t }}
        </a>
      @endforeach
    </div>

    {{-- Selector Cepat Rombel A - F pada Tingkat Terpilih --}}
    @if($kelasDipilih)
      <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;background:#f8faff;padding:8px 12px;border-radius:10px;border:1px solid #e0ecff">
        <span style="font-size:12px;font-weight:700;color:#0b4d8c;margin-right:6px">Rombel Kelas {{ $kelasDipilih->tingkat }}:</span>
        @php
          $rombelTingkatIni = $daftarKelas->where('tingkat', $kelasDipilih->tingkat);
        @endphp
        @foreach($rombelTingkatIni as $k)
          @php
            $isRombelAktif = $kelasDipilih->id == $k->id;
            $isKelasBinaan = $kelasWaliLogin && $kelasWaliLogin->id == $k->id;
          @endphp
          <a href="{{ route('portal.presensi.index', ['kelas_id' => $k->id, 'tanggal' => $tanggal->format('Y-m-d')]) }}"
             title="Wali: {{ $k->waliKelas ? $k->waliKelas->nama_lengkap : 'Belum ditentukan' }}"
             style="padding:5px 12px;border-radius:6px;font-size:12px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:4px;
                    {{ $isRombelAktif ? 'background:#1a7a4a;color:#fff' : 'background:#fff;color:var(--text-main);border:1px solid var(--border)' }}">
            {{ $k->tingkat }}{{ $k->rombel }}
            @if($isKelasBinaan)<iconify-icon icon="lucide:star" style="font-size:11px;color:{{ $isRombelAktif ? '#fde047' : '#f59e0b' }}"></iconify-icon>@endif
          </a>
        @endforeach
      </div>
    @endif

    {{-- Dropdown Lengkap Semua Kelas Berdasarkan Optgroup --}}
    <div style="margin-top:12px">
      <form method="GET" action="{{ route('portal.presensi.index') }}" id="formSelectKelas">
        <input type="hidden" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
          <label style="font-size:12px;color:var(--text-muted);font-weight:600">Atau pilih dari daftar lengkap:</label>
          <select name="kelas_id" onchange="document.getElementById('formSelectKelas').submit()" 
                  style="width:100%;max-width:420px;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px;font-weight:600;background:#fff">
            @foreach(range(1, 6) as $t)
              @php $kelasTingkat = $daftarKelas->where('tingkat', $t); @endphp
              @if($kelasTingkat->isNotEmpty())
                <optgroup label="── Tingkat Kelas {{ $t }} (Rombel A–F) ──">
                  @foreach($kelasTingkat as $k)
                    @php $wali = $k->waliKelas ? $k->waliKelas->nama_lengkap : 'Belum Ada Wali'; @endphp
                    <option value="{{ $k->id }}" {{ optional($kelasDipilih)->id == $k->id ? 'selected' : '' }}>
                      Kelas {{ $k->tingkat }}{{ $k->rombel }} — Wali: {{ $wali }} {{ ($kelasWaliLogin && $kelasWaliLogin->id == $k->id) ? ' (Kelas Saya)' : '' }}
                    </option>
                  @endforeach
                </optgroup>
              @endif
            @endforeach
          </select>
        </div>
      </form>
    </div>
  </div>
</div>

@if(! $kelasDipilih)
  <div class="card" style="text-align:center;padding:40px;color:var(--text-muted)">
    Belum ada kelas aktif. Silakan buat atau aktifkan kelas di menu <a href="{{ route('portal.kelas.index') }}">Kelola Kelas</a>.
  </div>
@elseif($siswa->isEmpty())
  <div class="card" style="text-align:center;padding:40px;color:var(--text-muted);border-radius:12px">
    <div style="font-size:36px;margin-bottom:8px;color:var(--primary);display:flex;justify-content:center"><iconify-icon icon="lucide:users"></iconify-icon></div>
    <div style="font-weight:700;font-size:15px;color:var(--text-main);margin-bottom:4px">Belum Ada Siswa Terdaftar</div>
    <p style="font-size:13px;margin:0 0 16px">Belum ada siswa berstatus aktif di Kelas {{ $kelasDipilih->tingkat }}{{ $kelasDipilih->rombel }}.</p>
    <a href="{{ route('portal.siswa.create') }}" style="background:var(--primary);color:#fff;border-radius:8px;padding:8px 18px;font-size:12px;font-weight:700;text-decoration:none">
      + Tambah Siswa ke Kelas {{ $kelasDipilih->tingkat }}{{ $kelasDipilih->rombel }}
    </a>
  </div>
@else
  {{-- CARD TABEL PRESENSI SISWA KELAS --}}
  <div class="card" style="border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,0.04)">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:10px">
      <div>
        <div style="display:flex;align-items:center;gap:8px">
          <iconify-icon icon="lucide:school" style="font-size:22px;color:var(--primary)"></iconify-icon>
          <div>
            <h2 style="font-size:17px;font-weight:800;margin:0;color:var(--text-main)">
              Presensi Kelas {{ $kelasDipilih->tingkat }}{{ $kelasDipilih->rombel }}
            </h2>
            <div style="font-size:12px;color:var(--text-muted)">
              Wali Kelas: <strong>{{ $kelasDipilih->waliKelas ? $kelasDipilih->waliKelas->nama_lengkap : 'Belum ditentukan' }}</strong>
              · Total <strong>{{ $siswa->count() }}</strong> siswa terdaftar
            </div>
          </div>
        </div>
      </div>
      <div style="display:flex;gap:8px;align-items:center">
        @if($presensiHariIni->isNotEmpty())
          <span class="pill" style="background:#e8f8f0;color:#1a7a4a;font-weight:700;font-size:11px;display:inline-flex;align-items:center;gap:4px">
            <iconify-icon icon="lucide:check"></iconify-icon> Sudah Tersimpan Hari Ini
          </span>
        @else
          <span class="pill" style="background:#fff3cd;color:#856404;font-weight:700;font-size:11px;display:inline-flex;align-items:center;gap:4px">
            <iconify-icon icon="lucide:clock"></iconify-icon> Belum Disimpan Hari Ini
          </span>
        @endif
        <button type="button" onclick="tandaiSemuaHadir()" style="background:#1a7a4a;color:#fff;border:none;border-radius:8px;padding:8px 16px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
          <iconify-icon icon="lucide:check-circle-2"></iconify-icon> Semua Hadir
        </button>
        <button type="button" onclick="resetPresensi()" style="background:#eee;color:var(--text-main);border:none;border-radius:8px;padding:8px 14px;font-size:12px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:5px">
          <iconify-icon icon="lucide:rotate-ccw"></iconify-icon> Reset
        </button>
      </div>
    </div>

    {{-- COUNTER LIVE STATISTIK PRESENSI --}}
    <div style="display:flex;gap:14px;font-size:13px;margin-bottom:16px;padding:12px 16px;background:#f8faff;border:1px solid #e2edff;border-radius:10px;flex-wrap:wrap">
      <span style="display:flex;align-items:center;gap:6px"><iconify-icon icon="lucide:check-circle-2" style="color:#1a7a4a"></iconify-icon> <strong>Hadir:</strong> <span id="countHadir" style="font-weight:800;color:#1a7a4a">0</span></span>
      <span style="display:flex;align-items:center;gap:6px"><iconify-icon icon="lucide:thermometer" style="color:#e67e22"></iconify-icon> <strong>Sakit:</strong> <span id="countSakit" style="font-weight:800;color:#e67e22">0</span></span>
      <span style="display:flex;align-items:center;gap:6px"><iconify-icon icon="lucide:file-text" style="color:#2980b9"></iconify-icon> <strong>Izin:</strong> <span id="countIzin" style="font-weight:800;color:#2980b9">0</span></span>
      <span style="display:flex;align-items:center;gap:6px"><iconify-icon icon="lucide:x-circle" style="color:#c0392b"></iconify-icon> <strong>Alpha:</strong> <span id="countAlpa" style="font-weight:800;color:#c0392b">0</span></span>
    </div>

    <form method="POST" action="{{ route('portal.presensi.store') }}" id="formPresensi">
      @csrf
      <input type="hidden" name="kelas_id" value="{{ $kelasDipilih->id }}">
      <input type="hidden" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">
      <input type="hidden" name="tahun_ajaran_id" value="{{ $tahunAjaranAktif->id ?? '' }}">

      @if(! $tahunAjaranAktif)
        <div style="background:#fde8e8;color:#8a1a1a;padding:10px 14px;border-radius:8px;font-size:12px;margin-bottom:16px;display:flex;align-items:center;gap:6px">
          <iconify-icon icon="lucide:alert-triangle"></iconify-icon>
          <span>Belum ada tahun ajaran aktif. Aktifkan dulu di <a href="{{ route('portal.tahun-ajaran.index') }}">Kelola Tahun Ajaran</a>.</span>
        </div>
      @endif

      <div style="overflow-x:auto">
        <table class="mini-table" style="width:100%;border-collapse:collapse">
          <thead>
            <tr style="background:#f4f6fa;border-bottom:2px solid var(--border);text-align:left;font-size:12px;color:var(--text-muted)">
              <th style="padding:10px 12px;width:30px">No</th>
              <th style="padding:10px 12px;width:40px;text-align:center">Hadir</th>
              <th style="padding:10px 12px">Nama Siswa & NIS</th>
              <th style="padding:10px 12px;width:80px;text-align:center">JK</th>
              <th style="padding:10px 12px;width:150px">Status Presensi</th>
              <th style="padding:10px 12px;width:240px">Keterangan / Catatan</th>
            </tr>
          </thead>
          <tbody>
            @foreach($siswa as $i => $s)
              @php 
                $existing = $presensiHariIni->get($s->id);
                $statusCurrent = old("presensi.$i.status", $existing->status ?? 'Hadir');
                $keteranganCurrent = old("presensi.$i.keterangan", $existing->keterangan ?? '');
              @endphp
              <tr style="border-bottom:1px solid #edf0f5;transition:background .15s" onmouseover="this.style.background='#fafcff'" onmouseout="this.style.background='transparent'">
                <td style="padding:10px 12px;color:var(--text-muted);font-size:12px">{{ $i + 1 }}</td>
                <td style="padding:10px 12px;text-align:center">
                  <input type="checkbox" class="chk-hadir" data-idx="{{ $i }}"
                         {{ $statusCurrent === 'Hadir' ? 'checked' : '' }}
                         onchange="ubahCheckbox({{ $i }})" style="width:18px;height:18px;cursor:pointer">
                </td>
                <td style="padding:10px 12px">
                  <div style="display:flex;align-items:center;gap:10px">
                    @if($s->foto)
                      <img src="{{ asset('storage/' . $s->foto) }}" alt="{{ $s->nama_lengkap }}" 
                           style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:1px solid #d0e2ff"
                           onerror="this.onerror=null; this.parentNode.innerHTML='<span style=\'display:inline-flex;width:36px;height:36px;border-radius:50%;background:#e0ecff;color:#0288d1;align-items:center;justify-content:center;font-weight:700;font-size:12px\'>{{ strtoupper(substr($s->nama_lengkap, 0, 2)) }}</span>';">
                    @else
                      <span style="display:inline-flex;width:36px;height:36px;border-radius:50%;background:#e0ecff;color:#0288d1;align-items:center;justify-content:center;font-weight:700;font-size:12px;border:1px solid #cce3ff">
                        {{ strtoupper(substr($s->nama_lengkap, 0, 2)) }}
                      </span>
                    @endif
                    <div>
                      <div style="font-weight:700;font-size:13px;color:var(--text-main)">{{ $s->nama_lengkap }}</div>
                      <small style="color:var(--text-muted);font-size:11px">NIS: {{ $s->nis ?? '-' }} · NISN: {{ $s->nisn ?? '-' }}</small>
                    </div>
                  </div>
                </td>
                <td style="padding:10px 12px;text-align:center">
                  <span class="pill" style="font-size:11px;font-weight:600;padding:2px 8px;{{ $s->jenis_kelamin === 'L' ? 'background:#e6f1fb;color:#0b4d8c' : 'background:#fce8f3;color:#9b1a5a' }}">
                    {{ $s->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                  </span>
                </td>
                <td style="padding:10px 12px">
                  <input type="hidden" name="presensi[{{ $i }}][siswa_id]" value="{{ $s->id }}">
                  <select name="presensi[{{ $i }}][status]" id="status-{{ $i }}" class="select-status" data-idx="{{ $i }}" onchange="hitungUlang()"
                          style="width:100%;border:1px solid var(--border);border-radius:6px;padding:6px 10px;font-size:12px;font-weight:700;background:#fff">
                    @foreach(['Hadir' => 'Hadir', 'Sakit' => 'Sakit', 'Izin' => 'Izin', 'Alpa' => 'Alpa'] as $status => $label)
                      <option value="{{ $status }}" {{ $statusCurrent == $status ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                  </select>
                </td>
                <td style="padding:10px 12px">
                  <input type="text" name="presensi[{{ $i }}][keterangan]" value="{{ $keteranganCurrent }}" 
                         placeholder="Alasan sakit / izin (opsional)"
                         style="width:100%;border:1px solid var(--border);border-radius:6px;padding:6px 10px;font-size:12px">
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div style="margin-top:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;padding-top:14px;border-top:1px solid var(--border)">
        <div style="font-size:12px;color:var(--text-muted)">
          Presensi dicatat atas nama guru yang login: <strong>{{ auth()->user()->nama }}</strong>.
        </div>
        <button type="submit" style="background:#0288d1;color:#fff;border:none;border-radius:8px;padding:12px 28px;font-size:13px;font-weight:800;cursor:pointer;box-shadow:0 2px 8px rgba(2,136,209,0.3);display:inline-flex;align-items:center;gap:6px" {{ $tahunAjaranAktif ? '' : 'disabled' }}>
          <iconify-icon icon="lucide:save"></iconify-icon> Simpan Presensi Kelas {{ $kelasDipilih->tingkat }}{{ $kelasDipilih->rombel }}
        </button>
      </div>
    </form>
  </div>
@endif

<script>
function ubahCheckbox(idx) {
    const chk = document.querySelector(`.chk-hadir[data-idx="${idx}"]`);
    const select = document.getElementById(`status-${idx}`);
    if (! chk.checked) {
        if (select.value === 'Hadir') {
            select.value = 'Alpa';
        }
    } else {
        select.value = 'Hadir';
    }
    hitungUlang();
}

function tandaiSemuaHadir() {
    document.querySelectorAll('.chk-hadir').forEach(chk => {
        chk.checked = true;
        const sel = document.getElementById(`status-${chk.dataset.idx}`);
        if (sel) sel.value = 'Hadir';
    });
    hitungUlang();
}

function resetPresensi() {
    document.querySelectorAll('.select-status').forEach(sel => sel.value = 'Hadir');
    document.querySelectorAll('.chk-hadir').forEach(chk => chk.checked = true);
    hitungUlang();
}

function hitungUlang() {
    let hadir = 0, sakit = 0, izin = 0, alpa = 0;
    document.querySelectorAll('.select-status').forEach(sel => {
        const chk = document.querySelector(`.chk-hadir[data-idx="${sel.dataset.idx}"]`);
        if (chk) {
            chk.checked = (sel.value === 'Hadir');
        }
        if (sel.value === 'Hadir') hadir++;
        else if (sel.value === 'Sakit') sakit++;
        else if (sel.value === 'Izin') izin++;
        else alpa++;
    });
    const elHadir = document.getElementById('countHadir');
    if (elHadir) elHadir.textContent = hadir;
    const elSakit = document.getElementById('countSakit');
    if (elSakit) elSakit.textContent = sakit;
    const elIzin = document.getElementById('countIzin');
    if (elIzin) elIzin.textContent = izin;
    const elAlpa = document.getElementById('countAlpa');
    if (elAlpa) elAlpa.textContent = alpa;
}

document.addEventListener('DOMContentLoaded', hitungUlang);
</script>
@endsection
