{{--
    @component stat
    @description Komponen untuk menampilkan Value (besar) dengan Label (kecil) disertai tone
    
    @logic 
    - app/View/Components/ui/Stat.php
    
    @props
    - value (string|int|float) = value (besar)
    - label (string) = label (kecil) nullable
    - tone (string) = default "default"

    @attributes (opsional)
    -

    @example
    <x-ui.stat :value="8" :label="' pakan perlu restock'" :tone="'danger'"></x-ui.stat>
--}}

<div {{ $attributes->merge([
    'class' => 'text-[34px]'
])}}>
    @if ($icon)
        <i class="fa-solid {{ $icon }} {{ $tone->text() }}"></i>
    @endif
    @if ($value)
        <span data-stat="value" class="angka-judul leading-tight {{ $tone->text() }}">{{ $value }}</span>
    @endif
    @if ($label) <span data-stat="label" data-label class="text-teks-redup text-sm">{{ $label }}</span> @endif
</div>