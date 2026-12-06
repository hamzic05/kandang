{{--
    @component Image
    @description Wrapper gambar dengan ukuran persegi
    
    @logic app/View/Components/ui/image.php
    
    @props
    - size (string) = sm, md, lg
    - src = Letak file gambar

    @attributes (opsional)
    -

    @example
    <x-ui.image size="md" :src="asset('images/brands/' . class_basename($model) . '/' . $model->img)"></x-ui.image>
--}}

{{-- {{ dd($src) }} --}}
<div {{ $attributes->merge([
    'class' => $size . 'flex items-center justify-center overflow-hidden'
])}}>
    <img {{ $imgBag->merge([
        'src' => $src ? asset($src) : null,
        'alt' => '',
        'class' => 'w-full h-full object-cover'
    ])}}>
</div>