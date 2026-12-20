<div data-arc-control class="flex flex-col items-center">
    <x-ui.progresarc :current="$current" :target="$target" :slider="true" :tone="$tone"></x-ui.progresarc>

    <div class="flex flex-wrap justify-center gap-2.5">
        @foreach ($BRIGHTNESS as $bn)
            <x-ui.action-tile data-brightness="{{ $bn }}" class="text-sm cursor-pointer">{{ $bn . '%' }}</x-ui.action-tile>
        @endforeach
    </div>
</div>