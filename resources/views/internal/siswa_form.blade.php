@extends('layouts.internal')

@section('title', isset($siswa) ? 'Edit Siswa' : 'Tambah Siswa')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1 style="display:flex;align-items:center;gap:8px">
        <iconify-icon icon="{{ isset($siswa) ? 'lucide:pencil' : 'lucide:plus-circle' }}" style="color:var(--primary)"></iconify-icon>
        <span>{{ isset($siswa) ? 'Edit Data Siswa' : 'Tambah Siswa Baru' }}</span>
      </h1>
      <p>Lengkapi data siswa beserta nomor WhatsApp wali murid</p>
    </div>
    <a href="{{ route('portal.siswa.index') }}" class="btn btn-ghost" style="text-decoration:none">← Kembali ke Daftar</a>
  </div>
</div>

@include('internal._siswa_tabs')

@php
  $s = $siswa ?? null;
  $waliUtama = $s ? $s->waliMurid->first() : null;
  $statusSekarang = old('status', $s->status ?? 'aktif');
@endphp

<form method="POST" action="{{ isset($siswa) ? route('portal.siswa.update', $siswa->id) : route('portal.siswa.store') }}" enctype="multipart/form-data">
  @csrf
  @if(isset($siswa)) @method('PUT') @endif

  <div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;align-items:start">

    {{-- ═══════════ KOLOM KIRI: DATA SISWA ═══════════ --}}
    <div class="card">
      <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:user" style="color:var(--primary)"></iconify-icon> Data Pribadi Siswa</h3></div>

      {{-- FOTO --}}
      <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px">
        <div id="previewFotoWrap" style="width:72px;height:72px;border-radius:12px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0;cursor:pointer" onclick="document.getElementById('inFoto').click()">
          @if($s && $s->foto)
            <img id="previewFotoImg" src="{{ asset('storage/' . $s->foto) }}" style="width:100%;height:100%;object-fit:cover">
          @else
            <span id="previewFotoIcon" style="font-size:26px;color:var(--primary);display:flex;align-items:center;justify-content:center"><iconify-icon icon="lucide:camera"></iconify-icon></span>
          @endif
        </div>
        <div>
          <div style="font-size:12px;font-weight:700">Upload Foto Siswa</div>
          <div style="font-size:10px;color:var(--text-muted);margin-top:2px">Format JPG/PNG · Maks. 2MB</div>
          <button type="button" class="btn btn-ghost btn-sm" style="margin-top:6px" onclick="document.getElementById('inFoto').click()">Pilih File</button>
          <input type="file" id="inFoto" name="foto" accept="image/*" style="display:none" onchange="previewFotoSiswa(this)">
          @error('foto') <div><small style="color:var(--danger)">{{ $message }}</small></div> @enderror
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px">
        <div style="grid-column:1/-1">
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Lengkap *</label>
          <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $s->nama_lengkap ?? '') }}" required placeholder="Contoh: Ahmad Fauzi"
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
          @error('nama_lengkap') <small style="color:var(--danger)">{{ $message }}</small> @enderror
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">NIS *</label>
          <input type="text" name="nis" value="{{ old('nis', $s->nis ?? '') }}" required placeholder="2024001"
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
          @error('nis') <small style="color:var(--danger)">{{ $message }}</small> @enderror
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">NISN *</label>
          <input type="text" name="nisn" value="{{ old('nisn', $s->nisn ?? '') }}" required placeholder="0123456789"
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
          @error('nisn') <small style="color:var(--danger)">{{ $message }}</small> @enderror
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">NIK Siswa</label>
          <input type="text" name="nik" value="{{ old('nik', $s->nik ?? '') }}" placeholder="Masukkan NIK siswa"
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tempat Lahir</label>
          <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $s->tempat_lahir ?? '') }}" placeholder="Surabaya"
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Lahir *</label>
          <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', isset($s->tanggal_lahir) ? $s->tanggal_lahir->format('Y-m-d') : '') }}" required
                 min="2000-01-01" max="{{ now()->format('Y-m-d') }}"
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jenis Kelamin *</label>
          <select name="jenis_kelamin" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="">Pilih...</option>
            <option value="L" {{ old('jenis_kelamin', $s->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ old('jenis_kelamin', $s->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
          </select>
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Agama</label>
          <select name="agama" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="">- Pilih Agama -</option>
            @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $ag)
              <option value="{{ $ag }}" {{ old('agama', $s->agama ?? '') == $ag ? 'selected' : '' }}>{{ $ag }}</option>
            @endforeach
          </select>
        </div>
        <div style="grid-column:1/-1">
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Alamat Lengkap</label>
          <textarea name="alamat" rows="2" placeholder="Jl. Contoh No. 12, Sawahan, Surabaya..."
                    style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">{{ old('alamat', $s->alamat ?? '') }}</textarea>
        </div>
      </div>

      <div style="display:flex;align-items:center;gap:10px;margin:16px 0 12px"><span style="font-size:11px;font-weight:700;color:var(--text-muted);white-space:nowrap">PENEMPATAN KELAS</span><hr style="flex:1;border:none;border-top:1px solid var(--border)"></div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Kelas</label>
        <select name="kelas_id" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">- Belum ada kelas -</option>
          @foreach(range(1, 6) as $t)
            @php $kelasTingkat = $daftarKelas->where('tingkat', $t); @endphp
            @if($kelasTingkat->isNotEmpty())
              <optgroup label="── Tingkat Kelas {{ $t }} (Rombel A–F) ──">
                @foreach($kelasTingkat as $k)
                  @php
                    $isKelasSaya = isset($kelasWaliLogin) && $kelasWaliLogin && $kelasWaliLogin->id === $k->id;
                    $selected = old('kelas_id', $s->kelas_id ?? ($kelasDipilihId ?? '')) == $k->id;
                  @endphp
                  <option value="{{ $k->id }}" {{ $selected ? 'selected' : '' }}>
                    Kelas {{ $k->tingkat }}{{ $k->rombel }} (Wali: {{ $k->waliKelas ? $k->waliKelas->nama_lengkap : 'Belum ditentukan' }}) {{ $isKelasSaya ? '[Kelas Binaan Anda]' : '' }}
                  </option>
                @endforeach
              </optgroup>
            @endif
          @endforeach
        </select>
      </div>

      <div style="display:flex;align-items:center;gap:10px;margin:16px 0 12px"><span style="font-size:11px;font-weight:700;color:var(--text-muted);white-space:nowrap">STATUS SISWA</span><hr style="flex:1;border:none;border-top:1px solid var(--border)"></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Status Siswa *</label>
          <select name="status" id="inStatusSiswa" onchange="toggleStatusSiswaInfo(this.value)" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="aktif" {{ $statusSekarang == 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="mutasi_masuk" {{ $statusSekarang == 'mutasi_masuk' ? 'selected' : '' }}>Mutasi Masuk</option>
            <option value="mutasi_keluar" {{ $statusSekarang == 'mutasi_keluar' ? 'selected' : '' }}>Mutasi Keluar</option>
            <option value="lulus" {{ $statusSekarang == 'lulus' ? 'selected' : '' }}>Alumni</option>
            <option value="nonaktif" {{ $statusSekarang == 'nonaktif' ? 'selected' : '' }}>Tidak Aktif</option>
          </select>
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Bantuan GAMIS *</label>
          <select name="is_gamis" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="0" {{ old('is_gamis', ($s && $s->is_penerima_gamis) ? '1' : '0') == '0' ? 'selected' : '' }}>Bukan Penerima</option>
            <option value="1" {{ old('is_gamis', ($s && $s->is_penerima_gamis) ? '1' : '0') == '1' ? 'selected' : '' }}>Ya, Penerima GAMIS</option>
          </select>
        </div>
        <div id="wrapTglMutasi" style="display:none">
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Mutasi</label>
          <input type="date" name="tanggal_mutasi" value="{{ old('tanggal_mutasi', isset($s->tanggal_mutasi) ? $s->tanggal_mutasi->format('Y-m-d') : '') }}"
                 min="2000-01-01" max="{{ now()->format('Y-m-d') }}"
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        </div>
        <div id="wrapAsalMutasi" style="display:none;grid-column:1/-1">
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Sekolah Asal</label>
          <input type="text" name="sekolah_asal" value="{{ old('sekolah_asal', $s->sekolah_asal ?? '') }}" placeholder="Contoh: SDN Kupang Gunung 1 Surabaya"
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        </div>
        <div id="wrapTujuanMutasi" style="display:none;grid-column:1/-1">
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Sekolah Tujuan</label>
          <input type="text" name="sekolah_tujuan" value="{{ old('sekolah_tujuan', $s->sekolah_tujuan ?? '') }}" placeholder="Contoh: SDN Banyu Urip 2 Surabaya"
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
        </div>
        <div id="wrapKetStatus" style="display:none;grid-column:1/-1">
          <label id="labelKetStatus" style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Keterangan</label>
          <textarea name="keterangan_mutasi" id="inKetStatus" rows="2" placeholder="Keterangan tambahan..."
                    style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">{{ old('keterangan_mutasi', $s->keterangan_mutasi ?? '') }}</textarea>
          @error('keterangan_mutasi') <small style="color:var(--danger)">{{ $message }}</small> @enderror
        </div>
      </div>
    </div>

    {{-- ═══════════ KOLOM KANAN: DATA WALI MURID ═══════════ --}}
    <div>
      <div class="card">
        <div class="card-header"><h3 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:users" style="color:var(--primary)"></iconify-icon> Data Wali Murid</h3></div>
        <p style="font-size:11px;color:var(--text-muted);margin:-6px 0 14px">Data wali murid utama — bisa dilengkapi sekarang atau nanti lewat halaman Detail Siswa.</p>

        <div style="display:flex;flex-direction:column;gap:12px">
          <div>
            <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Wali Murid (Opsional)</label>
            <input type="text" name="nama_wali" value="{{ old('nama_wali', $waliUtama->nama_wali ?? '') }}" placeholder="Contoh: Bapak Sucipto"
                   style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
          </div>
          <div>
            <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">NIK Wali Murid</label>
            <input type="text" name="nik_wali" value="{{ old('nik_wali', $waliUtama->nik ?? '') }}" placeholder="Masukkan NIK wali murid"
                   style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
          </div>
          <div>
            <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Hubungan</label>
            <select name="hubungan" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
              <option value="">- Pilih -</option>
              @foreach(['Ayah','Ibu','Wali Lain'] as $h)
                <option value="{{ $h }}" {{ old('hubungan', $waliUtama->hubungan ?? '') == $h ? 'selected' : '' }}>{{ $h == 'Wali Lain' ? 'Wali' : $h }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">No. Telepon</label>
            <input type="text" name="no_telp" value="{{ old('no_telp', $waliUtama->no_telp ?? '') }}" placeholder="+62 812-xxxx-xxxx"
                   style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
          </div>
          <div>
            <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Pekerjaan</label>
            <input type="text" name="pekerjaan" value="{{ old('pekerjaan', $waliUtama->pekerjaan ?? '') }}" placeholder="Wiraswasta"
                   style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
          </div>
          <div>
            <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Email (opsional)</label>
            <input type="text" name="email" value="{{ old('email', $waliUtama->email ?? '') }}" placeholder="email@contoh.com"
                   style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
            @error('email') <small style="color:var(--danger)">{{ $message }}</small> @enderror
          </div>
          <div>
            <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">No. WhatsApp Wali Murid *</label>
            <input type="text" name="no_wa" value="{{ old('no_wa', $waliUtama->no_wa ?? '') }}" placeholder="+62 812-xxxx-xxxx"
                   style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
          </div>
        </div>
      </div>

      <div class="form-actions" style="display:flex;gap:10px;margin-top:16px">
        <a href="{{ route('portal.siswa.index') }}" class="btn btn-ghost" style="text-decoration:none">Batal</a>
        <button type="submit" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:6px"><iconify-icon icon="lucide:save"></iconify-icon> Simpan Data Siswa</button>
      </div>
    </div>
  </div>
</form>

<script>
function toggleStatusSiswaInfo(val) {
  var isMutasiMasuk  = val === 'mutasi_masuk';
  var isMutasiKeluar = val === 'mutasi_keluar';
  var isMutasi       = isMutasiMasuk || isMutasiKeluar;
  var isTidakAktif   = val === 'nonaktif';
  var butuhKet       = isMutasi || isTidakAktif;

  document.getElementById('wrapTglMutasi').style.display    = isMutasi      ? 'block' : 'none';
  document.getElementById('wrapAsalMutasi').style.display   = isMutasiMasuk ? 'block' : 'none';
  document.getElementById('wrapTujuanMutasi').style.display = isMutasiKeluar? 'block' : 'none';
  document.getElementById('wrapKetStatus').style.display     = butuhKet     ? 'block' : 'none';

  var labelEl = document.getElementById('labelKetStatus');
  var inputEl = document.getElementById('inKetStatus');
  if (isMutasi) {
    labelEl.textContent = 'Keterangan Mutasi';
    inputEl.placeholder = 'Alasan mutasi, nomor surat pindah, dsb.';
  } else if (isTidakAktif) {
    labelEl.textContent = 'Keterangan Tidak Aktif';
    inputEl.placeholder = 'Alasan siswa tidak aktif (DO, meninggal, dsb.)';
  }
}

function previewFotoSiswa(input) {
  if (!input.files || !input.files[0]) return;
  var reader = new FileReader();
  reader.onload = function (e) {
    var wrap = document.getElementById('previewFotoWrap');
    wrap.innerHTML = '<img src="' + e.target.result + '" style="width:100%;height:100%;object-fit:cover">';
  };
  reader.readAsDataURL(input.files[0]);
}

// Set tampilan awal sesuai status yang sedang tersimpan (mode edit) atau default (mode tambah)
document.addEventListener('DOMContentLoaded', function () {
  toggleStatusSiswaInfo(document.getElementById('inStatusSiswa').value);
});
</script>
@endsection
