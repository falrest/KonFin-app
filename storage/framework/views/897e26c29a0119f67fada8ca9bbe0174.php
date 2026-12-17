<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['series']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['series']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
$width = 560;
$height = 240;
$pad = ['top' => 16, 'right' => 8, 'bottom' => 32, 'left' => 44];
$plotW = $width - $pad['left'] - $pad['right'];
$plotH = $height - $pad['top'] - $pad['bottom'];

$values = [1];
foreach ($series as $s) {
    $values[] = (float) $s['masuk'];
    $values[] = (float) $s['keluar'];
}
$rawMax = max($values);
$step = pow(10, floor(log10($rawMax)));
$max = ceil($rawMax / $step) * $step;
$count = max(1, count($series));
$groupW = $plotW / $count;
$barW = min(26, $groupW / 3);
$y = fn (float $value): float => $pad['top'] + $plotH - ($value / $max) * $plotH;
$juta = fn (float $value): string => $value == 0.0 ? '0' : \App\Support\Fmt::number($value / 1e6) . ' jt';
?>
<div class="chart">
  <svg viewBox="0 0 <?php echo e($width); ?> <?php echo e($height); ?>" role="img" aria-label="Grafik pemasukan dan pengeluaran 6 bulan terakhir">
    <?php $__currentLoopData = [0, 0.5, 1]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php
        $val = $max * $t;
        $yy = $y($val);
      ?>
      <line x1="<?php echo e($pad['left']); ?>" x2="<?php echo e($width - $pad['right']); ?>" y1="<?php echo e($yy); ?>" y2="<?php echo e($yy); ?>" class="chart-grid" />
      <text x="<?php echo e($pad['left'] - 6); ?>" y="<?php echo e($yy + 4); ?>" text-anchor="end" class="chart-text"><?php echo e($juta($val)); ?></text>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php $__currentLoopData = $series; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php
        $cx = $pad['left'] + $groupW * $i + $groupW / 2;
        $yIn = $y((float) $s['masuk']);
        $hIn = $plotH + $pad['top'] - $yIn;
        $yOut = $y((float) $s['keluar']);
        $hOut = $plotH + $pad['top'] - $yOut;
      ?>
      <rect x="<?php echo e($cx - $barW - 2); ?>" y="<?php echo e($yIn); ?>" width="<?php echo e($barW); ?>" height="<?php echo e($hIn); ?>" rx="4" class="bar-in">
        <title><?php echo e($s['label']); ?>: pemasukan <?php echo e(\App\Support\Fmt::rupiah($s['masuk'])); ?></title>
      </rect>
      <rect x="<?php echo e($cx + 2); ?>" y="<?php echo e($yOut); ?>" width="<?php echo e($barW); ?>" height="<?php echo e($hOut); ?>" rx="4" class="bar-out">
        <title><?php echo e($s['label']); ?>: pengeluaran <?php echo e(\App\Support\Fmt::rupiah($s['keluar'])); ?></title>
      </rect>
      <text x="<?php echo e($cx); ?>" y="<?php echo e($height - 10); ?>" text-anchor="middle" class="chart-text"><?php echo e($s['label']); ?></text>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </svg>
  <p class="chart-legend"><span><i class="dot dot-in"></i>Pemasukan</span><span><i class="dot dot-out"></i>Pengeluaran</span></p>
</div>
<?php /**PATH C:\Users\Asus\Downloads\KonFin-App-final\KonFin-App\resources\views/components/bar-chart.blade.php ENDPATH**/ ?>