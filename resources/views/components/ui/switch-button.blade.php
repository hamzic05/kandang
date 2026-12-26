<div data-component="switch" role="switch" aria-disabled="{{ $disabled }}" aria-checked="{{ $checked }}" aria-label="Nyalakan lampu" class="aria-disabled:cursor-not-allowed cursor-pointer group flex items-center gap-1 py-0.5 px-1 w-12 rounded-xl border border-garis transition-colors aria-checked:{{ $tone->rawBorder() }}">
    <span class="text-center size-5 rounded-full bg-garis group-aria-checked:translate-x-full group-aria-checked:{{ $tone->bgSolid() }} group-aria-checked:text-white group-aria-checked:shadow-[0_0_10px_color-mix(in_oklab,{{ $tone->color() }}_55%,transparent)] transition-transform duration-100 ease-out">
        <i class="fa-solid {{ $icon }} fa-sm translate-y-1/2"></i>
    </span>
</div>