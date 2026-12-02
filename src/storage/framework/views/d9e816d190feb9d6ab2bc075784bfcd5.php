<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'current' => 0,
    'target' => 0
]));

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

foreach (array_filter(([
    'current' => 0,
    'target' => 0
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $percentage = $target > 0 ? min(100, round(($current / $target) * 100)) : 0;
    // dd($percentage);
?>

<div class="bg-garis rounded-full overflow-hidden">
    <div class="h-2.5 transition-all duration-300 bg-hijau" style="width: <?php echo e($percentage); ?>%"></div>
</div><?php /**PATH C:\laragon\www\kandang\src\resources\views/components/ui/progresbar.blade.php ENDPATH**/ ?>