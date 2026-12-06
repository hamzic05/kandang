{{--
    @component category
    @description Komponen untuk membuat category inventory admin
    
    @logic 
    - app/View/Components/Admin/Category.php
    
    @props
    - categories (Collection|SupportCollection) = digunakan untuk membuat category
    - $tableName (Striing) = Nama tabel

    @attributes (opsional)
    -

    @example
    <x-admin.category :categories="$categories" table_name="medicine"></x-admin.category>

--}}

<div class="flex justify-between items-center">
    <nav class="flex flex-wrap gap-2.5">
        @foreach ($categories as $category => $label)
            <x-ui.a_button route="admin.{{ $tableName }}.index"
            :params="array_merge(request()->query(), ['category' => $category])"
            data-category="{{ $category }}"
            :aria-current="$activeCategory === $category ? 'page' : null"
            :name="$label"
            class="category block rounded-[10px] px-3.5 py-[11px] text-[15px] font-medium aria-[current=page]:bg-hijau-muda aria-[current=page]:text-hijau hover:bg-jalur hover:text-tinta"/>
        @endforeach
    </nav>

    <x-ui.a_button route="admin.{{ $tableName }}.create" icon="fa-plus" name="Tambah Item" class="gap-2 text-white bg-hijau hover:bg-tinta"/>
</div>
