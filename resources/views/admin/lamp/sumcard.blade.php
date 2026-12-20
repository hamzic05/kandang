<section id="category_container" aria-label="Angka ringkas" class="flex flex-col gap-4">
    <div class="flex gap-2.5">

        <div class="flex flex-col gap-4 w-[64%]">
            <div class="">
                <x-admin.cardv2 title="Lampu Kandang" icon="fa-calendar-day" class=" col-span-2">
                    <x-slot:meta>
                        <x-ui.kpi-pill :value="2" label="active"></x-ui.kpi-pill>
                    </x-slot:meta>
                    
                    <div class=" relative">
                        <canvas id="scene" class="bg-amber-50 w-full rounded-2xl"></canvas>
                        <x-ui.info_row :label="'saran'" :text="'18.00 akan meredupkan lampu luar ke 20%'" class=" absolute bottom-0"/>
                    </div>
                </x-admin.cardv2>
            </div>
            
            <div class="grid grid-cols-2 gap-2.5">
                <div data-part="stats" class="col-span-2 grid grid-cols-3 gap-2.5">
                    <x-ui.card icon="fa-lightbulb" title="Lampu menyala">
                        <x-ui.stat :value="2" :label="' dari 3'"></x-ui.stat>
                    </x-ui.card>

                    <x-ui.card icon="fa-wifi" title="Perangkat online">
                        <x-ui.stat :value="2" :label="' dari 3'"></x-ui.stat>
                    </x-ui.card>
                        
                    <x-ui.card icon="fa-clock" title="Jadwal selanjutnya">
                        <x-ui.stat :value="18.00" :label="'Lampu luar redup 20%'" class="flex flex-col"></x-ui.stat>
                    </x-ui.card>
                </div>

                <div data-part="controls" class="flex flex-col gap-2.5">
                    <x-admin.cardv2 title="Kontrol" icon="fa-gear">
                        <div class="h-full flex flex-col gap-2.5 justify-center">
                            <x-ui.div_button data-auto="true" icon="fa-sliders" text_id="text" name="Otomatis" class="active:scale-95 active:opacity-70 transition duration-150"/>
                            <x-ui.card icon="fa-lightbulb" title="Nyalakan semua lampu">
                                <x-slot:meta>
                                    <x-ui.switch-button/>
                                </x-slot:meta>
                            </x-ui.card>
                        </div>
                    </x-admin.cardv2> 

                    <x-admin.cardv2 data-part="picker" title="Lampu" icon="fa-lightbulb">
                        <div class="h-full flex flex-col gap-2.5 justify-center">
                            <x-ui.div_button data-lamp="dalam" icon="fa-sliders" name="Lampu dalam"/>
                            <x-ui.div_button data-lamp="luar" icon="fa-sliders" name="Lampu luar"/>
                        </div>
                    </x-admin.cardv2>    
                </div>

                <x-admin.cardv2 data-part="dial" title="Lampu Luar" icon="fa-lightbulb">
                    <x-slot:meta>
                        <x-ui.switch-button icon="fa-power-off"/>
                    </x-slot:meta>

                    <div class="h-full flex flex-col justify-center gap-2.5">
                        <x-widgets.arc-control-card :current="0" label="Mati"/>
                    </div>
                </x-admin.cardv2>
            </div>
        </div>

        <div class="border flex-1">

        </div>
    </div>
</section>
