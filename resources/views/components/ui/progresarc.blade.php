<div {{ $attributes->merge([
    'data-component' => 'progresarc',
    'role' => 'progresarc',
    'class' => 'relative aspect-square w-38 touch-none select-none flex flex-col justify-center item-center',
    'style' => '--pct:' . $percentage . ';' . 
                '--lvr:' . $tone->varSoft() . ';' .
                '--arc:' . $tone->color() . ';'
])}}>
    <div class="absolute inset-0 flex flex-col justify-center items-center">
        <x-ui.stat :value="$percentage . '%'" :label="$label" class="max-w-[9rem] flex flex-col items-center" :tone="$tone->value"></x-ui.stat>
    </div>

    <div class="absolute inset-0 rounded-full p-4 [background:conic-gradient(from_225deg,var(--arc)_calc(var(--pct)*2.7deg),var(--color-garis)_0_270deg,transparent_0)] [mask:radial-gradient(farthest-side,transparent_calc(100%_-_12px),#000_calc(100%_-_12px))]">
    </div>
    
    <div class="absolute inset-0 rotate-[225deg]">
        <span class="absolute left-1/2 top-0 size-[12px] -translate-x-1/2 rounded-full bg-[var(--arc)]"></span>
    </div>

    <div class="absolute inset-0 rotate-[495deg]">
        <span class="absolute left-1/2 top-0 size-[12px] -translate-x-1/2 rounded-full bg-[var(--color-garis)]"></span>
    </div>

    <div data-arc="area" class="absolute inset-0 [transform:rotate(calc(225deg_+_var(--pct)*2.7deg))] z-50">
        <span data-arc="thumb" class="absolute left-1/2 top-0 size-[12px] -translate-x-1/2 rounded-full bg-[var(--lvr)] border border-[var(--arc)] {{ $slider ? 'cursor-grab active:cursor-grabbing' : ''}}"></span>
    </div>
</div>