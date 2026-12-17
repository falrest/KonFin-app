<?php $__env->startSection('title', 'Masuk - KonveksiFin'); ?>
<?php $__env->startSection('bodyClass', 'login-body'); ?>

<?php $__env->startSection('body'); ?>
  <main class="login-card">
    <a class="login-back" href="<?php echo e(route('home')); ?>">&larr; Beranda</a>
    <p class="logo logo-big"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'shield']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'shield']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>KonveksiFin</p>
    <p class="tagline">Kelola Keuangan. Validasi Produksi.</p>

    <form id="loginForm" class="form login-form" method="POST" action="<?php echo e(route('login.post')); ?>" novalidate>
      <?php echo csrf_field(); ?>
      <label class="field">
        <span class="field-label">Email / Username</span>
        <input name="username" value="<?php echo e(old('username')); ?>" autocomplete="username" autocapitalize="none" placeholder="Contoh: karyawan">
      </label>
      <label class="field">
        <span class="field-label">Password</span>
        <input name="password" type="password" autocomplete="current-password" placeholder="Kata sandi">
      </label>
      <?php if($errors->any()): ?>
        <p class="form-error" id="loginError" role="alert"><?php echo e($errors->first()); ?></p>
      <?php endif; ?>
      <button class="btn btn-primary btn-lg btn-block" type="submit">MASUK</button>
    </form>

    <div class="demo">
      <p class="demo-title">Akun demo (tekan untuk mengisi otomatis)</p>
      <div class="demo-list">
        <button type="button" class="demo-item" data-demo-user="admin" data-demo-pass="admin123"><strong>Admin</strong><span>admin / admin123</span></button>
        <button type="button" class="demo-item" data-demo-user="karyawan" data-demo-pass="user123"><strong>Karyawan</strong><span>karyawan / user123</span></button>
      </div>
    </div>
  </main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Asus\Downloads\KonFin-App-final\KonFin-App\resources\views/auth/login.blade.php ENDPATH**/ ?>