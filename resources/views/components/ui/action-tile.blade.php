<div {{ $attributes->merge([
    'class' => 'rounded-xl border py-1 px-3 ' . $tone->scheme()
])}}>
    {{ $slot ?? '' }}
</div>