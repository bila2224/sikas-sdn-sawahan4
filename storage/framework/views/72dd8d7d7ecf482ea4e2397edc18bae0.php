<?php $__env->startSection('title', 'Login - Portal SDN Sawahan 4'); ?>

<?php $__env->startSection('content'); ?>
<div style="min-height:70vh;display:flex;align-items:center;justify-content:center;padding:40px 24px;background:linear-gradient(135deg,rgba(7,89,133,.08),rgba(38,182,247,.08))">
  <div style="background:#fff;border-radius:20px;padding:40px 36px;width:100%;max-width:400px;box-shadow:0 25px 60px rgba(7,89,133,.18);position:relative">

    <a href="<?php echo e(route('home')); ?>" title="Tutup" style="position:absolute;top:18px;right:18px;color:var(--text3);font-size:18px;text-decoration:none">✕</a>

    <div style="text-align:center;margin-bottom:28px">
      <div style="font-size:44px;margin-bottom:8px">🏫</div>
      <div style="color:var(--text);font-size:19px;font-weight:800">Portal SDN Sawahan 4</div>
      <div style="color:var(--secondary);font-size:12px;font-weight:600;margin-top:2px">Khusus Guru &amp; Admin</div>
    </div>

    <?php if($errors->any()): ?>
      <div style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;font-size:12px;padding:10px 14px;border-radius:8px;margin-bottom:18px">
        <?php echo e($errors->first()); ?>

      </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login.attempt')); ?>">
      <?php echo csrf_field(); ?>
      <label style="color:var(--text);font-size:12px;font-weight:700;display:block;margin-bottom:6px">NIP</label>
      <input type="text" name="nip" value="<?php echo e(old('nip')); ?>" required autofocus inputmode="numeric" placeholder="Masukkan NIP"
             style="width:100%;padding:12px 14px;border-radius:10px;border:1.5px solid var(--gray2);background:var(--sec-lt);color:var(--text);font-family:inherit;font-size:14px;margin-bottom:18px;outline:none">

      <label style="color:var(--text);font-size:12px;font-weight:700;display:block;margin-bottom:6px">Kata Kunci</label>
      <input type="password" name="password" required placeholder="Masukkan kata kunci"
             style="width:100%;padding:12px 14px;border-radius:10px;border:1.5px solid var(--secondary);background:#fff;color:var(--text);font-family:inherit;font-size:14px;margin-bottom:24px;outline:none">

      <button type="submit" style="width:100%;background:var(--secondary);color:#fff;border:none;padding:14px;border-radius:10px;font-family:inherit;font-size:14px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px">
        Masuk <span>→</span>
      </button>
    </form>

    <div style="text-align:center;margin-top:20px;font-size:11px;color:var(--text3);line-height:1.6">
      ⚠️ 5x percobaan gagal akan menjedakan akun selama 15 menit.<br>
      Lupa akun? Hubungi admin sekolah untuk reset akses.
    </div>

    <?php if(config('app.env') !== 'production'): ?>
      <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--gray1);text-align:center;font-size:10px;color:var(--text3)">
        Demo: <b>198001012020121001</b>/Admin@123 · <b>199203152019032001</b>/Guru@123 · <b>197005101995122001</b>/Kepsek@123
      </div>
    <?php endif; ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\sikas-sdn-sawahan4-FULL\sikas-sdn-sawahan4\resources\views/auth/login.blade.php ENDPATH**/ ?>