@extends('layouts.internal')

@section('title', 'Ajukan Izin')

@section('content')
<div class="page-header">
  <div class="ph-row"><div><h1>Ajukan Izin Baru</h1></div></div>
</div>

<div class="card" style="max-width:520px">
  <form method="POST" action="{{ route('portal.izin-guru.store') }}" enctype="multipart/form-data">
    @csrf

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jenis Izin *</label>
      <select name="jenis_izin" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <option value="">- Pilih Jenis -</option>
        @foreach($daftarJenis as $j)
          <option value="{{ $j }}" {{ old('jenis_izin') == $j ? 'selected' : '' }}>{{ $j }}</option>
        @endforeach
      </select>
      @error('jenis_izin') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Mulai *</label>
        <input type="date" name="tgl_mulai" value="{{ old('tgl_mulai') }}" required
               min="2000-01-01" max="{{ now()->format('Y-m-d') }}"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        @error('tgl_mulai') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Selesai *</label>
        <input type="date" name="tgl_selesai" value="{{ old('tgl_selesai') }}" required
               min="2000-01-01" max="{{ now()->format('Y-m-d') }}"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        @error('tgl_selesai') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Alasan *</label>
      <textarea name="alasan" rows="4" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">{{ old('alasan') }}</textarea>
      @error('alasan') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Berkas Pendukung <small style="font-weight:400;color:var(--text-muted)">(opsional, mis. surat dokter — PDF/JPG/PNG maks 3MB)</small></label>
      <input type="file" name="file_pendukung" accept=".pdf,.jpg,.jpeg,.png" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      @error('file_pendukung') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Kirim Pengajuan</button>
    <a href="{{ route('portal.izin-guru.index') }}" style="margin-left:8px;color:var(--text-muted);font-size:13px;text-decoration:none">Batal</a>
  </form>
</div>
@endsection
