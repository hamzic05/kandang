<div {{ $attributes->merge([
    'data-card' => 'info',
    'class' => 'flex items-center justify-between'
])}}>
    <div class="flex items-center">
        @if ($icon) <i data-ci="icon" class="fa-solid {{ $icon }} {{ $tone->text() }}"></i> @endif
        @if ($title) <span data-ci="title" data-card-info="title" class="text-sm text-tinta font-normal ml-1.5">{{ $title }}</span> @endif
    </div>

    <div class="">
        @isset($meta) {{ $meta }}@endisset
        @isset($action) {{ $action }}@endisset
    </div>
</div>