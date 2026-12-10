{{--
    @component nav-group
    @description Komponen pembungkus/wrapper nav-item
    
    @logic 
    - app/View/Components/ui/NavGroup.php
    
    @props
    - name (string) = digunakan untuk memberi nama menu group/wraper, memberikan value pada data-target (nantinya digunakan untuk mengetahui/menembbak dropdownn), memberikan id pada container/target dropdown
    - isActive (boolean) = digunakan untuk memberikan koondisi, jika true (halaman dalam wrapper ini ada yang dibuka) maka dropdown akan terus terbuka, background dan border akan menyesuaikan, jika false maka akan menutup
    - endIcon (string) = digunakan untuk memberikan icon pada akhir baris (kanan), default chevrone-right
    - endIconTarget (string) = digunakan untuk memberikan aksi ketika Wraper diklik mka icon kan berubah dan endIconTarget merupakan target perubahan icon, default chevrone-down
    - tone (string) = digunakan untuk membrikan tone/warna pada wrapper, default hijau

    @attributes (opsional)
    -

    @example
    <x-ui.nav-group name="Manajemen Kandang Ayam" :is_active="$isChickenHousesActive" end_icon="fa-folder-closed" end_icon_target="fa-folder-open">
        <x-ui.nav-item :route="route('admin.houses.index')" :is_active="$isHouseActive" name="Kandang Ayam"></x-ui.nav-item>
        <x-ui.nav-item :route="route('admin.zones.index')" :is_active="$isZoneActive" name="Zone Kandang"></x-ui.nav-item>
    </x-ui.nav-group> (sangat cocok dipasangkan dengan nav-item)

--}}

<div {{ $attributes->merge([
'class' => 'rounded-[10px] px-3.5 py-[11px] text-[15px] font-medium text-teks-lembut transition-colors hover:bg-hijau-muda ' . ($isActive ? $tone->border() . ' ' . $tone->bg() : ''),
'aria-current' => $isActive ? 'page' : false
])}}>
    <div data-dropdown-trigger data-target="{{ $target }}" class="flex justify-between items-center cursor-pointer">
        <span class="block">{{ $name }}</span>
        <i current="{{ $endIcon }}" target="{{ $endIconTarget }}" class="fa-solid arrow block dropdown_btn {{ $tone->text() }} text-md transition-transform duration-300 {{ $isActive ? $endIconTarget : $endIcon }}"></i>
    </div>

    <div id="{{ $target }}"
      class="grid px-2 py-[3px] transition-all duration-300 ease-in-out {{ $isActive ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0' }}">
        <div class="flex flex-col gap-1.5 overflow-hidden">
            {{ $slot }}
        </div>
    </div>
</div>