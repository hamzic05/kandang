<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name' => 'q',
    'placeholder' => 'Search...',
    'action' => null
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
    'name' => 'q',
    'placeholder' => 'Search...',
    'action' => null
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $action = $action ? $action : url()->current();
?>

<form action="<?php echo e($action); ?>" method="GET">
    <div class="bg-jalur py-3 px-3.5 rounded-full">
        <div class="flex gap-3 justify-center items-center">
            <button type="submit">
                <i class="fa-solid fa-magnifying-glass text-sm"></i>
            </button>

            <input id="<?php echo e($name); ?>" name="<?php echo e($name); ?>" value="<?php echo e(request($name, '')); ?>" type="search" placeholder="Cari nama obat" class="flex-1 text-sm text-tinta placeholder-teks-redup focus:outline-none transition-all">
        </div>
    </div>
</form><?php /**PATH C:\laragon\www\kandang\src\resources\views/components/ui/search.blade.php ENDPATH**/ ?>