@extends('layouts.internal')

@section('title', 'Rekap Presensi Siswa')

@section('content')
@include('internal.presensi._tabs')

{{-- HEADER & TANGGAL SELECTOR --}}
<div class="card" style="border-radius:14px;box-shadow:0 2px 8px rgba(0,0,0,0.04);margin-bottom:16px">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
    <div>
      <h2 style="font-size:16px;font-weight:800;color:var(--text-main);margin:0 0 4px;display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:bar-chart-3" style="color:var(--primary)"></iconify-icon> Monitoring & Rekap Presensi Siswa</h2>
      <p style="font-size:12px;color:var(--text-muted);margin:0">
        Status input harian 36 rombel (Kelas 1 A–F s/d 6 A–F) serta daftar siswa tidak masuk per tanggal.
      </p>
    </div>
    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
      <form method="GET" action="{{ route('portal.presensi.rekap') }}" id="formTglRekap">
        <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}" onchange="document.getElementById('formTglRekap').submit()"
               min="2000-01-01" max="{{ now()->format('Y-m-d') }}"
               style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px;font-weight:600;background:#fff">
      </form>
      <a href="{{ route('portal.presensi.rekap') }}" class="ph-tag" style="text-decoration:none;font-size:12px;display:inline-flex;align-items:center;gap:5px"><iconify-icon icon="lucide:calendar"></iconify-icon> Hari Ini</a>
      <button type="button" onclick="document.getElementById('modalExport').style.display='flex'" 
              style="background:#0288d1;color:#fff;border:none;border-radius:8px;padding:9px 18px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;box-shadow:0 2px 8px rgba(2,136,209,0.3)">
        <iconify-icon icon="lucide:file-spreadsheet"></iconify-icon> Export Spreadsheet (1–12 Bulan)
      </button>
    </div>
  </div>

  @php
    $totalKelasCount = $ringkasanKelas->count();
    $sudahInputCount = $ringkasanKelas->where('sudahInput', true)->count();
    $belumInputCount = $totalKelasCount - $sudahInputCount;
    $persenInput = $totalKelasCount > 0 ? round(($sudahInputCount / $totalKelasCount) * 100) : 0;
  @endphp

  {{-- RINGKASAN PROGRESS ABSENSI SEKOLAH HARI INI --}}
  <div style="margin-top:16px;padding:12px 16px;background:#f8faff;border-radius:10px;border:1px solid #e0ecff;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
    <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap">
      <iconify-icon icon="lucide:school" style="font-size:24px;color:var(--primary)"></iconify-icon>
      <div>
        <div style="font-size:13px;font-weight:800;color:#0b4d8c">
          Progress Presensi: {{ $sudahInputCount }} dari {{ $totalKelasCount }} Kelas Sudah Diisi ({{ $persenInput }}%)
        </div>
        <div style="font-size:12px;color:var(--text-muted)">
          Tanggal: <strong>{{ $tanggal->translatedFormat('l, d F Y') }}</strong> · Tahun Ajaran: <strong>{{ $tahunAjaranAktif->nama ?? '-' }}</strong>
        </div>
      </div>
    </div>
    <div style="display:flex;gap:10px">
      <span class="pill" style="background:#e8f8f0;color:#1a7a4a;font-weight:700;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:check"></iconify-icon> Sudah: {{ $sudahInputCount }}</span>
      <span class="pill" style="background:#fde8e8;color:#8a1a1a;font-weight:700;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:alert-triangle"></iconify-icon> Belum: {{ $belumInputCount }}</span>
    </div>
  </div>
</div>

{{-- ========================================================================= --}}
{{-- SEKSI REKAPAN SISWA TIDAK MASUK (SAKIT / IZIN / ALPHA) PADA TANGGAL INI --}}
{{-- ========================================================================= --}}
<div class="card" style="border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,0.04);margin-bottom:16px;border:1px solid {{ $totalTidakMasuk > 0 ? '#fed7d7' : '#c6f6d5' }}">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:10px">
    <div style="display:flex;align-items:center;gap:10px">
      <iconify-icon icon="{{ $totalTidakMasuk > 0 ? 'lucide:siren' : 'lucide:party-popper' }}" style="font-size:24px;color:{{ $totalTidakMasuk > 0 ? '#dc2626' : '#16a34a' }}"></iconify-icon>
      <div>
        <h3 style="font-size:16px;font-weight:800;margin:0;color:var(--text-main)">
          Rekapan Siswa Tidak Masuk — {{ $tanggal->translatedFormat('d F Y') }}
        </h3>
        <p style="font-size:12px;color:var(--text-muted);margin:2px 0 0">
          Daftar siswa yang tercatat Sakit, Izin, atau Alpha dari kelas yang sudah diabsen hari ini.
        </p>
      </div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <span class="pill" style="background:#fee2e2;color:#991b1b;font-weight:800">
        Total Tidak Masuk: {{ $totalTidakMasuk }} Siswa
      </span>
      <span class="pill" style="background:#ffedd5;color:#9a3412;font-weight:700;display:inline-flex;align-items:center;gap:4px">
        <iconify-icon icon="lucide:thermometer"></iconify-icon> Sakit: {{ $totalSakit }}
      </span>
      <span class="pill" style="background:#e0f2fe;color:#075985;font-weight:700;display:inline-flex;align-items:center;gap:4px">
        <iconify-icon icon="lucide:file-text"></iconify-icon> Izin: {{ $totalIzin }}
      </span>
      <span class="pill" style="background:#fef2f2;color:#b91c1c;font-weight:700;display:inline-flex;align-items:center;gap:4px">
        <iconify-icon icon="lucide:x-circle"></iconify-icon> Alpha: {{ $totalAlpa }}
      </span>
    </div>
  </div>

  @if($totalTidakMasuk === 0)
    <div style="background:#f0faf4;border:1px solid #b8e6cc;border-radius:10px;padding:20px;text-align:center;color:#1a7a4a">
      <div style="font-size:32px;margin-bottom:4px;display:flex;justify-content:center"><iconify-icon icon="lucide:sparkles" style="color:#16a34a"></iconify-icon></div>
      <div style="font-weight:800;font-size:14px">Nihil Siswa Tidak Masuk</div>
      <p style="font-size:12px;margin:2px 0 0;color:var(--text-muted)">
        Tidak ada siswa yang tercatat sakit, izin, atau alpa pada tanggal {{ $tanggal->translatedFormat('d F Y') }}.
      </p>
    </div>
  @else
    {{-- FILTER CEPAT KATEGORI TIDAK MASUK --}}
    <div style="display:flex;gap:8px;margin-bottom:12px;flex-wrap:wrap">
      <button type="button" onclick="filterTidakMasuk('semua')" class="btn-tm-filter active" data-f="semua"
              style="padding:5px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:1px solid #0288d1;background:#0288d1;color:#fff">
        Semua ({{ $totalTidakMasuk }})
      </button>
      <button type="button" onclick="filterTidakMasuk('Sakit')" class="btn-tm-filter" data-f="Sakit"
              style="padding:5px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:1px solid #fed7aa;background:#fff7ed;color:#c2410c;display:inline-flex;align-items:center;gap:4px">
        <iconify-icon icon="lucide:thermometer"></iconify-icon> Sakit ({{ $totalSakit }})
      </button>
      <button type="button" onclick="filterTidakMasuk('Izin')" class="btn-tm-filter" data-f="Izin"
              style="padding:5px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:1px solid #bae6fd;background:#f0f9ff;color:#0284c7;display:inline-flex;align-items:center;gap:4px">
        <iconify-icon icon="lucide:file-text"></iconify-icon> Izin ({{ $totalIzin }})
      </button>
      <button type="button" onclick="filterTidakMasuk('Alpa')" class="btn-tm-filter" data-f="Alpa"
              style="padding:5px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:1px solid #fecaca;background:#fef2f2;color:#dc2626;display:inline-flex;align-items:center;gap:4px">
        <iconify-icon icon="lucide:x-circle"></iconify-icon> Alpha ({{ $totalAlpa }})
      </button>
    </div>

    <div style="overflow-x:auto">
      <table class="mini-table" style="width:100%;border-collapse:collapse;font-size:12px">
        <thead>
          <tr style="background:#f8fafc;border-bottom:2px solid var(--border);text-align:left;color:var(--text-muted)">
            <th style="padding:10px;width:30px">No</th>
            <th style="padding:10px;width:80px">Kelas</th>
            <th style="padding:10px">Nama Siswa & NIS</th>
            <th style="padding:10px;width:110px;text-align:center">Status</th>
            <th style="padding:10px">Alasan / Keterangan</th>
            <th style="padding:10px">Orang Tua / No. WhatsApp</th>
            <th style="padding:10px">Guru Pencatat</th>
          </tr>
        </thead>
        <tbody>
          @foreach($siswaTidakMasuk as $i => $tm)
            @php
              $s = $tm->siswa;
              $wali = $s ? $s->waliMurid->first() : null;
              $badgeBg = match($tm->status) {
                'Sakit' => '#ffedd5',
                'Izin' => '#e0f2fe',
                default => '#fee2e2',
              };
              $badgeColor = match($tm->status) {
                'Sakit' => '#9a3412',
                'Izin' => '#075985',
                default => '#991b1b',
              };
            @endphp
            <tr class="row-tm-item" data-status="{{ $tm->status }}" style="border-bottom:1px solid #edf2f7;transition:background .15s" onmouseover="this.style.background='#fafcff'" onmouseout="this.style.background='transparent'">
              <td style="padding:10px;color:var(--text-muted)">{{ $i + 1 }}</td>
              <td style="padding:10px">
                <span style="font-weight:800;color:#0288d1;background:#eef4ff;padding:3px 8px;border-radius:6px;border:1px solid #d0e2ff">
                  {{ $tm->kelas ? $tm->kelas->tingkat . $tm->kelas->rombel : '-' }}
                </span>
              </td>
              <td style="padding:10px">
                <div style="font-weight:700;color:var(--text-main)">{{ $s ? $s->nama_lengkap : '-' }}</div>
                <small style="color:var(--text-muted)">NIS: {{ $s ? $s->nis : '-' }} · {{ $s && $s->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</small>
              </td>
              <td style="padding:10px;text-align:center">
                <span class="pill" style="background:{{ $badgeBg }};color:{{ $badgeColor }};font-weight:800;padding:3px 10px;font-size:11px;display:inline-flex;align-items:center;gap:4px">
                  <iconify-icon icon="{{ $tm->status === 'Sakit' ? 'lucide:thermometer' : ($tm->status === 'Izin' ? 'lucide:file-text' : 'lucide:x-circle') }}"></iconify-icon>
                  {{ $tm->status === 'Alpa' ? 'Alpha' : $tm->status }}
                </span>
              </td>
              <td style="padding:10px">
                @if($tm->keterangan)
                  <span style="font-style:italic;color:var(--text-main)">"{{ $tm->keterangan }}"</span>
                @else
                  <span style="color:var(--text-muted);font-style:italic">- Tanpa keterangan rinci -</span>
                @endif
              </td>
              <td style="padding:10px">
                @if($wali)
                  <div style="font-weight:600">{{ $wali->nama_wali }} <small style="color:var(--text-muted)">({{ $wali->hubungan }})</small></div>
                  @if($wali->no_wa)
                    @php
                      $waClean = preg_replace('/[^0-9]/', '', $wali->no_wa);
                      if (str_starts_with($waClean, '0')) {
                          $waClean = '62' . substr($waClean, 1);
                      }
                    @endphp
                    <a href="https://wa.me/{{ $waClean }}?text=Halo%20Bapak%2FIbu%20{{ urlencode($wali->nama_wali) }}%2C%20kami%20dari%20SDN%20Sawahan%204%20Surabaya%20mengonfirmasi%20kehadiran%20{{ urlencode($s->nama_lengkap) }}%20hari%20ini." 
                       target="_blank" style="color:#1a7a4a;font-size:11px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:4px">
                      <iconify-icon icon="lucide:message-circle"></iconify-icon> WA: {{ $wali->no_wa }}
                    </a>
                  @else
                    <small style="color:var(--text-muted)">No WA belum ada</small>
                  @endif
                @else
                  <small style="color:var(--text-muted)">Belum ada data wali</small>
                @endif
              </td>
              <td style="padding:10px;color:var(--text-muted)">
                {{ $tm->pencatat ? $tm->pencatat->nama : ($tm->kelas && $tm->kelas->waliKelas ? $tm->kelas->waliKelas->nama_lengkap : '-') }}
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>

{{-- ========================================================================= --}}
{{-- MONITORING 36 ROMBEL KELAS --}}
{{-- ========================================================================= --}}
<div class="card" style="border-radius:14px;box-shadow:0 2px 8px rgba(0,0,0,0.04);margin-bottom:16px">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:12px">
    <h3 style="font-size:15px;font-weight:800;margin:0;color:var(--text-main);display:flex;align-items:center;gap:7px">
      <iconify-icon icon="lucide:school" style="color:var(--primary)"></iconify-icon> Status Input Absensi per Rombel Kelas (1A–6F)
    </h3>
    {{-- FILTER TAB TINGKAT (Semua, 1, 2, 3, 4, 5, 6) --}}
    <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center">
      <button type="button" onclick="filterTingkat('semua')" class="btn-tingkat active" data-t="semua"
              style="padding:5px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:1px solid #0288d1;background:#0288d1;color:#fff">
        Semua ({{ $totalKelasCount }})
      </button>
      @foreach(range(1, 6) as $t)
        @php
          $kelasTingkat = $ringkasanKelas->filter(fn($r) => $r->kelas->tingkat == $t);
          $sudahTingkat = $kelasTingkat->where('sudahInput', true)->count();
        @endphp
        <button type="button" onclick="filterTingkat('{{ $t }}')" class="btn-tingkat" data-t="{{ $t }}"
                style="padding:5px 12px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;border:1px solid #d0e2ff;background:#eef4ff;color:#0b4d8c">
          Kelas {{ $t }} ({{ $sudahTingkat }}/{{ $kelasTingkat->count() }})
        </button>
      @endforeach
    </div>
  </div>

  {{-- GRID 36 KELAS --}}
  <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(280px, 1fr));gap:14px" id="gridKelas">
    @foreach($ringkasanKelas as $r)
      <div class="card card-kelas-item" data-tingkat="{{ $r->kelas->tingkat }}" 
           style="margin-bottom:0;border-radius:12px;box-shadow:0 1px 6px rgba(0,0,0,0.03);border:1px solid {{ $r->sudahInput ? '#b8e6cc' : '#f0d0d0' }};background:{{ $r->sudahInput ? '#fafefb' : '#fff' }}">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
          <div style="display:flex;align-items:center;gap:6px">
            <iconify-icon icon="lucide:school" style="font-size:18px;color:var(--primary)"></iconify-icon>
            <strong style="font-size:15px;color:var(--text-main)">Kelas {{ $r->kelas->tingkat }}{{ $r->kelas->rombel }}</strong>
          </div>
          @if($r->sudahInput)
            <span class="pill" style="background:#e8f8f0;color:#1a7a4a;font-weight:700;font-size:11px;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:check"></iconify-icon> Sudah Diisi</span>
          @else
            <span class="pill" style="background:#fde8e8;color:#8a1a1a;font-weight:700;font-size:11px;display:inline-flex;align-items:center;gap:4px"><iconify-icon icon="lucide:clock"></iconify-icon> Belum Diisi</span>
          @endif
        </div>

        <div style="font-size:12px;color:var(--text-muted);margin-bottom:10px">
          Wali: <strong style="color:var(--text-main)">{{ $r->kelas->waliKelas ? $r->kelas->waliKelas->nama_lengkap : 'Belum Ada Wali' }}</strong>
        </div>

        @if($r->sudahInput)
          <div style="display:flex;gap:10px;font-size:12px;color:var(--text-muted);margin-bottom:14px;background:#f0faf4;padding:8px 10px;border-radius:8px;flex-wrap:wrap">
            <span style="display:inline-flex;align-items:center;gap:3px"><iconify-icon icon="lucide:check-circle-2" style="color:#16a34a"></iconify-icon> <b>{{ $r->hadir }}</b> Hdr</span>
            <span style="display:inline-flex;align-items:center;gap:3px"><iconify-icon icon="lucide:thermometer" style="color:#e67e22"></iconify-icon> <b>{{ $r->sakit }}</b> Skt</span>
            <span style="display:inline-flex;align-items:center;gap:3px"><iconify-icon icon="lucide:file-text" style="color:#2980b9"></iconify-icon> <b>{{ $r->izin }}</b> Izn</span>
            <span style="display:inline-flex;align-items:center;gap:3px"><iconify-icon icon="lucide:x-circle" style="color:#dc2626"></iconify-icon> <b>{{ $r->alpa }}</b> Alp</span>
          </div>
        @else
          <p style="font-size:12px;color:var(--text-muted);margin:0 0 14px;min-height:36px">
            Absensi belum diinput oleh guru kelas {{ $r->kelas->tingkat }}{{ $r->kelas->rombel }}.
          </p>
        @endif

        <div style="display:flex;justify-content:space-between;align-items:center">
          <a href="{{ route('portal.presensi.index', ['kelas_id' => $r->kelas->id, 'tanggal' => $tanggal->format('Y-m-d')]) }}"
             style="display:inline-flex;align-items:center;gap:5px;background:{{ $r->sudahInput ? '#edf2f7' : '#0288d1' }};color:{{ $r->sudahInput ? 'var(--text-main)' : '#fff' }};border-radius:8px;padding:7px 16px;font-size:12px;font-weight:700;text-decoration:none">
            <iconify-icon icon="{{ $r->sudahInput ? 'lucide:pencil' : 'lucide:clipboard-edit' }}"></iconify-icon>
            {{ $r->sudahInput ? 'Lihat / Ubah' : 'Input Presensi' }}
          </a>
          @if($kelasWaliLogin && $kelasWaliLogin->id === $r->kelas->id)
            <span style="font-size:11px;font-weight:700;color:#27ae60;display:inline-flex;align-items:center;gap:3px"><iconify-icon icon="lucide:star"></iconify-icon> Kelas Anda</span>
          @endif
        </div>
      </div>
    @endforeach
  </div>
</div>

{{-- ========================================================================= --}}
{{-- MODAL EXPORT SPREADSHEET (FLEKSIBEL 1-12 BULAN & PILIHAN KELAS) --}}
{{-- ========================================================================= --}}
<div id="modalExport" style="display:none;position:fixed;inset:0;background:rgba(11,31,54,.6);z-index:999;align-items:center;justify-content:center;padding:20px;backdrop-blur:2px">
  <div style="background:#fff;border-radius:16px;max-width:540px;width:100%;padding:28px;position:relative;box-shadow:0 12px 30px rgba(0,0,0,0.25);max-height:90vh;overflow-y:auto">
    <button type="button" onclick="document.getElementById('modalExport').style.display='none'"
            style="position:absolute;top:18px;right:18px;background:none;border:none;font-size:20px;cursor:pointer;color:var(--text-muted);display:flex"><iconify-icon icon="lucide:x"></iconify-icon></button>

    <div style="font-size:18px;font-weight:800;color:var(--text-main);margin-bottom:4px;display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:file-spreadsheet" style="color:var(--primary)"></iconify-icon> Export Data Absensi ke Spreadsheet</div>
    <p style="font-size:12px;color:var(--text-muted);margin-bottom:18px">
      Unduh rekapan presensi siswa untuk rentang 1 s/d 12 bulan sesuai kelas yang diinginkan.
    </p>

    <form method="GET" action="{{ route('portal.presensi.export') }}">
      {{-- PRESET PILIHAN CEPAT RENTANG BULAN --}}
      <label style="font-size:12px;font-weight:700;display:flex;align-items:center;gap:5px;margin-bottom:6px"><iconify-icon icon="lucide:calendar"></iconify-icon> Rentang Periode Bulan (1–12 Bulan)</label>
      
      <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:10px">
        <button type="button" onclick="setPresetBulan(1)" 
                style="padding:4px 10px;font-size:11px;font-weight:600;background:#f0f4f8;border:1px solid #d0dbe5;border-radius:6px;cursor:pointer">
          1 Bulan Ini
        </button>
        <button type="button" onclick="setPresetSemester(1)" 
                style="padding:4px 10px;font-size:11px;font-weight:600;background:#f0f4f8;border:1px solid #d0dbe5;border-radius:6px;cursor:pointer">
          Semester Ganjil (6 Bln)
        </button>
        <button type="button" onclick="setPresetSemester(2)" 
                style="padding:4px 10px;font-size:11px;font-weight:600;background:#f0f4f8;border:1px solid #d0dbe5;border-radius:6px;cursor:pointer">
          Semester Genap (6 Bln)
        </button>
        <button type="button" onclick="setPreset1Tahun()" 
                style="padding:4px 10px;font-size:11px;font-weight:600;background:#eef4ff;border:1px solid #b9ddf5;color:#0b4d8c;border-radius:6px;cursor:pointer">
          1 Tahun Penuh (12 Bln)
        </button>
      </div>

      <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
        <input type="month" id="inBulanAwal" name="bulan_awal" value="{{ now()->startOfYear()->format('Y-m') }}" required 
               min="2000-01" max="{{ now()->format('Y-m') }}"
               style="flex:1;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px;font-weight:600">
        <span style="font-size:12px;color:var(--text-muted);font-weight:700">s/d</span>
        <input type="month" id="inBulanAkhir" name="bulan_akhir" value="{{ now()->format('Y-m') }}" required 
               min="2000-01" max="{{ now()->format('Y-m') }}"
               style="flex:1;border:1px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px;font-weight:600">
      </div>
      <small style="color:var(--text-muted);display:block;margin-bottom:18px">Data akan diakumulasikan sepanjang rentang bulan tersebut.</small>

      {{-- PILIHAN CAKUPAN KELAS --}}
      <label style="font-size:12px;font-weight:700;display:flex;align-items:center;gap:5px;margin-bottom:8px"><iconify-icon icon="lucide:school"></iconify-icon> Pilihan Rombel Kelas</label>
      <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:14px">
        <label style="display:flex;align-items:center;gap:10px;font-size:13px;border:1px solid var(--border);border-radius:8px;padding:10px 14px;cursor:pointer;background:#f8fafc">
          <input type="radio" name="cakupan" value="satu_kelas" checked onchange="toggleCakupan()"> 
          <div>
            <strong>Satu Rombel Kelas Tertentu</strong>
            <small style="display:block;color:var(--text-muted)">Pilih salah satu rombel (cth: Kelas 3A, 1F, dll)</small>
          </div>
        </label>
        <label style="display:flex;align-items:center;gap:10px;font-size:13px;border:1px solid var(--border);border-radius:8px;padding:10px 14px;cursor:pointer;background:#f8fafc">
          <input type="radio" name="cakupan" value="satu_tingkat" onchange="toggleCakupan()"> 
          <div>
            <strong>Satu Tingkat Kelas</strong>
            <small style="display:block;color:var(--text-muted)">Seluruh rombel A s/d F di tingkat tersebut (cth: semua kelas 3)</small>
          </div>
        </label>
        <label style="display:flex;align-items:center;gap:10px;font-size:13px;border:1px solid var(--border);border-radius:8px;padding:10px 14px;cursor:pointer;background:#f8fafc">
          <input type="radio" name="cakupan" value="semua_kelas" onchange="toggleCakupan()"> 
          <div>
            <strong>Seluruh Sekolah (Kelas 1A s/d 6F)</strong>
            <small style="display:block;color:var(--text-muted)">Total seluruh 36 rombel aktif</small>
          </div>
        </label>
      </div>

      {{-- WRAPPER PILIH SATU KELAS --}}
      <div id="wrapPilihKelas" style="margin-bottom:16px">
        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Pilih Rombel Kelas</label>
        <select name="kelas_id" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;font-weight:600">
          @foreach(range(1, 6) as $t)
            <optgroup label="── Kelas {{ $t }} (Rombel A–F) ──">
              @foreach($daftarKelas->where('tingkat', $t) as $k)
                @php $isKelasSaya = $kelasWaliLogin && $kelasWaliLogin->id === $k->id; @endphp
                <option value="{{ $k->id }}" {{ $isKelasSaya ? 'selected' : '' }}>
                  Kelas {{ $k->tingkat }}{{ $k->rombel }} (Wali: {{ $k->waliKelas ? $k->waliKelas->nama_lengkap : 'Belum Ada' }}) {{ $isKelasSaya ? '[Kelas Anda]' : '' }}
                </option>
              @endforeach
            </optgroup>
          @endforeach
        </select>
      </div>

      {{-- WRAPPER PILIH TINGKAT --}}
      <div id="wrapPilihTingkat" style="display:none;margin-bottom:16px">
        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">Pilih Tingkat Kelas</label>
        <select name="tingkat" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;font-weight:600">
          @foreach(range(1, 6) as $t)
            <option value="{{ $t }}">Tingkat Kelas {{ $t }} (Seluruh Rombel 1A s/d 1F)</option>
          @endforeach
        </select>
      </div>

      {{-- PILIHAN FORMAT / JENIS LAPORAN SPREADSHEET --}}
      <label style="font-size:12px;font-weight:700;display:flex;align-items:center;gap:5px;margin-bottom:8px"><iconify-icon icon="lucide:file-text"></iconify-icon> Format Data Spreadsheet yang Diinginkan</label>
      <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:20px">
        <label style="display:flex;align-items:start;gap:10px;font-size:12px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;cursor:pointer">
          <input type="radio" name="jenis_laporan" value="rekap_kehadiran" checked style="margin-top:2px">
          <div>
            <strong>1. Rekapitulasi Kehadiran Siswa (H / S / I / A & % Kehadiran)</strong>
            <small style="display:block;color:var(--text-muted)">Rekap akumulatif per siswa: Total Hadir, Sakit, Izin, Alpha, dan Persentase Kehadiran.</small>
          </div>
        </label>
        <label style="display:flex;align-items:start;gap:10px;font-size:12px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;cursor:pointer">
          <input type="radio" name="jenis_laporan" value="riwayat_tidak_masuk" style="margin-top:2px">
          <div>
            <strong>2. Daftar Rinci Siswa Tidak Masuk & Alasan/Keterangan</strong>
            <small style="display:block;color:var(--text-muted)">Daftar kronologis setiap siswa yang Sakit, Izin, atau Alpha beserta tanggal kejadian dan keterangannya.</small>
          </div>
        </label>
        <label style="display:flex;align-items:start;gap:10px;font-size:12px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;cursor:pointer">
          <input type="radio" name="jenis_laporan" value="rekap_per_kelas" style="margin-top:2px">
          <div>
            <strong>3. Ringkasan Angka Per Rombel Kelas</strong>
            <small style="display:block;color:var(--text-muted)">Tabel ringkas per rombel: Total Hadir, Sakit, Izin, Alpha sekolah.</small>
          </div>
        </label>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:14px;border-top:1px solid var(--border)">
        <button type="button" onclick="document.getElementById('modalExport').style.display='none'" 
                style="background:#eee;color:var(--text-main);border:none;border-radius:8px;padding:10px 18px;font-size:13px;font-weight:600;cursor:pointer">
          Batal
        </button>
        <button type="submit" 
                style="background:#0288d1;color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:800;cursor:pointer;box-shadow:0 2px 8px rgba(2,136,209,0.3);display:inline-flex;align-items:center;gap:6px">
          <iconify-icon icon="lucide:file-spreadsheet"></iconify-icon> Download Spreadsheet (CSV)
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function filterTidakMasuk(status) {
    document.querySelectorAll('.btn-tm-filter').forEach(b => {
        if (b.dataset.f === status) {
            b.style.background = '#0288d1';
            b.style.color = '#fff';
            b.style.borderColor = '#0288d1';
        } else {
            b.style.background = '#f8fafc';
            b.style.color = 'var(--text-main)';
            b.style.borderColor = 'var(--border)';
        }
    });

    const rows = document.querySelectorAll('.row-tm-item');
    rows.forEach(r => {
        if (status === 'semua' || r.dataset.status === status) {
            r.style.display = '';
        } else {
            r.style.display = 'none';
        }
    });
}

function filterTingkat(tingkat) {
    document.querySelectorAll('.btn-tingkat').forEach(b => {
        if (b.dataset.t === String(tingkat)) {
            b.style.background = '#0288d1';
            b.style.color = '#fff';
            b.style.borderColor = '#0288d1';
        } else {
            b.style.background = '#eef4ff';
            b.style.color = '#0b4d8c';
            b.style.borderColor = '#d0e2ff';
        }
    });

    const items = document.querySelectorAll('.card-kelas-item');
    items.forEach(it => {
        if (tingkat === 'semua' || it.dataset.tingkat === String(tingkat)) {
            it.style.display = 'block';
        } else {
            it.style.display = 'none';
        }
    });
}

function toggleCakupan() {
    const cakupan = document.querySelector('input[name="cakupan"]:checked').value;
    document.getElementById('wrapPilihKelas').style.display = cakupan === 'satu_kelas' ? 'block' : 'none';
    document.getElementById('wrapPilihTingkat').style.display = cakupan === 'satu_tingkat' ? 'block' : 'none';
}

function setPresetBulan(jmlBulan) {
    const now = new Date();
    const curYear = now.getFullYear();
    const curMonth = String(now.getMonth() + 1).padStart(2, '0');
    document.getElementById('inBulanAwal').value = `${curYear}-${curMonth}`;
    document.getElementById('inBulanAkhir').value = `${curYear}-${curMonth}`;
}

function setPresetSemester(sem) {
    const now = new Date();
    const curYear = now.getFullYear();
    if (sem === 1) {
        document.getElementById('inBulanAwal').value = `${curYear}-07`;
        document.getElementById('inBulanAkhir').value = `${curYear}-12`;
    } else {
        document.getElementById('inBulanAwal').value = `${curYear}-01`;
        document.getElementById('inBulanAkhir').value = `${curYear}-06`;
    }
}

function setPreset1Tahun() {
    const now = new Date();
    const curYear = now.getFullYear();
    // 1 Tahun Ajaran Penuh (Juli s/d Juni tahun berikutnya atau 12 bulan)
    document.getElementById('inBulanAwal').value = `${curYear}-01`;
    document.getElementById('inBulanAkhir').value = `${curYear}-12`;
}
</script>
@endsection
