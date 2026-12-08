{{--
    @component upimg/dropzone image
    @description Komponen dropzone image
    
    @logic 
    - 
    
    @props
    - name (string) = data-wrapper(label), for(label), data-prevw(img), data-placeholder(div) 

    @attributes (opsional)
    -

    @example
    <x-ui.timeline :steps="$schedules"></x-ui.timeline>
--}}


@props(['name' => 'image', 'src' => null])

<label data-wrapper="{{ $name }}" for="{{ $name }}" class="group relative flex aspect-[4/3] w-full cursor-pointer items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-garis bg-white transition hover:border-hijau peer-focus-visible:ring-2 peer-focus-visible:ring-hijau">
    <div id="xmark" class="hidden absolute top-0 right-0 px-2 py-0.5 rounded-full hover:bg-black/4 transition-colors cursor-pointer z-50">
        <i class="fa-solid fa-xmark"></i>
    </div>

    <x-ui.image :size="'md'" :src="$src ? Storage::url($src) : null" 
    :imgBag="['data-prevw' => $name, 'data-origin' => $src ? Storage::url($src) : null, 'class' => 'scale-105']" class="absolute inset-0 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"></x-ui.image>

    <x-ui.stat data-placeholder="{{ $name }}" :icon="'fa-cloud-arrow-up'" :label="' Klik atau seret foto kesini'" class="{{ $src ? 'hidden' : 'flex'}} flex-col justify-center items-center text-sm text-teks-redup"></x-ui.stat>

    <label for="{{ $name }}" data-change-btn="{{ $name }}" class="{{ $src ? '' : 'hidden' }} absolute bottom-0 right-0 rounded-xl px-2 py-1 bg-hijau text-sm text-white shadow-sm teks-lembut hover:bg-tinta transition-colors cursor-pointer">Ganti foto</label>
</label>
