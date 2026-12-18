@extends('admin.index')

@section('content')
    <x-partials.admin.header header="Lengkapi informasi pakan untuk menambah persediaan" title="Tambah pakan"/>
    <x-partials.admin.breadcrumb />
    
    <form id="create_form" data-create action="{{ route('admin.feed.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="flex flex-col gap-[20px]">
            <x-admin.cardv2 :title="'Informasi Dasar'" icon="fa-wheat-awn">
                <div class="grid grid-cols-1 lg:flex gap-y-5 gap-x-20">
                    <div class="w-[20%] rounded-2xl flex items-center justify-center mt-5 lg:mt-1">
                        <i class="fa-solid fa-wheat-awn text-7xl text-hijau"></i>
                    </div>

                    <div class="flex-1">
                        <div class="grid grid-cols-2 gap-2.5">
                            <x-ui.input data-origin="" label="Kode" name="code"></x-ui.input>
                            <x-ui.input data-origin="" label="Nama pakan" name="name"></x-ui.input>
                            <x-ui.select label="Tipe" name="feed_type">
                                <x-slot:options>
                                    <option value="" disabled selected>Pilih tipe</option>
                                    <option value="starter">Starter</option>
                                    <option value="grower">Grower</option>
                                    <option value="pre_layer">Pre Layer</option>
                                    <option value="layer">Layer</option>
                                </x-slot:options>
                            </x-ui.select>
                            <x-ui.input data-origin="" label="Persentase protein" name="protein_percent" end_icon="fa-percent"></x-ui.input>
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
                            <x-ui.input label="Brand" name="brand"></x-ui.input>
                            <x-ui.select label="Ketersediaan" name="is_active">
                                <x-slot:options>
                                    <option value="" disabled selected>Ketersediaan</option>
                                    <option value="1">Tersedia</option>
                                    <option value="0">Tidak tersedia</option>
                                </x-slot:options>
                            </x-ui.select>
                            <div class="col-span-2">
                                <x-ui.textarea label="Deskripsi" name="description"></x-ui.textarea>
                            </div>
                        </div>
                    </div>                    
                </div>
            </x-admin.cardv2>

            <x-admin.cardv2 :title="'Informasi tambahan'" icon="fa-circle-info">
                <div class="grid grid-cols-1 lg:flex gap-y-5 gap-x-20">
                    <div class="w-[20%] rounded-2xl flex items-center justify-center mt-5 lg:mt-1">
                        <i class="fa-solid fa-circle-info text-7xl text-blue-500"></i>
                    </div>

                    <div class="flex-1">
                        <div class="grid grid-cols-2 gap-2.5">
                            <div class="">
                                <x-ui.input label="Foto pakan" name="image" type="file" accept="image/*" class="peer sr-only"></x-ui.input>
                            </div>
                        </div>
                    </div>
                </div>
            </x-admin.cardv2>

            <div id="act_btn_container" class="py-[18px] rounded-2xl transition-all duration-300 ease-out transform opacity-0 translate-y-2 pointer-events-none">
                <div class="flex justify-between">
                    <x-ui.div_button id="cancle_btn" icon="fa-xmark" name="Reset"/>
                    <x-ui.button icon="fa-floppy-disk" label="Simpan pakan" tone="default"/>
                </div>
            </div>
        </div>
    </form>
@endsection