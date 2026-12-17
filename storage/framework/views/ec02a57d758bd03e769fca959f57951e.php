<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $__env->yieldContent('title', 'KonveksiFin'); ?></title>
  <?php echo $__env->yieldContent('meta'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('css/konveksifin.css')); ?>?v=<?php echo e(filemtime(public_path('css/konveksifin.css'))); ?>">
</head>
<body class="<?php echo $__env->yieldContent('bodyClass'); ?>" <?php if(session('open_modal')): ?> data-open-modal="<?php echo e(session('open_modal')); ?>" <?php endif; ?>>
  <?php echo $__env->yieldContent('body'); ?>

  <?php if(auth()->guard()->check()): ?>
    <div class="modal-overlay" id="modal-logout" hidden>
      <div class="modal" role="dialog" aria-modal="true" aria-label="Konfirmasi logout">
        <h2 class="modal-title">Apakah Anda ingin logout?</h2>
        <div class="modal-body">
          <p class="modal-text">Sesi Anda akan diakhiri dan Anda perlu login kembali untuk masuk ke sistem.</p>
        </div>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
          <?php echo csrf_field(); ?>
          <div class="modal-actions">
            <button type="submit" class="btn btn-danger">YA, LOGOUT</button>
            <button type="button" class="btn btn-secondary" data-modal-close>BATAL</button>
          </div>
        </form>
      </div>
    </div>
  <?php endif; ?>

  <?php if (isset($component)) { $__componentOriginal7cfab914afdd05940201ca0b2cbc009b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7cfab914afdd05940201ca0b2cbc009b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.toast','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('toast'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7cfab914afdd05940201ca0b2cbc009b)): ?>
<?php $attributes = $__attributesOriginal7cfab914afdd05940201ca0b2cbc009b; ?>
<?php unset($__attributesOriginal7cfab914afdd05940201ca0b2cbc009b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7cfab914afdd05940201ca0b2cbc009b)): ?>
<?php $component = $__componentOriginal7cfab914afdd05940201ca0b2cbc009b; ?>
<?php unset($__componentOriginal7cfab914afdd05940201ca0b2cbc009b); ?>
<?php endif; ?>

  <script src="<?php echo e(asset('js/konveksifin-ui.js')); ?>?v=<?php echo e(filemtime(public_path('js/konveksifin-ui.js'))); ?>"></script>
  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\Asus\Downloads\KonFin-App-final\KonFin-App\resources\views/layouts/base.blade.php ENDPATH**/ ?>