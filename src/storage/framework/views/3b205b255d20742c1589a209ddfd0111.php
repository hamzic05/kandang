

<div data-dash="medicine" class="flex justify-between items-center border-b py-5">
    <div class="flex items-center gap-4">
        <input type="checkbox" name="selected_<?php echo e($getModelKey($model)); ?>s[]" value="<?php echo e($model->id); ?>"
            class="item_checkbox hidden w-4 h-4 text-emerald-600 bg-white border-stone-300 rounded focus:ring-emerald-500 cursor-pointer">

        <div class="flex gap-2.5 items-center">
            <?php if(!empty($model->img)): ?>
                <div
                    class="border border-tinta aspect-[4/3] max-w-[5rem] md:max-w-[7rem] items-center justify-center overflow-hidden rounded-2xl">
                    <img src="<?php echo e(asset('images/brands/' . class_basename($model) . '/' . $model->img)); ?>" alt=""
                        class="h-full w-full object-contain">
                </div>
            <?php endif; ?>

            <div class="">
                <a href="<?php echo e(route('admin.' . $getModelKey($model) . '.show', [$getModelKey($model) => $model->id])); ?>"
                    class="text-base text-hijau font-bold hover:underline transition-colors"><?php echo e($model->name ?? ''); ?></a>
                <p class="mt-1.5 text-sm teks-lembut"><?php echo e($model->type ?? ''); ?></p>
            </div>
        </div>
    </div>

    <div class="flex gap-3 md:gap-8 items-center">
        <div class="flex items-center gap-3.5">
            <a class="edit text-hijau"
                href="<?php echo e(route('admin.' . $getModelKey($model) . '.edit', ['medicine' => $model->id])); ?>">
                <i class="fa-solid fa-pen-to-square"></i>
            </a>
            <div class="max-w-[4.1rem]">
                <h4 class="text-md text-hijau font-bold"><?php echo e($model->stock_unit ?? ''); ?></h4>
                <p class="mt-1.5 text-sm teks-lembut"><?php echo e($model->is_active ? 'tersedia' : 'tidak tersedia'); ?></p>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\kandang\src\resources\views/components/admin/item.blade.php ENDPATH**/ ?>