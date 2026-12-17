<?php $__env->startSection('content'); ?>
<?php use App\Support\Fmt; ?>
<div class="toolbar">
  <button class="btn btn-success" type="button" data-modal-open="modal-add-in"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?>Catat Pemasukan</button>
  <button class="btn btn-primary" type="button" data-modal-open="modal-add-out"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'minus']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'minus']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Catat Pengeluaran</button>
</div>

<div class="grid grid-3" id="kasStats">
  <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Saldo Saat Ini','value' => Fmt::rupiah($cash['saldo']),'icon' => 'wallet','tone' => 'blue']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Saldo Saat Ini','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(Fmt::rupiah($cash['saldo'])),'icon' => 'wallet','tone' => 'blue']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Pemasukan','value' => Fmt::rupiah($cash['masuk']),'icon' => 'trend','tone' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Pemasukan','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(Fmt::rupiah($cash['masuk'])),'icon' => 'trend','tone' => 'green']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Pengeluaran','value' => Fmt::rupiah($cash['keluar']),'icon' => 'download','tone' => 'orange']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Pengeluaran','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(Fmt::rupiah($cash['keluar'])),'icon' => 'download','tone' => 'orange']); ?>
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
  <form class="filters" method="GET" action="<?php echo e(route('admin.kas')); ?>">
    <label class="field">
      <span class="field-label">Cari</span>
      <input type="search" name="q" value="<?php echo e($filters['q']); ?>" placeholder="Cari keterangan...">
    </label>
    <label class="field">
      <span class="field-label">Jenis</span>
      <select name="jenis" data-auto-submit>
        <option value="">Semua</option>
        <option value="masuk" <?php if($filters['jenis'] === 'masuk'): echo 'selected'; endif; ?>>Pemasukan</option>
        <option value="keluar" <?php if($filters['jenis'] === 'keluar'): echo 'selected'; endif; ?>>Pengeluaran</option>
      </select>
    </label>
    <label class="field">
      <span class="field-label">Kategori / Sumber</span>
      <select name="label" data-auto-submit>
        <option value="">Semua</option>
        <?php $__currentLoopData = $labels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($lbl); ?>" <?php if($filters['label'] === $lbl): echo 'selected'; endif; ?>><?php echo e($lbl); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </label>
    <label class="field">
      <span class="field-label">Dari tanggal</span>
      <input type="date" name="from" value="<?php echo e($filters['from']); ?>" data-auto-submit>
    </label>
    <label class="field">
      <span class="field-label">Sampai tanggal</span>
      <input type="date" name="to" value="<?php echo e($filters['to']); ?>" data-auto-submit>
    </label>
    <div class="field field-end">
      <div class="btn-row btn-row-start">
        <button class="btn btn-secondary btn-sm" type="submit">Filter</button>
        <?php if(array_filter($filters)): ?>
          <a class="btn btn-ghost btn-sm" href="<?php echo e(route('admin.kas')); ?>">Reset</a>
        <?php endif; ?>
      </div>
    </div>
  </form>

  <?php if($transactions->isNotEmpty()): ?>
    <div class="table-wrap">
      <table class="table table-stack">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Kategori / Sumber</th>
            <th>Jenis</th>
            <th class="num">Nominal</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $txLabel = ($t->jenis?->value ?? $t->jenis) === 'masuk' ? $t->sumber : $t->kategori; ?>
            <tr>
              <td data-label="Tanggal"><?php echo e(Fmt::date($t->tanggal)); ?></td>
              <td data-label="Keterangan"><?php echo e($t->keterangan); ?></td>
              <td data-label="Kategori / Sumber"><?php echo e($txLabel); ?></td>
              <td data-label="Jenis">
                <?php if(($t->jenis?->value ?? $t->jenis) === 'masuk'): ?>
                  <span class="badge badge-green">Pemasukan</span>
                <?php else: ?>
                  <span class="badge badge-orange">Pengeluaran</span>
                <?php endif; ?>
              </td>
              <td data-label="Nominal" class="num">
                <strong class="<?php echo e(($t->jenis?->value ?? $t->jenis) === 'masuk' ? 'text-green' : 'text-orange'); ?>">
                  <?php echo e(($t->jenis?->value ?? $t->jenis) === 'masuk' ? '+' : '-'); ?><?php echo e(Fmt::rupiah($t->nominal)); ?>

                </strong>
              </td>
              <td data-label="" class="actions">
                <button class="icon-btn" type="button" data-modal-open="modal-delete-<?php echo e($t->code); ?>" aria-label="Hapus transaksi">
                  <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?>
                </button>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>
    <p class="table-foot"><?php echo e($transactions->count()); ?> transaksi &middot; Pemasukan <?php echo e(Fmt::rupiah($filteredSummary['masuk'])); ?> &middot; Pengeluaran <?php echo e(Fmt::rupiah($filteredSummary['keluar'])); ?></p>
  <?php else: ?>
    <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['message' => 'Tidak ada transaksi yang cocok.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['message' => 'Tidak ada transaksi yang cocok.']); ?>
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


<div class="modal-overlay" id="modal-add-in" hidden>
  <div class="modal" role="dialog" aria-modal="true" aria-label="Catat Pemasukan">
    <h2 class="modal-title">Catat Pemasukan</h2>
    <form class="form" method="POST" action="<?php echo e(route('admin.kas.store')); ?>" novalidate>
      <?php echo csrf_field(); ?>
      <input type="hidden" name="jenis" value="masuk">
      <label class="field">
        <span class="field-label">Tanggal</span>
        <input type="date" name="tanggal" value="<?php echo e(session('open_modal') === 'modal-add-in' ? old('tanggal', now()->toDateString()) : now()->toDateString()); ?>">
      </label>
      <label class="field">
        <span class="field-label">Keterangan</span>
        <input name="keterangan" value="<?php echo e(session('open_modal') === 'modal-add-in' ? old('keterangan') : ''); ?>" autocomplete="off" placeholder="Contoh: Pesanan pelanggan">
      </label>
      <label class="field">
        <span class="field-label">Sumber</span>
        <input name="label" list="sumberList" value="<?php echo e(session('open_modal') === 'modal-add-in' ? old('label') : ''); ?>" autocomplete="off" placeholder="Contoh: Pesanan Pelanggan">
        <datalist id="sumberList">
          <?php $__currentLoopData = $incomeSources; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $src): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($src); ?>"></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </datalist>
      </label>
      <label class="field">
        <span class="field-label">Nominal (Rp)</span>
        <input type="number" name="nominal" min="1" step="1" inputmode="numeric" value="<?php echo e(session('open_modal') === 'modal-add-in' ? old('nominal') : ''); ?>" placeholder="0">
      </label>
      <?php if(session('open_modal') === 'modal-add-in' && $errors->modal->any()): ?>
        <p class="form-error" role="alert"><?php echo e($errors->modal->first()); ?></p>
      <?php endif; ?>
      <div class="modal-actions">
        <button type="submit" class="btn btn-success">SIMPAN</button>
        <button type="button" class="btn btn-secondary" data-modal-close>BATAL</button>
      </div>
    </form>
  </div>
</div>


<div class="modal-overlay" id="modal-add-out" hidden>
  <div class="modal" role="dialog" aria-modal="true" aria-label="Catat Pengeluaran">
    <h2 class="modal-title">Catat Pengeluaran</h2>
    <form class="form" method="POST" action="<?php echo e(route('admin.kas.store')); ?>" novalidate>
      <?php echo csrf_field(); ?>
      <input type="hidden" name="jenis" value="keluar">
      <label class="field">
        <span class="field-label">Tanggal</span>
        <input type="date" name="tanggal" value="<?php echo e(session('open_modal') === 'modal-add-out' ? old('tanggal', now()->toDateString()) : now()->toDateString()); ?>">
      </label>
      <label class="field">
        <span class="field-label">Keterangan</span>
        <input name="keterangan" value="<?php echo e(session('open_modal') === 'modal-add-out' ? old('keterangan') : ''); ?>" autocomplete="off" placeholder="Contoh: Beli kain katun">
      </label>
      <label class="field">
        <span class="field-label">Kategori</span>
        <select name="label">
          <?php $__currentLoopData = $expenseCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($cat); ?>" <?php if(session('open_modal') === 'modal-add-out' && old('label') === $cat): echo 'selected'; endif; ?>><?php echo e($cat); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </label>
      <label class="field">
        <span class="field-label">Nominal (Rp)</span>
        <input type="number" name="nominal" min="1" step="1" inputmode="numeric" value="<?php echo e(session('open_modal') === 'modal-add-out' ? old('nominal') : ''); ?>" placeholder="0">
      </label>
      <?php if(session('open_modal') === 'modal-add-out' && $errors->modal->any()): ?>
        <p class="form-error" role="alert"><?php echo e($errors->modal->first()); ?></p>
      <?php endif; ?>
      <div class="modal-actions">
        <button type="submit" class="btn btn-primary">SIMPAN</button>
        <button type="button" class="btn btn-secondary" data-modal-close>BATAL</button>
      </div>
    </form>
  </div>
</div>


<?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="modal-overlay" id="modal-delete-<?php echo e($t->code); ?>" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="Hapus transaksi?">
      <h2 class="modal-title">Hapus transaksi?</h2>
      <div class="modal-body">
        <p class="modal-text">Transaksi ini akan dihapus dan saldo kas akan dihitung ulang.</p>
      </div>
      <form method="POST" action="<?php echo e(route('admin.kas.destroy', $t->code)); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
        <div class="modal-actions">
          <button type="submit" class="btn btn-danger">YA, HAPUS</button>
          <button type="button" class="btn btn-secondary" data-modal-close>KEMBALI</button>
        </div>
      </form>
    </div>
  </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', ['pageTitle' => 'Buku Kas'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Asus\Downloads\KonFin-App-final\KonFin-App\resources\views/admin/kas.blade.php ENDPATH**/ ?>