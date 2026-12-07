@extends('layouts.internal')

@section('title', isset($prestasi) ? 'Edit Prestasi' : 'Tambah Prestasi')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1 style="display:flex;align-items:center;gap:8px"><iconify-icon icon="{{ isset($prestasi) ? 'lucide:pencil' : 'lucide:plus-circle' }}" style="color:var(--primary)"></iconify-icon> {{ isset($prestasi) ? 'Edit Prestasi' : 'Tambah Prestasi' }}</h1>
      <p>Isi formulir data prestasi siswa</p>
    </div>
    <a href="{{ route('portal.prestasi.index') }}" class="ph-tag" style="text-decoration:none">← Kembali</a>
  </div>
</div>

<div class="card" style="max-width:700px">
  <form method="POST" action="{{ isset($prestasi) ? route('portal.prestasi.update', $prestasi->id) : route('portal.prestasi.store') }}" enctype="multipart/form-data">
    @csrf
    @if(isset($prestasi)) @method('PUT') @endif

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Siswa *</label>
        <select name="siswa_id" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">— Pilih Siswa —</option>
          @foreach($daftarSiswa as $s)
            <option value="{{ $s->id }}" {{ old('siswa_id', $prestasi->siswa_id ?? '') == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} ({{ $s->nis }})</option>
          @endforeach
        </select>
        @error('siswa_id') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Kelas *</label>
        <select name="kelas_id" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">— Pilih Kelas —</option>
          @foreach($daftarKelas as $k)
            <option value="{{ $k->id }}" {{ old('kelas_id', $prestasi->kelas_id ?? '') == $k->id ? 'selected' : '' }}>Kelas {{ \App\Models\Prestasi::keRomawi($k->tingkat) }} — {{ $k->tingkat }}{{ $k->rombel }}</option>
          @endforeach
        </select>
        <small style="color:var(--text-muted)">Kelas siswa saat meraih prestasi ini (bisa beda dari kelas sekarang).</small>
      </div>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nama Lomba / Kejuaraan *</label>
      <input type="text" name="nama_prestasi" value="{{ old('nama_prestasi', $prestasi->nama_prestasi ?? '') }}" required placeholder="cth: Olimpiade IPA Tingkat Kota"
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      @error('nama_prestasi') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jenis Prestasi *</label>
        <select name="jenis" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">— Pilih Jenis —</option>
          @foreach($daftarJenis as $j)
            <option value="{{ $j }}" {{ old('jenis', $prestasi->jenis ?? '') == $j ? 'selected' : '' }}>{{ $j }}</option>
          @endforeach
        </select>
        @error('jenis') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tingkat *</label>
        <select name="tingkat" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">— Pilih Tingkat —</option>
          @foreach($daftarTingkat as $t)
            <option value="{{ $t }}" {{ old('tingkat', $prestasi->tingkat ?? '') == $t ? 'selected' : '' }}>{{ $t }}</option>
          @endforeach
        </select>
        @error('tingkat') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Peringkat *</label>
        <select name="peringkat" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">— Pilih —</option>
          @foreach($daftarPeringkat as $pr)
            <option value="{{ $pr }}" {{ old('peringkat', $prestasi->peringkat ?? '') == $pr ? 'selected' : '' }}>{{ $pr }}</option>
          @endforeach
        </select>
        @error('peringkat') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun</label>
        <input type="number" name="tanggal_tahun_bantu" id="tanggal_tahun_bantu" value="{{ old('tanggal_tahun_bantu', isset($prestasi->tanggal) ? $prestasi->tanggal->format('Y') : date('Y')) }}"
               placeholder="2025" min="2000" max="{{ date('Y') }}" onchange="document.getElementById('tanggal').value = this.value + '-01-01'"
               style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <input type="hidden" name="tanggal" id="tanggal" value="{{ old('tanggal', isset($prestasi->tanggal) ? $prestasi->tanggal->format('Y-m-d') : date('Y') . '-01-01') }}">
      </div>
    </div>

    @if(! isset($prestasi))
      <input type="hidden" name="tahun_ajaran_id" value="{{ old('tahun_ajaran_id', optional($tahunAjaranAktif)->id) }}">
    @else
      <input type="hidden" name="tahun_ajaran_id" value="{{ $prestasi->tahun_ajaran_id }}">
    @endif

    <div style="margin-bottom:20px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Keterangan</label>
      <textarea name="keterangan" rows="3" placeholder="Keterangan tambahan (opsional)"
                style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">{{ old('keterangan', $prestasi->keterangan ?? '') }}</textarea>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:4px">Upload Foto Prestasi {{ isset($prestasi) ? '' : '*' }}</label>
      <small style="color:var(--text-muted);display:block;margin-bottom:10px">Upload foto murid membawa piala dan/atau foto sertifikat (minimal 1 foto) · Format JPG/PNG · Maks. 3MB per foto</small>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        {{-- Slot 1: Foto Murid + Bawa Piala --}}
        <div>
          <label for="inputFotoPiala" style="display:block;border:2px dashed var(--border);border-radius:10px;padding:24px 16px;text-align:center;cursor:pointer;height:100%">
            <div style="font-size:26px;margin-bottom:6px;color:#f59e0b;display:flex;justify-content:center"><iconify-icon icon="lucide:trophy"></iconify-icon></div>
            <div style="font-size:13px;font-weight:600">Foto Murid + Bawa Piala</div>
            <div id="labelFotoPiala" style="font-size:11px;color:var(--text-muted);margin-top:4px">Klik untuk upload foto</div>
            <img id="previewFotoPiala" src="" alt="" style="display:none;width:88px;height:88px;border-radius:8px;object-fit:cover;margin:10px auto 0">
          </label>
          <input type="file" name="foto_piala" id="inputFotoPiala" accept="image/jpeg,image/png"
                 style="display:none" onchange="previewFotoPrestasi(this, 'labelFotoPiala', 'previewFotoPiala')">
          @error('foto_piala') <small style="color:var(--danger);display:block;margin-top:4px">{{ $message }}</small> @enderror

          @if(isset($prestasi) && ! empty($prestasi->foto_piala))
            <div style="margin-top:10px;display:flex;align-items:center;gap:8px">
              <img src="{{ asset('storage/' . $prestasi->foto_piala) }}" alt="Foto Murid + Piala" style="width:54px;height:54px;border-radius:8px;object-fit:cover">
              <small style="color:var(--text-muted)">Foto saat ini (upload baru untuk mengganti).</small>
            </div>
          @endif
        </div>

        {{-- Slot 2: Foto Sertifikat --}}
        <div>
          <label for="inputFotoSertifikat" style="display:block;border:2px dashed var(--border);border-radius:10px;padding:24px 16px;text-align:center;cursor:pointer;height:100%">
            <div style="font-size:26px;margin-bottom:6px;color:var(--primary);display:flex;justify-content:center"><iconify-icon icon="lucide:scroll-text"></iconify-icon></div>
            <div style="font-size:13px;font-weight:600">Foto Sertifikat</div>
            <div id="labelFotoSertifikat" style="font-size:11px;color:var(--text-muted);margin-top:4px">Klik untuk upload foto sertifikat</div>
            <img id="previewFotoSertifikat" src="" alt="" style="display:none;width:88px;height:88px;border-radius:8px;object-fit:cover;margin:10px auto 0">
          </label>
          <input type="file" name="foto_sertifikat" id="inputFotoSertifikat" accept="image/jpeg,image/png"
                 style="display:none" onchange="previewFotoPrestasi(this, 'labelFotoSertifikat', 'previewFotoSertifikat')">
          @error('foto_sertifikat') <small style="color:var(--danger);display:block;margin-top:4px">{{ $message }}</small> @enderror

          @if(isset($prestasi) && ! empty($prestasi->foto_sertifikat))
            <div style="margin-top:10px;display:flex;align-items:center;gap:8px">
              <img src="{{ asset('storage/' . $prestasi->foto_sertifikat) }}" alt="Foto Sertifikat" style="width:54px;height:54px;border-radius:8px;object-fit:cover">
              <small style="color:var(--text-muted)">Foto saat ini (upload baru untuk mengganti).</small>
            </div>
          @endif
        </div>
      </div>
    </div>

    <div style="display:flex;gap:10px">
      <a href="{{ route('portal.prestasi.index') }}" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
      <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px"><iconify-icon icon="lucide:save"></iconify-icon> Simpan Prestasi</button>
    </div>
  </form>
</div>

<script>
function previewFotoPrestasi(input, labelId, previewId) {
  const label = document.getElementById(labelId);
  const preview = document.getElementById(previewId);

  if (input.files && input.files[0]) {
    label.textContent = input.files[0].name;
    const reader = new FileReader();
    reader.onload = function (e) {
      preview.src = e.target.result;
      preview.style.display = 'block';
    };
    reader.readAsDataURL(input.files[0]);
  } else {
    label.textContent = 'Klik untuk upload foto';
    preview.src = '';
    preview.style.display = 'none';
  }
}
</script>
@endsection
