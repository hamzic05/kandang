@php
    $lamps = collect([
        'in' => [
            'title' => 'Dalam',
            'lamps' => [
                'a' => ['on' => false, 'online' => true, 'level' => 70, 'label' => 'Lampu A'],
                'b' => ['on' => false, 'online' => true, 'level' => 70, 'label' => 'Lampu B'],
                'c' => ['on' => false, 'online' => false, 'level' => 70, 'label' => 'Lampu C'],
            ],
        ],
        'out' => [
            'title' => 'Luar',
            'lamps' => [
                'a' => ['on' => true, 'online' => true, 'level' => 100, 'label' => 'Lampu A'],
            ],
        ],
    ]);

    $schedule = collect([
        'in' => [
            'a' => ['on' => '06.00', 'off' => '18.00', 'level' => 70],
            'b' => ['on' => '07.00', 'off' => '17.00', 'level' => 60],
            'c' => ['on' => '08.00', 'off' => '20.00', 'level' => 80],
        ],
        'out' => [
            'a' => ['on' => '05.30', 'off' => '19.00', 'level' => 100],
        ],
    ]);

    $state = [
        'auto' => true,
        'lamps' => $lamps->all(),
        'schedule' => $schedule->all(),
    ];
@endphp

<section id="category_container" aria-label="Angka ringkas" class="flex flex-col gap-4">
    <div class="flex flex-col gap-2.5">
        <div class="grid grid-cols-3 gap-2.5">
            <x-admin.cardv2 title="Lampu Kandang" icon="fa-calendar-day" class=" col-span-2">
                <x-slot:meta>
                    <x-ui.kpi-pill :value="2" label="active"></x-ui.kpi-pill>
                </x-slot:meta>
                
                <div class=" relative">
                    <canvas id="scene" class="bg-amber-50 w-full rounded-2xl"></canvas>
                    <x-ui.info_row :label="'saran'" :text="'18.00 akan meredupkan lampu luar ke 20%'" class=" absolute bottom-0"/>
                </div>
            </x-admin.cardv2>

            <x-admin.cardv2 title="Jadwal lampu" icon="fa-calendar-days">

            </x-admin.cardv2>
        </div>

        <div data-part="stats" class="grid grid-cols-4 gap-2.5">
            <x-ui.card icon="fa-lightbulb" title="Lampu menyala">
                <x-ui.stat :value="2" :label="' dari 3'"></x-ui.stat>
            </x-ui.card>

            <x-ui.card icon="fa-wifi" title="Perangkat online">
                <x-ui.stat :value="2" :label="' dari 3'"></x-ui.stat>
            </x-ui.card>
                
            <x-ui.card icon="fa-clock" title="Jadwal selanjutnya">
                <x-ui.stat :value="18.00" :label="'Lampu luar redup 20%'" class="flex flex-col"></x-ui.stat>
            </x-ui.card>

            <x-ui.card icon="fa-clock" title="Jadwal selanjutnya">
                <x-ui.stat :value="18.00" :label="'Lampu luar redup 20%'" class="flex flex-col"></x-ui.stat>
            </x-ui.card>
        </div>

        <x-admin.cardv2 data-part="picker" title="Lampu" icon="fa-lightbulb" class="">
            <div class="flex flex-col gap-2.5">
                <div class="grid grid-cols-3 gap-2.5">
                    <x-admin.cardv2 data-part="log" title="Log aksi">
                        <div class="h-[16rem] overflow-y-auto scrollbar-none [&::-webkit-scrollbar]:hidden">
                            <div data-wrapper="lamp-log" class="space-y-2">
                                <template data-template="lamp-log">
                                    <x-ui.card title="Lampu A - Dalam" class="space-y-2">
                                        <x-slot:meta>
                                            <x-ui.kpi-pill data-status="lamp" pad="p-1" :label="'confirmed'" class="border-garis font-semibold" :tone="'default'"/>
                                        </x-slot:meta>
        
                                        <x-ui.info-card icon="fa-clock" title="08.00 - Menyala 100%"/>
                                    </x-ui.card>
                                </template>
                            </div>
                        </div>
                    </x-admin.cardv2>

                    <x-admin.cardv2 data-part="dial" title="Lampu Luar" icon="fa-lightbulb" class="h-fit">
                        <x-slot:meta>
                            <x-ui.switch-button icon="fa-power-off"/>
                        </x-slot:meta>

                        <x-ui.info-card title=">Dalam">
                            <x-slot:meta>
                                <x-ui.kpi-pill data-online="lamp" pad="p-1" value="●" :label="'online'" class="border-garis font-semibold" :tone="'default'"/>
                            </x-slot:meta>
                        </x-ui.info-card>

                        <div class="h-full flex flex-col justify-center gap-2.5">
                            <x-widgets.arc-control-card own="lamp" :current="0" label="Mati"/>
                        </div>
                    </x-admin.cardv2>

                    <x-admin.cardv2 data-part="controls" title="Kontrol" icon="fa-gear">
                        <div class="h-full grid grid-cols-2 gap-2.5">
                            <x-ui.div_button data-auto="true" icon="fa-sliders" text_id="text" name="Otomatis" class="active:scale-95 active:opacity-70 transition duration-150 h-fit"/>

                            {{-- <x-ui.card icon="fa-lightbulb" title="Nyalakan semua lampu">
                                <x-slot:meta>
                                    <x-ui.switch-button icon="fa-power-off"/>
                                </x-slot:meta>
                            </x-ui.card> --}}
                        </div>
                    </x-admin.cardv2>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    @foreach($state['lamps'] as $kz => $zone)
                        <x-admin.cardv2 :data-part-wrapper="$kz" :title="$zone['title']">
                            <x-slot:meta>
                                <x-ui.tri-switch-button own="lamp"/>
                            </x-slot:meta>

                            <div class="flex flex-col gap-1.5">
                                @foreach($zone['lamps'] as $kl => $lamp)
                                    <x-ui.card :data-zone="$kz" :data-lamp="$kl" :title="$lamp['label']">
                                        <x-slot:meta>
                                            <x-ui.kpi-pill data-online="lamp" pad="p-1" value="●" :label="$lamp['online'] ? 'online' : 'offline'" class=" font-semibold border-garis" :tone="$lamp['online'] ? 'default' : 'danger'"/>
                                        </x-slot:meta>

                                        <x-ui.info-card :title="$lamp['on'] ? 'Menyala' : 'Mati'">
                                            <x-slot:meta>
                                                <x-ui.kpi-pill data-pct="lamp" pad="p-2" :value="$lamp['level'] . '%'" class=" border-garis font-medium"></x-ui.kpi-pill>
                                            </x-slot:meta>
                                        </x-ui.info-card>
                                    </x-ui.card>
                                @endforeach
                            </div>
                        </x-admin.cardv2>
                    @endforeach
                </div>
                {{-- <div class="h-full flex flex-col gap-2.5 justify-center">
                    <x-ui.div_button data-lamp="dalam" icon="fa-sliders" name="Lampu dalam"/>
                    <x-ui.div_button data-lamp="luar" icon="fa-sliders" name="Lampu luar"/>
                </div> --}}
            </div>
        </x-admin.cardv2>
    </div>

    <script type="application/json" data-dash="state">
        @json($state)
    </script>
</section>
