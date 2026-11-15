<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\Guru;
use App\Models\Konten;
use App\Models\Role;
use App\Models\Siswa;
use App\Models\User;
use App\Rules\NomorHpIndonesia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class CmsController extends Controller
{
    /**
     * Kunci pengaturan singleton untuk Beranda & Profil.
     * Disimpan sebagai baris Konten dengan jenis='pengaturan', kategori=kunci.
     */
    private const KUNCI_BERANDA = ['hero_badge', 'hero_judul', 'hero_deskripsi'];
    private const KUNCI_PROFIL  = ['profil_deskripsi', 'profil_visi', 'profil_misi', 'profil_video_url'];

    private function ambilPengaturan(string $jenis, array $kunci): array
    {
        $rows = Konten::where('jenis', $jenis)->whereIn('kategori', $kunci)->get()->keyBy('kategori');
        $hasil = [];
        foreach ($kunci as $k) {
            $hasil[$k] = $rows[$k]->isi ?? '';
        }
        return $hasil;
    }

    private function simpanPengaturan(string $jenis, array $data): void
    {
        foreach ($data as $kunci => $isi) {
            Konten::updateOrCreate(
                ['jenis' => $jenis, 'kategori' => $kunci],
                ['judul' => $kunci, 'isi' => $isi, 'published' => true, 'dibuat_oleh' => auth()->id()]
            );
        }
    }

    /* ================= BERANDA ================= */

    public function berandaEdit()
    {
        return view('internal.cms.beranda', $this->ambilPengaturan('beranda', self::KUNCI_BERANDA));
    }

    public function berandaUpdate(Request $request)
    {
        $data = $request->validate([
            'hero_badge'      => 'required|string|max:255',
            'hero_judul'      => 'required|string|max:255',
            'hero_deskripsi'  => 'required|string',
        ]);

        $this->simpanPengaturan('beranda', $data);

        return redirect()->route('portal.cms.beranda.edit')->with('success', 'Konten beranda berhasil diperbarui.');
    }

    /* ================= PROFIL ================= */

    public function profilEdit()
    {
        $data = $this->ambilPengaturan('profil', self::KUNCI_PROFIL);
        $data['profil_misi_lines'] = $data['profil_misi'];

        return view('internal.cms.profil', $data);
    }

    public function profilUpdate(Request $request)
    {
        $validated = $request->validate([
            'profil_deskripsi' => 'required|string',
            'profil_visi'      => 'required|string',
            'profil_misi_lines'=> 'required|string',
            'profil_video_url' => 'nullable|url|max:255',
        ]);

        $this->simpanPengaturan('profil', [
            'profil_deskripsi' => $validated['profil_deskripsi'],
            'profil_visi'      => $validated['profil_visi'],
            'profil_misi'      => $validated['profil_misi_lines'],
            'profil_video_url' => $validated['profil_video_url'] ?? '',
        ]);

        return redirect()->route('portal.cms.profil.edit')->with('success', 'Konten profil berhasil diperbarui.');
    }

    /* ================= BERITA ================= */

    public function beritaIndex(Request $request)
    {
        $query = Konten::where('jenis', 'berita');

        if ($request->filled('q')) {
            $query->where('judul', 'like', '%' . $request->q . '%');
        }

        return view('internal.cms.berita_index', [
            'berita' => $query->latest()->paginate(10)->withQueryString(),
        ]);
    }

    public function beritaCreate()
    {
        return view('internal.cms.berita_form');
    }

    public function beritaStore(Request $request)
    {
        $data = $this->validasiBerita($request);
        $data['gambar'] = $this->simpanGambar($request);
        $data['jenis'] = 'berita';
        $data['dibuat_oleh'] = auth()->id();

        Konten::create($data);

        return redirect()->route('portal.cms.berita.index')->with('success', 'Berita berhasil dipublikasikan.');
    }

    public function beritaEdit(Konten $berita)
    {
        abort_unless($berita->jenis === 'berita', 404);

        return view('internal.cms.berita_form', ['berita' => $berita]);
    }

    public function beritaUpdate(Request $request, Konten $berita)
    {
        abort_unless($berita->jenis === 'berita', 404);

        $data = $this->validasiBerita($request, $berita->id);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->simpanGambar($request);
            if ($berita->gambar) {
                Storage::disk('public')->delete($berita->gambar);
            }
        }

        $berita->update($data);

        return redirect()->route('portal.cms.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function beritaDestroy(Konten $berita)
    {
        abort_unless($berita->jenis === 'berita', 404);

        if ($berita->gambar) {
            Storage::disk('public')->delete($berita->gambar);
        }
        $berita->delete();

        return redirect()->route('portal.cms.berita.index')->with('success', 'Berita berhasil dihapus.');
    }

    public function beritaTogglePublish(Konten $berita)
    {
        abort_unless($berita->jenis === 'berita', 404);

        $berita->update(['published' => ! $berita->published]);

        return back()->with('success', $berita->published ? 'Berita dipublikasikan.' : 'Berita disembunyikan dari publik.');
    }

    private function validasiBerita(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'judul'    => 'required|string|max:200',
            'kategori' => 'required|string|max:50',
            'isi'      => 'required|string',
            'gambar'   => 'nullable|image|max:2048',
            'published'=> 'nullable|boolean',
        ]) + ['published' => $request->boolean('published')];
    }

    private function simpanGambar(Request $request): ?string
    {
        if (! $request->hasFile('gambar')) {
            return null;
        }

        return $request->file('gambar')->store('berita', 'public');
    }

    /* ================= DATA GURU (foto & profil tenaga pendidik) ================= */

    public function guruIndex(Request $request)
    {
        $query = Guru::query();

        if ($request->filled('q')) {
            $query->where('nama_lengkap', 'like', '%' . $request->q . '%');
        }

        return view('internal.cms.guru_index', [
            'guru' => $query->orderBy('nama_lengkap')->paginate(15)->withQueryString(),
        ]);
    }

    public function guruCreate()
    {
        return view('internal.cms.guru_create', [
            'roles' => Role::orderBy('nama_role')->get(),
        ]);
    }

    public function guruStore(Request $request)
    {
        $data = $request->validate([
            'nama'               => 'required|string|max:150',
            'username'           => 'required|string|max:100|unique:users,username',
            'email'              => 'nullable|email|max:150|unique:users,email',
            'password'           => 'required|string|min:6|confirmed',
            'role_id'            => 'required|exists:roles,id',
            'nip'                => 'required|string|max:30|unique:guru,nip',
            'jabatan'            => 'nullable|string|max:100',
            'status_kepegawaian' => 'nullable|in:PNS,PPPK,PPPK PW,GTT,PTT',
            'mapel'              => 'nullable|string|max:100',
            'no_telepon'         => ['nullable', 'string', 'max:20', new NomorHpIndonesia],
            'foto'               => 'nullable|image|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('guru', 'public');
        }

        DB::transaction(function () use ($data, $fotoPath, $request) {
            $user = User::create([
                'nama'      => $data['nama'],
                'username'  => $data['username'],
                'email'     => $data['email'] ?? null,
                'password'  => Hash::make($data['password']),
                'role_id'   => $data['role_id'],
                'is_active' => true,
            ]);

            Guru::create([
                'user_id'            => $user->id,
                'nip'                => $data['nip'],
                'nama_lengkap'       => $data['nama'],
                'jabatan'            => $data['jabatan'] ?? null,
                'status_kepegawaian' => $data['status_kepegawaian'] ?? null,
                'mapel'              => $data['mapel'] ?? null,
                'no_telepon'         => $data['no_telepon'] ?? null,
                'foto'               => $fotoPath,
                'tampil_di_website'  => $request->boolean('tampil_di_website'),
                'aktif'              => true,
            ]);
        });

        return redirect()->route('portal.cms.guru.index')->with('success', 'Tenaga pendidik / guru baru berhasil ditambahkan.');
    }

    public function guruEdit(Guru $guru)
    {
        return view('internal.cms.guru_form', ['guru' => $guru]);
    }

    public function guruUpdate(Request $request, Guru $guru)
    {
        $data = $request->validate([
            'jabatan'            => 'nullable|string|max:100',
            'status_kepegawaian' => 'nullable|in:PNS,PPPK,PPPK PW,GTT,PTT',
            'mapel'              => 'nullable|string|max:100',
            'foto'               => 'nullable|image|max:2048',
        ]);

        $data['tampil_di_website'] = $request->boolean('tampil_di_website');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('guru', 'public');
            if ($guru->foto) {
                Storage::disk('public')->delete($guru->foto);
            }
        }

        $guru->update($data);

        return redirect()->route('portal.cms.guru.index')->with('success', 'Profil guru berhasil diperbarui.');
    }

    /* ================= PROFIL SAYA (self-service, semua role) ================= */

    public function profilSayaEdit()
    {
        $guru = auth()->user()->guru;

        return view('internal.cms.profil_saya', ['guru' => $guru]);
    }

    public function profilSayaUpdate(Request $request)
    {
        $guru = auth()->user()->guru;
        abort_unless($guru, 404, 'Data kepegawaian tidak ditemukan.');

        $data = $request->validate([
            'no_telepon' => ['nullable', 'string', 'max:20', new \App\Rules\NomorHpIndonesia],
            'foto'       => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('guru', 'public');
            if ($guru->foto) {
                Storage::disk('public')->delete($guru->foto);
            }
        }

        $guru->update($data);

        return redirect()->route('portal.cms.profil-saya.edit')->with('success', 'Foto & data diri berhasil diperbarui.');
    }

    /* ================= DATA ALUMNI ================= */

    public function alumniIndex(Request $request)
    {
        $query = Alumni::with('siswa');

        if ($request->filled('q')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->q . '%');
            });
        }

        return view('internal.cms.alumni_index', [
            'alumni' => $query->latest()->paginate(15)->withQueryString(),
        ]);
    }

    public function alumniCreate()
    {
        return view('internal.cms.alumni_form', [
            'daftarSiswa' => Siswa::whereDoesntHave('alumni')->orderBy('nama_lengkap')->get(),
        ]);
    }

    public function alumniStore(Request $request)
    {
        $data = $this->validasiAlumni($request);
        $data['foto'] = $this->simpanFotoAlumni($request);

        Alumni::create($data);

        return redirect()->route('portal.cms.alumni.index')->with('success', 'Data alumni berhasil ditambahkan.');
    }

    public function alumniEdit(Alumni $alumnus)
    {
        return view('internal.cms.alumni_form', [
            'alumnus'     => $alumnus,
            'daftarSiswa' => Siswa::whereDoesntHave('alumni')->orWhere('id', $alumnus->siswa_id)->orderBy('nama_lengkap')->get(),
        ]);
    }

    public function alumniUpdate(Request $request, Alumni $alumnus)
    {
        $data = $this->validasiAlumni($request, $alumnus->id);

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->simpanFotoAlumni($request);
            if ($alumnus->foto) {
                Storage::disk('public')->delete($alumnus->foto);
            }
        }

        $alumnus->update($data);

        return redirect()->route('portal.cms.alumni.index')->with('success', 'Data alumni berhasil diperbarui.');
    }

    public function alumniDestroy(Alumni $alumnus)
    {
        if ($alumnus->foto) {
            Storage::disk('public')->delete($alumnus->foto);
        }
        $alumnus->delete();

        return redirect()->route('portal.cms.alumni.index')->with('success', 'Data alumni berhasil dihapus.');
    }

    public function alumniTogglePublish(Alumni $alumnus)
    {
        $alumnus->update(['tampil_publik' => ! $alumnus->tampil_publik]);

        return back()->with('success', $alumnus->tampil_publik ? 'Alumni ditampilkan di halaman publik.' : 'Alumni disembunyikan dari halaman publik.');
    }

    private function validasiAlumni(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'siswa_id'      => 'required|exists:siswa,id|unique:alumni,siswa_id' . ($ignoreId ? ",$ignoreId" : ''),
            'angkatan'      => 'required|digits:4',
            'jalur_masuk'   => 'nullable|string|max:100',
            'cita_cita'     => 'nullable|string|max:150',
            'sekolah_lanjut'=> 'nullable|string|max:150',
            'tampil_publik' => 'nullable|boolean',
        ]) + ['tampil_publik' => $request->boolean('tampil_publik')];
    }

    private function simpanFotoAlumni(Request $request): ?string
    {
        if (! $request->hasFile('foto')) {
            return null;
        }

        return $request->file('foto')->store('alumni', 'public');
    }
}
