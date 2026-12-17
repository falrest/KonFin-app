<?php $__env->startSection('content'); ?>
<section class="card narrow">
  <h3>Usaha dan Tarif</h3>
  <form class="form" method="POST" action="<?php echo e(route('admin.pengaturan.update')); ?>" novalidate>
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
    <label class="field">
      <span class="field-label">Nama usaha</span>
      <input name="businessName" value="<?php echo e(old('businessName', $settings['businessName'])); ?>">
    </label>
    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <label class="field">
        <span class="field-label">Tarif per unit - <?php echo e($prod); ?> (Rp)</span>
        <input type="number" min="1" step="1" inputmode="numeric" name="rates[<?php echo e($prod); ?>]" value="<?php echo e(old('rates.' . $prod, $settings['rates'][$prod] ?? 0)); ?>">
      </label>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php if($errors->any()): ?>
      <p class="form-error" role="alert"><?php echo e($errors->first()); ?></p>
    <?php endif; ?>
    <button class="btn btn-primary" type="submit">SIMPAN PENGATURAN</button>
  </form>
  <p class="muted mt">Tarif baru berlaku untuk gaji yang belum dibayar.</p>
</section>

<section class="card narrow mt">
  <h3>Data Contoh</h3>
  <p class="muted">Kembalikan semua data ke data contoh awal. Semua perubahan Anda akan hilang.</p>
  <button class="btn btn-danger-outline" type="button" data-modal-open="modal-reset-data"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'trash']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'trash']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Kembalikan Data Contoh</button>
</section>

<div class="modal-overlay" id="modal-reset-data" hidden>
  <div class="modal" role="dialog" aria-modal="true" aria-label="Kembalikan data contoh?">
    <h2 class="modal-title">Kembalikan data contoh?</h2>
    <div class="modal-body">
      <p class="modal-text">Semua data yang Anda masukkan akan dihapus dan diganti data contoh.</p>
    </div>
    <form method="POST" action="<?php echo e(route('admin.pengaturan.reset')); ?>">
      <?php echo csrf_field(); ?>
      <div class="modal-actions">
        <button type="submit" class="btn btn-danger">YA, KEMBALIKAN</button>
        <button type="button" class="btn btn-secondary" data-modal-close>KEMBALI</button>
      </div>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', ['pageTitle' => 'Pengaturan'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Asus\Downloads\KonFin-App-final\KonFin-App\resources\views/admin/pengaturan.blade.php ENDPATH**/ ?>