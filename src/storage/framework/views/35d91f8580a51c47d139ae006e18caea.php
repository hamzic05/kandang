<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'route' => '#',
    'params' => [],
    'icon' => '',
    'name' => ''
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
    'route' => '#',
    'params' => [],
    'icon' => '',
    'name' => ''
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<a href="<?php echo e($route === '#' ? $route : route($route, $params)); ?>"
    <?php echo e($attributes->except('src')->merge([
        'class' => "flex items-center justify-center rounded-[10px] px-3 py-[11px] text-[15px] font-medium text-stone-700 shadow-sm teks-lembut hover:bg-jalur transition-colors"
    ])); ?>

    >

    <?php if($icon !== ''): ?>
        <i class="fa-solid <?php echo e($icon); ?> text-xs"></i>
    <?php endif; ?>

    <?php if($attributes->has('src')): ?>
        <div class="w-fit h-[1.4rem] overflow-hidden">
            <img src="<?php echo e(asset($attributes->get('src'))); ?>" alt=""
                class="w-full h-full object-cover">
        </div>
    <?php endif; ?>
    <?php echo e($name); ?>

</a><?php /**PATH C:\laragon\www\kandang\src\resources\views/components/ui/a_button.blade.php ENDPATH**/ ?>