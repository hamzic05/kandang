<div {{ $attributes->except('text_weight')->merge([
    'class' => 'border-b border-garis mt-2'
])}}>
    <span class="text-sm text-teks-lembut mb-1">{{ $label }}</span>
    <p class="{{ $attributes->has('text_weight') ? $attributes->get('text_weight') : 'font-semibold' }} text-tinta leading-relaxed">{{ $text }}</p>
</div>