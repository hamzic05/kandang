@php
    $isDashboardActive = request()->routeIs('admin.dashboard.*');

    // Status menu Kandang dan Zona
    $isZonesActive = request()->routeIs([
        'admin.zones.*',
        'admin.houses.zones.*',
    ]);

    $isChickenHousesActive = request()->routeIs('admin.houses.*')
        && !request()->routeIs('admin.houses.zones.*');

    // Status menu Kelompok dan Ayam
    $isFlocksMenuActive = request()->routeIs('admin.flocks.*');
    $isChickenMenuActive = request()->routeIs('admin.chickens.*');

    $isChickenActive = $isFlocksMenuActive || $isChickenMenuActive;

    // Status menu lainnya
    $isHealthActive = request()->routeIs('admin.health.*');
    $isFeedActive = request()->routeIs('admin.feed.*');
    $isMedicineActive = request()->routeIs('admin.medicine.*');
    $isLampActive = request()->routeIs('admin.lamp.*');

    $isFeedAndMedicineActive = $isFeedActive || $isMedicineActive;
    $isIotActive = $isLampActive;
@endphp

<aside id="sidebar"
  class="flex flex-row flex-wrap items-center gap-1 border-b border-garis bg-white px-4 py-3 md:w-sidebar md:flex-none md:flex-col md:items-stretch md:gap-1.5 md:border-r md:border-b-0 md:px-[18px] md:py-6">
  <a href="{{ route('admin.dashboard.index') }}" class="mr-3 flex items-center gap-2.5 text-tinta md:mr-0 md:mb-[22px]">
    <span class="grid size-8 place-items-center rounded-[9px] bg-hijau font-display font-bold text-krem">K</span>
    <span class="font-display text-[19px] font-bold">Kandang Harian</span>
  </a>

  <x-ui.nav-item :route="route('admin.dashboard.index')" :is_active="$isDashboardActive"
    name="Dashboard"></x-ui.nav-item>
  <x-ui.nav-item :route="'#'" :is_active="$isHealthActive" name="Kesehatan"></x-ui.nav-item>

  
<x-ui.nav-group
    name="Kandang"
    :is_active="$isChickenHousesActive || $isZonesActive"
    end_icon="fa-folder-closed"
    end_icon_target="fa-folder-open">

    <x-ui.nav-item
        :route="route('admin.houses.index')"
        :is_active="$isChickenHousesActive"
        name="Kandang Ayam">
    </x-ui.nav-item>

    <x-ui.nav-item
        :route="route('admin.zones.index')"
        :is_active="$isZonesActive"
        name="Zone Kandang">
    </x-ui.nav-item>

</x-ui.nav-group>


  <x-ui.nav-group name="Kelompok" :is_active="$isChickenActive" end_icon="fa-folder-closed"
    end_icon_target="fa-folder-open">
    <x-ui.nav-item :route="route('admin.flocks.index')" :is_active="$isFlocksMenuActive"
      name="Kelompok Ayam"></x-ui.nav-item>
    <x-ui.nav-item :route="route('admin.chickens.index')" :is_active="$isChickenMenuActive"
      name="Data Ayam"></x-ui.nav-item>
  </x-ui.nav-group>

  <x-ui.nav-group name="Pakan dan Obat" :is_active="$isFeedAndMedicineActive" end_icon="fa-folder-closed"
    end_icon_target="fa-folder-open">
    <x-ui.nav-item :route="route('admin.feed.index')" :is_active="$isFeedActive" name="Pakan"></x-ui.nav-item>
    <x-ui.nav-item :route="route('admin.medicine.index')" :is_active="$isMedicineActive" name="Obat"></x-ui.nav-item>
  </x-ui.nav-group>

  <x-ui.nav-group name="Kontrol IOT" :is_active="$isIotActive" end_icon="fa-folder-closed"
    end_icon_target="fa-folder-open">
    <x-ui.nav-item :route="route('admin.lamp.index')" :is_active="$isLampActive" name="Lampu"></x-ui.nav-item>
  </x-ui.nav-group>

  <div class="mt-auto hidden border-t border-garis pt-5 md:block">
    {{-- Informasi Administrator --}}
    <div class="mb-4 flex items-center gap-3 px-2">
      <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#294B37] text-white">
        <i class="fas fa-user"></i>
      </div>
      <div class="flex min-w-0 flex-col">
        <span class="truncate text-sm font-semibold text-teks">
          {{ auth()->user()->name ?? 'Administrator' }}
        </span>
        <span class="text-xs text-teks-lembut">
          Admin Kandang
        </span>
      </div>
    </div>

    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button type="submit"
        class="flex w-full items-center gap-3 rounded-md border border-[#80605B] px-3 py-2.5 text-sm text-red-700 transition-colors duration-200 hover:bg-[#294B37] hover:text-white cursor-pointer">
        <i class="fas fa-arrow-right-from-bracket text-lg"></i>
        <span>Logout</span>
      </button>
    </form>
  </div>
</aside>