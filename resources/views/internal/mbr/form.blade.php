@extends('layouts.internal')

@section('title', isset($mbr) ? 'Edit Data Penerima GAMIS' : 'Tambah Data Penerima GAMIS')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>{{ isset($mbr) ? '✏️ Edit Data Penerima GAMIS' : '+ Tambah Data Siswa GAMIS' }}</h1>
      <p>Pilih siswa penerima bantuan GAMIS, lalu lengkapi data ukuran seragam dan perlengkapan siswa</p>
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
            <option value="GAMIS" {{ old('jenis_bantuan', $mbr->jenis_bantuan ?? 'GAMIS') == 'GAMIS' ? 'selected' : '' }}>GAMIS (Keluarga Miskin)</option>
            <option value="MBR" {{ old('jenis_bantuan', $mbr->jenis_bantuan ?? '') == 'MBR' ? 'selected' : '' }}>MBR</option>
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
        <input type="text" name="nomor_sepatu" list="daftar_sepatu" value="{{ old('nomor_sepatu', $mbr->nomor_sepatu ?? '') }}" placeholder="Contoh: 34, 36"
               style="width:100%;max-width:180px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <datalist id="daftar_sepatu">
          @foreach(range(30, 42) as $s)
            <option value="{{ $s }}">
          @endforeach
        </datalist>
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
          <select name="ukuran_atasan" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="">— Pilih Ukuran Atasan —</option>
            @php
              $valAtasan = old('ukuran_atasan', $mbr->ukuran_atasan ?? '');
            @endphp
            <optgroup label="Standar Padanan (Nomor / Huruf / Pola)">
              @foreach([
                '3 / S'   => '3 / S / 10 — Kecil (Kelas 1 - 2)',
                '4 / M'   => '4 / M / 20 — Sedang (Kelas 3 - 4)',
                '5 / L'   => '5 / L / 30 — Besar (Kelas 5 - 6)',
                '6 / XL'  => '6 / XL — Ekstra Besar (Jumbo)',
                '7 / XXL' => '7 / XXL — Super Jumbo',
              ] as $key => $lbl)
                <option value="{{ $key }}" {{ ($valAtasan === $key || ($key === '3 / S' && in_array($valAtasan, ['3', 'S', '10'])) || ($key === '4 / M' && in_array($valAtasan, ['4', 'M', '20'])) || ($key === '5 / L' && in_array($valAtasan, ['5', 'L', '30'])) || ($key === '6 / XL' && in_array($valAtasan, ['6', 'XL'])) || ($key === '7 / XXL' && in_array($valAtasan, ['7', 'XXL']))) ? 'selected' : '' }}>{{ $lbl }}</option>
              @endforeach
            </optgroup>
            <optgroup label="Hanya Nomor SD (3, 4, 5, ...)">
              @foreach(['3', '4', '5', '6', '7'] as $num)
                <option value="{{ $num }}" {{ $valAtasan === $num ? 'selected' : '' }}>Nomor {{ $num }}</option>
              @endforeach
            </optgroup>
            <optgroup label="Hanya Huruf (S, M, L, ...)">
              @foreach(['S', 'M', 'L', 'XL', 'XXL'] as $hrf)
                <option value="{{ $hrf }}" {{ $valAtasan === $hrf ? 'selected' : '' }}>Ukuran {{ $hrf }}</option>
              @endforeach
            </optgroup>
            <optgroup label="Hanya Angka Pola (10, 20, 30)">
              @foreach(['10', '20', '30'] as $pla)
                <option value="{{ $pla }}" {{ $valAtasan === $pla ? 'selected' : '' }}>Nomor {{ $pla }}</option>
              @endforeach
            </optgroup>
            @if($valAtasan && !in_array($valAtasan, ['3/S','3 / S','4/M','4 / M','5/L','5 / L','6/XL','6 / XL','7/XXL','7 / XXL','3','4','5','6','7','S','M','L','XL','XXL','10','20','30']))
              <option value="{{ $valAtasan }}" selected>{{ $valAtasan }} (Kustom)</option>
            @endif
          </select>
          <small style="color:var(--text-muted);display:block;margin-top:4px;font-size:11px">💡 <em>Padanan: 3 / S / 10 (Kls 1-2) • 4 / M / 20 (Kls 3-4) • 5 / L / 30 (Kls 5-6)</em></small>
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
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Ukuran Celana</label>
          <select name="ukuran_celana" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="">— Pilih Ukuran Celana —</option>
            @php
              $valCelana = old('ukuran_celana', $mbr->ukuran_celana ?? '');
            @endphp
            <optgroup label="Standar Padanan (Nomor SD / Estimasi Kelas)">
              <option value="20" {{ $valCelana === '20' ? 'selected' : '' }}>Nomor 20 (Setara S / Kelas 1)</option>
              <option value="22" {{ $valCelana === '22' ? 'selected' : '' }}>Nomor 22 (Setara S-M / Kelas 2)</option>
              <option value="24" {{ $valCelana === '24' ? 'selected' : '' }}>Nomor 24 (Setara M / Kelas 3)</option>
              <option value="26" {{ $valCelana === '26' ? 'selected' : '' }}>Nomor 26 (Setara M-L / Kelas 4)</option>
              <option value="28" {{ $valCelana === '28' ? 'selected' : '' }}>Nomor 28 (Setara L / Kelas 5)</option>
              <option value="30" {{ $valCelana === '30' ? 'selected' : '' }}>Nomor 30 (Setara XL / Kelas 6)</option>
              <option value="32" {{ $valCelana === '32' ? 'selected' : '' }}>Nomor 32 (Jumbo)</option>
            </optgroup>
            <optgroup label="Nomor Celana Lengkap (20 s/d 30)">
              @foreach(range(20, 30) as $num)
                <option value="{{ $num }}" {{ $valCelana === (string)$num ? 'selected' : '' }}>Nomor {{ $num }}</option>
              @endforeach
            </optgroup>
            <optgroup label="Standar Huruf (Celana Karet)">
              @foreach(['S', 'M', 'L', 'XL', 'XXL'] as $hrf)
                <option value="{{ $hrf }}" {{ $valCelana === $hrf ? 'selected' : '' }}>Ukuran {{ $hrf }}</option>
              @endforeach
            </optgroup>
            @if($valCelana && !in_array($valCelana, array_merge(array_map('strval', range(20, 32)), ['S','M','L','XL','XXL'])))
              <option value="{{ $valCelana }}" selected>{{ $valCelana }} (Kustom)</option>
            @endif
          </select>
          <small style="color:var(--text-muted);display:block;margin-top:4px;font-size:11px">💡 <em>Padanan: No. 20-22 (Kls 1-2) • No. 24-26 (Kls 3-4) • No. 28-30 (Kls 5-6)</em></small>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3>👕 Baju Olahraga & Atribut</h3></div>

      <div style="margin-bottom:20px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Ukuran Baju Olahraga *</label>
        <select name="ukuran_baju_olahraga" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">— Pilih Ukuran Baju Olahraga —</option>
          @php
            $valOlahraga = old('ukuran_baju_olahraga', $mbr->ukuran_baju_olahraga ?? '');
          @endphp
          <optgroup label="Standar Padanan (Nomor / Huruf)">
            @foreach([
              '3 / S'   => '3 / S — Kecil (Kelas 1 - 2)',
              '4 / M'   => '4 / M — Sedang (Kelas 3 - 4)',
              '5 / L'   => '5 / L — Besar (Kelas 5 - 6)',
              '6 / XL'  => '6 / XL — Ekstra / Jumbo',
              '7 / XXL' => '7 / XXL — Super Jumbo',
            ] as $key => $lbl)
              <option value="{{ $key }}" {{ ($valOlahraga === $key || ($key === '3 / S' && in_array($valOlahraga, ['3', 'S', '10'])) || ($key === '4 / M' && in_array($valOlahraga, ['4', 'M', '20'])) || ($key === '5 / L' && in_array($valOlahraga, ['5', 'L', '30'])) || ($key === '6 / XL' && in_array($valOlahraga, ['6', 'XL'])) || ($key === '7 / XXL' && in_array($valOlahraga, ['7', 'XXL']))) ? 'selected' : '' }}>{{ $lbl }}</option>
            @endforeach
          </optgroup>
          <optgroup label="Standar Huruf S/M/L">
            @foreach(['S', 'M', 'L', 'XL', 'XXL'] as $hrf)
              <option value="{{ $hrf }}" {{ $valOlahraga === $hrf ? 'selected' : '' }}>Ukuran {{ $hrf }}</option>
            @endforeach
          </optgroup>
          <optgroup label="Standar Nomor SD (3, 4, 5, ...)">
            @foreach(['3', '4', '5', '6', '7'] as $num)
              <option value="{{ $num }}" {{ $valOlahraga === $num ? 'selected' : '' }}>Nomor {{ $num }}</option>
            @endforeach
          </optgroup>
          @if($valOlahraga && !in_array($valOlahraga, ['3/S','3 / S','4/M','4 / M','5/L','5 / L','6/XL','6 / XL','7/XXL','7 / XXL','3','4','5','6','7','S','M','L','XL','XXL','10','20','30']))
            <option value="{{ $valOlahraga }}" selected>{{ $valOlahraga }} (Kustom)</option>
          @endif
        </select>
        <small style="color:var(--text-muted);display:block;margin-top:4px;font-size:11px">💡 <em>Padanan: 3 / S (Kls 1-2) • 4 / M (Kls 3-4) • 5 / L (Kls 5-6)</em></small>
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
                 min="2000-01-01" max="{{ now()->format('Y-m-d') }}"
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
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">💾 Simpan Data Siswa GAMIS</button>
  </div>
</form>
@endsection
