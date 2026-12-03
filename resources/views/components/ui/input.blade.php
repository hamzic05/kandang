{{--
    @component input
    @description Komponen untuk membuat field input yang sesuai dengan type yang dipilih
    
    @logic 
    - app/View/Components/ui/Input.php
    
    @props
    - name (string) = digunakan untuk menentukan for(label), drop-zone(type="file"), input(id, name, old value), id end_icon($name + _toggle), upimg(name), error (name)
    - label = digunakan pada tag label
    - type = digunakan untuk menentukan tipe input
    - value = digunakan untuk mencantumkan default value input
    - end_icon = digunakan untuk menambahkan icon di paling kanan input
    - current_img = digunakan untuk mencantumkan default image

    @attributes (opsional)
    -

    @example
    <x-ui.input data-origin="" label="Nama obat" name="name"></x-ui.input>
    <x-ui.input label="Foto obat" name="image" type="file" accept="image/*" class="peer sr-only"></x-ui.input>

--}}
{{-- @php
    dd($type);
@endphp --}}

<div class="mb-3.5">
    @if (!empty($label))
        <label for="{{ $name }}" class="block text-xs font-semibold text-stone-800 mb-1.5">{{ $label }}</label>
    @endif
    
    <div @if ($type === 'file') data-dropzone="{{ $name }}" @endif class="relative {{ $type === 'file' ?  'max-w-[220px]' : ''}}">
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $value }}"
            @if ($type !== 'password') value="{{ old($name) }}" @endif
            
            {{ $attributes->merge([
                'class' => "field w-full rounded-lg border border-stone-300 text-sm outline-none px-3 py-2 focus:border-primary focus:ring-1 focus:ring-[#2f5d3a]"
            ]) }}
            />

        @if ($end_icon !== '')
            <i id="{{ $name }}_toggle" class="fa-solid {{ $end_icon }} absolute right-3 top-1/2 -translate-y-1/2"></i>
        @elseif ($type === 'file')
            <x-globals.upimg :name="$name" :src="$current_img"/>
        @endif

    </div>
    @error($name)
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>