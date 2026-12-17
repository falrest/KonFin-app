@props(['status', 'labelOverride' => null])
@php
use App\Enums\ProductionStatus;
$statusKey = $status instanceof ProductionStatus ? $status->value : (string) $status;
$map = [
    'belum_dikirim' => ['label' => 'Belum Dikirim', 'tone' => 'gray', 'icon' => 'clock'],
    'menunggu' => ['label' => 'Menunggu Verifikasi', 'tone' => 'orange', 'icon' => 'clock'],
    'terverifikasi' => ['label' => 'Terverifikasi', 'tone' => 'green', 'icon' => 'check'],
    'ditolak' => ['label' => 'Ditolak', 'tone' => 'red', 'icon' => 'x'],
];
$view = $map[$statusKey] ?? ['label' => $statusKey, 'tone' => 'gray', 'icon' => 'clock'];
$label = $labelOverride ?? $view['label'];
@endphp
<span class="badge badge-{{ $view['tone'] }}"><x-icon :name="$view['icon']" />{{ $label }}</span>
