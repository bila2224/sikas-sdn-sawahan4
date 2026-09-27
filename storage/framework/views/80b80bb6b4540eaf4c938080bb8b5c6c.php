<?php $__env->startSection('title', 'CMS - Profil Sekolah'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Kelola Profil Sekolah</h1>
      <p>Ubah deskripsi, visi, dan misi yang tampil di halaman Profil</p>
    </div>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="card">
  <form method="POST" action="<?php echo e(route('portal.cms.profil.update')); ?>">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Deskripsi Sekolah</label>
      <textarea name="profil_deskripsi" rows="4" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px"><?php echo e(old('profil_deskripsi', $profil_deskripsi ?: 'SD Negeri Sawahan 4 merupakan sekolah dasar negeri yang berlokasi di Kecamatan Sawahan, Kota Surabaya. Berdiri sejak tahun 1970, sekolah ini telah mendidik ribuan siswa dengan tenaga pengajar profesional dan berhasil meraih Akreditasi A.'); ?></textarea>
      <?php $__errorArgs = ['profil_deskripsi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div style="margin-bottom:16px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Visi</label>
      <textarea name="profil_visi" rows="2" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px"><?php echo e(old('profil_visi', $profil_visi ?: 'Terwujudnya peserta didik SDN Sawahan 4 yang berkarakter, berprestasi, dan berwawasan lingkungan'); ?></textarea>
      <?php $__errorArgs = ['profil_visi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Misi</label>
      <textarea name="profil_misi_lines" rows="6" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px"><?php echo e(old('profil_misi_lines', $profil_misi_lines ?: "Meningkatkan kompetensi peserta didik sesuai standar kompetensi lulusan dan berkarakter profil pelajar Pancasila.\nMeningkatkan kompetensi SDM sesuai era revolusi industri.\nMempererat kerja sama dengan dunia usaha untuk meningkatkan daya saing.\nMelaksanakan manajemen sekolah yang adaptif, akuntabel, dan transparan.\nMewujudkan sekolah yang menyenangkan dan berwawasan lingkungan." )); ?></textarea>
      <?php $__errorArgs = ['profil_misi_lines'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      <small style="color:var(--text-muted)">Satu poin misi per baris. Setiap baris baru akan tampil sebagai poin bernomor.</small>
    </div>

    <div style="margin-bottom:24px">
      <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Link Video Profil (YouTube) <small style="font-weight:400;color:var(--text-muted)">(opsional)</small></label>
      <input type="url" name="profil_video_url" value="<?php echo e(old('profil_video_url', $profil_video_url ?? '')); ?>" placeholder="https://www.youtube.com/watch?v=..."
             style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px">
      <?php $__errorArgs = ['profil_video_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      <small style="color:var(--text-muted)">Tempel link video YouTube apa saja (link tonton biasa, bukan link embed) — otomatis diubah jadi tampilan video di halaman Beranda.</small>
    </div>

    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">Simpan Perubahan</button>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\sikas-sdn-sawahan4-FULL\sikas-sdn-sawahan4\resources\views/internal/cms/profil.blade.php ENDPATH**/ ?>