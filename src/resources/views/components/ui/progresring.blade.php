<div class="size-28 rounded-full p-4 bg-[image:conic-gradient(_var(--ring)_var(--pct),var(--color-garis)_var(--pct))]" style="--ring: {{ $tone->color() }}; --pct: {{ $percentage }}%;">
     <div class="bg-white rounded-full h-full flex items-center justify-center">
        <x-ui.stat :value="$current" :label="'/' . $target . ' ' .  $unit" class="flex flex-col items-center" :tone="$tone->value"></x-ui.stat>
    </div>
</div>
