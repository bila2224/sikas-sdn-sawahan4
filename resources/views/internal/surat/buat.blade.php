@extends('layouts.internal')

@section('title', 'Buat Surat: ' . $template->judul)

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Buat Surat</h1>
      <p>Template: <strong>{{ $template->judul }}</strong></p>
    </div>
  </div>
</div>

<div class="card" style="max-width:560px">
  <form method="POST" action="{{ route('portal.surat.preview') }}">
    @csrf
    <input type="hidden" name="template_id" value="{{ $template->id }}">

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nomor Surat *</label>
      <input type="text" name="no_surat" value="{{ old('no_surat', $noSuratUsulan) }}" required
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      @error('no_surat') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Untuk Siswa *</label>
      <select name="siswa_id" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <option value="">- Pilih Siswa -</option>
        @foreach($daftarSiswa as $s)
          <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} ({{ $s->nis }})</option>
        @endforeach
      </select>
      @error('siswa_id') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Perihal *</label>
      <input type="text" name="perihal" value="{{ old('perihal', $template->judul) }}" required
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      @error('perihal') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Surat *</label>
      <input type="date" name="tgl_surat" value="{{ old('tgl_surat', now()->format('Y-m-d')) }}" required
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      @error('tgl_surat') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    @if(count($fieldCustom) > 0)
      <div style="font-size:13px;font-weight:700;margin-bottom:12px;color:var(--primary);border-top:1px solid var(--border);padding-top:16px">
        📝 Data Tambahan (khusus template ini)
      </div>
      <div style="margin-bottom:24px">
        @foreach($fieldCustom as $field)
          <div style="margin-bottom:14px">
            <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">{{ ucwords(str_replace('_', ' ', $field)) }} *</label>
            <input type="text" name="custom[{{ $field }}]" value="{{ old('custom.'.$field) }}" required
                   style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
            @error('custom.'.$field) <small style="color:var(--danger)">{{ $message }}</small> @enderror
          </div>
        @endforeach
      </div>
    @endif

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Lanjut ke Editor Surat →</button>
    <a href="{{ route('portal.surat.pilih-template') }}" style="margin-left:8px;color:var(--text-muted);font-size:13px;text-decoration:none">Batal</a>
  </form>
</div>
@endsection
