{{--
    @component nav-item
    @description Komponen menu navigasi
    
    @logic 
    - app/View/Components/ui/NavItem.php
    
    @props
    - route (string) = digunakan untuk memberi jalur route menu
    - isActive (boolean) = digunakan untuk memberikan koondisi, jika true (halaman dibuka) maka style akan berubah menjadi solid hijau
    - name (string) = digunakan untuk memberi nama menu
    - tone (string) = digunakan untuk membrikan tone/warna pada nav-item, default hijau

    @attributes (opsional)
    -

    @example
    <x-ui.nav-item :route="route('admin.houses.index')" :is_active="$isHouseActive" name="Kandang Ayam"></x-ui.nav-item>

--}}

<a href="{{ $route }}" class="dropdownn_menu block rounded-md px-3 py-2 transition-colors {{ $isActive ? $tone->solid() : $tone->hoverSolid() }}">{{ $name }}</a>