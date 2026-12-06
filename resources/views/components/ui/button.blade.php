{{--
    @component Button
    @description Tombol submit standar dengan gaya default hijau
    
    @logic
    - app/View/Components/ui/Button.php
  
    @props
    - label (string) = Label tombol, default Button

    @attributes (opsional)
    - icon (fa) = fa icon di sisi kanan

    @example
    <x-ui.button label="label" />
--}}
{{-- {{ dd($tone) }} --}}
<Button {{ $attributes->except('icon')->merge([
        'class' => "cursor-pointer flex items-center gap-2 rounded-[10px] px-3.5 py-[11px] text-[15px] font-medium text-stone-700 " . ($tone ? $tone->bgSolid() : '') . " shadow-sm teks-lembut " . ($tone ? 'hover:' . $tone->bg() : '') . " transition-colors"   
    ])}}
    >

    @if ($attributes->has('icon'))
        <i class="fa-solid {{ $attributes->get('icon') }}"></i>
    @endif
    <span>{{ $label }}</span>
</Button>