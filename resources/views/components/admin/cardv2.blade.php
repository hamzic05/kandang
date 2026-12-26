{{--
    @component cardv2
    @description Komponen untuk membuat kartu admin
    
    @logic 
    - app/View/Components/Admin/Cardv2.php
    
    @props
    - title (string) = Title Card
    - icon (fa) (opsional) = Icon di kiri title
    - meta (bebas) (opsional) = Meta
    - tone (string) = Warna border, opsi default, warning, danger

    @attributes (opsional)
    -

    @example
    <x-admin.cardv2 title="Riwayat pemberian obat" icon="fa-calendar-day" class="row-span-2">
        <x-slot:meta>
            <x-ui.a_button icon="fa-arrow-right" class="gap-2 rounded-full bg-hijau text-white hover:bg-tinta"/>
        </x-slot:meta>

        <x-ui.table :columns="['Waktu' => 'created_at', 'Nama obat' => 'medicine_name', 'Jumlah' => 'quantity']" :rows="$medicine_history"/>

        <x-slot:footer>
            <div class="text-sm text-hijau font-semibold hover:underline transition-colors p-2 border-t-2 border-garis">
                <a href="">Lihat riwayat &raquo;</a>
            </div>
        </x-slot:footer>
    </x-admin.cardv2>

--}}

<div {{ $attributes->except('icon_color')->merge([
    'data-tone' => $tone->value,
    'class' => "relative kartu flex flex-col justify-between {$tone->border()}  p-[18px] space-y-3 border"])}}>
    <div class="flex justify-between items-center">
       <div class="flex items-center">
            @if ($icon)
                <i class="fa-solid {{ $icon }} {{ $tone->text() }}"></i>
            @endif
            <h2 data-cardv2="title" class="text-lg text-tinta font-medium ml-1.5">{{ $title }}</h2>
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