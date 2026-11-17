@extends('layouts.internal')

@section('title', 'Kehadiran Saya')

@section('content')
@include('internal.portal-guru._tabs')

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px;border-radius:10px;margin-bottom:14px">{{ session('success') }}</div>
@endif
@if(isset($errors) && $errors->any())
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px;border-radius:10px;margin-bottom:14px">{{ $errors->first() }}</div>
@endif

@php
  $currCarbon = \Carbon\Carbon::createFromDate($tahun, $bulan, 1);
  $prevCarbon = $currCarbon->copy()->subMonth();
  $nextCarbon = $currCarbon->copy()->addMonth();
  $tahunSekarang = now()->year;
  $tglHariIniStr = now()->format('Y-m-d');
  $tglAwalBulan = $currCarbon->copy()->startOfMonth();
  $offset = $tglAwalBulan->dayOfWeekIso - 1; // Senin = 0
  $jumlahHari = $currCarbon->daysInMonth;
  $warnaStatus = [
      'Hadir' => '#e8f8f0',
      'Izin'  => '#fef3e2',
      'Sakit' => '#e6f1fb',
      'Alpa'  => '#fde8e8',
  ];
@endphp

<div class="page-header" style="margin-bottom:16px">
  <div class="ph-row" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
    <div>
      <h1 style="display:flex;align-items:center;gap:8px">
        <span>📅</span> Kehadiran Guru & Kalender Rekap
      </h1>
      <p style="margin:2px 0 0">
        {{ $guru->nama_lengkap }} ({{ $guru->jabatan }}) &bull; Rekap bulan <strong>{{ $currCarbon->translatedFormat('F Y') }}</strong> (Aktif 2000 &mdash; {{ $tahunSekarang }})
      </p>
    </div>

    @if($isAdminOrKepsek && $daftarGuru->count() > 1)
      <form method="GET" action="{{ route('portal.guru.kehadiran') }}" style="display:flex;align-items:center;gap:8px">
        <input type="hidden" name="bulan" value="{{ $bulan }}">
        <input type="hidden" name="tahun" value="{{ $tahun }}">
        <label style="font-size:12px;font-weight:700;color:var(--text-muted)">Pilih Guru:</label>
        <select name="guru_id" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:6px 12px;font-size:12px;font-weight:600;background:#fff">
          @foreach($daftarGuru as $g)
            <option value="{{ $g->id }}" {{ $guru->id == $g->id ? 'selected' : '' }}>{{ $g->nama_lengkap }}</option>
          @endforeach
        </select>
      </form>
    @endif
  </div>
</div>

<div style="display:grid;grid-template-columns:1.05fr 1.35fr;gap:18px;align-items:start">
  
  {{-- ==================== KOLOM KIRI: PRESENSI HARI INI & FORM EDIT TANGGAL ==================== --}}
  <div style="display:flex;flex-direction:column;gap:16px">
    
    {{-- KOTAK GPS PRESENSI MANDIRI (HARI INI) --}}
    <div class="card" style="border-radius:12px">
      @if($absenHariIni)
        <div style="text-align:center;padding:12px">
          <div style="font-size:30px;margin-bottom:6px">✅</div>
          <div style="font-weight:800;font-size:14px;color:var(--text-main)">Tercatat Hadir Hari Ini</div>
          <small style="color:var(--text-muted)">
            Status: <strong>{{ $absenHariIni->status }}</strong> &bull; Jam: {{ $absenHariIni->jam_masuk ? \Carbon\Carbon::parse($absenHariIni->jam_masuk)->format('H:i') : '-' }} &bull; {{ $absenHariIni->jarak_meter !== null ? $absenHariIni->jarak_meter.'m dari sekolah' : 'GPS valid' }}
          </small>
        </div>
      @else
        <div style="text-align:center;padding:10px">
          <button id="btnAbsen" onclick="mulaiAbsen()" 
                  style="background:var(--primary-deep);color:#fff;border:none;border-radius:8px;padding:11px 24px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;box-shadow:0 2px 6px rgba(2,136,209,0.3)">
            <span>📍</span> Presensi Sekarang (GPS Hari Ini)
          </button>
          <div id="statusAbsen" style="margin-top:8px;font-size:12px"></div>
        </div>
      @endif
    </div>

    {{-- KOTAK EDIT / LAPOR KEHADIRAN BERDASARKAN TANGGAL DIPILIH DI KALENDER --}}
    <div class="card" style="border-radius:12px">
      <div style="background:#f0f7ff;border:1px solid #cce3ff;border-radius:10px;padding:12px 14px;margin-bottom:16px">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px">
          <span style="font-size:11px;font-weight:800;color:#0b4d8c;text-transform:uppercase;letter-spacing:0.5px">📅 Tanggal Kalender Dipilih</span>
          <span id="badgeStatusTerpilih" class="pill" style="font-size:11px;background:#f1f1f1;color:var(--text-muted)">
            {{ $absenHariIni ? $absenHariIni->status : 'Belum Ada Presensi' }}
          </span>
        </div>
        <div id="lblTanggalTerpilihText" style="font-size:15px;font-weight:800;color:var(--text-main);margin-bottom:4px">
          {{ now()->translatedFormat('l, d F Y') }}
        </div>
        <div id="infoStatusTerpilih" style="font-size:11px;color:var(--text-muted)">
          @if($absenHariIni)
            <strong>Tercatat:</strong> {{ $absenHariIni->status }} ({{ $absenHariIni->jam_masuk ? \Carbon\Carbon::parse($absenHariIni->jam_masuk)->format('H:i') : '-' }}). Klik tanggal lain di kalender (tahun 2000 s/d sekarang) untuk melihat atau mengedit.
          @else
            Belum ada catatan presensi pada tanggal ini. Klik tanggal mana pun di kalender sebelah kanan untuk memilih & mengedit.
          @endif
        </div>
      </div>

      {{-- JIKA ADMIN / KEPALA SEKOLAH: FORM KONTROL PRESENSI CEPAT (SET STATUS MANUAL) --}}
      @if($isAdminOrKepsek)
        <div style="border-bottom:1px dashed #d0d7de;padding-bottom:16px;margin-bottom:16px">
          <div style="display:flex;align-items:center;gap:6px;margin-bottom:8px">
            <span style="font-size:14px">⚡</span>
            <h4 style="margin:0;font-size:13px;font-weight:800;color:var(--primary-deep)">Edit Status Langsung (Akses Admin)</h4>
          </div>
          <p style="font-size:11px;color:var(--text-muted);margin:0 0 10px">
            Ubah status kehadiran guru ini untuk tanggal terpilih secara langsung (tersimpan di rekap).
          </p>

          <form method="POST" action="{{ route('portal.presensi-guru.manual') }}" style="display:flex;flex-direction:column;gap:10px">
            @csrf
            <input type="hidden" name="guru_id" value="{{ $guru->id }}">
            <input type="hidden" name="tanggal" id="inputTglAdmin" value="{{ now()->format('Y-m-d') }}">

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
              <div>
                <label style="font-size:11px;font-weight:700;display:block;margin-bottom:4px">Status Kehadiran</label>
                <select name="status" id="selAdminStatus" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px;font-weight:600">
                  <option value="Hadir">Hadir</option>
                  <option value="Izin">Izin</option>
                  <option value="Sakit">Sakit</option>
                  <option value="Alpa">Alpa</option>
                </select>
              </div>
              <div>
                <label style="font-size:11px;font-weight:700;display:block;margin-bottom:4px">Keterangan (Opsional)</label>
                <input type="text" name="keterangan" id="inputAdminKet" placeholder="Catatan admin..."
                       style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px">
              </div>
            </div>

            <button type="submit" style="background:#0288d1;color:#fff;border:none;border-radius:8px;padding:9px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:6px">
              <span>💾</span> Simpan Perubahan Presensi (Admin)
            </button>
          </form>
        </div>
      @endif

      {{-- FORM PERMOHONAN / PENGURUSAN IZIN (GURU & ADMIN BISA AKSES) --}}
      <div>
        <div class="card-header" style="padding:0 0 10px;margin-bottom:12px;border-bottom:1px solid var(--border)">
          <h3 style="font-size:14px;font-weight:800;margin:0">🚫 Form Izin / Lapor Ketidakhadiran</h3>
        </div>

        <form method="POST" action="{{ route('portal.izin-guru.store') }}" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="dari_kehadiran" value="1">
          
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px">
            <div>
              <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px">Tanggal Mulai *</label>
              <input type="date" name="tgl_mulai" id="inputTglMulai" value="{{ now()->format('Y-m-d') }}" 
                     min="2000-01-01" max="{{ now()->format('Y-m-d') }}" required 
                     onchange="syncTanggalManual(this.value)"
                     style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px;font-weight:600">
            </div>
            <div>
              <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px">Tanggal Selesai *</label>
              <input type="date" name="tgl_selesai" id="inputTglSelesai" value="{{ now()->format('Y-m-d') }}" 
                     min="2000-01-01" max="{{ now()->format('Y-m-d') }}" required
                     style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px;font-weight:600">
            </div>
          </div>

          <div style="margin-bottom:12px">
            <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px">Jenis Alasan *</label>
            <select name="jenis_izin" id="inputJenisIzin" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-size:12px">
              <option value="Sakit">Sakit</option>
              <option value="Izin Pribadi">Izin Pribadi</option>
              <option value="Cuti">Cuti</option>
              <option value="Dinas Luar">Dinas Luar</option>
              <option value="Lainnya">Lainnya</option>
            </select>
          </div>

          <div style="margin-bottom:12px">
            <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px">Keterangan / Alasan Lengkap *</label>
            <textarea name="alasan" id="inputAlasan" rows="2" required placeholder="Tuliskan alasan / keterangan lengkap..." 
                      style="width:100%;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font-family:inherit;font-size:12px"></textarea>
          </div>

          <label for="fileIzinHariIni" style="display:block;border:2px dashed var(--border);border-radius:8px;padding:12px;text-align:center;cursor:pointer;margin-bottom:14px;background:#fafbfc">
            <div style="font-size:12px;font-weight:600">📎 Upload Surat / Bukti (Opsional)</div>
            <small style="color:var(--text-muted)">PDF, JPG, PNG &mdash; Maks. 3MB</small>
          </label>
          <input type="file" name="file_pendukung" id="fileIzinHariIni" accept=".pdf,.jpg,.jpeg,.png" style="display:none">

          <button type="submit" style="width:100%;background:#27ae60;color:#fff;border:none;border-radius:8px;padding:10px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:6px">
            <span>✅</span> Kirim Permohonan / Laporan
          </button>
        </form>
      </div>

    </div>

  </div>

  {{-- ==================== KOLOM KANAN: KALENDER BULANAN INTERAKTIF (2000 - SEKARANG) ==================== --}}
  <div class="card" style="border-radius:12px">
    
    {{-- HEADER NAVIGASI KALENDER & FILTER BULAN/TAHUN --}}
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:14px;padding-bottom:12px;border-bottom:1px solid var(--border)">
      <div>
        <h3 style="margin:0 0 2px;font-size:15px;font-weight:800;color:var(--text-main);display:flex;align-items:center;gap:6px">
          <span>📅</span> {{ $currCarbon->translatedFormat('F Y') }}
        </h3>
        <p style="margin:0;font-size:11px;color:var(--text-muted)">
          Pilih bulan & tahun (2000 &mdash; {{ $tahunSekarang }}), klik tanggal untuk mengedit.
        </p>
      </div>

      {{-- FORM PEMILIH BULAN & TAHUN (2000 - SEKARANG) --}}
      <form method="GET" action="{{ route('portal.guru.kehadiran') }}" id="formFilterBulanTahun" style="display:flex;align-items:center;gap:6px;flex-wrap:wrap">
        @if($isAdminOrKepsek && $guru)
          <input type="hidden" name="guru_id" value="{{ $guru->id }}">
        @endif

        {{-- TOMBOL BULAN SEBELUMNYA --}}
        @if($prevCarbon->year >= 2000)
          <a href="{{ route('portal.guru.kehadiran', array_merge(request()->query(), ['bulan' => $prevCarbon->month, 'tahun' => $prevCarbon->year])) }}" 
             style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid var(--border);background:#fff;color:var(--text-main);text-decoration:none;font-size:11px;font-weight:bold"
             title="Bulan Sebelumnya ({{ $prevCarbon->translatedFormat('F Y') }})">◀</a>
        @else
          <span style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid #eee;background:#fafafa;color:#ccc;font-size:11px">◀</span>
        @endif

        {{-- DROPDOWN BULAN --}}
        <select name="bulan" onchange="document.getElementById('formFilterBulanTahun').submit()" 
                style="border:1px solid var(--border);border-radius:6px;padding:5px 8px;font-size:12px;font-weight:700;background:#fff;cursor:pointer">
          @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $idx => $namaBln)
            <option value="{{ $idx + 1 }}" {{ $bulan == ($idx + 1) ? 'selected' : '' }}>{{ $namaBln }}</option>
          @endforeach
        </select>

        {{-- DROPDOWN TAHUN (2000 S/D SEKARANG) --}}
        <select name="tahun" onchange="document.getElementById('formFilterBulanTahun').submit()" 
                style="border:1px solid var(--border);border-radius:6px;padding:5px 8px;font-size:12px;font-weight:700;background:#fff;cursor:pointer">
          @for($th = $tahunSekarang; $th >= 2000; $th--)
            <option value="{{ $th }}" {{ $tahun == $th ? 'selected' : '' }}>{{ $th }}</option>
          @endfor
        </select>

        {{-- TOMBOL BULAN BERIKUTNYA --}}
        @if($nextCarbon->startOfMonth()->lte(now()->endOfMonth()))
          <a href="{{ route('portal.guru.kehadiran', array_merge(request()->query(), ['bulan' => $nextCarbon->month, 'tahun' => $nextCarbon->year])) }}" 
             style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid var(--border);background:#fff;color:var(--text-main);text-decoration:none;font-size:11px;font-weight:bold"
             title="Bulan Berikutnya ({{ $nextCarbon->translatedFormat('F Y') }})">▶</a>
        @else
          <span style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;border:1px solid #eee;background:#fafafa;color:#ccc;font-size:11px">▶</span>
        @endif

        {{-- TOMBOL CEPAT KEMBALI KE BULAN INI --}}
        @if($bulan != now()->month || $tahun != $tahunSekarang)
          <a href="{{ route('portal.guru.kehadiran', $isAdminOrKepsek && $guru ? ['guru_id' => $guru->id] : []) }}" 
             style="font-size:11px;font-weight:700;padding:5px 9px;background:#eef6fc;color:var(--primary-deep);border-radius:6px;text-decoration:none;border:1px solid #b9ddf5">
            ↺ Bulan Ini
          </a>
        @endif
      </form>
    </div>

    {{-- REKAP KARTU ANGKA --}}
    <div style="display:flex;gap:8px;margin-bottom:14px">
      <div style="flex:1;background:#e8f8f0;border:1px solid #c6f6d5;border-radius:8px;padding:8px;text-align:center">
        <div style="font-size:18px;font-weight:800;color:#1a7a4a">{{ $rekap['hadir'] }}</div>
        <small style="font-size:11px;font-weight:600;color:#1a7a4a">Hadir</small>
      </div>
      <div style="flex:1;background:#fef3e2;border:1px solid #feebc8;border-radius:8px;padding:8px;text-align:center">
        <div style="font-size:18px;font-weight:800;color:#8a5a00">{{ $rekap['izin'] }}</div>
        <small style="font-size:11px;font-weight:600;color:#8a5a00">Izin</small>
      </div>
      <div style="flex:1;background:#e6f1fb;border:1px solid #bee3f8;border-radius:8px;padding:8px;text-align:center">
        <div style="font-size:18px;font-weight:800;color:#1a5276">{{ $rekap['sakit'] }}</div>
        <small style="font-size:11px;font-weight:600;color:#1a5276">Sakit</small>
      </div>
      <div style="flex:1;background:#fde8e8;border:1px solid #fed7d7;border-radius:8px;padding:8px;text-align:center">
        <div style="font-size:18px;font-weight:800;color:#8a1a1a">{{ $rekap['alpa'] }}</div>
        <small style="font-size:11px;font-weight:600;color:#8a1a1a">Alpa</small>
      </div>
    </div>

    {{-- GRID KALENDER MINGGUAN (7 KOLOM) --}}
    <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px;font-size:11px;text-align:center;font-weight:700;color:var(--text-muted);margin-bottom:8px">
      @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $hari)
        <div style="padding:4px 0">{{ $hari }}</div>
      @endforeach
    </div>

    <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px" id="gridKalender">
      {{-- SLOT KOSONG AWAL BULAN --}}
      @for($i = 0; $i < $offset; $i++)
        <div style="aspect-ratio:1;background:#fafbfc;border:1px dashed #edf2f7;border-radius:8px"></div>
      @endfor

      {{-- CELL TANGGAL KALENDER --}}
      @for($tgl = 1; $tgl <= $jumlahHari; $tgl++)
        @php
          $tglStr = sprintf('%04d-%02d-%02d', $tahun, $bulan, $tgl);
          $data = $kehadiranBulan->get($tglStr);
          $isToday = $tglStr === $tglHariIniStr;
          $st = $data ? $data->status : '';
          $ket = $data ? ($data->keterangan ?? '') : '';
          $jam = ($data && $data->jam_masuk) ? \Carbon\Carbon::parse($data->jam_masuk)->format('H:i') : '';
          $badgeColor = [
              'Hadir' => ['bg' => '#1a7a4a', 'lbl' => '✓ Hadir'],
              'Izin'  => ['bg' => '#8a5a00', 'lbl' => '⚠️ Izin'],
              'Sakit' => ['bg' => '#1a5276', 'lbl' => '🏥 Sakit'],
              'Alpa'  => ['bg' => '#8a1a1a', 'lbl' => '✕ Alpa'],
          ];
        @endphp

        <div class="cal-day-cell" id="cal-day-{{ $tglStr }}" 
             data-tgl="{{ $tglStr }}"
             data-status="{{ $st }}"
             data-keterangan="{{ $ket }}"
             data-jam="{{ $jam }}"
             onclick="pilihTanggal('{{ $tglStr }}', '{{ $st }}', '{{ addslashes($ket) }}', '{{ $jam }}')"
             title="{{ $tglStr }}: {{ $st ?: 'Belum ada presensi' }}{{ $jam ? ' (' . $jam . ')' : '' }}{{ $ket ? ' - ' . $ket : '' }} (Klik untuk edit/pilih)"
             style="aspect-ratio:1;display:flex;flex-direction:column;align-items:center;justify-content:center;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;position:relative;transition:all 0.15s ease;user-select:none;
                    background:{{ $data ? $warnaStatus[$data->status] ?? '#f5f5f5' : '#fcfcfc' }};
                    color:{{ $data ? '#1a202c' : 'var(--text-muted)' }};
                    border:{{ $isToday ? '2px solid var(--primary-deep)' : '1px solid #e2e8f0' }}">
          
          <span style="font-size:{{ $isToday ? '13px' : '12px' }};font-weight:{{ $isToday ? '800' : '700' }};color:{{ $isToday ? 'var(--primary-deep)' : 'inherit' }}">
            {{ $tgl }}
          </span>

          @if($st)
            <span style="font-size:8px;font-weight:800;margin-top:2px;padding:1px 3px;border-radius:3px;background:{{ $badgeColor[$st]['bg'] ?? '#555' }};color:#fff;line-height:1">
              {{ $st === 'Hadir' ? '✓' : substr($st, 0, 1) }}
            </span>
          @elseif($isToday)
            <span style="font-size:8px;font-weight:700;color:var(--primary-deep);margin-top:2px">Hari Ini</span>
          @endif
        </div>
      @endfor
    </div>

    {{-- KETERANGAN WARNA / LEGENDA --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-top:14px;padding-top:10px;border-top:1px solid #edf2f7;font-size:11px;color:var(--text-muted);flex-wrap:wrap;gap:8px">
      <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
        <span style="display:inline-flex;align-items:center;gap:4px">
          <span style="width:10px;height:10px;background:#e8f8f0;border:1px solid #a3d9b8;border-radius:3px"></span> Hadir
        </span>
        <span style="display:inline-flex;align-items:center;gap:4px">
          <span style="width:10px;height:10px;background:#fef3e2;border:1px solid #fbd38d;border-radius:3px"></span> Izin
        </span>
        <span style="display:inline-flex;align-items:center;gap:4px">
          <span style="width:10px;height:10px;background:#e6f1fb;border:1px solid #bee3f8;border-radius:3px"></span> Sakit
        </span>
        <span style="display:inline-flex;align-items:center;gap:4px">
          <span style="width:10px;height:10px;background:#fde8e8;border:1px solid #feb2b2;border-radius:3px"></span> Alpa
        </span>
      </div>
      <span style="font-style:italic">💡 Klik tanggal di atas untuk mengedit / lapor kehadiran</span>
    </div>

  </div>

</div>

<style>
.cal-day-cell:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(0,0,0,0.08);
  border-color: #0288d1 !important;
}
.cal-day-cell.selected {
  outline: 3px solid #0288d1 !important;
  box-shadow: 0 0 10px rgba(2,136,209,0.35) !important;
}
</style>

<script>
function pilihTanggal(tglStr, status, keterangan, jam) {
    // Reset active border on all cells
    document.querySelectorAll('.cal-day-cell').forEach(el => {
        el.classList.remove('selected');
    });

    // Highlight selected cell
    const cell = document.getElementById('cal-day-' + tglStr);
    if (cell) {
        cell.classList.add('selected');
    }

    // Sync input dates on forms
    const inTglMulai = document.getElementById('inputTglMulai');
    if (inTglMulai) inTglMulai.value = tglStr;
    const inTglSelesai = document.getElementById('inputTglSelesai');
    if (inTglSelesai) inTglSelesai.value = tglStr;
    const inTglAdmin = document.getElementById('inputTglAdmin');
    if (inTglAdmin) inTglAdmin.value = tglStr;

    // Format human-readable date
    const parts = tglStr.split('-');
    const dt = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const dateFormatted = dt.toLocaleDateString('id-ID', options);
    
    document.getElementById('lblTanggalTerpilihText').innerText = dateFormatted;

    const badge = document.getElementById('badgeStatusTerpilih');
    const info = document.getElementById('infoStatusTerpilih');

    if (status) {
        badge.innerText = status + (jam ? ' (' + jam + ')' : '');
        const colors = {
            'Hadir': { bg: '#e8f8f0', c: '#1a7a4a' },
            'Izin':  { bg: '#fef3e2', c: '#8a5a00' },
            'Sakit': { bg: '#e6f1fb', c: '#1a5276' },
            'Alpa':  { bg: '#fde8e8', c: '#8a1a1a' }
        };
        const stCol = colors[status] || { bg: '#f1f1f1', c: '#333' };
        badge.style.background = stCol.bg;
        badge.style.color = stCol.c;
        info.innerHTML = `<strong>Tercatat:</strong> ${status}${jam ? ' pukul ' + jam : ''}${keterangan ? ' &bull; ' + keterangan : ''}. Anda dapat mengedit / memperbarui status tanggal ini.`;
        
        // Sync status select if admin form is visible
        const selAdminStatus = document.getElementById('selAdminStatus');
        if (selAdminStatus) {
            selAdminStatus.value = status;
        }
        const inAdminKet = document.getElementById('inputAdminKet');
        if (inAdminKet && keterangan) {
            inAdminKet.value = keterangan;
        }

        // Sync izin select if it matches
        const inputJenisIzin = document.getElementById('inputJenisIzin');
        if (inputJenisIzin && (status === 'Sakit' || status === 'Izin')) {
            inputJenisIzin.value = status === 'Sakit' ? 'Sakit' : 'Izin Pribadi';
        }
    } else {
        badge.innerText = 'Belum Ada Presensi';
        badge.style.background = '#f1f1f1';
        badge.style.color = 'var(--text-muted)';
        info.innerText = 'Belum ada catatan presensi pada tanggal ini. Isi form di bawah untuk mencatat atau melaporkan kehadiran.';
    }
}

function syncTanggalManual(tglStr) {
    if (!tglStr) return;
    const cell = document.getElementById('cal-day-' + tglStr);
    if (cell) {
        const st = cell.getAttribute('data-status') || '';
        const ket = cell.getAttribute('data-keterangan') || '';
        const jam = cell.getAttribute('data-jam') || '';
        pilihTanggal(tglStr, st, ket, jam);
    } else {
        // Date is in a different month
        const parts = tglStr.split('-');
        const inTglSelesai = document.getElementById('inputTglSelesai');
        if (inTglSelesai) inTglSelesai.value = tglStr;
        const inTglAdmin = document.getElementById('inputTglAdmin');
        if (inTglAdmin) inTglAdmin.value = tglStr;

        const dt = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('lblTanggalTerpilihText').innerText = dt.toLocaleDateString('id-ID', options);
        document.getElementById('badgeStatusTerpilih').innerText = 'Tanggal di luar bulan aktif';
        document.getElementById('badgeStatusTerpilih').style.background = '#fef3e2';
        document.getElementById('badgeStatusTerpilih').style.color = '#8a5a00';
        document.getElementById('infoStatusTerpilih').innerHTML = `Tanggal ini berada di luar kalender bulan aktif. <a href="?bulan=${parseInt(parts[1])}&tahun=${parts[0]}" style="color:var(--primary-deep);font-weight:700;text-decoration:underline">Buka kalender ${parts[1]}/${parts[0]}</a>`;
    }
}

function mulaiAbsen() {
    const btn = document.getElementById('btnAbsen');
    const status = document.getElementById('statusAbsen');
    btn.disabled = true;
    status.innerHTML = '📡 Mengambil lokasi GPS...';

    navigator.geolocation.getCurrentPosition(function (pos) {
        fetch('{{ route("portal.presensi-guru.absen") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify({ latitude: pos.coords.latitude, longitude: pos.coords.longitude }),
        })
        .then(r => r.json().then(data => ({ ok: r.ok, data })))
        .then(({ ok, data }) => {
            if (ok && data.sukses) {
                status.innerHTML = '<span style="color:#1a7a4a">✅ ' + data.pesan + '</span>';
                setTimeout(() => location.reload(), 1000);
            } else {
                status.innerHTML = '<span style="color:var(--danger)">❌ ' + data.pesan + '</span>';
                btn.disabled = false;
            }
        });
    }, function () {
        status.innerHTML = '<span style="color:var(--danger)">Gagal ambil lokasi. Aktifkan GPS/izin lokasi browser.</span>';
        btn.disabled = false;
    }, { enableHighAccuracy: true, timeout: 10000 });
}

// Initial selection of today on page load
document.addEventListener('DOMContentLoaded', function () {
    const todayStr = '{{ $tglHariIniStr }}';
    const cellToday = document.getElementById('cal-day-' + todayStr);
    if (cellToday) {
        cellToday.classList.add('selected');
    }
});
</script>
@endsection
