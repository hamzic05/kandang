<section data-inventory aria-label="Persediaan Pakan" class="p-[18px] border border-garis rounded-2xl overflow-hidden bg-white">
    <div class="flex flex-col gap-4.5">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-tinta">Persediaan pakan</h2>
            <x-ui.kpi-pill :value="$feeds->total()" label="item"></x-ui.kpi-pill>
        </div>

        {{-- @include('admin.feed.category') --}}
        <x-admin.category :categories="$categories" tableName="feed"></x-admin.category>
        <x-ui.search placeholder="Cari pakan..." :action="route('admin.feed.index')"/>
        
        <div class="p-[18px] border border-hijau rounded-2xl">
            <form id="inventory_form" action="{{ route('admin.feed.bulkDestroy') }}" method="POST">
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
                        <x-ui.div_button id="delete_btn" icon="fa-trash-can" name="Hapus" tone="danger"
                            class="whitespace-nowrap text-white transition-all duration-100 ease-out transform opacity-0 pointer-events-none" />

                        <x-ui.div_button id="toggle_mode" icon="fa-list-check" icon_id="icon_mode" text_id="text_mode" tone="default" name="Pilih item" class="whitespace-nowrap text-white" />
                    </div>
                </div>

                <div id="item_container" class="">
                    <div data-dash="feeds" class="flex flex-col">
                        @forelse ($feeds as $feed)
                            <x-admin.item :model="$feed"></x-admin.item>
                        @empty
                            <p class="text-sm teks-lembut py-5 text-center">Belum ada data pakan.</p>
                        @endforelse
                    </div>
                </div>

                <div class="mt-4">
                    {{ $feeds->links() }}
                </div>

                <x-globals.confirm icon="fa-trash-can" tone="danger" act_name="Hapus" message="Apakah kamu yakin ingin menghapus"/>
            </form>
        </div>
    </div>
</section>
            