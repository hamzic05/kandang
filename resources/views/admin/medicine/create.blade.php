@extends('admin.index')

@section('content')
    <x-partials.admin.header header="Lengkapi informasi obat untuk menambah persediaan" title="Tambah obat" />
    <x-partials.admin.breadcrumb />

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
            <div class="flex items-center gap-2 font-semibold mb-2">
                <i class="fa-solid fa-circle-exclamation"></i>
                Terdapat kesalahan input!
            </div>

            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="create_form" data-create action="{{ route('admin.medicine.store') }}" method="POST"
        enctype="multipart/form-data">
        @csrf

        <div class="flex flex-col gap-[20px]">
            <x-admin.cardv2 :title="'Informasi Dasar'" icon="fa-kit-medical">
                <div class="grid grid-cols-1 lg:flex gap-y-5 gap-x-20">
                    <div class="w-[20%] rounded-2xl flex items-center justify-center mt-5 lg:mt-1">
                        <i class="fa-solid fa-kit-medical text-7xl text-hijau"></i>
                    </div>

                    <div class="flex-1">
                        <div class="grid grid-cols-2 gap-2.5">
                            <x-ui.input data-origin="" label="Kode" name="code"></x-ui.input>
                            <x-ui.input data-origin="" label="Nama obat" name="name"></x-ui.input>
                            <x-ui.select label="Tipe" name="type">
                                <x-slot:options>
                                    <option value="" disabled selected>Pilih tipe</option>
                                    <option value="medicine">Obat</option>
                                    <option value="vitamine">Vitamin</option>
                                    <option value="vaccine">Vaksin</option>
                                    <option value="supplement">Suplemen</option>
                                </x-slot:options>
                            </x-ui.select>
                            <x-ui.select label="Bentuk" name="form">
                                <x-slot:options>
                                    <option value="" disabled>Pilih bentuk</option>
                                    <option value="powder">Bubuk</option>
                                    <option value="liquid">Cair</option>
                                    <option value="tablet">Tablet</option>
                                    <option value="injection">Suntik</option>
                                </x-slot:options>
                            </x-ui.select>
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
                            {{-- <x-ui.input label="Stok Unit" name="stock"></x-ui.input> --}}
                            <x-ui.select label="Stok Unit" name="stock_unit">
                                <x-slot:options>
                                    <option value="" disabled selected>Stok Unit</option>
                                    <option value="ml">ml</option>
                                    <option value="gram">gram</option>
                                    <option value="tablet">tablet</option>
                                    <option value="dose">dosis</option>
                                </x-slot:options>
                            </x-ui.select>
                            <x-ui.select label="Ketersediaan" name="is_active">
                                <x-slot:options>
                                    <option value="" disabled selected>Ketersediaan</option>
                                    <option value="1">Tersedia</option>
                                    <option value="0">Tidak tersedia</option>
                                </x-slot:options>
                            </x-ui.select>
                            <x-ui.textarea label="Deskripsi" name="description"></x-ui.textarea>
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
                                <x-ui.input label="Foto obat" name="image" type="file" accept="image/*"
                                    class="peer sr-only"></x-ui.input>
                            </div>
                        </div>
                    </div>
                </div>
            </x-admin.cardv2>

            <div id="act_btn_container"
                class="py-[18px] rounded-2xl transition-all duration-300 ease-out transform opacity-0 translate-y-2 pointer-events-none">
                <div class="flex justify-between">
                    <x-ui.div_button id="cancle_btn" icon="fa-xmark" name="Reset" class="bg-white" />
                    <x-ui.button icon="fa-floppy-disk" label="Simpan obat" class="bg-hijau hover:bg-tinta text-white" />
                </div>
            </div>
        </div>
    </form>
@endsection
