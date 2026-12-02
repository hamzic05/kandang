<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['name' => 'image', 'src' => null]));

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

foreach (array_filter((['name' => 'image', 'src' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<label data-wrapper="<?php echo e($name); ?>" for="<?php echo e($name); ?>" class="group relative flex aspect-[4/3] w-full cursor-pointer items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-garis bg-white transition hover:border-hijau peer-focus-visible:ring-2 peer-focus-visible:ring-hijau">
    <div id="xmark" class="hidden absolute top-0 right-0 px-2 py-0.5 rounded-full hover:bg-black/4 transition-colors cursor-pointer z-50">
        <i class="fa-solid fa-xmark"></i>
    </div>

    <img data-prevw="<?php echo e($name); ?>" data-origin="<?php echo e($src ? asset($src) : ''); ?>" src="<?php echo e($src ? asset($src) : ''); ?>" alt="" class="<?php echo e($src ? '' : 'hidden'); ?> absolute inset-0 h-full w-full object-contain p-3">

    <div data-placeholder="<?php echo e($name); ?>" class="<?php echo e($src ? 'hidden' : 'flex'); ?> flex-col justify-center items-center text-sm text-teks-redup">
        <i class="fa-solid fa-cloud-arrow-up text-3xl text-hijau"></i>
        <span>Klik atau seret foto kesini</span>
    </div>

    <label for="<?php echo e($name); ?>" data-change-btn="<?php echo e($name); ?>" class="<?php echo e($src ? '' : 'hidden'); ?> absolute bottom-0 right-0 rounded-xl px-2 py-1 bg-hijau text-sm text-white shadow-sm teks-lembut hover:bg-tinta transition-colors cursor-pointer">Ganti foto</label>
</label>
<?php /**PATH C:\laragon\www\kandang\src\resources\views/components/globals/upimg.blade.php ENDPATH**/ ?>