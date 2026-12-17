@props(['level'])
@php
$map = [
    'ok' => ['text' => 'Aman', 'tone' => 'green', 'icon' => 'check'],
    'warn' => ['text' => 'Mendekati batas', 'tone' => 'orange', 'icon' => 'alert'],
    'over' => ['text' => 'Melebihi batas', 'tone' => 'red', 'icon' => 'alert'],
];
$note = $map[$level] ?? $map['ok'];
@endphp
<span class="badge badge-{{ $note['tone'] }}"><x-icon :name="$note['icon']" />{{ $note['text'] }}</span>
