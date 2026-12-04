@props([
    'name' => 'q',
    'placeholder' => 'Search...',
    'action' => null,
])

@php
    $action = $action ? $action : url()->current();
@endphp

<form action="{{ $action }}" method="GET">
    @if (request()->filled('category'))
        <input type="hidden" name="category" value="{{ request('category') }}">
    @endif
    <div class="bg-jalur py-3 px-3.5 rounded-full">
        <div class="flex gap-3 justify-center items-center">
            <button type="submit">
                <i class="fa-solid fa-magnifying-glass text-sm"></i>
            </button>

            <input id="{{ $name }}" name="{{ $name }}" value="{{ request($name, '') }}" type="search"
                placeholder="Cari nama obat"
                class="flex-1 text-sm text-tinta placeholder-teks-redup focus:outline-none transition-all">
        </div>
    </div>
</form>
