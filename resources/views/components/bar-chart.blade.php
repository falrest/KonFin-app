@props(['series'])
@php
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
@endphp
<div class="chart">
  <svg viewBox="0 0 {{ $width }} {{ $height }}" role="img" aria-label="Grafik pemasukan dan pengeluaran 6 bulan terakhir">
    @foreach ([0, 0.5, 1] as $t)
      @php
        $val = $max * $t;
        $yy = $y($val);
      @endphp
      <line x1="{{ $pad['left'] }}" x2="{{ $width - $pad['right'] }}" y1="{{ $yy }}" y2="{{ $yy }}" class="chart-grid" />
      <text x="{{ $pad['left'] - 6 }}" y="{{ $yy + 4 }}" text-anchor="end" class="chart-text">{{ $juta($val) }}</text>
    @endforeach

    @foreach ($series as $i => $s)
      @php
        $cx = $pad['left'] + $groupW * $i + $groupW / 2;
        $yIn = $y((float) $s['masuk']);
        $hIn = $plotH + $pad['top'] - $yIn;
        $yOut = $y((float) $s['keluar']);
        $hOut = $plotH + $pad['top'] - $yOut;
      @endphp
      <rect x="{{ $cx - $barW - 2 }}" y="{{ $yIn }}" width="{{ $barW }}" height="{{ $hIn }}" rx="4" class="bar-in">
        <title>{{ $s['label'] }}: pemasukan {{ \App\Support\Fmt::rupiah($s['masuk']) }}</title>
      </rect>
      <rect x="{{ $cx + 2 }}" y="{{ $yOut }}" width="{{ $barW }}" height="{{ $hOut }}" rx="4" class="bar-out">
        <title>{{ $s['label'] }}: pengeluaran {{ \App\Support\Fmt::rupiah($s['keluar']) }}</title>
      </rect>
      <text x="{{ $cx }}" y="{{ $height - 10 }}" text-anchor="middle" class="chart-text">{{ $s['label'] }}</text>
    @endforeach
  </svg>
  <p class="chart-legend"><span><i class="dot dot-in"></i>Pemasukan</span><span><i class="dot dot-out"></i>Pengeluaran</span></p>
</div>
