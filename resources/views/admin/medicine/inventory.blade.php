@php
    use App\Models\Medicine;

    $medicines = collect([
        Medicine::make(['id' => 1, 'code' => 'MED-001', 'name' => 'Vitamin B Complex', 'type' => 'Vitamin', 'brand' => 'PharmaCare', 'form' => 'Tablet', 'stock_unit' => '5 Strip', 'description' => 'Suplemen vitamin B kompleks untuk mendukung metabolisme energi.', 'img' => 'images (3).jpg', 'is_active' => true]),
        Medicine::make(['id' => 2, 'code' => 'MED-002', 'name' => 'Paracetamol 500mg', 'type' => 'Suplemen', 'brand' => 'MediVita', 'form' => 'Kaplet', 'stock_unit' => '10 Box', 'description' => 'Meredakan nyeri ringan hingga sedang serta menurunkan demam.', 'img' => 'images (3).jpg', 'is_active' => true]),
    ]);
@endphp

<section data-inventory aria-label="Persediaan Obat" class="p-[18px] border border-garis rounded-2xl overflow-hidden bg-white">
    <div class="flex flex-col gap-4.5">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-tinta">Persediaan obat</h2>
            <x-ui.kpi-pill :value="$medicines->count()" label="item"></x-ui.kpi-pill>
        </div>

        {{-- @include('admin.medicine.category') --}}
        <x-admin.category :categories="$medicines->pluck('type')" tableName="medicine"></x-admin.category>
        <x-ui.search placeholder="Cari obat..." :action="route('admin.medicine.index')"/>
        
        <div class="p-[18px] border border-hijau rounded-2xl">
            <form id="inventory_form" class=""  action="" method="POST">
                @csrf
                @method('DELETE')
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
                        <x-ui.div_button id="delete_btn" icon="fa-trash-can" name="Hapus" class="whitespace-nowrap bg-red-700 hover:bg-red-800 text-white transition-all duration-100 ease-out transform opacity-0 pointer-events-none"/>
                        
                        <x-ui.div_button id="toggle_mode" icon="fa-list-check" icon_id="icon_mode" text_id="text_mode" name="Pilih item" class="whitespace-nowrap bg-hijau text-white hover:bg-tinta"/>
                    </div>
                </div>

                <div id="item_container" class="">
                    <div data-dash="medicines" class="flex flex-col">
                        @foreach ($medicines as $medicine)
                            <x-admin.item :model="$medicine"></x-admin.item>
                        @endforeach
                    </div>
                </div>
                <x-globals.confirm_del/>
            </form>
        </div>
    </div>
</section>
            