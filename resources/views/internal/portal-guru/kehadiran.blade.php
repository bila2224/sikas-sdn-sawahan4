@extends('layouts.internal')

@section('title', 'Kehadiran & Laporan Izin Guru')

@section('content')
<div class="flex flex-col w-full gap-6">

  @include('internal.portal-guru._tabs')

  @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-3">
      <span class="material-symbols-outlined text-emerald-600">check_circle</span>
      <div>{{ session('success') }}</div>
    </div>
  @endif
  @if(isset($errors) && $errors->any())
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold flex items-center gap-3">
      <span class="material-symbols-outlined text-rose-600">error</span>
      <div>{{ $errors->first() }}</div>
    </div>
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

  <!-- Header & Pemilihan Guru (Bagi Admin/Kepsek) -->
  <div class="p-6 rounded-3xl bg-white border border-[#b9ddf5]/70 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h1 class="text-xl sm:text-2xl font-extrabold text-slate-800 flex items-center gap-2">
        <span class="material-symbols-outlined text-[#0288d1]">calendar_month</span>
        Kehadiran Guru & Kalender Rekap
      </h1>
      <p class="text-xs sm:text-sm text-slate-500 mt-1">
        {{ $guru->nama_lengkap }} ({{ $guru->jabatan }}) &bull; Rekap bulan <strong>{{ $currCarbon->translatedFormat('F Y') }}</strong> (Aktif 2000 &mdash; {{ $tahunSekarang }})
      </p>
    </div>

    @if($isAdminOrKepsek && $daftarGuru->count() > 1)
      <form method="GET" action="{{ route('portal.guru.kehadiran') }}" class="flex items-center gap-2 shrink-0">
        <input type="hidden" name="bulan" value="{{ $bulan }}">
        <input type="hidden" name="tahun" value="{{ $tahun }}">
        <label class="text-xs font-bold text-slate-600 whitespace-nowrap">Pilih Guru:</label>
        <select name="guru_id" onchange="this.form.submit()" class="text-xs font-semibold px-3 py-2 rounded-xl border border-slate-200 bg-white">
          @foreach($daftarGuru as $g)
            <option value="{{ $g->id }}" {{ $guru->id == $g->id ? 'selected' : '' }}>{{ $g->nama_lengkap }}</option>
          @endforeach
        </select>
      </form>
    @endif
  </div>

  <!-- ==================== BAGIAN ATAS: GRID KONTROL & KALENDER KOMPAK ==================== -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    
    <!-- KOLOM KIRI (5 Kolom): Presensi GPS & Form Tanggal Terpilih -->
    <div class="lg:col-span-5 flex flex-col gap-5">
      
      <!-- Presensi Mandiri GPS Hari Ini -->
      <div class="p-6 rounded-3xl bg-white border border-[#b9ddf5]/70 shadow-xs">
        @if($absenHariIni)
          <div class="text-center p-3 flex flex-col items-center gap-1.5">
            <div class="w-10 h-10 rounded-full bg-emerald-500 text-white flex items-center justify-center">
              <span class="material-symbols-outlined text-xl">done</span>
            </div>
            <div class="font-extrabold text-sm text-slate-800">Tercatat Hadir Hari Ini</div>
            <div class="text-xs text-slate-500">
              Jam: <strong>{{ $absenHariIni->jam_masuk ? \Carbon\Carbon::parse($absenHariIni->jam_masuk)->format('H:i') : '-' }} WIB</strong> &bull; {{ $absenHariIni->jarak_meter !== null ? $absenHariIni->jarak_meter.'m dari sekolah' : 'GPS valid' }}
            </div>
          </div>
        @else
          <div class="text-center">
            <button id="btnAbsen" onclick="mulaiAbsen()" 
                    class="w-full py-3 px-4 rounded-2xl bg-[#16a34a] hover:bg-[#2e7d32] active:scale-[0.98] text-white font-bold text-xs sm:text-sm shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
              <span class="material-symbols-outlined text-lg">location_on</span>
              <span>Presensi Sekarang (GPS Hari Ini)</span>
            </button>
            <div id="statusAbsen" class="mt-2 text-xs font-semibold"></div>
          </div>
        @endif
      </div>

      <!-- Detail Tanggal Kalender Dipilih & Form Izin / Edit -->
      <div class="p-6 rounded-3xl bg-white border border-[#b9ddf5]/70 shadow-xs">
        <div class="p-3.5 rounded-2xl bg-sky-50/70 border border-sky-100 mb-4">
          <div class="flex items-center justify-between mb-1">
            <span class="text-[10px] font-bold text-[#0288d1] uppercase tracking-wider">Tanggal Kalender Dipilih</span>
            <span id="badgeStatusTerpilih" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white text-slate-600 border border-slate-200">
              {{ $absenHariIni ? $absenHariIni->status : 'Belum Ada Presensi' }}
            </span>
          </div>
          <div id="lblTanggalTerpilihText" class="text-sm font-extrabold text-slate-800">
            {{ now()->translatedFormat('l, d F Y') }}
          </div>
          <div id="infoStatusTerpilih" class="text-[11px] text-slate-500 mt-1">
            Klik tanggal di kalender kanan untuk memilih & mengedit.
          </div>
        </div>

        {{-- Form Edit Status Langsung (Akses Admin / Kepsek) --}}
        @if($isAdminOrKepsek)
          <div class="pb-4 mb-4 border-b border-dashed border-slate-200">
            <div class="text-xs font-bold text-[#0288d1] mb-2 flex items-center gap-1.5">
              <span class="material-symbols-outlined text-sm">bolt</span>
              <span>Edit Status Langsung (Akses Admin)</span>
            </div>
            <form method="POST" action="{{ route('portal.presensi-guru.manual') }}" class="space-y-2.5">
              @csrf
              <input type="hidden" name="guru_id" value="{{ $guru->id }}">
              <input type="hidden" name="tanggal" id="inputTglAdmin" value="{{ now()->format('Y-m-d') }}">

              <div class="grid grid-cols-2 gap-2">
                <div>
                  <label class="block text-[11px] font-bold text-slate-600 mb-1">Status</label>
                  <select name="status" id="selAdminStatus" class="w-full text-xs font-bold px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white">
                    <option value="Hadir">Hadir</option>
                    <option value="Izin">Izin</option>
                    <option value="Sakit">Sakit</option>
                    <option value="Alpa">Alpa</option>
                  </select>
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-slate-600 mb-1">Catatan</label>
                  <input type="text" name="keterangan" id="inputAdminKet" placeholder="Catatan..." class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white">
                </div>
              </div>
              <button type="submit" class="w-full py-2 rounded-xl bg-[#0288d1] hover:bg-[#0077b6] text-white font-bold text-xs shadow-xs transition-colors">
                Simpan Perubahan Presensi (Admin)
              </button>
            </form>
          </div>
        @endif

        {{-- Form Permohonan Izin --}}
        <div>
          <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">Form Izin / Lapor Ketidakhadiran</h4>
          <form method="POST" action="{{ route('portal.izin-guru.store') }}" enctype="multipart/form-data" class="space-y-2.5">
            @csrf
            <input type="hidden" name="dari_kehadiran" value="1">
            <div class="grid grid-cols-2 gap-2">
              <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Mulai *</label>
                <input type="date" name="tgl_mulai" id="inputTglMulai" value="{{ now()->format('Y-m-d') }}" min="2000-01-01" max="{{ now()->format('Y-m-d') }}" required onchange="syncTanggalManual(this.value)" class="w-full text-xs font-bold px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Selesai *</label>
                <input type="date" name="tgl_selesai" id="inputTglSelesai" value="{{ now()->format('Y-m-d') }}" min="2000-01-01" max="{{ now()->format('Y-m-d') }}" required class="w-full text-xs font-bold px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white">
              </div>
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">Alasan *</label>
              <select name="jenis_izin" id="inputJenisIzin" required class="w-full text-xs font-bold px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white">
                <option value="Sakit">Sakit</option>
                <option value="Izin Pribadi">Izin Pribadi</option>
                <option value="Cuti">Cuti</option>
                <option value="Dinas Luar">Dinas Luar</option>
                <option value="Lainnya">Lainnya</option>
              </select>
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">Keterangan *</label>
              <textarea name="alasan" id="inputAlasan" rows="2" required placeholder="Tuliskan alasan lengkap..." class="w-full text-xs px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white"></textarea>
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">Lampiran (Opsional)</label>
              <input type="file" name="file_pendukung" id="fileIzinHariIni" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-sky-50 file:text-[#0288d1]">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs shadow-xs transition-colors">
              Kirim Permohonan / Laporan
            </button>
          </form>
        </div>

      </div>

    </div>

    <!-- KOLOM KANAN (7 Kolom): KALENDER TERKONTROL (TIDAK RAKSASA) -->
    <div class="lg:col-span-7 p-6 rounded-3xl bg-white border border-[#b9ddf5]/70 shadow-xs">
      
      <!-- Navigasi Bulan & Tahun -->
      <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3 gap-2 flex-wrap">
        <div>
          <h3 class="text-base font-extrabold text-slate-800 flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[#0288d1] text-lg">event</span>
            <span>{{ $currCarbon->translatedFormat('F Y') }}</span>
          </h3>
          <p class="text-[11px] text-slate-400">Klik tanggal untuk memilih & mengedit di sebelah kiri.</p>
        </div>

        <form method="GET" action="{{ route('portal.guru.kehadiran') }}" id="formFilterBulanTahun" class="flex items-center gap-1.5">
          @if($isAdminOrKepsek && $guru)
            <input type="hidden" name="guru_id" value="{{ $guru->id }}">
          @endif

          @if($prevCarbon->year >= 2000)
            <a href="{{ route('portal.guru.kehadiran', array_merge(request()->query(), ['bulan' => $prevCarbon->month, 'tahun' => $prevCarbon->year])) }}" 
               class="w-7 h-7 rounded-lg border border-slate-200 bg-white flex items-center justify-center text-xs font-bold text-slate-600 hover:bg-slate-50"><iconify-icon icon="lucide:chevron-left"></iconify-icon></a>
          @else
            <span class="w-7 h-7 rounded-lg border border-slate-100 bg-slate-50 flex items-center justify-center text-xs text-slate-300"><iconify-icon icon="lucide:chevron-left"></iconify-icon></span>
          @endif

          <select name="bulan" onchange="document.getElementById('formFilterBulanTahun').submit()" class="text-xs font-bold px-2 py-1 rounded-xl border border-slate-200 bg-white">
            @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $idx => $namaBln)
              <option value="{{ $idx + 1 }}" {{ $bulan == ($idx + 1) ? 'selected' : '' }}>{{ $namaBln }}</option>
            @endforeach
          </select>

          <select name="tahun" onchange="document.getElementById('formFilterBulanTahun').submit()" class="text-xs font-bold px-2 py-1 rounded-xl border border-slate-200 bg-white">
            @for($th = $tahunSekarang; $th >= 2000; $th--)
              <option value="{{ $th }}" {{ $tahun == $th ? 'selected' : '' }}>{{ $th }}</option>
            @endfor
          </select>

          @if($nextCarbon->startOfMonth()->lte(now()->endOfMonth()))
            <a href="{{ route('portal.guru.kehadiran', array_merge(request()->query(), ['bulan' => $nextCarbon->month, 'tahun' => $nextCarbon->year])) }}" 
               class="w-7 h-7 rounded-lg border border-slate-200 bg-white flex items-center justify-center text-xs font-bold text-slate-600 hover:bg-slate-50"><iconify-icon icon="lucide:chevron-right"></iconify-icon></a>
          @else
            <span class="w-7 h-7 rounded-lg border border-slate-100 bg-slate-50 flex items-center justify-center text-xs text-slate-300"><iconify-icon icon="lucide:chevron-right"></iconify-icon></span>
          @endif
        </form>
      </div>

      <!-- Chip Angka Rekap -->
      <div class="grid grid-cols-4 gap-2 mb-3">
        <div class="p-2 rounded-xl bg-emerald-50 text-center border border-emerald-100">
          <div class="text-base font-extrabold text-emerald-700 leading-tight">{{ $rekap['hadir'] }}</div>
          <div class="text-[10px] font-bold text-emerald-600">Hadir</div>
        </div>
        <div class="p-2 rounded-xl bg-amber-50 text-center border border-amber-100">
          <div class="text-base font-extrabold text-amber-700 leading-tight">{{ $rekap['izin'] }}</div>
          <div class="text-[10px] font-bold text-amber-600">Izin</div>
        </div>
        <div class="p-2 rounded-xl bg-sky-50 text-center border border-sky-100">
          <div class="text-base font-extrabold text-[#0288d1] leading-tight">{{ $rekap['sakit'] }}</div>
          <div class="text-[10px] font-bold text-sky-600">Sakit</div>
        </div>
        <div class="p-2 rounded-xl bg-rose-50 text-center border border-rose-100">
          <div class="text-base font-extrabold text-rose-700 leading-tight">{{ $rekap['alpa'] }}</div>
          <div class="text-[10px] font-bold text-rose-600">Alpha</div>
        </div>
      </div>

      <!-- KONTROL UKURAN KALENDER (Dibatasi max-w-lg agar tidak melar) -->
      <div class="max-w-md mx-auto">
        <!-- Header Hari -->
        <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-bold text-slate-400 mb-1 uppercase">
          <div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div class="text-rose-400">Sab</div><div class="text-rose-500">Min</div>
        </div>

        <!-- Sel Hari Kalender (Tinggi Dipatok h-9 sampai h-10 agar proporsional) -->
        <div class="grid grid-cols-7 gap-1" id="gridKalender">
          @for($i = 0; $i < $offset; $i++)
            <div class="h-9 rounded-xl bg-slate-50/40"></div>
          @endfor

          @for($tgl = 1; $tgl <= $jumlahHari; $tgl++)
            @php
              $tglStr = sprintf('%04d-%02d-%02d', $tahun, $bulan, $tgl);
              $data = $kehadiranBulan->get($tglStr);
              $isToday = $tglStr === $tglHariIniStr;
              $st = $data ? $data->status : '';
              $ket = $data ? ($data->keterangan ?? '') : '';
              $jam = ($data && $data->jam_masuk) ? \Carbon\Carbon::parse($data->jam_masuk)->format('H:i') : '';
            @endphp

            <div class="cal-day-cell h-9 sm:h-10 rounded-xl flex flex-col items-center justify-center font-bold text-xs relative cursor-pointer select-none transition-all border
              {{ $isToday ? 'border-[#0288d1] bg-sky-50 text-[#0288d1] font-black' : 'border-slate-100' }}
              {{ $st === 'Hadir' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : '' }}
              {{ $st === 'Izin' ? 'bg-amber-50 text-amber-800 border-amber-200' : '' }}
              {{ $st === 'Sakit' ? 'bg-sky-50 text-sky-800 border-sky-200' : '' }}
              {{ $st === 'Alpa' ? 'bg-rose-50 text-rose-800 border-rose-200' : '' }}
              {{ !$st && !$isToday ? 'bg-slate-50/80 text-slate-700' : '' }}"
              id="cal-day-{{ $tglStr }}" 
              data-tgl="{{ $tglStr }}"
              data-status="{{ $st }}"
              data-keterangan="{{ $ket }}"
              data-jam="{{ $jam }}"
              onclick="pilihTanggal('{{ $tglStr }}', '{{ $st }}', '{{ addslashes($ket) }}', '{{ $jam }}')"
              title="{{ $tglStr }}: {{ $st ?: 'Belum ada presensi' }}">
              
              <span class="leading-none text-[11px] sm:text-xs">{{ $tgl }}</span>
              @if($st)
                <span class="w-1.5 h-1.5 rounded-full mt-0.5
                  {{ $st === 'Hadir' ? 'bg-emerald-500' : '' }}
                  {{ $st === 'Izin' ? 'bg-amber-500' : '' }}
                  {{ $st === 'Sakit' ? 'bg-sky-500' : '' }}
                  {{ $st === 'Alpa' ? 'bg-rose-500' : '' }}"></span>
              @endif
            </div>
          @endfor
        </div>

        <!-- Legenda -->
        <div class="flex items-center justify-between text-[10px] font-semibold text-slate-500 mt-3 pt-2 border-t border-slate-100 flex-wrap gap-2">
          <div class="flex items-center gap-3">
            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Hadir</span>
            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-amber-500"></span> Izin</span>
            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-sky-500"></span> Sakit</span>
            <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-rose-500"></span> Alpa</span>
          </div>
          <span class="text-slate-400 italic">Klik kotak tanggal untuk memilih</span>
        </div>
      </div>

    </div>

  </div>

  <!-- ==================== BAGIAN BAWAH: LAPORAN & IZIN (SATU LAMAN) ==================== -->
  <div id="laporan-izin" class="p-6 sm:p-7 rounded-3xl bg-white border border-[#b9ddf5]/70 shadow-xs">
    
    @if($bisaApprove)
      {{-- TAMPILAN ADMIN & KEPSEK: MONITORING REKAP & APPROVAL IZIN --}}
      <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 gap-3 mb-6">
        <div>
          <h2 class="text-base sm:text-lg font-extrabold text-slate-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-[#0288d1]">monitoring</span>
            Monitoring Kehadiran & Persetujuan Izin Guru
          </h2>
          <p class="text-xs text-slate-500">Kelola persetujuan izin masuk dan pantau rekap kehadiran seluruh pengajar</p>
        </div>
        <span class="px-3 py-1 rounded-full bg-sky-50 text-[#0288d1] text-xs font-bold border border-sky-100 shrink-0">
          Akses: Admin & Kepala Sekolah
        </span>
      </div>

      <!-- 1. Permohonan Izin Menunggu Persetujuan -->
      <div class="mb-8">
        <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3 flex items-center gap-2">
          <span class="material-symbols-outlined text-amber-500 text-lg">mark_email_unread</span>
          <span>Surat Izin Menunggu Persetujuan ({{ $izinPending->count() }})</span>
        </h3>

        <div class="space-y-3">
          @forelse($izinPending as $i)
            <div class="p-4 rounded-2xl bg-amber-50/40 border border-amber-200/80 flex flex-col md:flex-row md:items-center justify-between gap-4">
              <div>
                <div class="font-extrabold text-sm text-slate-800">{{ $i->guru->nama_lengkap }}</div>
                <div class="text-xs text-slate-500 mt-0.5">
                  {{ $i->guru->jabatan }} &bull; <strong>{{ $i->jenis_izin }}</strong> ({{ $i->tgl_mulai->translatedFormat('d M Y') }} s/d {{ $i->tgl_selesai->translatedFormat('d M Y') }})
                </div>
                <div class="text-xs text-slate-600 italic mt-1 bg-white/80 p-2 rounded-xl border border-amber-100">
                  "{{ $i->alasan }}"
                </div>
              </div>

              <div class="flex items-center gap-2 shrink-0">
                @if($i->file_pendukung)
                  <a href="{{ route('portal.izin-guru.download', $i->id) }}" class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 inline-flex items-center gap-1">
                    <iconify-icon icon="lucide:paperclip"></iconify-icon> Berkas
                  </a>
                @endif
                <form method="POST" action="{{ route('portal.izin-guru.setujui', $i->id) }}" class="inline">
                  @csrf @method('PATCH')
                  <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-colors shadow-xs">
                    Setujui
                  </button>
                </form>
                <button type="button" onclick="document.getElementById('tolak{{ $i->id }}').classList.toggle('hidden')" class="px-3.5 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition-colors shadow-xs">
                  Tolak
                </button>
              </div>
            </div>

            <div id="tolak{{ $i->id }}" class="hidden p-4 rounded-2xl bg-rose-50 border border-rose-200">
              <form method="POST" action="{{ route('portal.izin-guru.tolak', $i->id) }}" class="flex flex-col gap-2">
                @csrf @method('PATCH')
                <input type="text" name="catatan_approval" placeholder="Tuliskan alasan penolakan..." required class="text-xs px-3 py-2 rounded-xl border border-rose-200 bg-white">
                <div class="flex justify-end gap-2">
                  <button type="button" onclick="document.getElementById('tolak{{ $i->id }}').classList.add('hidden')" class="px-3 py-1 text-xs text-slate-500 font-bold">Batal</button>
                  <button type="submit" class="px-3 py-1 bg-rose-600 text-white rounded-lg text-xs font-bold">Kirim Penolakan</button>
                </div>
              </form>
            </div>
          @empty
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 text-center text-xs text-slate-400 font-semibold">
              Tidak ada permohonan izin yang menunggu persetujuan saat ini.
            </div>
          @endforelse
        </div>
      </div>

      <!-- 2. Tabel Presensi Seluruh Guru Hari Ini -->
      <div>
        <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3 flex items-center gap-2">
          <span class="material-symbols-outlined text-[#0288d1] text-lg">fact_check</span>
          <span>Status Presensi Guru Hari Ini ({{ now()->translatedFormat('d F Y') }})</span>
        </h3>

        <div class="overflow-x-auto rounded-2xl border border-slate-200">
          <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 text-slate-600 font-bold border-b border-slate-200">
              <tr>
                <th class="p-3">Nama Guru</th>
                <th class="p-3">Jabatan</th>
                <th class="p-3">Jam Masuk</th>
                <th class="p-3">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              @forelse($daftarGuru as $g)
                @php $k = $kehadiranHariIni ? $kehadiranHariIni->get($g->id) : null; @endphp
                <tr class="hover:bg-slate-50/50">
                  <td class="p-3 font-bold text-slate-800">{{ $g->nama_lengkap }}</td>
                  <td class="p-3 text-slate-500">{{ $g->jabatan }}</td>
                  <td class="p-3 font-mono text-slate-600">{{ $k && $k->jam_masuk ? \Carbon\Carbon::parse($k->jam_masuk)->format('H:i') . ' WIB' : '-' }}</td>
                  <td class="p-3">
                    @if($k)
                      <span class="inline-flex px-2.5 py-0.5 rounded-full font-bold text-[11px]
                        {{ $k->status === 'Hadir' ? 'bg-emerald-100 text-emerald-800' : '' }}
                        {{ $k->status === 'Izin' ? 'bg-amber-100 text-amber-800' : '' }}
                        {{ $k->status === 'Sakit' ? 'bg-sky-100 text-sky-800' : '' }}
                        {{ $k->status === 'Alpa' ? 'bg-rose-100 text-rose-800' : '' }}">
                        {{ $k->status }}
                      </span>
                    @else
                      <span class="inline-flex px-2.5 py-0.5 rounded-full font-semibold text-[11px] bg-slate-100 text-slate-400">
                        Belum Presensi
                      </span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr><td colspan="4" class="p-4 text-center text-slate-400">Belum ada data guru.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

    @else
      {{-- TAMPILAN GURU BIASA: RIWAYAT PENGAJUAN IZIN SAYA --}}
      <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
        <div>
          <h2 class="text-base font-extrabold text-slate-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-[#0288d1]">history</span>
            Riwayat Pengajuan Izin Saya
          </h2>
          <p class="text-xs text-slate-500">Status riwayat dan persetujuan surat izin/cuti Anda</p>
        </div>
      </div>

      <div class="overflow-x-auto rounded-2xl border border-slate-200">
        <table class="w-full text-left text-xs">
          <thead class="bg-slate-50 text-slate-600 font-bold border-b border-slate-200">
            <tr>
              <th class="p-3">Tanggal Izin</th>
              <th class="p-3">Jenis</th>
              <th class="p-3">Alasan</th>
              <th class="p-3">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse($izinSaya as $iz)
              <tr class="hover:bg-slate-50/50">
                <td class="p-3 font-semibold">{{ $iz->tgl_mulai->translatedFormat('d M Y') }} s/d {{ $iz->tgl_selesai->translatedFormat('d M Y') }}</td>
                <td class="p-3 font-bold text-slate-700">{{ $iz->jenis_izin }}</td>
                <td class="p-3 text-slate-500">{{ \Illuminate\Support\Str::limit($iz->alasan, 50) }}</td>
                <td class="p-3">
                  <span class="inline-flex px-2.5 py-0.5 rounded-full font-bold text-[11px]
                    {{ $iz->status_approval === 'disetujui' ? 'bg-emerald-100 text-emerald-800' : '' }}
                    {{ $iz->status_approval === 'menunggu' ? 'bg-amber-100 text-amber-800' : '' }}
                    {{ $iz->status_approval === 'ditolak' ? 'bg-rose-100 text-rose-800' : '' }}">
                    {{ ucfirst($iz->status_approval) }}
                  </span>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="p-4 text-center text-slate-400">Anda belum pernah mengajukan izin.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    @endif

  </div>

</div>

<!-- STYLE CELL SELECTION -->
<style>
.cal-day-cell:hover {
  transform: translateY(-1px);
  border-color: #0288d1 !important;
}
.cal-day-cell.selected {
  outline: 2px solid #0288d1 !important;
  background-color: #e0f2fe !important;
}
</style>

<!-- SCRIPT KALENDER & GPS INTERAKTIF MILIKMU -->
<script>
function pilihTanggal(tglStr, status, keterangan, jam) {
    document.querySelectorAll('.cal-day-cell').forEach(el => {
        el.classList.remove('selected');
    });

    const cell = document.getElementById('cal-day-' + tglStr);
    if (cell) {
        cell.classList.add('selected');
    }

    const inTglMulai = document.getElementById('inputTglMulai');
    if (inTglMulai) inTglMulai.value = tglStr;
    const inTglSelesai = document.getElementById('inputTglSelesai');
    if (inTglSelesai) inTglSelesai.value = tglStr;
    const inTglAdmin = document.getElementById('inputTglAdmin');
    if (inTglAdmin) inTglAdmin.value = tglStr;

    const lblTgl = document.getElementById('lblTanggalTerpilihText');
    if (lblTgl) {
        const parts = tglStr.split('-');
        const d = new Date(parts[0], parts[1] - 1, parts[2]);
        const opsi = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        lblTgl.innerText = d.toLocaleDateString('id-ID', opsi);
    }

    const badge = document.getElementById('badgeStatusTerpilih');
    const info = document.getElementById('infoStatusTerpilih');
    const selAdmin = document.getElementById('selAdminStatus');
    const inputKet = document.getElementById('inputAdminKet');

    if (status) {
        if (badge) {
            badge.innerText = status;
            badge.style.background = status === 'Hadir' ? '#d1fae5' : (status === 'Alpa' ? '#ffe4e6' : '#fef3c7');
            badge.style.color = status === 'Hadir' ? '#065f46' : (status === 'Alpa' ? '#9f1239' : '#92400e');
        }
        if (info) {
            info.innerHTML = '<strong>Tercatat:</strong> ' + status + (jam ? ' (' + jam + ')' : '') + (keterangan ? ' &bull; ' + keterangan : '');
        }
        if (selAdmin) selAdmin.value = status;
        if (inputKet) inputKet.value = keterangan || '';
    } else {
        if (badge) {
            badge.innerText = 'Belum Ada Presensi';
            badge.style.background = '#f1f5f9';
            badge.style.color = '#64748b';
        }
        if (info) {
            info.innerText = 'Belum ada catatan presensi pada tanggal ini.';
        }
        if (selAdmin) selAdmin.value = 'Hadir';
        if (inputKet) inputKet.value = '';
    }
}

function syncTanggalManual(val) {
    const inTglSelesai = document.getElementById('inputTglSelesai');
    if (inTglSelesai && inTglSelesai.value < val) {
        inTglSelesai.value = val;
    }
}

function mulaiAbsen() {
    const btn = document.getElementById('btnAbsen');
    const status = document.getElementById('statusAbsen');
    btn.disabled = true;
    status.innerHTML = '<span class="text-[#0288d1] inline-flex items-center gap-1.5"><iconify-icon icon="lucide:radio"></iconify-icon> Mengambil titik koordinat GPS...</span>';

    navigator.geolocation.getCurrentPosition(function (pos) {
        fetch('{{ route("portal.presensi-guru.absen") }}', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json', 
                'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                'Accept': 'application/json' 
            },
            body: JSON.stringify({ latitude: pos.coords.latitude, longitude: pos.coords.longitude }),
        })
        .then(r => r.json().then(data => ({ ok: r.ok, data })))
        .then(({ ok, data }) => {
            if (ok && data.sukses) {
                status.innerHTML = '<span class="text-emerald-600 font-bold inline-flex items-center gap-1.5"><iconify-icon icon="lucide:check-circle-2"></iconify-icon> ' + data.pesan + ' (' + data.jarak + 'm)</span>';
                setTimeout(() => location.reload(), 1200);
            } else {
                status.innerHTML = '<span class="text-rose-600 font-bold inline-flex items-center gap-1.5"><iconify-icon icon="lucide:x-circle"></iconify-icon> ' + data.pesan + '</span>';
                btn.disabled = false;
            }
        });
    }, function () {
        status.innerHTML = '<span class="text-rose-600 font-bold">Gagal mengambil lokasi. Pastikan izin lokasi browser aktif.</span>';
        btn.disabled = false;
    }, { enableHighAccuracy: true, timeout: 10000 });
}
</script>
@endsection