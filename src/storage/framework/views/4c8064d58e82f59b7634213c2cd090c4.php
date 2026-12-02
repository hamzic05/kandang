<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['icon', 'label', 'unit', 'current' => '',
    'target' => 0,
    'route' => null, 'params' => [],
    'tone' => 'default'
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

foreach (array_filter((['icon', 'label', 'unit', 'current' => '',
    'target' => 0,
    'route' => null, 'params' => [],
    'tone' => 'default'
    ]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $tones = [
        'default' => ['icon' => 'text-hijau', 'value' => 'text-tinta', 'border' => 'border-garis'],
        'warning' => ['icon' => 'text-orange-600', 'value' => 'text-orange-600', 'border' => 'border-orange-200', 'text' => 'border-orange-200'],
        'danger' => ['icon' => 'text-[#DC2626]', 'value' => 'text-[#DC2626]', 'border' => 'border-[#F2D0D0]']
    ][$tone];
?>

<div <?php echo e($attributes->merge([
    'class' => "kartu {$tones['border']} p-[18px] flex flex-col justify-between gap-3"])); ?>>
    <div class="flex justify-between items-center">
       <div class="">
           <i class="fa-solid <?php echo e($icon); ?> <?php echo e($tones['icon']); ?>"></i>
           <span class="ml-1 text-[13px] text-teks-redup"><?php echo e($label); ?></span>
        </div> 

        <?php if($route): ?>
            <?php if (isset($component)) { $__componentOriginald9122bd51ea8eeb428efcfc324d53044 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald9122bd51ea8eeb428efcfc324d53044 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.a_button','data' => ['route' => $route,'params' => $params,'icon' => 'fa-arrow-right','class' => 'gap-2 rounded-full bg-hijau text-white hover:bg-tinta']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.a_button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($route),'params' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($params),'icon' => 'fa-arrow-right','class' => 'gap-2 rounded-full bg-hijau text-white hover:bg-tinta']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald9122bd51ea8eeb428efcfc324d53044)): ?>
<?php $attributes = $__attributesOriginald9122bd51ea8eeb428efcfc324d53044; ?>
<?php unset($__attributesOriginald9122bd51ea8eeb428efcfc324d53044); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald9122bd51ea8eeb428efcfc324d53044)): ?>
<?php $component = $__componentOriginald9122bd51ea8eeb428efcfc324d53044; ?>
<?php unset($__componentOriginald9122bd51ea8eeb428efcfc324d53044); ?>
<?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="flex flex-col gap-2 h-[8rem]">
        <div class="angka-judul text-[34px] leading-tight <?php echo e($tones['value']); ?>">
                <?php echo e($target > 0 ? "$current/$target" : "$current"); ?>

            <span class="text-teks-redup text-sm"><?php echo e($unit); ?></span>
        </div>

        <?php if($target > 0): ?>
            <?php if (isset($component)) { $__componentOriginale33c060aac30b72292a971c46f776c98 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale33c060aac30b72292a971c46f776c98 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.progresbar','data' => ['current' => $current,'target' => $target]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.progresbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['current' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($current),'target' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($target)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale33c060aac30b72292a971c46f776c98)): ?>
<?php $attributes = $__attributesOriginale33c060aac30b72292a971c46f776c98; ?>
<?php unset($__attributesOriginale33c060aac30b72292a971c46f776c98); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale33c060aac30b72292a971c46f776c98)): ?>
<?php $component = $__componentOriginale33c060aac30b72292a971c46f776c98; ?>
<?php unset($__componentOriginale33c060aac30b72292a971c46f776c98); ?>
<?php endif; ?>
        <?php endif; ?>

        <div class="h-full overflow-y-auto">
            <div class="h-fit w-full space-y-1">
                <?php echo e($slot); ?>

            </div>
        </div>
    </div>

    <?php if($route): ?>
        <div class="border-t-2 <?php echo e($tones['border']); ?> text-sm text-hijau font-semibold hover:underline transition-colors pt-2">
            <a href="<?php echo e(route($route, $params)); ?>">Lihat <?php echo e($label); ?></a>
        </div>
    <?php endif; ?>
</div><?php /**PATH C:\laragon\www\kandang\src\resources\views/components/admin/card.blade.php ENDPATH**/ ?>