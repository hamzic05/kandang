<div class="p-6 md:p-8">
    <div {{ $attributes->merge([
        'class' => $size . 'flex items-center justify-center overflow-hidden'
    ])}}>
        <img src="{{ asset($src) }}" alt="" class="w-full h-full object-cover">
    </div>
</div>