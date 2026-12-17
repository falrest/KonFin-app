<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['name', 'class' => '']));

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

foreach (array_filter((['name', 'class' => '']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
$paths = [
    'home' => '<path d="M3 11l9-8 9 8M5 10v10h14V10M10 20v-6h4v6"/>',
    'wallet' => '<path d="M3 7h16a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7zm0 0V6a2 2 0 012-2h11M16 14h2"/>',
    'target' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
    'box' => '<path d="M21 8l-9-5-9 5v8l9 5 9-5V8zM3 8l9 5 9-5M12 13v8"/>',
    'check' => '<circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/>',
    'money' => '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="3"/>',
    'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-6 7-6s7 2.5 7 6M16 4.5a3.5 3.5 0 010 7M18 14c2.5.6 4 2.5 4 5"/>',
    'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
    'report' => '<path d="M5 3h10l4 4v14H5V3zM14 3v5h5M8 13h8M8 17h5"/>',
    'settings' => '<path d="M4 6h9M17 6h3M4 12h3M11 12h9M4 18h11M19 18h1"/><circle cx="15" cy="6" r="2"/><circle cx="9" cy="12" r="2"/><circle cx="17" cy="18" r="2"/>',
    'plus' => '<path d="M12 5v14M5 12h14"/>',
    'minus' => '<path d="M5 12h14"/>',
    'hat' => '<path d="M4 15a8 8 0 0116 0"/><path d="M2 15h20c0 2-3 3-10 3S2 17 2 15z"/>',
    'tie' => '<path d="M9 3h6l-1.5 4 2.5 11-4 3-4-3 2.5-11L9 3z"/>',
    'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    'logout' => '<path d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9"/>',
    'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
    'trash' => '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/>',
    'edit' => '<path d="M12 20h9M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/>',
    'x' => '<path d="M6 6l12 12M18 6L6 18"/>',
    'alert' => '<path d="M12 3l10 18H2L12 3z"/><path d="M12 10v5M12 18h.01"/>',
    'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
    'send' => '<path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/>',
    'history' => '<path d="M3 12a9 9 0 109-9 9 9 0 00-7 3.5M3 4v4h4"/><path d="M12 8v4l3 2"/>',
    'print' => '<path d="M6 9V3h12v6M6 18H4v-7h16v7h-2M7 14h10v7H7v-7z"/>',
    'download' => '<path d="M12 3v12M7 10l5 5 5-5M4 21h16"/>',
    'shield' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3zM9 12l2 2 4-4"/>',
    'trend' => '<path d="M3 17l6-6 4 4 8-9M15 6h6v6"/>',
    'book' => '<path d="M4 4h12a4 4 0 014 4v12H8a4 4 0 01-4-4V4zM8 4v16"/>',
];
?>
<svg class="icon <?php echo e($class); ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $paths[$name] ?? ''; ?></svg>
<?php /**PATH C:\Users\Asus\Downloads\KonFin-App-final\KonFin-App\resources\views/components/icon.blade.php ENDPATH**/ ?>