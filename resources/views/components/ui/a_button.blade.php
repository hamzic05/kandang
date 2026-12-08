{{--
    @component Link Button
    @description Komponen tautan (<a>) bergaya tombol
    
    @logic -   
    
    @props
    - route (string) : Nama route Laravel (default: '#').
    - params (array) : Parameter tambahan untuk route() (default: []).
    - icon (string)  : Class ikon FontAwesome Solid, misal 'fa-plus' (opsional).
    - name (string)  : Teks label pada tombol.

    @attributes (opsional)
    - src (string)   : Path aset gambar sebagai pengganti/pendamping ikon (opsional).
    - class (string) : Class CSS tambahan untuk menimpa styling default.

    @example
    <x-ui.a_button route="route_name" :params="param" icon="fa" name="label" />
--}}
{{-- {{ dd($attributes->getAttributes()) }} --}}
<a href="{{ $route !== '#' ? route($route, $params) : $route}}"
    {{ $attributes->except('src')->merge([
        'class' => "flex items-center justify-center rounded-[10px] px-3 py-[11px] text-[15px] font-medium shadow-sm teks-lembut transition-colors " . ($tone ? $tone->schemeSolid() : App\View\Enums\Tone::from('white')->schemeSolid())
    ])}}>

    @if ($icon !== '')
        <i class="fa-solid {{ $icon }} text-xs"></i>
    @endif

    @if($attributes->has('src'))
        <div class="w-fit h-[1.4rem] overflow-hidden">
            <img src="{{ asset($attributes->get('src')) }}" alt=""
                class="w-full h-full object-cover">
        </div>
    @endif
    {{ $name }}
</a>