{{--
    @component item
    @description Komponen untuk membuat row item(baris item) pada inventory admin
    
    @logic 
- app/View/Components/Admin/Item.php
    
    @props
- model (Model) = objek Model

    @attributes (opsional)
    -

    @example
    <x-admin.item :model="$medicine"></x-admin.item>

--}}

<div data-dash="medicine" class="flex justify-between items-center border-b py-5">
    <div class="flex items-center gap-4">
        <input type="checkbox" name="ids[]" value="{{ $model->id }}"
            class="item_checkbox hidden w-4 h-4 text-emerald-600 bg-white border-stone-300 rounded focus:ring-emerald-500 cursor-pointer">

        <div class="flex items-center gap-3">
            @if (!empty($model->image))
                <div class="flex justify-center items-center border border-tinta overflow-hidden rounded-2xl">
                    <x-ui.image size="md" :src="Storage::url($model->image)"></x-ui.image>
                </div>
            @endif

            <div class="">
                <a href="{{ route('admin.' . $getModelKey($model) . '.show', [$getModelKey($model) => $model->getRouteKey()]) }}"
                    class="text-base text-hijau font-bold hover:underline transition-colors">{{ $model->name ?? '' }}</a>
                <p class="mt-1.5 text-sm teks-lembut">{{ $model->type ?? $model->feed_type ?? '' }}</p>
            </div>
        </div>
    </div>

    <div class="flex gap-3 md:gap-8 items-center">
        <div class="flex items-center gap-3.5">
            <a class="edit text-hijau"
                href="{{ route('admin.' . $getModelKey($model) . '.edit', [$getModelKey($model) => $model->getRouteKey()]) }}">
                <i class="fa-solid fa-pen-to-square"></i>
            </a>
            <div class="max-w-[4.1rem]">
                <h4 class="text-md text-hijau font-bold">
                    {{ $model->stock_unit ?? ($model->protein_percent !== null ? $model->protein_percent . '%' : '') }}
                </h4>
                <p class="mt-1.5 text-sm teks-lembut">{{ $model->is_active ? 'tersedia' : 'tidak tersedia' }}</p>
            </div>
        </div>
    </div>
</div>