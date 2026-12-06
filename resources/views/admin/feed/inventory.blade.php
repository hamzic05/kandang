@php
    use App\Models\Feed;

    $feeds = collect([
        Feed::make(['id' => 1, 'code' => 'FD-STR-01', 'name' => 'Starter Crumble A', 'brand' => 'AgroFeed', 'type' => 'starter', 'protein_percent' => 21.50, 'stock_unit' => '10 kg', 'img' => 'grower-b.jpg', 'description' => 'Pakan fase awal untuk anak unggas dengan kadar protein tinggi.', 'is_active' => true]),
        Feed::make(['id' => 2, 'code' => 'FD-GRW-01', 'name' => 'Grower Pellet B', 'brand' => 'AgroFeed', 'type' => 'grower', 'protein_percent' => 19.00, 'stock_unit' => '10 kg', 'img' => 'grower-b.jpg', 'description' => 'Pakan fase pertumbuhan untuk mendukung perkembangan rangka dan bobot.', 'is_active' => true])
    ]);
@endphp

<section data-inventory aria-label="Persediaan Pakan" class="p-[18px] border border-garis rounded-2xl overflow-hidden bg-white">
    <div class="flex flex-col gap-4.5">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-tinta">Persediaan pakan</h2>
            <x-ui.kpi-pill :value="$feeds->count()" label="item"></x-ui.kpi-pill>
        </div>

        {{-- @include('admin.feed.category') --}}
        <x-admin.category :categories="$feeds->pluck('type')" tableName="feed"></x-admin.category>
        <x-ui.search placeholder="Cari pakan..." :action="route('admin.feed.index')"/>
        
        <div class="p-[18px] border border-hijau rounded-2xl">
            <form id="inventory_form" class=""  action="" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-between items-center mb-5">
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
                    <div data-dash="feeds" class="flex flex-col">
                        @foreach ($feeds as $feed)
                            <x-admin.item :model="$feed"></x-admin.item>
                        @endforeach
                    </div>
                </div>

                <x-globals.confirm icon="fa-trash-can" tone="danger" act_name="Hapus" message="Apakah kamu yakin ingin menghapus"/>
            </form>
        </div>
    </div>
</section>
            