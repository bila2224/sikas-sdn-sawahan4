<?php $__env->startSection('title', isset($mbr) ? 'Edit Data Penerima GAMIS' : 'Tambah Data Penerima GAMIS'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1><?php echo e(isset($mbr) ? '✏️ Edit Data Penerima GAMIS' : '+ Tambah Data Siswa GAMIS'); ?></h1>
      <p>Pilih siswa penerima bantuan GAMIS, lalu lengkapi data ukuran seragam dan perlengkapan siswa</p>
    </div>
    <a href="<?php echo e(route('portal.mbr.index')); ?>" class="ph-tag" style="text-decoration:none">← Kembali</a>
  </div>
</div>

<form method="POST" action="<?php echo e(isset($mbr) ? route('portal.mbr.update', $mbr->id) : route('portal.mbr.store')); ?>">
  <?php echo csrf_field(); ?>
  <?php if(isset($mbr)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

    <div class="card">
      <div class="card-header"><h3>🧑 Pilih Siswa Penerima</h3></div>

      <div style="margin-bottom:16px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Cari & Pilih Siswa *</label>
        <select name="siswa_id" required <?php echo e(isset($mbr) ? 'disabled' : ''); ?> style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
          <option value="">— Pilih siswa —</option>
          <?php $__currentLoopData = $daftarSiswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($s->id); ?>" <?php echo e(old('siswa_id', $mbr->siswa_id ?? '') == $s->id ? 'selected' : ''); ?>><?php echo e($s->nama_lengkap); ?> (<?php echo e($s->nis); ?>)</option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php if(isset($mbr)): ?><input type="hidden" name="siswa_id" value="<?php echo e($mbr->siswa_id); ?>"><?php endif; ?>
        <?php $__errorArgs = ['siswa_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small style="color:var(--danger)"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jenis Bantuan *</label>
          <select name="jenis_bantuan" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="GAMIS" <?php echo e(old('jenis_bantuan', $mbr->jenis_bantuan ?? 'GAMIS') == 'GAMIS' ? 'selected' : ''); ?>>GAMIS (Keluarga Miskin)</option>
            <option value="MBR" <?php echo e(old('jenis_bantuan', $mbr->jenis_bantuan ?? '') == 'MBR' ? 'selected' : ''); ?>>MBR</option>
          </select>
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tahun Ajaran *</label>
          <input type="text" value="<?php echo e($mbr->tahunAjaran->nama ?? optional($tahunAjaranAktif ?? null)->nama ?? '-'); ?>" disabled
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;background:#f5f5f5">
          <input type="hidden" name="tahun_ajaran_id" value="<?php echo e(old('tahun_ajaran_id', $mbr->tahun_ajaran_id ?? optional($tahunAjaranAktif ?? null)->id)); ?>">
        </div>
      </div>

      <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;border-top:1px solid var(--border);padding-top:16px">Ukuran Sepatu</div>
      <div style="margin-bottom:20px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Nomor Sepatu</label>
        <input type="text" name="nomor_sepatu" list="daftar_sepatu" value="<?php echo e(old('nomor_sepatu', $mbr->nomor_sepatu ?? '')); ?>" placeholder="Contoh: 34, 36"
               style="width:100%;max-width:180px;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        <datalist id="daftar_sepatu">
          <?php $__currentLoopData = range(30, 42); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($s); ?>">
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </datalist>
      </div>

      <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;border-top:1px solid var(--border);padding-top:16px">Ukuran Baju/Atasan</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jenis Lengan</label>
          <select name="jenis_lengan" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="Lengan Panjang" <?php echo e(old('jenis_lengan', $mbr->jenis_lengan ?? 'Lengan Panjang') == 'Lengan Panjang' ? 'selected' : ''); ?>>Lengan Panjang</option>
            <option value="Lengan Pendek" <?php echo e(old('jenis_lengan', $mbr->jenis_lengan ?? '') == 'Lengan Pendek' ? 'selected' : ''); ?>>Lengan Pendek</option>
          </select>
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Ukuran Atasan</label>
          <select name="ukuran_atasan" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="">— Pilih Ukuran Atasan —</option>
            <?php
              $valAtasan = old('ukuran_atasan', $mbr->ukuran_atasan ?? '');
            ?>
            <optgroup label="Standar Padanan (Nomor / Huruf / Pola)">
              <?php $__currentLoopData = [
                '3 / S'   => '3 / S / 10 — Kecil (Kelas 1 - 2)',
                '4 / M'   => '4 / M / 20 — Sedang (Kelas 3 - 4)',
                '5 / L'   => '5 / L / 30 — Besar (Kelas 5 - 6)',
                '6 / XL'  => '6 / XL — Ekstra Besar (Jumbo)',
                '7 / XXL' => '7 / XXL — Super Jumbo',
              ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($key); ?>" <?php echo e(($valAtasan === $key || ($key === '3 / S' && in_array($valAtasan, ['3', 'S', '10'])) || ($key === '4 / M' && in_array($valAtasan, ['4', 'M', '20'])) || ($key === '5 / L' && in_array($valAtasan, ['5', 'L', '30'])) || ($key === '6 / XL' && in_array($valAtasan, ['6', 'XL'])) || ($key === '7 / XXL' && in_array($valAtasan, ['7', 'XXL']))) ? 'selected' : ''); ?>><?php echo e($lbl); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </optgroup>
            <optgroup label="Hanya Nomor SD (3, 4, 5, ...)">
              <?php $__currentLoopData = ['3', '4', '5', '6', '7']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($num); ?>" <?php echo e($valAtasan === $num ? 'selected' : ''); ?>>Nomor <?php echo e($num); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </optgroup>
            <optgroup label="Hanya Huruf (S, M, L, ...)">
              <?php $__currentLoopData = ['S', 'M', 'L', 'XL', 'XXL']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hrf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($hrf); ?>" <?php echo e($valAtasan === $hrf ? 'selected' : ''); ?>>Ukuran <?php echo e($hrf); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </optgroup>
            <optgroup label="Hanya Angka Pola (10, 20, 30)">
              <?php $__currentLoopData = ['10', '20', '30']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pla): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($pla); ?>" <?php echo e($valAtasan === $pla ? 'selected' : ''); ?>>Nomor <?php echo e($pla); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </optgroup>
            <?php if($valAtasan && !in_array($valAtasan, ['3/S','3 / S','4/M','4 / M','5/L','5 / L','6/XL','6 / XL','7/XXL','7 / XXL','3','4','5','6','7','S','M','L','XL','XXL','10','20','30'])): ?>
              <option value="<?php echo e($valAtasan); ?>" selected><?php echo e($valAtasan); ?> (Kustom)</option>
            <?php endif; ?>
          </select>
          <small style="color:var(--text-muted);display:block;margin-top:4px;font-size:11px">💡 <em>Padanan: 3 / S / 10 (Kls 1-2) • 4 / M / 20 (Kls 3-4) • 5 / L / 30 (Kls 5-6)</em></small>
        </div>
      </div>

      <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;border-top:1px solid var(--border);padding-top:16px">Ukuran Celana</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Jenis Celana</label>
          <select name="jenis_celana" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="Celana Panjang" <?php echo e(old('jenis_celana', $mbr->jenis_celana ?? 'Celana Panjang') == 'Celana Panjang' ? 'selected' : ''); ?>>Celana Panjang</option>
            <option value="Celana Pendek" <?php echo e(old('jenis_celana', $mbr->jenis_celana ?? '') == 'Celana Pendek' ? 'selected' : ''); ?>>Celana Pendek</option>
          </select>
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Ukuran Celana</label>
          <select name="ukuran_celana" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="">— Pilih Ukuran Celana —</option>
            <?php
              $valCelana = old('ukuran_celana', $mbr->ukuran_celana ?? '');
            ?>
            <optgroup label="Standar Padanan (Nomor SD / Estimasi Kelas)">
              <option value="20" <?php echo e($valCelana === '20' ? 'selected' : ''); ?>>Nomor 20 (Setara S / Kelas 1)</option>
              <option value="22" <?php echo e($valCelana === '22' ? 'selected' : ''); ?>>Nomor 22 (Setara S-M / Kelas 2)</option>
              <option value="24" <?php echo e($valCelana === '24' ? 'selected' : ''); ?>>Nomor 24 (Setara M / Kelas 3)</option>
              <option value="26" <?php echo e($valCelana === '26' ? 'selected' : ''); ?>>Nomor 26 (Setara M-L / Kelas 4)</option>
              <option value="28" <?php echo e($valCelana === '28' ? 'selected' : ''); ?>>Nomor 28 (Setara L / Kelas 5)</option>
              <option value="30" <?php echo e($valCelana === '30' ? 'selected' : ''); ?>>Nomor 30 (Setara XL / Kelas 6)</option>
              <option value="32" <?php echo e($valCelana === '32' ? 'selected' : ''); ?>>Nomor 32 (Jumbo)</option>
            </optgroup>
            <optgroup label="Nomor Celana Lengkap (20 s/d 30)">
              <?php $__currentLoopData = range(20, 30); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($num); ?>" <?php echo e($valCelana === (string)$num ? 'selected' : ''); ?>>Nomor <?php echo e($num); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </optgroup>
            <optgroup label="Standar Huruf (Celana Karet)">
              <?php $__currentLoopData = ['S', 'M', 'L', 'XL', 'XXL']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hrf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($hrf); ?>" <?php echo e($valCelana === $hrf ? 'selected' : ''); ?>>Ukuran <?php echo e($hrf); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </optgroup>
            <?php if($valCelana && !in_array($valCelana, array_merge(array_map('strval', range(20, 32)), ['S','M','L','XL','XXL']))): ?>
              <option value="<?php echo e($valCelana); ?>" selected><?php echo e($valCelana); ?> (Kustom)</option>
            <?php endif; ?>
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
          <?php
            $valOlahraga = old('ukuran_baju_olahraga', $mbr->ukuran_baju_olahraga ?? '');
          ?>
          <optgroup label="Standar Padanan (Nomor / Huruf)">
            <?php $__currentLoopData = [
              '3 / S'   => '3 / S — Kecil (Kelas 1 - 2)',
              '4 / M'   => '4 / M — Sedang (Kelas 3 - 4)',
              '5 / L'   => '5 / L — Besar (Kelas 5 - 6)',
              '6 / XL'  => '6 / XL — Ekstra / Jumbo',
              '7 / XXL' => '7 / XXL — Super Jumbo',
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($key); ?>" <?php echo e(($valOlahraga === $key || ($key === '3 / S' && in_array($valOlahraga, ['3', 'S', '10'])) || ($key === '4 / M' && in_array($valOlahraga, ['4', 'M', '20'])) || ($key === '5 / L' && in_array($valOlahraga, ['5', 'L', '30'])) || ($key === '6 / XL' && in_array($valOlahraga, ['6', 'XL'])) || ($key === '7 / XXL' && in_array($valOlahraga, ['7', 'XXL']))) ? 'selected' : ''); ?>><?php echo e($lbl); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </optgroup>
          <optgroup label="Standar Huruf S/M/L">
            <?php $__currentLoopData = ['S', 'M', 'L', 'XL', 'XXL']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hrf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($hrf); ?>" <?php echo e($valOlahraga === $hrf ? 'selected' : ''); ?>>Ukuran <?php echo e($hrf); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </optgroup>
          <optgroup label="Standar Nomor SD (3, 4, 5, ...)">
            <?php $__currentLoopData = ['3', '4', '5', '6', '7']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($num); ?>" <?php echo e($valOlahraga === $num ? 'selected' : ''); ?>>Nomor <?php echo e($num); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </optgroup>
          <?php if($valOlahraga && !in_array($valOlahraga, ['3/S','3 / S','4/M','4 / M','5/L','5 / L','6/XL','6 / XL','7/XXL','7 / XXL','3','4','5','6','7','S','M','L','XL','XXL','10','20','30'])): ?>
            <option value="<?php echo e($valOlahraga); ?>" selected><?php echo e($valOlahraga); ?> (Kustom)</option>
          <?php endif; ?>
        </select>
        <small style="color:var(--text-muted);display:block;margin-top:4px;font-size:11px">💡 <em>Padanan: 3 / S (Kls 1-2) • 4 / M (Kls 3-4) • 5 / L (Kls 5-6)</em></small>
      </div>

      <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;border-top:1px solid var(--border);padding-top:16px">Topi & Dasi</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Topi</label>
          <select name="topi_diperlukan" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="1" <?php echo e(old('topi_diperlukan', $mbr->topi_diperlukan ?? true) ? 'selected' : ''); ?>>Perlu</option>
            <option value="0" <?php echo e(! old('topi_diperlukan', $mbr->topi_diperlukan ?? true) ? 'selected' : ''); ?>>Tidak Perlu</option>
          </select>
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Dasi</label>
          <select name="dasi_diperlukan" style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="1" <?php echo e(old('dasi_diperlukan', $mbr->dasi_diperlukan ?? true) ? 'selected' : ''); ?>>Perlu</option>
            <option value="0" <?php echo e(! old('dasi_diperlukan', $mbr->dasi_diperlukan ?? true) ? 'selected' : ''); ?>>Tidak Perlu</option>
          </select>
        </div>
      </div>

      <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;border-top:1px solid var(--border);padding-top:16px">Status Penyaluran</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Status</label>
          <select name="status_penyaluran" required style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
            <option value="menunggu" <?php echo e(old('status_penyaluran', $mbr->status_penyaluran ?? 'menunggu') == 'menunggu' ? 'selected' : ''); ?>>Menunggu</option>
            <option value="disalurkan" <?php echo e(old('status_penyaluran', $mbr->status_penyaluran ?? '') == 'disalurkan' ? 'selected' : ''); ?>>Disalurkan</option>
          </select>
        </div>
        <div>
          <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Tanggal Penyaluran</label>
          <input type="date" name="tanggal_penyaluran" value="<?php echo e(old('tanggal_penyaluran', isset($mbr->tanggal_penyaluran) ? $mbr->tanggal_penyaluran->format('Y-m-d') : '')); ?>"
                 min="2000-01-01" max="<?php echo e(now()->format('Y-m-d')); ?>"
                 style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px">
        </div>
      </div>

      <div style="margin-bottom:20px">
        <label style="font-size:12px;font-weight:600;display:block;margin-bottom:6px">Catatan (opsional)</label>
        <textarea name="catatan" rows="4" placeholder="Catatan tambahan terkait bantuan..."
                  style="width:100%;border:1px solid var(--border);border-radius:8px;padding:10px 12px;font-family:inherit;font-size:13px"><?php echo e(old('catatan', $mbr->catatan ?? '')); ?></textarea>
      </div>
    </div>
  </div>

  <div style="margin-top:20px;display:flex;justify-content:flex-end;gap:10px">
    <a href="<?php echo e(route('portal.mbr.index')); ?>" style="background:#eee;color:var(--text-main);border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;text-decoration:none">Batal</a>
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:700;cursor:pointer">💾 Simpan Data Siswa GAMIS</button>
  </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\PA KU\sikas-sdn-sawahan4\resources\views/internal/mbr/form.blade.php ENDPATH**/ ?>