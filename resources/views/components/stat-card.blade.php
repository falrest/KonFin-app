@props(['label', 'value', 'hint' => '', 'tone' => 'blue', 'icon'])
<article class="card stat stat-{{ $tone }}">
  <span class="stat-icon"><x-icon :name="$icon" /></span>
  <div>
    <p class="stat-label">{{ $label }}</p>
    <p class="stat-value">{{ $value }}</p>
    @if ($hint)
      <p class="stat-hint">{{ $hint }}</p>
    @endif
  </div>
</article>
