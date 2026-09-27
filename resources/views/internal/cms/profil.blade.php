@extends('layouts.internal')

@section('title', 'CMS - Profil Sekolah')

@section('content')
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Kelola Profil Sekolah</h1>
      <p>Ubah deskripsi, visi, dan misi yang tampil di halaman Profil</p>
    </div>
  </div>
</div>

@if(session('success'))
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px">{{ session('success') }}</div>
@endif

<div class="card">
  <form method="POST" action="{{ route('portal.cms.profil.update') }}">
    @csrf
    @method('PUT')

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Deskripsi Sekolah</label>
      <textarea name="profil_deskripsi" rows="4" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">{{ old('profil_deskripsi', $profil_deskripsi ?: 'SD Negeri Sawahan 4 merupakan sekolah dasar negeri yang berlokasi di Kecamatan Sawahan, Kota Surabaya. Berdiri sejak tahun 1970, sekolah ini telah mendidik ribuan siswa dengan tenaga pengajar profesional dan berhasil meraih Akreditasi A.' }}</textarea>
      @error('profil_deskripsi') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Visi</label>
      <textarea name="profil_visi" rows="2" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">{{ old('profil_visi', $profil_visi ?: 'Terwujudnya peserta didik SDN Sawahan 4 yang berkarakter, berprestasi, dan berwawasan lingkungan' }}</textarea>
      @error('profil_visi') <small style="color:var(--danger)">{{ $message }}</small> @enderror
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Misi</label>
      <textarea name="profil_misi_lines" rows="6" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">{{ old('profil_misi_lines', $profil_misi_lines ?: "Meningkatkan kompetensi peserta didik sesuai standar kompetensi lulusan dan berkarakter profil pelajar Pancasila.\nMeningkatkan kompetensi SDM sesuai era revolusi industri.\nMempererat kerja sama dengan dunia usaha untuk meningkatkan daya saing.\nMelaksanakan manajemen sekolah yang adaptif, akuntabel, dan transparan.\nMewujudkan sekolah yang menyenangkan dan berwawasan lingkungan." ) }}</textarea>
      @error('profil_misi_lines') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      <small style="color:var(--text-muted)">Satu poin misi per baris. Setiap baris baru akan tampil sebagai poin bernomor.</small>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Link Video Profil (YouTube) <small style="font-weight:400;color:var(--text-muted)">(opsional)</small></label>
      <input type="url" name="profil_video_url" value="{{ old('profil_video_url', $profil_video_url ?? '') }}" placeholder="https://www.youtube.com/watch?v=..."
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      @error('profil_video_url') <small style="color:var(--danger)">{{ $message }}</small> @enderror
      <small style="color:var(--text-muted)">Tempel link video YouTube apa saja (link tonton biasa, bukan link embed) — otomatis diubah jadi tampilan video di halaman Beranda.</small>
    </div>

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan Perubahan</button>
  </form>
</div>
@endsection
