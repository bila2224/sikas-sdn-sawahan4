@extends('layouts.internal')

@section('title', 'Buat Surat: Dokumen Kosong')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1 class="flex items-center gap-2"><iconify-icon icon="lucide:file-plus" class="text-primary text-2xl"></iconify-icon> Buat Surat &mdash; Dokumen Kosong</h1>
      <p>Isi data dasar dulu, isi lengkap surat ditulis manual di langkah berikutnya</p>
    </div>
  </div>
</div>

<div class="card" style="max-width:560px">
  <form method="POST" action="{{ route('portal.surat.preview') }}">
    @csrf
    {{-- Tidak ada template_id — controller tahu ini surat dari dokumen kosong --}}

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nomor Surat *</label>
      <input type="text" name="no_surat" value="{{ old('no_surat', $noSuratUsulan) }}" required
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      @error('no_surat') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Kategori Surat</label>
      <input type="text" name="kategori" list="listKategoriKosong" value="{{ old('kategori') }}" placeholder="cth: Surat Keterangan, Surat Undangan, dsb."
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      <datalist id="listKategoriKosong">
        @foreach($daftarKategori as $kat)
          <option value="{{ $kat }}">
        @endforeach
      </datalist>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Perihal *</label>
      <input type="text" name="perihal" value="{{ old('perihal') }}" required placeholder="cth: Undangan Rapat Wali Murid"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      @error('perihal') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Ditujukan Kepada (opsional)</label>
      <select name="siswa_id" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;margin-bottom:8px">
        <option value="">- Bukan untuk siswa tertentu -</option>
        @foreach($daftarSiswa as $s)
          <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} ({{ $s->nis }})</option>
        @endforeach
      </select>
      <input type="text" name="ditujukan" value="{{ old('ditujukan') }}" placeholder="atau ketik manual: nama guru/pihak lain/instansi"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      <small style="color:var(--text-muted)">Pilih siswa dari daftar, atau ketik manual kalau surat ditujukan ke pihak lain (bukan siswa).</small>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Surat *</label>
      <input type="date" name="tgl_surat" value="{{ old('tgl_surat', now()->format('Y-m-d')) }}" required
             min="2000-01-01" max="{{ now()->format('Y-m-d') }}"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      @error('tgl_surat') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
      Lanjut ke Editor Surat
      <iconify-icon icon="lucide:arrow-right" style="font-size:16px"></iconify-icon>
    </button>
    <a href="{{ route('portal.surat.pilih-template') }}" style="margin-left:8px;color:var(--text-muted);font-size:13px;text-decoration:none">Batal</a>
  </form>
</div>
@endsection
