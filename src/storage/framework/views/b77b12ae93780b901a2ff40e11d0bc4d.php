<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['data' => null]));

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

foreach (array_filter((['data' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php 
    $nextId = $data->firstWhere('done', false)?->id;
?>

<div class="flex overflow-x-auto">
    <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="relative flex min-w-32 flex-1 flex-col items-center px-2 text-center text-sm">
            <?php if (! ($loop->last)): ?>
                <span class="absolute left-1/2 top-3.5 h-0.5 w-full 
                <?php echo e($d->done ?  'bg-green-800' : 'border-b-2 border-dashed border-garis'); ?>"></span>
            <?php endif; ?>

            <span class="relative h-7 w-7 flex justify-center items-center rounded-full 
            <?php echo e($d->done ?  'bg-hijau text-white text-md' : ($d->id === $nextId ? 'border-2 border-hijau bg-white' : 'border border-garis bg-white')); ?>"> <?php if($d->done): ?> ✓ <?php endif; ?></span>
            <div class="flex flex-col justify-center items-center mt-2 font-medium
            <?php echo e($d->done || $d->id === $nextId ? '' : 'text-teks-redup'); ?>">
                <span><?php echo e(str_replace(':', '.', substr($d->time, 0, 5))); ?></span>
                <span><?php echo e($d->label); ?></span>
                <span class=" text-teks-redup"><?php echo e($d->name); ?></span>
                <span><?php echo e($d->portion); ?> <?php echo e($d->unit); ?></span>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div><?php /**PATH C:\laragon\www\kandang\src\resources\views/components/ui/timeline.blade.php ENDPATH**/ ?>