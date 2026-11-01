<?php $__env->startSection('title', 'Kelola Pengguna'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
  <div class="ph-row">
    <div>
      <h1>Kelola Pengguna</h1>
      <p>Kelola akun dan hak akses (role) seluruh pengguna sistem</p>
    </div>
  </div>
</div>

<?php if(session('success')): ?>
  <div class="card" style="background:#e8f8f0;border:1px solid #a3d9b8;color:#1a7a4a;padding:14px 18px;font-size:13px"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if(session('error')): ?>
  <div class="card" style="background:#fde8e8;border:1px solid #f0b8b8;color:#8a1a1a;padding:14px 18px;font-size:13px"><?php echo e(session('error')); ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <h3>👥 Daftar Pengguna</h3>
    <a class="card-link" href="<?php echo e(route('portal.users.create')); ?>">+ Tambah Pengguna</a>
  </div>

  <form method="GET" action="<?php echo e(route('portal.users.index')); ?>" style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap">
    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama / username..."
           style="flex:1;min-width:180px;border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-family:inherit;font-size:12px">
    <select name="role_id" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      <option value="">Semua Role</option>
      <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($r->id); ?>" <?php echo e(request('role_id') == $r->id ? 'selected' : ''); ?>><?php echo e($r->nama_role); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <select name="status" onchange="this.form.submit()" style="border:1px solid var(--border);border-radius:8px;padding:8px 12px;font-size:12px">
      <option value="">Semua Status</option>
      <option value="aktif" <?php echo e(request('status') == 'aktif' ? 'selected' : ''); ?>>Aktif</option>
      <option value="nonaktif" <?php echo e(request('status') == 'nonaktif' ? 'selected' : ''); ?>>Nonaktif</option>
    </select>
    <button type="submit" style="background:var(--primary);color:#fff;border:none;border-radius:8px;padding:8px 16px;font-size:12px;font-weight:600;cursor:pointer">Filter</button>
  </form>

  <table class="mini-table">
    <thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>Status</th><th>Login Terakhir</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><?php echo e($u->nama); ?></td>
          <td><?php echo e($u->username); ?></td>
          <td><span class="pill" style="background:#e6f1fb;color:#1a5276"><?php echo e($u->role->nama_role); ?></span></td>
          <td>
            <?php if($u->id !== auth()->id()): ?>
              <form method="POST" action="<?php echo e(route('portal.users.toggle', $u->id)); ?>" style="display:inline">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <button type="submit" class="pill" style="border:none;cursor:pointer;<?php echo e($u->is_active ? 'background:#e8f8f0;color:#1a7a4a' : 'background:#fde8e8;color:#8a1a1a'); ?>">
                  <?php echo e($u->is_active ? 'Aktif' : 'Nonaktif'); ?>

                </button>
              </form>
            <?php else: ?>
              <span class="pill" style="background:#e8f8f0;color:#1a7a4a">Aktif (Anda)</span>
            <?php endif; ?>
          </td>
          <td><?php echo e($u->last_login ? $u->last_login->diffForHumans() : 'Belum pernah login'); ?></td>
          <td>
            <a href="<?php echo e(route('portal.users.edit', $u->id)); ?>" style="color:var(--primary);font-size:12px;text-decoration:none;margin-right:8px">Edit</a>
            <?php if($u->id !== auth()->id()): ?>
              <form method="POST" action="<?php echo e(route('portal.users.destroy', $u->id)); ?>" style="display:inline" onsubmit="return confirm('Hapus akun ini? Tindakan tidak bisa dibatalkan.')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button type="submit" style="color:var(--danger);font-size:12px;background:none;border:none;cursor:pointer;padding:0">Hapus</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" style="text-align:center;color:var(--text-muted)">Belum ada pengguna.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div style="margin-top:16px"><?php echo e($users->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.internal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Dhani\Kuliah\Proyek Akhir Kuliah\Full ver 1\sikas-sdn-sawahan4\resources\views/internal/users/index.blade.php ENDPATH**/ ?>