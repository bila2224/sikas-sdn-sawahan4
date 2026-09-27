@extends('layouts.internal')

@section('title', 'Proses Kenaikan Kelas')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>👥 Data Siswa</h1>
      <p>Kelola data siswa, riwayat kelas, dan proses kenaikan kelas — SDN Sawahan 4</p>
    </div>
  </div>
</div>

@include('internal._siswa_tabs')

<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Proses Kenaikan Kelas</h1>
      <p>Tahap 1 dari 4 — Pilih tahun ajaran yang akan diproses</p>
    </div>
  </div>
</div>

<div class="card" style="max-width:560px">
  @if(! $tahunAjaranAsal)
    <div style="background:#fde8e8;color:#8a1a1a;padding:14px 18px;border-radius:8px;font-size:13px">
      ⚠️ Belum ada tahun ajaran aktif. Aktifkan dulu di <a href="{{ route('portal.tahun-ajaran.index') }}">Kelola Tahun Ajaran</a>.
    </div>
  @elseif($pilihanTujuan->isEmpty())
    <div style="background:#fde8e8;color:#8a1a1a;padding:14px 18px;border-radius:8px;font-size:13px">
      ⚠️ Belum ada tahun ajaran tujuan. Buat dulu tahun ajaran baru (misalnya tahun ajaran berikutnya) di
      <a href="{{ route('portal.tahun-ajaran.index') }}">Kelola Tahun Ajaran</a> sebelum memproses kenaikan kelas —
      siswa yang naik/tinggal kelas akan ditempatkan di tahun ajaran tersebut.
    </div>
  @else
    <form method="POST" action="{{ route('portal.kenaikan-kelas.verifikasi') }}">
      @csrf

      <div style="margin-bottom:16px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Ajaran Asal (akan ditutup)</label>
        <input type="text" value="{{ $tahunAjaranAsal->nama }} — {{ $tahunAjaranAsal->semester }}" disabled
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;background:#f5f5f5;color:var(--text-muted)">
        <input type="hidden" name="tahun_ajaran_asal_id" value="{{ $tahunAjaranAsal->id }}">
      </div>

      <div style="margin-bottom:24px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Ajaran Tujuan *</label>
        <select name="tahun_ajaran_tujuan_id" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">- Pilih Tahun Ajaran Tujuan -</option>
          @foreach($pilihanTujuan as $ta)
            <option value="{{ $ta->id }}">{{ $ta->nama }} — {{ $ta->semester }}</option>
          @endforeach
        </select>
        <small style="color:var(--text-muted)">Siswa yang naik/tinggal kelas akan ditempatkan di kelas pada tahun ajaran ini. Kelas tujuan dibuat otomatis kalau belum ada.</small>
      </div>

      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Lanjut: Verifikasi Data →</button>
    </form>
  @endif
</div>
@endsection
