<div <?php echo e($attributes->except('icon_color')->merge([
    'class' => "relative kartu flex flex-col justify-between {$tone->border()}  p-[18px] space-y-3"])); ?>>
    <div class="flex justify-between items-center">
       <div class="flex items-center">
            <?php if($icon): ?>
                <i class="fa-solid <?php echo e($icon); ?> <?php echo e($tone->text()); ?>"></i>
            <?php endif; ?>
            <h2 class="text-lg text-tinta font-medium ml-1.5"><?php echo e($title); ?></h2>
        </div>

        <div class="">
            <?php if(isset($meta)): ?> <span class="text-sm text-stone-500"><?php echo e($meta); ?></span><?php endif; ?>
            <?php if(isset($action)): ?> <?php echo e($action); ?><?php endif; ?>
        </div>
    </div>

    <div class="flex-1">
        <?php echo e($slot); ?>

    </div>

    <?php if(isset($footer)): ?> <div class=""><?php echo e($footer); ?></div> <?php endif; ?>
</div><?php /**PATH C:\laragon\www\kandang\src\resources\views/components/admin/cardv2.blade.php ENDPATH**/ ?>