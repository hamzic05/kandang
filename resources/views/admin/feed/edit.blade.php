@extends('admin.index')

@section('content')
    <x-partials.admin.header header="Perbarui informasi pakan pada inventaris kandang" title="Edit pakan"/>
    <x-partials.admin.breadcrumb />
    
    <form id="edit_form" data-edit action="{{ route('admin.feed.update', $feed->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-[20px]">
            <x-admin.cardv2 :title="'Informasi Dasar'" icon="fa-wheat-awn">
                <div class="grid grid-cols-1 lg:flex gap-y-5 gap-x-20">
                    <div class="w-[20%] rounded-2xl flex items-center justify-center mt-5 lg:mt-1">
                        <i class="fa-solid fa-wheat-awn text-7xl text-hijau"></i>
                    </div>

                    <div class="flex-1">
                        <div class="grid grid-cols-2 gap-2.5">
                            <x-ui.input data-origin="" label="Kode" name="code" :value="$feed->code"></x-ui.input>
                            <x-ui.input data-origin="" label="Nama pakan" name="name" :value="$feed->name"></x-ui.input>
                            <x-ui.select label="Tipe" name="feed_type">
                                <x-slot:options>
                                    <option value="" disabled>Pilih tipe</option>
                                    <option value="starter" @selected($feed->feed_type === 'starter')>Starter</option>
                                    <option value="grower" @selected($feed->feed_type === 'grower')>Grower</option>
                                    <option value="pre_layer" @selected($feed->feed_type === 'pre_layer')>Pre Layer</option>
                                    <option value="layer" @selected($feed->feed_type === 'layer')>Layer</option>
                                </x-slot:options>
                            </x-ui.select>
                            <x-ui.input data-origin="" label="Persentase protein" name="protein_percent" :value="$feed->protein_percent" end_icon="fa-percent"></x-ui.input>
                        </div>
                    </div>                    
                </div>
            </x-admin.cardv2>
            
            <x-admin.cardv2 :title="'Informasi persediaan'" icon="fa-cubes">
                <div class="grid grid-cols-1 lg:flex gap-y-5 gap-x-20">
                    <div class="w-[20%] rounded-2xl flex items-center justify-center mt-5 lg:mt-1">
                        <i class="fa-solid fa-cubes text-7xl text-kuning"></i>
                    </div>

                    <div class="flex-1">
                        <div class="grid grid-cols-2 gap-2.5">
                            <x-ui.input label="Brand" name="brand" :value="$feed->brand"></x-ui.input>
                            <x-ui.select label="Ketersediaan" name="is_active">
                                <x-slot:options>
                                    <option value="" disabled>Ketersediaan</option>
                                    <option value="1" @selected($feed->is_active)>Tersedia</option>
                                    <option value="0" @selected(!$feed->is_active)>Tidak tersedia</option>
                                </x-slot:options>
                            </x-ui.select>
                            <div class="col-span-2">
                                <x-ui.textarea label="Deskripsi" name="description" :value="$feed->description"></x-ui.textarea>
                            </div>
                        </div>
                    </div>                    
                </div>
            </x-admin.cardv2>

            <x-admin.cardv2 :title="'Informasi tambahan'" icon="fa-camera">
                <div class="grid grid-cols-1 lg:flex gap-y-5 gap-x-20">
                    <div class="w-[20%] rounded-2xl flex items-center justify-center mt-5 lg:mt-1">
                        <i class="fa-solid fa-circle-info text-7xl text-blue-500"></i>
                    </div>

                    <div class="flex-1">
                        <div class="grid grid-cols-2 gap-2.5">
                            <div class="">
                                <x-ui.input label="Foto pakan" name="image" type="file" :current_img="$feed->image ? Storage::url($feed->image) : null" accept="image/*" class="peer sr-only"></x-ui.input>
                            </div>
                        </div>
                    </div>
                </div>
            </x-admin.cardv2>

            <div id="act_btn_container" class="py-[18px] rounded-2xl transition-all duration-300 ease-out transform opacity-0 translate-y-2 pointer-events-none">
                <div class="flex justify-between">
                    <x-ui.div_button id="cancle_btn" icon="fa-xmark" name="Batalkan perubahan"/>
                    <x-ui.button icon="fa-floppy-disk" label="Simpan perubahan" tone="default"/>
                </div>
            </div>
        </div>
    </form>
@endsection