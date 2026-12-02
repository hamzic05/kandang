<div {{ $attributes->merge([
    'class' => ''
])}}>
    <span class="angka-judul text-[34px] leading-tight {{ $tone->text() }}">{{ $value }}</span>
    @if ($label) <span class="text-teks-redup text-sm">{{ $label }}</span> @endif
</div>