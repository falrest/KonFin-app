<?php $__env->startSection('content'); ?>
<?php use App\Support\Fmt; ?>
<div class="toolbar">
  <button class="btn btn-primary" type="button" data-modal-open="modal-add-employee"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Tambah Karyawan</button>
</div>

<section class="card">
  <h3>Karyawan Aktif (<?php echo e($rows->count()); ?>)</h3>
  <p class="muted">Hasil kerja <?php echo e(Fmt::monthLabel($month)); ?>.</p>

  <div class="table-wrap">
    <table class="table table-stack">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Nama Pengguna</th>
          <th class="num">Dicatat</th>
          <th class="num">Terverifikasi</th>
          <th class="num">Menunggu</th>
          <th class="num">Upah Bulan Ini</th>
        </tr>
      </thead>
      <tbody>
        <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <tr>
            <td data-label="Nama"><strong><?php echo e($row['user']->name); ?></strong></td>
            <td data-label="Nama Pengguna"><?php echo e($row['user']->username); ?></td>
            <td data-label="Dicatat" class="num"><?php echo e(Fmt::pcs($row['dicatat'])); ?></td>
            <td data-label="Terverifikasi" class="num"><?php echo e(Fmt::pcs($row['terverifikasi'])); ?></td>
            <td data-label="Menunggu" class="num"><?php echo e(Fmt::pcs($row['menunggu'])); ?></td>
            <td data-label="Upah Bulan Ini" class="num"><?php echo e(Fmt::rupiah($row['total'])); ?></td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
    </table>
  </div>
</section>


<div class="modal-overlay" id="modal-add-employee" hidden>
  <div class="modal" role="dialog" aria-modal="true" aria-label="Tambah Karyawan">
    <h2 class="modal-title">Tambah Karyawan</h2>
    <form class="form" method="POST" action="<?php echo e(route('admin.karyawan.store')); ?>" novalidate>
      <?php echo csrf_field(); ?>
      <label class="field">
        <span class="field-label">Nama lengkap</span>
        <input name="nama" value="<?php echo e(session('open_modal') === 'modal-add-employee' ? old('nama') : ''); ?>" autocomplete="off" placeholder="Contoh: Sari Dewi">
      </label>
      <label class="field">
        <span class="field-label">Nama pengguna (untuk masuk)</span>
        <input name="username" value="<?php echo e(session('open_modal') === 'modal-add-employee' ? old('username') : ''); ?>" autocomplete="off" placeholder="Contoh: sari">
        <small>Huruf kecil dan angka, minimal 3 karakter.</small>
      </label>
      <label class="field">
        <span class="field-label">Kata sandi awal</span>
        <input name="password" type="text" autocomplete="off" value="<?php echo e(session('open_modal') === 'modal-add-employee' ? old('password', 'user123') : 'user123'); ?>">
        <small>Minimal 6 karakter.</small>
      </label>
      <label class="field">
        <span class="field-label">Fokus produk</span>
        <select name="produk">
          <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($prod); ?>" <?php if(session('open_modal') === 'modal-add-employee' && old('produk') === $prod): echo 'selected'; endif; ?>><?php echo e($prod); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </label>
      <?php if(session('open_modal') === 'modal-add-employee' && $errors->modal->any()): ?>
        <p class="form-error" role="alert"><?php echo e($errors->modal->first()); ?></p>
      <?php endif; ?>
      <div class="modal-actions">
        <button type="submit" class="btn btn-primary">SIMPAN</button>
        <button type="button" class="btn btn-secondary" data-modal-close>BATAL</button>
      </div>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', ['pageTitle' => 'Data Karyawan'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Asus\Downloads\KonFin-App-final\KonFin-App\resources\views/admin/karyawan.blade.php ENDPATH**/ ?>