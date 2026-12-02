<div class="size-28 rounded-full p-4 bg-[image:conic-gradient(_var(--ring)_var(--pct),var(--color-garis)_var(--pct))]" style="--ring: <?php echo e($tone->color()); ?>; --pct: <?php echo e($percentage); ?>%;">
     <div class="bg-white rounded-full h-full flex items-center justify-center">
        <?php if (isset($component)) { $__componentOriginal27eeba22f28c5e9caf75734d65a2bce7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal27eeba22f28c5e9caf75734d65a2bce7 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Stat::resolve(['value' => $current,'label' => '/' . $target . ' ' .  $unit,'tone' => $tone->value] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Stat::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'flex flex-col items-center']); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal27eeba22f28c5e9caf75734d65a2bce7)): ?>
<?php $attributes = $__attributesOriginal27eeba22f28c5e9caf75734d65a2bce7; ?>
<?php unset($__attributesOriginal27eeba22f28c5e9caf75734d65a2bce7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal27eeba22f28c5e9caf75734d65a2bce7)): ?>
<?php $component = $__componentOriginal27eeba22f28c5e9caf75734d65a2bce7; ?>
<?php unset($__componentOriginal27eeba22f28c5e9caf75734d65a2bce7); ?>
<?php endif; ?>
    </div>
</div>
<?php /**PATH C:\laragon\www\kandang\src\resources\views/components/ui/progresring.blade.php ENDPATH**/ ?>