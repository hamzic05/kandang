<div {{ $attributes->merge([
'class' => 'rounded-[10px] px-3.5 py-[11px] text-[15px] font-medium text-teks-lembut transition-colors hover:bg-hijau-muda ' . ($isActive ? $tone->border() . ' ' . $tone->bg() : ''),
'aria-current' => $isActive ? 'page' : false
])}}>
    <div data-dropdown-trigger data-target="{{ $target }}" class="flex justify-between items-center cursor-pointer">
        <span class="block">{{ $name }}</span>
        <i current="{{ $endIcon }}" target="{{ $endIconTarget }}" class="fa-solid arrow block dropdown_btn {{ $tone->text() }} text-md transition-transform duration-300 {{ $isActive ? $endIconTarget : $endIcon }}"></i>
    </div>

    <div id="{{ $target }}"
      class="grid px-2 py-[3px] transition-all duration-300 ease-in-out {{ $isActive ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0' }}">
        <div class="flex flex-col gap-1.5 overflow-hidden">
            {{ $slot }}
        </div>
    </div>
</div>