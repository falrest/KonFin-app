<?php $__env->startSection('content'); ?>
<?php use App\Support\Fmt; ?>
<section class="card">
  <h3>Menunggu Verifikasi (<?php echo e($list->count()); ?>)</h3>
  <p class="muted">Periksa barang secara fisik, lalu isi jumlah yang benar-benar diterima. Hanya angka fisik yang dipakai untuk gaji.</p>

  <?php if($list->isNotEmpty()): ?>
    <div class="table-wrap">
      <table class="table table-stack">
        <thead>
          <tr>
            <th>Karyawan</th>
            <th>Produk</th>
            <th>Tanggal</th>
            <th class="num">Dicatat</th>
            <th class="num">Fisik</th>
            <th class="num">Selisih</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $rate = (int) ($rates[$p->produk] ?? 0); ?>
            <tr data-verify-row="<?php echo e($p->code); ?>" data-jumlah="<?php echo e($p->jumlah); ?>" data-rate="<?php echo e($rate); ?>" data-owner="<?php echo e($p->user->name); ?>" data-produk="<?php echo e($p->produk); ?>">
              <td data-label="Karyawan"><?php echo e($p->user->name); ?></td>
              <td data-label="Produk">
                <span class="with-icon">
                  <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $p->produk === 'Topi' ? 'hat' : 'tie']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($p->produk === 'Topi' ? 'hat' : 'tie')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                  <?php echo e($p->produk); ?>

                </span>
              </td>
              <td data-label="Tanggal"><?php echo e(Fmt::date($p->tanggal)); ?></td>
              <td data-label="Dicatat" class="num"><?php echo e(Fmt::pcs($p->jumlah)); ?></td>
              <td data-label="Fisik" class="num">
                <input class="inline-input" type="number" min="0" max="<?php echo e($p->jumlah); ?>" step="1" inputmode="numeric" data-physical="<?php echo e($p->code); ?>" aria-label="Jumlah fisik" placeholder="isi">
              </td>
              <td data-label="Selisih" class="num"><span data-gap="<?php echo e($p->code); ?>">-</span></td>
              <td data-label="" class="actions">
                <div class="btn-row">
                  <button class="btn btn-success btn-sm" type="button" data-verify-trigger="<?php echo e($p->code); ?>">VERIFIKASI</button>
                  <button class="btn btn-danger-outline btn-sm" type="button" data-modal-open="modal-reject-<?php echo e($p->code); ?>">TOLAK</button>
                </div>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['message' => 'Semua hasil kerja sudah diperiksa. Tidak ada yang menunggu.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['message' => 'Semua hasil kerja sudah diperiksa. Tidak ada yang menunggu.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
  <?php endif; ?>
</section>


<?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="modal-overlay" id="modal-verify-<?php echo e($p->code); ?>" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="Verifikasi hasil kerja?">
      <h2 class="modal-title">Verifikasi hasil kerja?</h2>
      <div class="modal-body">
        <dl class="summary">
          <div><dt>Karyawan</dt><dd><?php echo e($p->user->name); ?></dd></div>
          <div><dt>Produk</dt><dd><?php echo e($p->produk); ?></dd></div>
          <div><dt>Jumlah dicatat</dt><dd><?php echo e(Fmt::pcs($p->jumlah)); ?></dd></div>
          <div><dt>Jumlah fisik</dt><dd><strong data-summary-fisik="<?php echo e($p->code); ?>">0 pcs</strong></dd></div>
          <div><dt>Selisih</dt><dd data-summary-gap="<?php echo e($p->code); ?>">0 pcs</dd></div>
          <div><dt>Upah yang dihitung</dt><dd><strong data-summary-wage="<?php echo e($p->code); ?>">Rp0</strong></dd></div>
        </dl>
      </div>
      <form method="POST" action="<?php echo e(route('admin.verifikasi.verify', $p->code)); ?>">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="fisik" data-submit-fisik="<?php echo e($p->code); ?>" value="">
        <div class="modal-actions">
          <button type="submit" class="btn btn-success">YA, VERIFIKASI</button>
          <button type="button" class="btn btn-secondary" data-modal-close>KEMBALI</button>
        </div>
      </form>
    </div>
  </div>

  
  <div class="modal-overlay" id="modal-reject-<?php echo e($p->code); ?>" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="Tolak hasil kerja?">
      <h2 class="modal-title">Tolak hasil kerja?</h2>
      <form class="form" method="POST" action="<?php echo e(route('admin.verifikasi.reject', $p->code)); ?>" novalidate>
        <?php echo csrf_field(); ?>
        <p class="modal-text"><?php echo e(Fmt::pcs($p->jumlah)); ?> <?php echo e($p->produk); ?> dari <strong><?php echo e($p->user->name); ?></strong> akan ditolak dan tidak dihitung untuk gaji.</p>
        <label class="field">
          <span class="field-label">Alasan penolakan</span>
          <textarea name="alasan" rows="3" placeholder="Contoh: Barang tidak ditemukan"><?php echo e(session('open_modal') === 'modal-reject-' . $p->code ? old('alasan') : ''); ?></textarea>
        </label>
        <?php if(session('open_modal') === 'modal-reject-' . $p->code && $errors->modal->any()): ?>
          <p class="form-error" role="alert"><?php echo e($errors->modal->first()); ?></p>
        <?php endif; ?>
        <div class="modal-actions">
          <button type="submit" class="btn btn-danger">YA, TOLAK</button>
          <button type="button" class="btn btn-secondary" data-modal-close>KEMBALI</button>
        </div>
      </form>
    </div>
  </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', ['pageTitle' => 'Verifikasi Hasil Kerja'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Asus\Downloads\KonFin-App-final\KonFin-App\resources\views/admin/verifikasi.blade.php ENDPATH**/ ?>