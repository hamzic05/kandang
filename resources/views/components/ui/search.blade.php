{{--
    @component search
    @description Komponen untuk pencarian
    
    @logic 
    - app/View/Components/ui/Search.php
    
    @props
    - name (string) = digunakan untuk menentukan id, name, dan key pada search
    - placeholder (string) = digunakan untuk menambahkan placeholder pada search
    - action (string) = digunakan untuk menentukan jalur url pengiriman request GET

    @attributes (opsional)
    -

    @example
    <x-ui.search name="search" placeholder="Cari pakan..." :action="route('admin.feed.index')"/>
    <x-ui.search placeholder="Cari obat..." :action="route('admin.medicine.index')"/>
--}}

<form action="{{ $action }}" method="GET">
    @if (request()->filled('category'))
        <input type="hidden" name="category" value="{{ request('category') }}">
    @endif
    <div class="bg-jalur py-3 px-3.5 rounded-full">
        <div class="flex gap-3 justify-center items-center">
            <button type="submit">
                <i class="fa-solid fa-magnifying-glass text-sm"></i>
            </button>

            <input id="{{ $name }}" name="{{ $name }}" value="{{ request($name, '') }}" type="search" placeholder="{{ $placeholder }}" class="flex-1 text-sm text-tinta placeholder-teks-redup focus:outline-none transition-all">
        </div>
    </div>
</form>
