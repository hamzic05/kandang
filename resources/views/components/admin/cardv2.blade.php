{{-- @php
    dd($tone);
@endphp --}}

<div {{ $attributes->except('icon_color')->merge([
    'class' => "relative kartu flex flex-col justify-between {$tone->border()}  p-[18px] space-y-3"])}}>
    <div class="flex justify-between items-center">
       <div class="flex items-center">
            @if ($icon)
                <i class="fa-solid {{ $icon }} {{ $tone->text() }}"></i>
            @endif
            <h2 class="text-lg text-tinta font-medium ml-1.5">{{ $title }}</h2>
        </div>

        <div class="">
            @isset($meta) <span class="text-sm text-stone-500">{{ $meta }}</span>@endisset
            @isset($action) {{ $action }}@endisset
        </div>
    </div>

    <div class="flex-1">
        {{ $slot }}
    </div>

    @isset($footer) <div class="">{{ $footer }}</div> @endisset
</div>