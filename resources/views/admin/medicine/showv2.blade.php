@extends('admin.index')

@section('content')
    <x-partials.admin.header header="Informasi lengkap persediaan obat" title="Detail obat" />
    <x-partials.admin.breadcrumb />

    <x-admin.cardv2 :title="$medicine->name" icon="fa-kit-medical">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-5">
            <div class="flex justify-center items-center border border-tinta overflow-hidden rounded-2xl">
                {{-- <x-ui.image :src="asset('images/brands/medicine/' . $medicine->img)" size="lg"></x-ui.image> --}}
                @if ($medicine->image)
                    <x-ui.image :src="Storage::url($medicine->image)" size="lg" />
                @else
                    <div class="w-20 h-20 flex items-center justify-center">
                        <i class="fa-solid fa-kit-medical text-5xl text-gray-400"></i>
                    </div>
                @endif
            </div>

            <div class="">
                <h3 class="text-lg font-bold text-tinta">Info obat</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5">
                    @foreach ($data as $col => $value)
                        @if ($col === 'description')
                            <x-ui.info_row :label="$col" :text="$value ?? '-'" class="sm:col-span-2"
                                style="font-weight: 400" />
                        @else
                            <x-ui.info_row :label="$col" :text="$value" />
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-3 mt-7">
            <x-ui.a_button route="admin.medicine.index" icon="fa-arrow-left" name="Kembali" class="gap-2" />
            <x-ui.a_button route="admin.medicine.edit" :params="$medicine->id" icon="fa-pen-to-square" name="Edit obat"
                class="gap-2 text-white bg-hijau border border-tinta hover:bg-tinta hover:border-stone-400" />
        </div>
    </x-admin.cardv2>
@endsection
