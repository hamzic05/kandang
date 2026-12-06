{{--
    @component table
    @description Komponen table
    
    @logic 
    - app/View/Components/ui/Table.php
    
    @props
    - columns (array) = digunakan untuk menentukan header apa saja yang ada [show_header => 'db_header']
    - rows (collection) = digunakan untuk mengisi baris

    @attributes (opsional)
    -

    @example
    <x-ui.table :columns="['Waktu' => 'created_at', 'Nama obat' => 'medicine_name', 'Jumlah' => 'quantity']" :rows="$medicine_history"/>
--}}

<table class="w-full text-sm">
    <thead>
        <tr class="text-left text-sm font-normal">
            @foreach ($columns as $column => $key) <th>{{ $column }}</th> @endforeach
        </tr>
    </thead>

    <tbody>
        @foreach ($rows as $row)
            <tr class="border-t-2 border-garis">
                @foreach ($columns as $column => $key)
                    <td class="py-2
                    @if ($loop->iteration === 2) text-hijau @endif
                    ">{{ $formatValue($row->$key)}}</td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>