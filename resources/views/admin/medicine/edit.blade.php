{{-- @php
    use App\Models\Medicine;

    $medicine = Medicine::make(['id' => 1, 'code' => 'MED-001', 'name' => 'Vitamin B Complex', 'type' => 'Vitamin', 'brand' => 'PharmaCare', 'form' => 'Tablet', 'stock_unit' => '5 Strip', 'description' => 'Suplemen vitamin B kompleks untuk mendukung metabolisme energi.', 'img' => 'images (3).jpg', 'is_active' => true]);

@endphp --}}

@extends('admin.index')

@section('content')
    <x-partials.admin.header header="Perbarui informasi obat pada inventaris kandang" title="Edit obat" />
    <x-partials.admin.breadcrumb />

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4">
            <div class="flex items-center gap-2 text-red-700 font-semibold mb-2">
                <i class="fa-solid fa-circle-exclamation"></i>
                Terjadi kesalahan!
            </div>

            <ul class="list-disc pl-5 text-sm text-red-600 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="edit_form" data-edit action="{{ route('admin.medicine.update', ['medicine' => $medicine->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-[20px]">
            <x-admin.cardv2 :title="'Informasi Dasar'" icon="fa-kit-medical">
                <div class="grid grid-cols-1 lg:flex gap-y-5 gap-x-20">
                    <div class="w-[20%] rounded-2xl flex items-center justify-center mt-5 lg:mt-1">
                        <i class="fa-solid fa-kit-medical text-7xl text-hijau"></i>
                    </div>

                    <div class="flex-1">
                        <div class="grid grid-cols-2 gap-2.5">
                            <x-ui.input data-origin="" label="Kode" name="code" :value="$medicine->code"></x-ui.input>
                            <x-ui.input data-origin="" label="Nama obat" name="name" :value="$medicine->name"></x-ui.input>
                            <x-ui.select label="Tipe" name="type">
                                <x-slot:options>
                                    <option value="" disabled>Pilih tipe</option>
                                    <option value="medicine" @selected($medicine->type === 'medicine')>Obat</option>
                                    <option value="vitamine" @selected($medicine->type === 'vitamine')>Vitamin</option>
                                    <option value="vaccine" @selected($medicine->type === 'vaccine')>Vaksin</option>
                                    <option value="supplement" @selected($medicine->type === 'supplement')>Suplemen</option>
                                </x-slot:options>
                            </x-ui.select>
                            <x-ui.select label="Bentuk" name="form">
                                <x-slot:options>
                                    <option value="" disabled>Pilih bentuk</option>
                                    <option value="powder" @selected($medicine->form === 'powder')>Bubuk</option>
                                    <option value="liquid" @selected($medicine->form === 'liquid')>Cair</option>
                                    <option value="tablet" @selected($medicine->form === 'tablet')>Tablet</option>
                                    <option value="injection" @selected($medicine->form === 'injection')>Suntik</option>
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
                            <x-ui.input label="Brand" name="brand" :value="$medicine->brand"></x-ui.input>
                            {{-- <x-ui.input label="Stok" name="stock_unit" :value="$medicine->stock_unit"></x-ui.input> --}}
                            <x-ui.select label="Stok Unit" name="stock_unit">
                                <x-slot:options>
                                    <option value="" disabled selected>Stok Unit</option>
                                    <option value="ml" @selected($medicine->stock_unit)>ml</option>
                                    <option value="gram" @selected($medicine->stock_unit)>gram</option>
                                    <option value="tablet" @selected($medicine->stock_unit)>tablet</option>
                                    <option value="dose" @selected($medicine->stock_unit)>dosis</option>
                                </x-slot:options>
                            </x-ui.select>
                            <x-ui.select label="Ketersediaan" name="is_active">
                                <x-slot:options>
                                    <option value="" disabled selected>Ketersediaan</option>
                                    <option value="1" @selected($medicine->is_active)>Tersedia</option>
                                    <option value="0" @selected(!$medicine->is_active)>Tidak tersedia</option>
                                </x-slot:options>
                            </x-ui.select>
                            <x-ui.textarea label="Deskripsi" name="description" :value="$medicine->description"></x-ui.textarea>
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
                                <x-ui.input label="Foto obat" name="image" type="file" :current_img="'images/brands/medicine/' . $medicine->img"
                                    accept="image/*" class="peer sr-only"></x-ui.input>
                            </div>
                        </div>
                    </div>
                </div>
            </x-admin.cardv2>

            <div id="act_btn_container"
                class="py-[18px] rounded-2xl transition-all duration-300 ease-out transform opacity-0 translate-y-2 pointer-events-none">
                <div class="flex justify-between">
                    <x-ui.div_button id="cancle_btn" icon="fa-xmark" name="Batalkan perubahan" />
                    <x-ui.button icon="fa-floppy-disk" label="Simpan perubahan"
                        class="text-white bg-hijau hover:bg-tinta" />
                </div>
            </div>
        </div>
    </form>
@endsection
