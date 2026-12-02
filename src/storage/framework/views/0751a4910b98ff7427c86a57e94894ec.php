<?php
    $schedules = collect([
        (object) ['id' => 1, 'name' => 'Layer Starter Mash A1', 'time' => '06:00', 'label' => 'Pakan Pagi',  'type' => 'Pakan Layer', 'portion' => 2,  'unit' => 'kg', 'done' => true],
        (object) ['id' => 2, 'name' => 'Layer Starter Mash A1', 'time' => '12:00', 'label' => 'Pakan Siang', 'type' => 'Konsentrat',  'portion' => 10, 'unit' => 'kg', 'done' => false],
        (object) ['id' => 3, 'name' => 'Layer Finisher Crumble', 'time' => '18:00', 'label' => 'Pakan Sore',  'type' => 'Pakan Layer', 'portion' => 2,  'unit' => 'kg', 'done' => false],
        (object) ['id' => 4, 'name' => 'Layer Finisher Crumble', 'time' => '20:00', 'label' => 'Pakan Malam', 'type' => 'Pakan Layer', 'portion' => 2,  'unit' => 'kg', 'done' => false]
    ]);

    $feed_history = collect([
        (object) ['id' => 1, 'feed_name' => 'Layer Starter Mash A1', 'feed_type' => 'Pakan Layer', 'quantity' => 2, 'created_at' => now()->setTime(6, 5)],
        (object) ['id' => 2, 'feed_name' => 'Layer Starter Mash A1', 'feed_type' => 'Konsentrat',  'quantity' => 2, 'created_at' => now()->subDay()->setTime(20, 2)],
        (object) ['id' => 3, 'feed_name' => 'Layer Finisher Crumbel', 'feed_type' => 'Pakan Layer', 'quantity' => 2, 'created_at' => now()->subDay()->setTime(18, 1)],
        (object) ['id' => 4, 'feed_name' => 'Layer Finisher Crumbel', 'feed_type' => 'Pakan Layer', 'quantity' => 9, 'created_at' => now()->subDay()->setTime(12, 10)]
    ]);

    $group = $schedules->groupBy('name');
    // dd($feed_units);
?>

<section id="category_container" aria-label="Angka ringkas" class="flex flex-col gap-4">
    <?php if (isset($component)) { $__componentOriginalb0eab7d3e5060f726897652919b60905 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb0eab7d3e5060f726897652919b60905 = $attributes; } ?>
<?php $component = App\View\Components\Admin\Cardv2::resolve(['title' => 'Jadwal hari ini','icon' => 'fa-calendar-day'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.cardv2'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Admin\Cardv2::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'col-span-2']); ?>
         <?php $__env->slot('meta', null, []); ?> <?php echo e($schedules->where('done', true)->count() . ' dari ' . $schedules->count() . ' selesai'); ?> <?php $__env->endSlot(); ?>
        <?php if (isset($component)) { $__componentOriginal382951b06c1c87e1af13c437bff178a5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal382951b06c1c87e1af13c437bff178a5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.timeline','data' => ['data' => $schedules]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.timeline'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($schedules)]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal382951b06c1c87e1af13c437bff178a5)): ?>
<?php $attributes = $__attributesOriginal382951b06c1c87e1af13c437bff178a5; ?>
<?php unset($__attributesOriginal382951b06c1c87e1af13c437bff178a5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal382951b06c1c87e1af13c437bff178a5)): ?>
<?php $component = $__componentOriginal382951b06c1c87e1af13c437bff178a5; ?>
<?php unset($__componentOriginal382951b06c1c87e1af13c437bff178a5); ?>
<?php endif; ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb0eab7d3e5060f726897652919b60905)): ?>
<?php $attributes = $__attributesOriginalb0eab7d3e5060f726897652919b60905; ?>
<?php unset($__attributesOriginalb0eab7d3e5060f726897652919b60905); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb0eab7d3e5060f726897652919b60905)): ?>
<?php $component = $__componentOriginalb0eab7d3e5060f726897652919b60905; ?>
<?php unset($__componentOriginalb0eab7d3e5060f726897652919b60905); ?>
<?php endif; ?>
    
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        <?php if (isset($component)) { $__componentOriginalb0eab7d3e5060f726897652919b60905 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb0eab7d3e5060f726897652919b60905 = $attributes; } ?>
<?php $component = App\View\Components\Admin\Cardv2::resolve(['title' => 'Riwayat pemberian pakan','icon' => 'fa-calendar-day'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.cardv2'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Admin\Cardv2::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'row-span-2']); ?>
             <?php $__env->slot('meta', null, []); ?> 
                <?php if (isset($component)) { $__componentOriginald9122bd51ea8eeb428efcfc324d53044 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald9122bd51ea8eeb428efcfc324d53044 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.a_button','data' => ['icon' => 'fa-arrow-right','class' => 'gap-2 rounded-full bg-hijau text-white hover:bg-tinta']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.a_button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'fa-arrow-right','class' => 'gap-2 rounded-full bg-hijau text-white hover:bg-tinta']); ?>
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
             <?php $__env->endSlot(); ?>
    
            <?php if (isset($component)) { $__componentOriginala2ee78a01d5a73c7f553f55acdbac725 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala2ee78a01d5a73c7f553f55acdbac725 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Table::resolve(['columns' => ['Waktu' => 'created_at', 'Nama pakan' => 'feed_name', 'Jumlah' => 'quantity'],'rows' => $feed_history] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Table::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala2ee78a01d5a73c7f553f55acdbac725)): ?>
<?php $attributes = $__attributesOriginala2ee78a01d5a73c7f553f55acdbac725; ?>
<?php unset($__attributesOriginala2ee78a01d5a73c7f553f55acdbac725); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala2ee78a01d5a73c7f553f55acdbac725)): ?>
<?php $component = $__componentOriginala2ee78a01d5a73c7f553f55acdbac725; ?>
<?php unset($__componentOriginala2ee78a01d5a73c7f553f55acdbac725); ?>
<?php endif; ?>
    
             <?php $__env->slot('footer', null, []); ?> 
                <div class="text-sm text-hijau font-semibold hover:underline transition-colors p-2 border-t-2 border-garis">
                    <a href="">Lihat riwayat &raquo;</a>
                </div>
             <?php $__env->endSlot(); ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb0eab7d3e5060f726897652919b60905)): ?>
<?php $attributes = $__attributesOriginalb0eab7d3e5060f726897652919b60905; ?>
<?php unset($__attributesOriginalb0eab7d3e5060f726897652919b60905); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb0eab7d3e5060f726897652919b60905)): ?>
<?php $component = $__componentOriginalb0eab7d3e5060f726897652919b60905; ?>
<?php unset($__componentOriginalb0eab7d3e5060f726897652919b60905); ?>
<?php endif; ?>
    
        <?php if (isset($component)) { $__componentOriginalb0eab7d3e5060f726897652919b60905 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb0eab7d3e5060f726897652919b60905 = $attributes; } ?>
<?php $component = App\View\Components\Admin\Cardv2::resolve(['title' => 'Konsumsi hari ini','icon' => 'fa-calendar-day'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.cardv2'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Admin\Cardv2::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => '']); ?>
            <div class="h-full grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <?php $__currentLoopData = $group; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex flex-col items-center">
                        <?php if (isset($component)) { $__componentOriginal9a2be86d566b9fbf08d7abfe3b5a17c4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9a2be86d566b9fbf08d7abfe3b5a17c4 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Progresring::resolve(['current' => $items->where('done', true)->sum('portion'),'target' => $items->sum('portion'),'unit' => $items->first()->unit,'tone' => $items->every('done') ? 'default' :  ($items->where('done', true)->sum('portion') > 0 ? 'warning' : 'danger')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.progresring'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Progresring::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9a2be86d566b9fbf08d7abfe3b5a17c4)): ?>
<?php $attributes = $__attributesOriginal9a2be86d566b9fbf08d7abfe3b5a17c4; ?>
<?php unset($__attributesOriginal9a2be86d566b9fbf08d7abfe3b5a17c4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9a2be86d566b9fbf08d7abfe3b5a17c4)): ?>
<?php $component = $__componentOriginal9a2be86d566b9fbf08d7abfe3b5a17c4; ?>
<?php unset($__componentOriginal9a2be86d566b9fbf08d7abfe3b5a17c4); ?>
<?php endif; ?>
                        <span class="text-base text-hijau font-bold hover:underline transition-colors"><?php echo e($name); ?></span>
                        <span class="mt-1.5 text-sm
                        <?php echo e($items->every('done') ? 'text-hijau' :  'text-teks-lembut'); ?>

                        "><?php echo e($items->every('done') ? 'Selesai' : 'Belum selesai'); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb0eab7d3e5060f726897652919b60905)): ?>
<?php $attributes = $__attributesOriginalb0eab7d3e5060f726897652919b60905; ?>
<?php unset($__attributesOriginalb0eab7d3e5060f726897652919b60905); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb0eab7d3e5060f726897652919b60905)): ?>
<?php $component = $__componentOriginalb0eab7d3e5060f726897652919b60905; ?>
<?php unset($__componentOriginalb0eab7d3e5060f726897652919b60905); ?>
<?php endif; ?>

        <?php
            $feed_stock = 10;
            $restock = 8;

            $percentage = $restock > 0 ? min(100, round(($restock / $feed_stock) * 100)) : 0;
            $tone = $percentage === 0 ? 'default' : ($percentage > 0 && $percentage <= 70 ? 'warning' : 'danger');
        ?>

        <?php if (isset($component)) { $__componentOriginalb0eab7d3e5060f726897652919b60905 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb0eab7d3e5060f726897652919b60905 = $attributes; } ?>
<?php $component = App\View\Components\Admin\Cardv2::resolve(['title' => 'Perlu restock','icon' => 'fa-calendar-day','tone' => $tone] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.cardv2'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Admin\Cardv2::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
             <?php $__env->slot('meta', null, []); ?> 
                <?php if (isset($component)) { $__componentOriginal46dd887758596b792b9f69d2ce0b3f4f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal46dd887758596b792b9f69d2ce0b3f4f = $attributes; } ?>
<?php $component = App\View\Components\Ui\KpiPill::resolve(['value' => $restock,'label' => 'item','tone' => $tone] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
             <?php $__env->endSlot(); ?>
    
            <div class="">
                <?php if (isset($component)) { $__componentOriginal27eeba22f28c5e9caf75734d65a2bce7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal27eeba22f28c5e9caf75734d65a2bce7 = $attributes; } ?>
<?php $component = App\View\Components\Ui\Stat::resolve(['value' => $restock,'label' => ' pakan perlu restock','tone' => $tone] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.stat'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Ui\Stat::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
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
    
             <?php $__env->slot('footer', null, []); ?> 
                <div class="text-sm text-hijau font-semibold hover:underline transition-colors p-2 border-t-2 border-garis">
                    <a href="">Lihat restock &raquo;</a>
                </div>
             <?php $__env->endSlot(); ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb0eab7d3e5060f726897652919b60905)): ?>
<?php $attributes = $__attributesOriginalb0eab7d3e5060f726897652919b60905; ?>
<?php unset($__attributesOriginalb0eab7d3e5060f726897652919b60905); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb0eab7d3e5060f726897652919b60905)): ?>
<?php $component = $__componentOriginalb0eab7d3e5060f726897652919b60905; ?>
<?php unset($__componentOriginalb0eab7d3e5060f726897652919b60905); ?>
<?php endif; ?>
    </div>
</section><?php /**PATH C:\laragon\www\kandang\src\resources\views/admin/feed/sumcard.blade.php ENDPATH**/ ?>