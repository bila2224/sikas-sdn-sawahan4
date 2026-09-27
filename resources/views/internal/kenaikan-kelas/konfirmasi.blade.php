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

<div class="card" style="max-width:560px">
  <div class="card-header"><h3>📊 Ringkasan Proses</h3></div>

  <div style="margin-bottom:16px;font-size:13px;line-height:1.8">
    <div>Tahun Ajaran Asal: <strong>{{ $tahunAjaranAsal->nama }} — {{ $tahunAjaranAsal->semester }}</strong></div>
    <div>Tahun Ajaran Tujuan: <strong>{{ $tahunAjaranTujuan->nama }} — {{ $tahunAjaranTujuan->semester }}</strong></div>
    <div>Total Siswa Diproses: <strong>{{ $totalSiswa }}</strong></div>
  </div>

  <div style="display:flex;gap:8px;margin-bottom:24px">
    <div style="flex:1;background:#e8f8f0;border-radius:8px;padding:14px;text-align:center">
      <div style="font-size:22px;font-weight:800;color:#1a7a4a">{{ $jumlahNaik }}</div>
      <div style="font-size:11px;color:#3a8a5a">Naik Kelas</div>
    </div>
    <div style="flex:1;background:#fde8e8;border-radius:8px;padding:14px;text-align:center">
      <div style="font-size:22px;font-weight:800;color:#8a1a1a">{{ $jumlahTinggal }}</div>
      <div style="font-size:11px;color:#a05050">Tinggal Kelas</div>
    </div>
    <div style="flex:1;background:#e6f1fb;border-radius:8px;padding:14px;text-align:center">
      <div style="font-size:22px;font-weight:800;color:#1a5276">{{ $jumlahLulus }}</div>
      <div style="font-size:11px;color:#3a6a8a">Lulus → Alumni</div>
    </div>
  </div>

  @if($jumlahLulus > 0)
    <div style="background:#e6f1fb;color:#1a5276;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:20px">
      ℹ️ {{ $jumlahLulus }} siswa akan otomatis dibuatkan data alumni dan langsung tampil di halaman publik Alumni.
    </div>
  @endif

  <form method="POST" action="{{ route('portal.kenaikan-kelas.proses') }}" onsubmit="return document.getElementById('teks_konfirmasi').value === {{ Illuminate\Support\Js::from($teksKonfirmasi) }}">
    @csrf
    <input type="hidden" name="tahun_ajaran_asal_id" value="{{ $tahunAjaranAsal->id }}">
    <input type="hidden" name="tahun_ajaran_tujuan_id" value="{{ $tahunAjaranTujuan->id }}">
    @foreach($keputusan as $siswaId => $k)
      <input type="hidden" name="keputusan[{{ $siswaId }}]" value="{{ $k }}">
    @endforeach

    <div style="background:#fef3e2;color:#8a5a00;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:16px">
      ⚠️ Tindakan ini <strong>tidak dapat dibatalkan</strong>. Ketik <strong>{{ $teksKonfirmasi }}</strong> di bawah untuk melanjutkan.
    </div>

    <div style="margin-bottom:20px">
      <input type="text" id="teks_konfirmasi" name="teks_konfirmasi" required placeholder="Ketik: {{ $teksKonfirmasi }}"
             style="width:100%;border:1.5px solid var(--danger);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      @error('teks_konfirmasi') <small style="color:var(--danger)">Teks konfirmasi tidak sesuai.</small> @enderror
    </div>

    <button type="submit" style="background:var(--danger);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">🚨 Proses Kenaikan Kelas Sekarang</button>
    <a href="{{ route('portal.kenaikan-kelas.start') }}" style="margin-left:8px;color:var(--text-muted);font-size:13px;text-decoration:none">Batalkan</a>
  </form>
</div>
@endsection
