{{--
    @component progresbar
    @description Komponen untuk menampilkan progres dalam bentuk bar horizontal
    
    @logic 
    - app/View/Components/ui/Progresbar.php
    
    @props
    - current (string|int) = digunakan untuk mengambil nilai saat ini
    - target (string|int) = digunakan untuk mengambil nilai target
    - tone (string) = tone warna

    @attributes (opsional)
    -

    @example
    <x-ui.progresbar :current="1" :target="5"></x-ui.progresbar>
    <x-ui.progresbar :current="1"></x-ui.progresbar>

--}}

<div class="bg-garis rounded-full overflow-hidden">
    <div class="h-2.5 transition-all duration-300 {{ $tone-bgSolid() }}" style="width: {{ $percentage }}%"></div>
</div>