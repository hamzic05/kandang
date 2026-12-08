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
            :tone="$activeCategory === $category ? 'default' : ''"
            :name="$label"
            class="category block rounded-[10px] px-3.5 py-[11px] text-[15px] font-medium"/>
        @endforeach
    </nav>

    <x-ui.a_button route="admin.{{ $tableName }}.create" icon="fa-plus" name="Tambah Item" tone="default" class="gap-2"/>
</div>
