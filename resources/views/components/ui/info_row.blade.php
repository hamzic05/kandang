{{--
    @component info_row
    @description Komponen untuk menampilkan informasi sebaris (label di atas, nilai teks di bawah) di dalam sebuah container dengan underline
    
    @logic 
    - app/View/Components/ui/InfoRow.php
    
    @props
    - label (string) = Label row
    - text (string) = Text row

    @attributes (opsional)
    -

    @example
    <x-ui.info_row :label="$col" :text="$value" class="sm:col-span-2"/>
--}}

<div {{ $attributes->except('text_weight')->merge([
    'class' => 'border-b border-garis mt-2 font-semibold'
])}}>
    <span class="text-sm text-teks-lembut mb-1 font-normal">{{ $label }}</span>
    <p class="text-tinta leading-relaxed">{{ $text }}</p>
</div>