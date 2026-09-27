@extends('layouts.internal')

@section('title', isset($mbr) ? 'Edit Data Penerima' : 'Tambah Data Penerima')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>+ Tambah/Edit Data Penerima MBR/GAMIS</h1>
      <p>Pilih siswa penerima bantuan, lalu lengkapi data ukuran yang diisi siswa/wali murid</p>
    </div>
    <a href="{{ route('portal.mbr.index') }}" class="ph-tag" style="text-decoration:none">← Kembali</a>
  </div>
</div>

<form method="POST" action="{{ isset($mbr) ? route('portal.mbr.update', $mbr->id) : route('portal.mbr.store') }}">
  @csrf
  @if(isset($mbr)) @method('PUT') @endif

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

    <div class="card">
      <div class="card-header"><h3>🧑 Pilih Siswa Penerima</h3></div>

      <div style="margin-bottom:16px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Cari & Pilih Siswa *</label>
        <select name="siswa_id" required {{ isset($mbr) ? 'disabled' : '' }} style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">— Pilih siswa —</option>
          @foreach($daftarSiswa as $s)
            <option value="{{ $s->id }}" {{ old('siswa_id', $mbr->siswa_id ?? '') == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} ({{ $s->nis }})</option>
          @endforeach
        </select>
        @if(isset($mbr))<input type="hidden" name="siswa_id" value="{{ $mbr->siswa_id }}">@endif
        @error('siswa_id') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jenis Bantuan *</label>
          <select name="jenis_bantuan" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="">Pilih...</option>
            <option value="MBR" {{ old('jenis_bantuan', $mbr->jenis_bantuan ?? '') == 'MBR' ? 'selected' : '' }}>MBR</option>
            <option value="GAMIS" {{ old('jenis_bantuan', $mbr->jenis_bantuan ?? '') == 'GAMIS' ? 'selected' : '' }}>GAMIS</option>
          </select>
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Ajaran *</label>
          <input type="text" value="{{ $mbr->tahunAjaran->nama ?? optional($tahunAjaranAktif ?? null)->nama ?? '-' }}" disabled
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;background:#f5f5f5">
          <input type="hidden" name="tahun_ajaran_id" value="{{ old('tahun_ajaran_id', $mbr->tahun_ajaran_id ?? optional($tahunAjaranAktif ?? null)->id) }}">
        </div>
      </div>

      <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;border-top:1px solid var(--border);padding-top:16px">Ukuran Sepatu</div>
      <div style="margin-bottom:20px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nomor Sepatu</label>
        <input type="text" name="nomor_sepatu" value="{{ old('nomor_sepatu', $mbr->nomor_sepatu ?? '') }}" placeholder="Contoh: 36"
               style="width:100%;max-width:180px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      </div>

      <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;border-top:1px solid var(--border);padding-top:16px">Ukuran Baju/Atasan</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jenis Lengan</label>
          <select name="jenis_lengan" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="Lengan Panjang" {{ old('jenis_lengan', $mbr->jenis_lengan ?? 'Lengan Panjang') == 'Lengan Panjang' ? 'selected' : '' }}>Lengan Panjang</option>
            <option value="Lengan Pendek" {{ old('jenis_lengan', $mbr->jenis_lengan ?? '') == 'Lengan Pendek' ? 'selected' : '' }}>Lengan Pendek</option>
          </select>
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Ukuran Atasan</label>
          <input type="text" name="ukuran_atasan" value="{{ old('ukuran_atasan', $mbr->ukuran_atasan ?? '') }}" placeholder="S/M/L atau angka"
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        </div>
      </div>

      <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;border-top:1px solid var(--border);padding-top:16px">Ukuran Celana</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jenis Celana</label>
          <select name="jenis_celana" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="Celana Panjang" {{ old('jenis_celana', $mbr->jenis_celana ?? 'Celana Panjang') == 'Celana Panjang' ? 'selected' : '' }}>Celana Panjang</option>
            <option value="Celana Pendek" {{ old('jenis_celana', $mbr->jenis_celana ?? '') == 'Celana Pendek' ? 'selected' : '' }}>Celana Pendek</option>
          </select>
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Ukuran Celana (angka)</label>
          <input type="text" name="ukuran_celana" value="{{ old('ukuran_celana', $mbr->ukuran_celana ?? '') }}" placeholder="Contoh: 26"
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3>👕 Baju Olahraga & Atribut</h3></div>

      <div style="margin-bottom:20px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Ukuran Baju Olahraga *</label>
        <input type="text" name="ukuran_baju_olahraga" value="{{ old('ukuran_baju_olahraga', $mbr->ukuran_baju_olahraga ?? '') }}" placeholder="S/M/L"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
      </div>

      <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;border-top:1px solid var(--border);padding-top:16px">Topi & Dasi</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Topi</label>
          <select name="topi_diperlukan" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="1" {{ old('topi_diperlukan', $mbr->topi_diperlukan ?? true) ? 'selected' : '' }}>Perlu</option>
            <option value="0" {{ ! old('topi_diperlukan', $mbr->topi_diperlukan ?? true) ? 'selected' : '' }}>Tidak Perlu</option>
          </select>
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Dasi</label>
          <select name="dasi_diperlukan" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="1" {{ old('dasi_diperlukan', $mbr->dasi_diperlukan ?? true) ? 'selected' : '' }}>Perlu</option>
            <option value="0" {{ ! old('dasi_diperlukan', $mbr->dasi_diperlukan ?? true) ? 'selected' : '' }}>Tidak Perlu</option>
          </select>
        </div>
      </div>

      <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;border-top:1px solid var(--border);padding-top:16px">Status Penyaluran</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Status</label>
          <select name="status_penyaluran" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="menunggu" {{ old('status_penyaluran', $mbr->status_penyaluran ?? 'menunggu') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
            <option value="disalurkan" {{ old('status_penyaluran', $mbr->status_penyaluran ?? '') == 'disalurkan' ? 'selected' : '' }}>Disalurkan</option>
          </select>
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Penyaluran</label>
          <input type="date" name="tanggal_penyaluran" value="{{ old('tanggal_penyaluran', isset($mbr->tanggal_penyaluran) ? $mbr->tanggal_penyaluran->format('Y-m-d') : '') }}"
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        </div>
      </div>

      <div style="margin-bottom:20px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Catatan (opsional)</label>
        <textarea name="catatan" rows="4" placeholder="Catatan tambahan terkait bantuan..."
                  style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">{{ old('catatan', $mbr->catatan ?? '') }}</textarea>
      </div>
    </div>
  </div>

  <div style="margin-top:20px;display:flex;justify-content:flex-end;gap:10px">
    <a href="{{ route('portal.mbr.index') }}" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">💾 Simpan Data Penerima</button>
  </div>
</form>
@endsection
