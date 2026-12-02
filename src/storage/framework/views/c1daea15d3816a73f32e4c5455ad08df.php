<?php
    use App\Models\Medicine;

    $medicines = collect([
        Medicine::make(['id' => 1, 'code' => 'MED-001', 'name' => 'Vitamin B Complex', 'type' => 'Vitamin', 'brand' => 'PharmaCare', 'form' => 'Tablet', 'stock_unit' => '5 Strip', 'description' => 'Suplemen vitamin B kompleks untuk mendukung metabolisme energi.', 'img' => 'images (3).jpg', 'is_active' => true]),
        Medicine::make(['id' => 2, 'code' => 'MED-002', 'name' => 'Paracetamol 500mg', 'type' => 'Suplemen', 'brand' => 'MediVita', 'form' => 'Kaplet', 'stock_unit' => '10 Box', 'description' => 'Meredakan nyeri ringan hingga sedang serta menurunkan demam.', 'img' => 'images (3).jpg', 'is_active' => true]),
    ]);
?>

<section data-inventory aria-label="Persediaan Obat" class="p-[18px] border border-garis rounded-2xl overflow-hidden bg-white">
    <div class="flex flex-col gap-4.5">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-tinta">Persediaan obat</h2>
            <?php if (isset($component)) { $__componentOriginal46dd887758596b792b9f69d2ce0b3f4f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal46dd887758596b792b9f69d2ce0b3f4f = $attributes; } ?>
<?php $component = App\View\Components\Ui\KpiPill::resolve(['value' => $medicines->count(),'label' => 'item'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.kpi-pill'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\KpiPill::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal46dd887758596b792b9f69d2ce0b3f4f)): ?>
<?php $attributes = $__attributesOriginal46dd887758596b792b9f69d2ce0b3f4f; ?>
<?php unset($__attributesOriginal46dd887758596b792b9f69d2ce0b3f4f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal46dd887758596b792b9f69d2ce0b3f4f)): ?>
<?php $component = $__componentOriginal46dd887758596b792b9f69d2ce0b3f4f; ?>
<?php unset($__componentOriginal46dd887758596b792b9f69d2ce0b3f4f); ?>
<?php endif; ?>
        </div>

        
        <?php if (isset($component)) { $__componentOriginal2013e3725415569d8762c8ab6335c5e0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2013e3725415569d8762c8ab6335c5e0 = $attributes; } ?>
<?php $component = App\View\Components\Admin\Category::resolve(['categories' => $medicines->pluck('type'),'tableName' => 'medicine'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.category'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Admin\Category::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2013e3725415569d8762c8ab6335c5e0)): ?>
<?php $attributes = $__attributesOriginal2013e3725415569d8762c8ab6335c5e0; ?>
<?php unset($__attributesOriginal2013e3725415569d8762c8ab6335c5e0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2013e3725415569d8762c8ab6335c5e0)): ?>
<?php $component = $__componentOriginal2013e3725415569d8762c8ab6335c5e0; ?>
<?php unset($__componentOriginal2013e3725415569d8762c8ab6335c5e0); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal0d0ae8bef4b4e146c2af1b2494139103 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d0ae8bef4b4e146c2af1b2494139103 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.search','data' => ['placeholder' => 'Cari obat...','action' => route('admin.medicine.index')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.search'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['placeholder' => 'Cari obat...','action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.medicine.index'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0d0ae8bef4b4e146c2af1b2494139103)): ?>
<?php $attributes = $__attributesOriginal0d0ae8bef4b4e146c2af1b2494139103; ?>
<?php unset($__attributesOriginal0d0ae8bef4b4e146c2af1b2494139103); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0d0ae8bef4b4e146c2af1b2494139103)): ?>
<?php $component = $__componentOriginal0d0ae8bef4b4e146c2af1b2494139103; ?>
<?php unset($__componentOriginal0d0ae8bef4b4e146c2af1b2494139103); ?>
<?php endif; ?>
        
        <div class="p-[18px] border border-hijau rounded-2xl">
            <form id="inventory_form" class=""  action="" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <div class="flex justify-between mb-5">
                    <div class="">
                        <div id="select_all_wrapper" class="hidden">
                            <div class=" flex justify-end items-center gap-2">
                                <input 
                                    type="checkbox"
                                    id="select_all_checkbox"  
                                    class="w-4 h-4 text-emerald-600 bg-white border-stone-300 rounded focus:ring-emerald-500 cursor-pointer"
                                >
                                <label for="select_all_checkbox" class="text-sm font-semibold text-stone-700 cursor-pointer">
                                    Pilih Semua
                                </label>
                            </div>
                        </div>
                    </div>

                    <div id="dc_container" class="flex gap-3.5">
                        <?php if (isset($component)) { $__componentOriginalde1872620e6a544d7e036887066a0f2b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalde1872620e6a544d7e036887066a0f2b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.div_button','data' => ['id' => 'delete_btn','icon' => 'fa-trash-can','name' => 'Hapus','class' => 'whitespace-nowrap bg-red-700 hover:bg-red-800 text-white transition-all duration-100 ease-out transform opacity-0 pointer-events-none']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.div_button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'delete_btn','icon' => 'fa-trash-can','name' => 'Hapus','class' => 'whitespace-nowrap bg-red-700 hover:bg-red-800 text-white transition-all duration-100 ease-out transform opacity-0 pointer-events-none']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalde1872620e6a544d7e036887066a0f2b)): ?>
<?php $attributes = $__attributesOriginalde1872620e6a544d7e036887066a0f2b; ?>
<?php unset($__attributesOriginalde1872620e6a544d7e036887066a0f2b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalde1872620e6a544d7e036887066a0f2b)): ?>
<?php $component = $__componentOriginalde1872620e6a544d7e036887066a0f2b; ?>
<?php unset($__componentOriginalde1872620e6a544d7e036887066a0f2b); ?>
<?php endif; ?>
                        
                        <?php if (isset($component)) { $__componentOriginalde1872620e6a544d7e036887066a0f2b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalde1872620e6a544d7e036887066a0f2b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.div_button','data' => ['id' => 'toggle_mode','icon' => 'fa-list-check','iconId' => 'icon_mode','textId' => 'text_mode','name' => 'Pilih item','class' => 'whitespace-nowrap bg-hijau text-white hover:bg-tinta']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.div_button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'toggle_mode','icon' => 'fa-list-check','icon_id' => 'icon_mode','text_id' => 'text_mode','name' => 'Pilih item','class' => 'whitespace-nowrap bg-hijau text-white hover:bg-tinta']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalde1872620e6a544d7e036887066a0f2b)): ?>
<?php $attributes = $__attributesOriginalde1872620e6a544d7e036887066a0f2b; ?>
<?php unset($__attributesOriginalde1872620e6a544d7e036887066a0f2b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalde1872620e6a544d7e036887066a0f2b)): ?>
<?php $component = $__componentOriginalde1872620e6a544d7e036887066a0f2b; ?>
<?php unset($__componentOriginalde1872620e6a544d7e036887066a0f2b); ?>
<?php endif; ?>
                    </div>
                </div>

                <div id="item_container" class="">
                    <div data-dash="medicines" class="flex flex-col">
                        <?php $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medicine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if (isset($component)) { $__componentOriginal8dd514d9186d744fe1a800fb2d46e0e3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8dd514d9186d744fe1a800fb2d46e0e3 = $attributes; } ?>
<?php $component = App\View\Components\Admin\Item::resolve(['model' => $medicine] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Admin\Item::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8dd514d9186d744fe1a800fb2d46e0e3)): ?>
<?php $attributes = $__attributesOriginal8dd514d9186d744fe1a800fb2d46e0e3; ?>
<?php unset($__attributesOriginal8dd514d9186d744fe1a800fb2d46e0e3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8dd514d9186d744fe1a800fb2d46e0e3)): ?>
<?php $component = $__componentOriginal8dd514d9186d744fe1a800fb2d46e0e3; ?>
<?php unset($__componentOriginal8dd514d9186d744fe1a800fb2d46e0e3); ?>
<?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php if (isset($component)) { $__componentOriginal6a56ca2919c007cae46f4d69c07fc615 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6a56ca2919c007cae46f4d69c07fc615 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.globals.confirm_del','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('globals.confirm_del'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6a56ca2919c007cae46f4d69c07fc615)): ?>
<?php $attributes = $__attributesOriginal6a56ca2919c007cae46f4d69c07fc615; ?>
<?php unset($__attributesOriginal6a56ca2919c007cae46f4d69c07fc615); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6a56ca2919c007cae46f4d69c07fc615)): ?>
<?php $component = $__componentOriginal6a56ca2919c007cae46f4d69c07fc615; ?>
<?php unset($__componentOriginal6a56ca2919c007cae46f4d69c07fc615); ?>
<?php endif; ?>
            </form>
        </div>
    </div>
</section>
            <?php /**PATH C:\laragon\www\kandang\src\resources\views/admin/medicine/inventory.blade.php ENDPATH**/ ?>