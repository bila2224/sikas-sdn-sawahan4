@extends('layouts.internal')

@section('title', 'Konfirmasi Kenaikan Kelas')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Konfirmasi Proses</h1>
      <p>Tahap 3 dari 4 — Periksa ringkasan sebelum diproses. Tindakan ini tidak dapat dibatalkan.</p>
    </div>
  </div>
</div>

<div class="card" style="max-width:580px">
  <div class="card-header" style="display:flex;align-items:center;gap:8px">
    <iconify-icon icon="lucide:bar-chart-3" class="text-primary text-xl"></iconify-icon>
    <h3 style="margin:0;font-size:15px;font-weight:700">Ringkasan Keputusan</h3>
  </div>

  <div style="margin-bottom:16px;font-size:13px;line-height:1.8">
    <div>Tahun Ajaran Asal: <strong>{{ $tahunAjaranAsal->nama }} &mdash; {{ $tahunAjaranAsal->semester }}</strong></div>
    <div>Tahun Ajaran Tujuan: <strong>{{ $tahunAjaranTujuan->nama }} &mdash; {{ $tahunAjaranTujuan->semester }}</strong></div>
    <div>Total Siswa Diproses: <strong>{{ $totalSiswa }} orang</strong></div>
  </div>

  <div style="display:flex;gap:8px;margin-bottom:24px">
    <div style="flex:1;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:14px;text-align:center">
      <div style="font-size:22px;font-weight:800;color:#16a34a">{{ $jumlahNaik }}</div>
      <div style="font-size:11px;color:#15803d;font-weight:600">Naik Kelas</div>
    </div>
    <div style="flex:1;background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:14px;text-align:center">
      <div style="font-size:22px;font-weight:800;color:#dc2626">{{ $jumlahTinggal }}</div>
      <div style="font-size:11px;color:#b91c1c;font-weight:600">Tinggal Kelas</div>
    </div>
    <div style="flex:1;background:#f0f9ff;border:1px solid #bae6fd;border-radius:8px;padding:14px;text-align:center">
      <div style="font-size:22px;font-weight:800;color:#0284c7">{{ $jumlahLulus }}</div>
      <div style="font-size:11px;color:#0369a1;font-weight:600">Lulus &rarr; Alumni</div>
    </div>
  </div>

  @if($jumlahLulus > 0)
    <div style="background:#e0f2fe;color:#0369a1;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:20px;display:flex;align-items:center;gap:8px;border:1px solid #bae6fd">
      <iconify-icon icon="lucide:info" class="text-sky-700 text-lg"></iconify-icon>
      <span><strong>{{ $jumlahLulus }} siswa</strong> kelas 6 akan otomatis dibuatkan data alumni dan langsung tampil di halaman publik Alumni.</span>
    </div>
  @endif

  <form method="POST" action="{{ route('portal.kenaikan-kelas.proses') }}" onsubmit="return document.getElementById('teks_konfirmasi').value === {{ Illuminate\Support\Js::from($teksKonfirmasi) }}">
    @csrf
    <input type="hidden" name="tahun_ajaran_asal_id" value="{{ $tahunAjaranAsal->id }}">
    <input type="hidden" name="tahun_ajaran_tujuan_id" value="{{ $tahunAjaranTujuan->id }}">
    @foreach($keputusan as $siswaId => $k)
      <input type="hidden" name="keputusan[{{ $siswaId }}]" value="{{ $k }}">
    @endforeach

    <div style="background:#fffbeb;color:#92400e;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:16px;display:flex;align-items:flex-start;gap:8px;border:1px solid #fde68a">
      <iconify-icon icon="lucide:alert-triangle" class="text-amber-600 text-lg"></iconify-icon>
      <div>Tindakan ini <strong>tidak dapat dibatalkan</strong>. Ketik <strong>{{ $teksKonfirmasi }}</strong> di bawah untuk memproses kenaikan kelas secara permanen.</div>
    </div>

    <div style="margin-bottom:20px">
      <input type="text" id="teks_konfirmasi" name="teks_konfirmasi" required placeholder="Ketik persis: {{ $teksKonfirmasi }}"
             style="width:100%;border:1.5px solid var(--danger);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      @error('teks_konfirmasi') <small style="color:var(--danger)">Teks konfirmasi tidak sesuai.</small> @enderror
    </div>

    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px">
      <button type="submit" style="background:var(--danger);color:#fff;border:none;border-radius:8px;padding:10px 22px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
        <iconify-icon icon="lucide:check-circle-2" class="text-base"></iconify-icon>
        Proses Kenaikan Kelas Sekarang
      </button>

      <a href="{{ route('portal.kenaikan-kelas.verifikasi') }}" 
         style="background:#f1f5f9;color:var(--text-main);border-radius:8px;padding:10px 16px;font-size:13px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:4px;border:1px solid #e2e8f0">
        <iconify-icon icon="lucide:file-pen-line" class="text-base"></iconify-icon>
        Ubah Verifikasi
      </a>

      <a href="{{ route('portal.kenaikan-kelas.start') }}" 
         style="color:var(--text-muted);font-size:13px;text-decoration:none;padding:10px 12px">
        Batalkan
      </a>
    </div>
  </form>
</div>
@endsection
