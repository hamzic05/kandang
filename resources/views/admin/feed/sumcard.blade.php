@php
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
@endphp

<section id="category_container" aria-label="Angka ringkas" class="flex flex-col gap-4">
    <x-admin.cardv2 title="Jadwal hari ini" icon="fa-calendar-day" class="col-span-2">
        <x-slot:meta>{{ $schedules->where('done', true)->count() . ' dari ' . $schedules->count() . ' selesai' }}</x-slot:meta>
        <x-ui.timeline :steps="$schedules"></x-ui.timeline>
    </x-admin.cardv2>
    
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        <x-admin.cardv2 title="Riwayat pemberian pakan" icon="fa-calendar-day" class="row-span-2">
            <x-slot:meta>
                <x-ui.a_button icon="fa-arrow-right" class="gap-2 rounded-full bg-hijau text-white hover:bg-tinta"/>
            </x-slot:meta>
    
            <x-ui.table :columns="['Waktu' => 'created_at', 'Nama pakan' => 'feed_name', 'Jumlah' => 'quantity']" :rows="$feed_history"/>
    
            <x-slot:footer>
                <div class="text-sm text-hijau font-semibold hover:underline transition-colors p-2 border-t-2 border-garis">
                    <a href="">Lihat riwayat &raquo;</a>
                </div>
            </x-slot:footer>
        </x-admin.cardv2>
    
        <x-admin.cardv2 title="Konsumsi hari ini" icon="fa-calendar-day" class="">
            <div class="h-full grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                @foreach ($group as $name => $items)
                    <div class="flex flex-col items-center">
                        <x-ui.progresring :current="$items->where('done', true)->sum('portion')" :target="$items->sum('portion')" :unit="$items->first()->unit" :tone="$items->every('done') ? 'default' :  ($items->where('done', true)->sum('portion') > 0 ? 'warning' : 'danger')"/>
                        <span class="text-base text-hijau font-bold hover:underline transition-colors">{{ $name }}</span>
                        <span class="mt-1.5 text-sm
                        {{ $items->every('done') ? 'text-hijau' :  'text-teks-lembut'}}
                        ">{{ $items->every('done') ? 'Selesai' : 'Belum selesai' }}</span>
                    </div>
                @endforeach
            </div>
        </x-admin.cardv2>

        @php
            $feed_stock = 10;
            $restock = 8;

            $percentage = $restock > 0 ? min(100, round(($restock / $feed_stock) * 100)) : 0;
            $tone = $percentage === 0 ? 'default' : ($percentage > 0 && $percentage <= 70 ? 'warning' : 'danger');
        @endphp

        <x-admin.cardv2 title="Perlu restock" icon="fa-calendar-day" :tone="$tone">
            <x-slot:meta>
                <x-ui.kpi-pill :value="$restock" label="item" :tone="$tone"></x-ui.kpi-pill>
            </x-slot:meta>
    
            <div class="">
                <x-ui.stat :value="$restock"
                :label="' pakan perlu restock'" :tone="$tone"></x-ui.stat>
            </div>
    
            <x-slot:footer>
                <div class="text-sm text-hijau font-semibold hover:underline transition-colors p-2 border-t-2 border-garis">
                    <a href="">Lihat restock &raquo;</a>
                </div>
            </x-slot:footer>
        </x-admin.cardv2>
    </div>
</section>