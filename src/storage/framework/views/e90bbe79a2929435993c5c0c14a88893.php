<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name' => '',
    'label' => '',
    'type' => 'text',
    'value' => '',
    'end_icon' => '',
    'current_img' => null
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
    'name' => '',
    'label' => '',
    'type' => 'text',
    'value' => '',
    'end_icon' => '',
    'current_img' => null
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="mb-3.5">
    <?php if(!empty($label)): ?>
        <label for="<?php echo e($name); ?>" class="block text-xs font-semibold text-stone-800 mb-1.5"><?php echo e($label); ?></label>
    <?php endif; ?>
    
    <div <?php if($type === 'file'): ?> data-dropzone="<?php echo e($name); ?>" <?php endif; ?> class="relative <?php echo e($type === 'file' ?  'max-w-[220px]' : ''); ?>">
        <input id="<?php echo e($name); ?>" name="<?php echo e($name); ?>" type="<?php echo e($type); ?>" value="<?php echo e($value); ?>"
            <?php if($type !== 'password'): ?> value="<?php echo e(old($name)); ?>" <?php endif; ?>
            
            <?php echo e($attributes->merge([
                'class' => "field w-full rounded-lg border border-stone-300 text-sm outline-none px-3 py-2 focus:border-primary focus:ring-1 focus:ring-[#2f5d3a]"
            ])); ?>

            />

        <?php if($end_icon !== ''): ?>
            <i id="<?php echo e($name); ?>_toggle" class="fa-solid <?php echo e($end_icon); ?> absolute right-3 top-1/2 -translate-y-1/2"></i>
        <?php elseif($type === 'file'): ?>
            <?php if (isset($component)) { $__componentOriginal142deafe64bd33666b0dc195b2e6445c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal142deafe64bd33666b0dc195b2e6445c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.globals.upimg','data' => ['name' => $name,'src' => $current_img]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('globals.upimg'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($name),'src' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($current_img)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal142deafe64bd33666b0dc195b2e6445c)): ?>
<?php $attributes = $__attributesOriginal142deafe64bd33666b0dc195b2e6445c; ?>
<?php unset($__attributesOriginal142deafe64bd33666b0dc195b2e6445c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal142deafe64bd33666b0dc195b2e6445c)): ?>
<?php $component = $__componentOriginal142deafe64bd33666b0dc195b2e6445c; ?>
<?php unset($__componentOriginal142deafe64bd33666b0dc195b2e6445c); ?>
<?php endif; ?>
        <?php endif; ?>

    </div>
    <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div><?php /**PATH C:\laragon\www\kandang\src\resources\views/components/ui/input.blade.php ENDPATH**/ ?>