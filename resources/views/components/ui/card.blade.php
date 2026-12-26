<div {{ $attributes->merge([
    'class' => 'relative kartu ' . $tone->border() . ' p-[10px] space-y-4'
])}}>
    <div class="flex items-center justify-between">
        <div class="flex items-center">
            @if ($icon) <i class="fa-solid {{ $icon }} {{ $tone->text() }}"></i> @endif
            <span data-reff="title" class="text-md text-tinta font-medium ml-1.5">{{ $title }}</span>
        </div>

        <div class="">
            @isset($meta) <span class="text-sm text-stone-500">{{ $meta }}</span>@endisset
            @isset($action) {{ $action }}@endisset
        </div>
    </div>

    {{ $slot }}

    @isset($footer) <div class="">{{ $footer }}</div> @endisset
</div>