@extends('layouts.internal')

@section('title', 'Import Data Siswa Kolektif')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:file-down" style="color:var(--primary)"></iconify-icon> Import Data Siswa Kolektif (Excel / CSV)</h1>
      <p>Pengisian cepat 30–40 siswa per rombel kelas saat awal hosting atau tahun ajaran baru.</p>
    </div>
    <div style="display:flex;gap:10px">
      <a href="{{ route('portal.siswa.import.template') }}" class="btn-primary" 
         style="background:#1a7a4a;color:#fff;border-radius:8px;padding:9px 18px;font-size:13px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:6px">
        <iconify-icon icon="lucide:download"></iconify-icon> Unduh Template CSV
      </a>
      <a href="{{ route('portal.siswa.index') }}" 
         style="background:#eee;color:var(--text-main);border-radius:8px;padding:9px 18px;font-size:13px;font-weight:700;text-decoration:none">
        ← Kembali ke Daftar
      </a>
    </div>
  </div>
</div>

@include('internal._siswa_tabs')

@if(session('error'))
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px;border-radius:10px;margin-bottom:16px">
    {{ session('error') }}
  </div>
@endif

@if(session('import_gagal') && count(session('import_gagal')) > 0)
  <div class="card" style="background:#fff9e6;border:1px solid #f0d078;color:#8a6d00;padding:16px 20px;font-size:13px;border-radius:10px;margin-bottom:16px">
    <strong style="display:inline-flex;align-items:center;gap:6px"><iconify-icon icon="lucide:alert-triangle"></iconify-icon> Catatan Baris yang Dilewati:</strong>
    <ul style="margin:8px 0 0 20px;padding:0">
      @foreach(session('import_gagal') as $msg)
        <li>{{ $msg }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start">
  {{-- FORM UPLOAD FILE --}}
  <div class="card" style="border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,0.04)">
    <div class="card-header">
      <h3 style="margin:0;font-size:16px;display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:folder-up" style="color:var(--primary)"></iconify-icon> Unggah Berkas Siswa</h3>
    </div>

    <form method="POST" action="{{ route('portal.siswa.import.store') }}" enctype="multipart/form-data">
      @csrf

      {{-- PILIH ROMBEL KELAS TUJUAN --}}
      <div style="margin-bottom:18px">
        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">
          Rombel Kelas Tujuan *
        </label>
        <select name="kelas_id" required 
                style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;font-weight:700;background:#fff">
          <option value="">- Pilih Rombel Kelas (1A–6F) -</option>
          @foreach(range(1, 6) as $t)
            @php $kelasTingkat = $daftarKelas->where('tingkat', $t); @endphp
            @if($kelasTingkat->isNotEmpty())
              <optgroup label="── Tingkat Kelas {{ $t }} (Rombel A–F) ──">
                @foreach($kelasTingkat as $k)
                  @php
                    $isKelasSaya = $kelasWaliLogin && $kelasWaliLogin->id === $k->id;
                    $selected = old('kelas_id', $kelasDipilihId) == $k->id;
                  @endphp
                  <option value="{{ $k->id }}" {{ $selected ? 'selected' : '' }}>
                    Kelas {{ $k->tingkat }}{{ $k->rombel }} (Wali: {{ $k->waliKelas ? $k->waliKelas->nama_lengkap : 'Belum Ditentukan' }}) {{ $isKelasSaya ? '[Kelas Binaan Anda]' : '' }}
                  </option>
                @endforeach
              </optgroup>
            @endif
          @endforeach
        </select>
        <small style="color:var(--text-muted);font-size:11px;display:block;margin-top:4px">
          Seluruh 30–40 siswa di file yang diunggah akan otomatis ditempatkan pada rombel kelas ini.
        </small>
        @error('kelas_id') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>

      {{-- INPUT FILE UPLOAD --}}
      <div style="margin-bottom:20px">
        <label style="font-size:12px;font-weight:700;display:block;margin-bottom:6px">
          Pilih File Excel / CSV (.csv) *
        </label>
        <div style="border:2px dashed #b9ddf5;background:#f8fbff;border-radius:12px;padding:24px;text-align:center">
          <div style="font-size:36px;margin-bottom:8px;color:var(--primary);display:flex;justify-content:center"><iconify-icon icon="lucide:file-spreadsheet"></iconify-icon></div>
          <div style="font-weight:700;font-size:13px;color:var(--text-main);margin-bottom:4px">Pilih file template yang sudah diisi</div>
          <div style="font-size:11px;color:var(--text-muted);margin-bottom:14px">Format .csv (pemisah titik koma ';' atau koma ',') · Maksimal 5 MB</div>
          <input type="file" name="file" id="inputFile" required accept=".csv,.txt" 
                 style="font-size:12px;display:inline-block;border:1px solid var(--border);border-radius:6px;padding:6px 12px;background:#fff">
        </div>
        @error('file') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>

      <div style="display:flex;justify-content:space-between;align-items:center;padding-top:14px;border-top:1px solid var(--border)">
        <a href="{{ route('portal.siswa.import.template') }}" style="font-size:12px;color:#0288d1;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:5px">
          <iconify-icon icon="lucide:download"></iconify-icon> Unduh Format Template (.csv)
        </a>
        <button type="submit" 
                style="background:#0288d1;color:#fff;border:none;border-radius:8px;padding:11px 24px;font-size:13px;font-weight:800;cursor:pointer;box-shadow:0 2px 8px rgba(2,136,209,0.3);display:inline-flex;align-items:center;gap:6px">
          <iconify-icon icon="lucide:upload"></iconify-icon> Mulai Import Siswa
        </button>
      </div>
    </form>
  </div>

  {{-- PETUNJUK & FORMAT TEMPLATE --}}
  <div class="card" style="border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,0.04)">
    <div class="card-header">
      <h3 style="margin:0;font-size:16px;display:flex;align-items:center;gap:8px"><iconify-icon icon="lucide:lightbulb" style="color:#f59e0b"></iconify-icon> Panduan Pengisian Awal Hosting</h3>
    </div>

    <div style="font-size:13px;line-height:1.6;color:var(--text-main)">
      <div style="background:#eef7ff;border:1px solid #cce5ff;padding:12px 14px;border-radius:10px;margin-bottom:14px;font-size:12px">
        <strong style="display:inline-flex;align-items:center;gap:5px"><iconify-icon icon="lucide:pin" style="color:var(--primary)"></iconify-icon> Langkah Cepat Guru Wali Kelas:</strong>
        <ol style="margin:6px 0 0 16px;padding:0">
          <li>Unduh file template melalui tombol <strong>"Unduh Template CSV"</strong> di atas.</li>
          <li>Buka file dengan Microsoft Excel, WPS Office, atau Notepad.</li>
          <li>Salin/tempelkan daftar nama 30–40 siswa kelas Anda dari Dapodik / Buku Absensi.</li>
          <li>Simpan file dan unggah melalui formulir di samping.</li>
        </ol>
      </div>

      <h4 style="font-size:13px;font-weight:800;margin:12px 0 6px">Struktur 19 Kolom Template (Sesuai Form Tambah Siswa):</h4>
      <div style="overflow-x:auto;max-height:420px;border:1px solid var(--border);border-radius:8px">
        <table class="mini-table" style="width:100%;font-size:11px;margin:0">
          <thead style="position:sticky;top:0;background:#f0f6ff;z-index:2">
            <tr>
              <th style="padding:8px 10px">Kolom</th>
              <th style="padding:8px 10px">Wajib?</th>
              <th style="padding:8px 10px">Contoh Isi</th>
              <th style="padding:8px 10px">Keterangan</th>
            </tr>
          </thead>
          <tbody>
            <tr style="background:#eef6ff"><td colspan="4" style="font-weight:800;color:var(--primary);padding:6px 10px"><iconify-icon icon="lucide:user" style="margin-right:5px"></iconify-icon>DATA PRIBADI SISWA</td></tr>
            <tr>
              <td><code>nama_lengkap</code></td>
              <td><span style="color:#1a7a4a;font-weight:700">Wajib *</span></td>
              <td>Ahmad Fauzi</td>
              <td>Nama lengkap siswa</td>
            </tr>
            <tr>
              <td><code>nis</code></td>
              <td><span style="color:#1a7a4a;font-weight:700">Wajib *</span></td>
              <td>2024001</td>
              <td>Nomor Induk Siswa lokal SDN Sawahan 4</td>
            </tr>
            <tr>
              <td><code>nisn</code></td>
              <td><span style="color:#1a7a4a;font-weight:700">Wajib *</span></td>
              <td>0123456789</td>
              <td>10 digit NISN nasional</td>
            </tr>
            <tr>
              <td><code>nik_siswa</code></td>
              <td>Opsional</td>
              <td>3578011201180001</td>
              <td>16 digit NIK siswa pada Kartu Keluarga</td>
            </tr>
            <tr>
              <td><code>tempat_lahir</code></td>
              <td>Opsional</td>
              <td>Surabaya</td>
              <td>Kota tempat lahir</td>
            </tr>
            <tr>
              <td><code>tanggal_lahir</code></td>
              <td><span style="color:#1a7a4a;font-weight:700">Wajib *</span></td>
              <td>2018-05-12 / 12/05/2018</td>
              <td>Format YYYY-MM-DD, DD/MM/YYYY, atau MM/DD/YYYY</td>
            </tr>
            <tr>
              <td><code>jenis_kelamin</code></td>
              <td><span style="color:#1a7a4a;font-weight:700">Wajib *</span></td>
              <td>L / P</td>
              <td>L (Laki-laki) atau P (Perempuan)</td>
            </tr>
            <tr>
              <td><code>agama</code></td>
              <td>Opsional</td>
              <td>Islam</td>
              <td>Islam, Kristen, Katolik, Hindu, Buddha, Konghucu</td>
            </tr>
            <tr>
              <td><code>alamat_lengkap</code></td>
              <td>Opsional</td>
              <td>Jl. Contoh No. 12, Sawahan, Surabaya</td>
              <td>Alamat domisili tempat tinggal</td>
            </tr>

            <tr style="background:#eef6ff"><td colspan="4" style="font-weight:800;color:var(--primary);padding:6px 10px"><iconify-icon icon="lucide:school" style="margin-right:5px"></iconify-icon>PENEMPATAN & STATUS SISWA</td></tr>
            <tr>
              <td><code>kelas</code></td>
              <td>Opsional</td>
              <td>1A / 2B / 3C</td>
              <td>Jika dikosongkan, otomatis ikut Rombel Kelas Tujuan di samping</td>
            </tr>
            <tr>
              <td><code>status_siswa</code></td>
              <td><span style="color:#1a7a4a;font-weight:700">Wajib *</span></td>
              <td>aktif</td>
              <td>aktif, mutasi_masuk, mutasi_keluar, nonaktif, alumni</td>
            </tr>
            <tr>
              <td><code>bantuan_gamis</code></td>
              <td>Opsional</td>
              <td>Ya / Tidak</td>
              <td>Status penerima bantuan GAMIS (Keluarga Miskin)</td>
            </tr>

            <tr style="background:#eef6ff"><td colspan="4" style="font-weight:800;color:var(--primary);padding:6px 10px"><iconify-icon icon="lucide:users" style="margin-right:5px"></iconify-icon>DATA WALI MURID</td></tr>
            <tr>
              <td><code>nama_wali</code></td>
              <td>Opsional</td>
              <td>Bapak Sucipto</td>
              <td>Nama orang tua / wali murid</td>
            </tr>
            <tr>
              <td><code>nik_wali</code></td>
              <td>Opsional</td>
              <td>3578010101700001</td>
              <td>NIK orang tua / wali murid</td>
            </tr>
            <tr>
              <td><code>hubungan_wali</code></td>
              <td>Opsional</td>
              <td>Ayah / Ibu / Wali</td>
              <td>Hubungan keluarga</td>
            </tr>
            <tr>
              <td><code>no_telp_wali</code></td>
              <td>Opsional</td>
              <td>081234567801</td>
              <td>Nomor telepon rumah / kontak</td>
            </tr>
            <tr>
              <td><code>pekerjaan_wali</code></td>
              <td>Opsional</td>
              <td>Wiraswasta</td>
              <td>Profesi / pekerjaan orang tua</td>
            </tr>
            <tr>
              <td><code>email_wali</code></td>
              <td>Opsional</td>
              <td>sucipto@contoh.com</td>
              <td>Email aktif wali murid</td>
            </tr>
            <tr>
              <td><code>no_wa_wali</code></td>
              <td><span style="color:#1a7a4a;font-weight:700">Wajib *</span></td>
              <td>081234567801</td>
              <td>Nomor WhatsApp aktif untuk konfirmasi absensi</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div style="margin-top:14px;font-size:11px;color:var(--text-muted);display:flex;align-items:flex-start;gap:6px">
        <iconify-icon icon="lucide:info" style="color:var(--primary);font-size:14px;margin-top:2px"></iconify-icon>
        <em>Jika siswa dengan NIS yang sama sudah terdaftar di sistem, data profilnya akan diperbarui secara otomatis tanpa membuat data duplikat.</em>
      </div>
    </div>
  </div>
</div>
@endsection
