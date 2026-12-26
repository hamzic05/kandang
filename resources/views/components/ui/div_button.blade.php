{{--
    @component Tombol standar
    @description Tombol biasa (!== submit && !== link), digunakan seperti untuk pemicu triger (js) dll.
    
    @logic -   
    
    @props
    - icon (fa) (opsional) = fa icon di sisi kiri name/label
    - name (string) = Label tombol, default Button

    @attributes (opsional)
    - icon_id (string) = id icon
    - text_id (string) = id label

    @example
    <x-ui.div_button icon="fa" icon_id="ic_id" name="Button" text_id="t_id"/>
--}}

<div {{ $attributes->except('icon_id', 'text_id')->merge([
        'class' => "cursor-pointer flex items-center justify-center gap-2 rounded-[10px] px-3.5 py-[11px] text-[15px] font-medium  shadow-sm teks-lembut transition-colors w-fit" . ($tone ? $tone->schemeSolid() : App\View\Enums\Tone::from('white')->schemeSolid())
    ])}}
    >

    @if($icon !== '')
        <i @if ($attributes->has('icon_id'))
            id ="{{ $attributes->get('icon_id') }}"
        @endif
        class="fa-solid {{ $icon }}"></i>   
    @endif
    
    <span @if ($attributes->has('text_id'))
        id="{{ $attributes->get('text_id') }}"
    @endif>{{ $name }}</span>
</div>