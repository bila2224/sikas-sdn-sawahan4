@extends('layouts.internal')

@section('title', 'Proses Kenaikan Kelas')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:users" style="color:var(--primary)"></iconify-icon> Data Siswa</h1>
      <p>Kelola data siswa, riwayat kelas, dan proses kenaikan kelas — SDN Sawahan 4</p>
    </div>
  </div>
</div>

@include('internal._siswa_tabs')

@if(session('warning'))
  <div style="background:#fffbeb;color:#92400e;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:16px;display:flex;align-items:center;gap:8px;border:1px solid #fde68a">
    <span class="material-symbols-outlined text-amber-600 text-base">warning</span>
    <span>{{ session('warning') }}</span>
  </div>
@endif
@if(session('error'))
  <div style="background:#fef2f2;color:#991b1b;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:16px;display:flex;align-items:center;gap:8px;border:1px solid #fecaca">
    <span class="material-symbols-outlined text-rose-600 text-base">error</span>
    <span>{{ session('error') }}</span>
  </div>
@endif
@if(session('success'))
  <div style="background:#f0fdf4;color:#166534;padding:12px 16px;border-radius:8px;font-size:12px;margin-bottom:16px;display:flex;align-items:center;gap:8px;border:1px solid #bbf7d0">
    <span class="material-symbols-outlined text-emerald-600 text-base">check_circle</span>
    <span>{{ session('success') }}</span>
  </div>
@endif

<div class="page-header">
  <div class="ph-row">
    <div>
      <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--primary);margin-bottom:4px">
        PROSES KENAIKAN KELAS &bull; TAHAP 1 DARI 4
      </div>
      <h1>Pilih Tahun Ajaran</h1>
      <p>Pilih tahun ajaran asal yang akan ditutup dan tahun ajaran tujuan untuk penempatan siswa.</p>
    </div>
  </div>
</div>

<div class="card" style="max-width:580px">
  @if(! $tahunAjaranAsal)
    <div style="background:#fef2f2;color:#991b1b;padding:14px 18px;border-radius:8px;font-size:13px;display:flex;align-items:center;gap:8px;border:1px solid #fecaca">
      <span class="material-symbols-outlined text-rose-600 text-lg">warning</span>
      <span>Belum ada tahun ajaran aktif. Aktifkan dulu di <a href="{{ route('portal.kelas.index', ['tab' => 'tahun-ajaran']) }}" style="font-weight:700;text-decoration:underline">Kelas &amp; Tahun Ajaran</a>.</span>
    </div>
  @elseif($pilihanTujuan->isEmpty())
    <div style="background:#fef2f2;color:#991b1b;padding:14px 18px;border-radius:8px;font-size:13px;display:flex;align-items:flex-start;gap:8px;border:1px solid #fecaca">
      <span class="material-symbols-outlined text-rose-600 text-lg">warning</span>
      <div>
        Belum ada tahun ajaran tujuan. Buat dulu tahun ajaran baru (misalnya tahun ajaran berikutnya) di
        <a href="{{ route('portal.kelas.index', ['tab' => 'tahun-ajaran']) }}" style="font-weight:700;text-decoration:underline">Kelas &amp; Tahun Ajaran</a> sebelum memproses kenaikan kelas &mdash;
        siswa yang naik/tinggal kelas akan ditempatkan di tahun ajaran tersebut.
      </div>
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
            <option value="{{ $ta->id }}" {{ old('tahun_ajaran_tujuan_id', session('kenaikan_ta_tujuan_id')) == $ta->id ? 'selected' : '' }}>
              {{ $ta->nama }} &mdash; {{ $ta->semester }}
            </option>
          @endforeach
        </select>
        <small style="color:var(--text-muted);display:block;margin-top:4px">
          Siswa yang naik/tinggal kelas akan ditempatkan di kelas pada tahun ajaran ini. Kelas tujuan dibuat otomatis bila belum ada.
        </small>
      </div>

      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
        <span>Lanjut: Verifikasi Data</span>
        <span class="material-symbols-outlined text-base">arrow_forward</span>
      </button>
    </form>
  @endif
</div>
@endsection
