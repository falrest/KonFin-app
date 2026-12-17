@props([
    'message' => null,
    'tone' => 'green',
    'dismiss' => 4200,
])
@php
    $message = $message ?? session('toast');
    $tone = session('toast_tone', $tone);
@endphp
@if ($message)
  <div id="toasts" role="status" aria-live="polite">
    <div class="toast toast-{{ $tone }}" data-auto-dismiss="{{ $dismiss }}">
      <x-icon :name="$tone === 'green' ? 'check' : 'alert'" />
      <span>{{ $message }}</span>
    </div>
  </div>
@endif
