<div <?php echo e($attributes->merge([
    'class' => ''
])); ?>>
    <span class="angka-judul text-[34px] leading-tight <?php echo e($tone->text()); ?>"><?php echo e($value); ?></span>
    <?php if($label): ?> <span class="text-teks-redup text-sm"><?php echo e($label); ?></span> <?php endif; ?>
</div><?php /**PATH C:\laragon\www\kandang\src\resources\views/components/ui/stat.blade.php ENDPATH**/ ?>