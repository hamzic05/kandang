<div data-widgets="arc-control" data-own="{{ $own }}" class="flex flex-col items-center">
    <x-ui.progresarc data-own="{{ $own }}" :current="$current" :target="$target" :slider="true" :tone="$tone"></x-ui.progresarc>

    <div class="flex flex-wrap justify-center gap-2.5">
        @foreach ($BRIGHTNESS as $bn)
            <x-ui.action-tile :data-brightness="$bn" class="text-sm cursor-pointer">{{ $bn . '%' }}</x-ui.action-tile>
        @endforeach
    </div>
</div>