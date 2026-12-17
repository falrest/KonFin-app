<?php $__env->startSection('content'); ?>
<?php use App\Support\Fmt; ?>
<div class="toolbar">
  <form method="GET" action="<?php echo e(route('admin.gaji')); ?>">
    <label class="inline-field">
      <span>Periode</span>
      <select name="period" data-auto-submit>
        <?php $__currentLoopData = $periods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($key); ?>" <?php if($key === $period): echo 'selected'; endif; ?>><?php echo e(Fmt::monthLabel($key)); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </label>
  </form>
</div>

<div class="grid grid-3">
  <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Total Gaji','value' => Fmt::rupiah($total),'icon' => 'money','tone' => 'blue']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Total Gaji','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(Fmt::rupiah($total)),'icon' => 'money','tone' => 'blue']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
  <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Sudah Dibayar','value' => Fmt::rupiah($paidTotal),'icon' => 'check','tone' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Sudah Dibayar','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(Fmt::rupiah($paidTotal)),'icon' => 'check','tone' => 'green']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
  <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Belum Dibayar','value' => Fmt::rupiah($unpaidTotal),'icon' => 'clock','tone' => 'orange']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Belum Dibayar','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(Fmt::rupiah($unpaidTotal)),'icon' => 'clock','tone' => 'orange']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
</div>

<section class="card mt">
  <p class="notice"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><span>Gaji hanya dihitung dari hasil produksi yang <strong>sudah diverifikasi Admin</strong> (jumlah fisik).</span></p>

  <div class="table-wrap">
    <table class="table table-stack">
      <thead>
        <tr>
          <th>Karyawan</th>
          <th>Periode</th>
          <th class="num">Produksi Dicatat</th>
          <th class="num">Terverifikasi</th>
          <th class="num">Tarif / Unit</th>
          <th class="num">Total Gaji</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <tr>
            <td data-label="Karyawan">
              <strong><?php echo e($row['user']->name); ?></strong>
              <?php if($row['menunggu'] > 0): ?>
                <br><small class="text-orange"><?php echo e(Fmt::pcs($row['menunggu'])); ?> masih menunggu verifikasi</small>
              <?php endif; ?>
            </td>
            <td data-label="Periode"><?php echo e(Fmt::monthLabel($row['period'])); ?></td>
            <td data-label="Produksi Dicatat" class="num"><?php echo e(Fmt::pcs($row['dicatat'])); ?></td>
            <td data-label="Terverifikasi" class="num"><strong><?php echo e(Fmt::pcs($row['terverifikasi'])); ?></strong></td>
            <td data-label="Tarif / Unit" class="num">
              <?php if(count($row['lines'])): ?>
                <?php $__currentLoopData = $row['lines']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php echo e($l['produk']); ?> <?php echo e(Fmt::rupiah($l['tarif'])); ?><?php if(!$loop->last): ?><br><?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <?php else: ?>
                -
              <?php endif; ?>
            </td>
            <td data-label="Total Gaji" class="num"><strong><?php echo e(Fmt::rupiah($row['total'])); ?></strong></td>
            <td data-label="Status">
              <?php if($row['paid']): ?>
                <span class="badge badge-green"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Dibayar</span>
              <?php else: ?>
                <span class="badge badge-orange">Belum Dibayar</span>
              <?php endif; ?>
            </td>
            <td data-label="" class="actions">
              <div class="btn-row">
                <button class="btn btn-secondary btn-sm" type="button" data-modal-open="modal-detail-<?php echo e($row['user']->id); ?>">Rincian</button>
                <?php if(!$row['paid']): ?>
                  <button class="btn btn-primary btn-sm" type="button" data-modal-open="modal-pay-<?php echo e($row['user']->id); ?>" <?php if($row['total'] <= 0): echo 'disabled'; endif; ?>>BAYAR</button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
    </table>
  </div>
</section>


<?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="modal-overlay" id="modal-detail-<?php echo e($row['user']->id); ?>" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="Rincian Gaji - <?php echo e($row['user']->name); ?>">
      <h2 class="modal-title">Rincian Gaji - <?php echo e($row['user']->name); ?></h2>
      <div class="modal-body">
        <p class="muted"><?php echo e(Fmt::monthLabel($period)); ?></p>
        <table class="table">
          <thead>
            <tr>
              <th>Produk</th>
              <th class="num">Fisik</th>
              <th class="num">Tarif</th>
              <th class="num">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $row['lines']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <tr>
                <td><?php echo e($l['produk']); ?></td>
                <td class="num"><?php echo e(Fmt::pcs($l['jumlah'])); ?></td>
                <td class="num"><?php echo e(Fmt::rupiah($l['tarif'])); ?></td>
                <td class="num"><?php echo e(Fmt::rupiah($l['subtotal'])); ?></td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <tr><td colspan="4" class="muted">Belum ada produksi terverifikasi.</td></tr>
            <?php endif; ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="3">Total Gaji</th>
              <th class="num"><?php echo e(Fmt::rupiah($row['total'])); ?></th>
            </tr>
          </tfoot>
        </table>
        <p class="muted mt">
          Dicatat karyawan: <?php echo e(Fmt::pcs($row['dicatat'])); ?>. Terverifikasi: <?php echo e(Fmt::pcs($row['terverifikasi'])); ?>.
          <?php if($row['paid']): ?>
            Dibayar <?php echo e(Fmt::date($row['paidAt'])); ?>.
          <?php endif; ?>
        </p>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-primary" data-modal-close>TUTUP</button>
      </div>
    </div>
  </div>

  <?php if(!$row['paid'] && $row['total'] > 0): ?>
    <div class="modal-overlay" id="modal-pay-<?php echo e($row['user']->id); ?>" hidden>
      <div class="modal" role="dialog" aria-modal="true" aria-label="Bayar gaji?">
        <h2 class="modal-title">Bayar gaji?</h2>
        <div class="modal-body">
          <p class="modal-text">
            Gaji <strong><?php echo e($row['user']->name); ?></strong> periode <?php echo e(Fmt::monthLabel($period)); ?> sebesar
            <strong><?php echo e(Fmt::rupiah($row['total'])); ?></strong>. Pembayaran akan otomatis tercatat sebagai pengeluaran di Buku Kas.
          </p>
        </div>
        <form method="POST" action="<?php echo e(route('admin.gaji.pay')); ?>">
          <?php echo csrf_field(); ?>
          <input type="hidden" name="user_id" value="<?php echo e($row['user']->id); ?>">
          <input type="hidden" name="period" value="<?php echo e($period); ?>">
          <div class="modal-actions">
            <button type="submit" class="btn btn-success">YA, TANDAI DIBAYAR</button>
            <button type="button" class="btn btn-secondary" data-modal-close>KEMBALI</button>
          </div>
        </form>
      </div>
    </div>
  <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', ['pageTitle' => 'Rekap Gaji'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Asus\Downloads\KonFin-App-final\KonFin-App\resources\views/admin/gaji.blade.php ENDPATH**/ ?>