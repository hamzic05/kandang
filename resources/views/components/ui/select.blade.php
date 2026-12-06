{{--
    @component search
    @description Komponen untuk select field
    
    @logic 
    - 
    
    @props
    - label (string) = Label tag select
    - name (string) = digunakan untuk menentukan for(label), id,, name (select)

    @attributes (opsional)
    -

    @example
    <x-ui.select label="Tipe" name="type">
        <x-slot:options>
            <option value="" disabled selected>Pilih tipe</option>
            <option value="starter">Starter</option>
            <option value="grower">Grower</option>
            <option value="pre_layer">Pre Layer</option>
            <option value="layer">Layer</option>
        </x-slot:options>
    </x-ui.select>

    <x-ui.select label="Tipe" name="type">
        <x-slot:options>
            <option value="" disabled>Pilih tipe</option>
            <option value="starter" @selected($feed->type === 'starter')>Starter</option>
            <option value="grower" @selected($feed->type === 'grower')>Grower</option>
            <option value="pre_layer" @selected($feed->type === 'pre_layer')>Pre Layer</option>
            <option value="layer" @selected($feed->type === 'layer')>Layer</option>
        </x-slot:options>
    </x-ui.select>
--}}

@props([
    'label' => '',
    'name' => '',
])


<div class="mb-3.5">
    <label for="{{ $name }}" class="block text-xs font-semibold text-stone-800 mb-1.5">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}" 
    {{ $attributes->merge([
        'class' => "field w-full rounded-lg border border-stone-300 text-sm outline-none px-3 py-2 focus:border-primary focus:ring-1 focus:ring-[#2f5d3a]"
    ]) }}
    >
        {{ $options }}
    </select>
</div>