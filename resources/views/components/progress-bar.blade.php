@props(['percent', 'level'])
@php
$width = min(100, max(0, (int) $percent));
@endphp
<div class="progress" role="progressbar" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
  <span class="progress-fill progress-{{ $level }}" style="width:{{ $width }}%"></span>
</div>
