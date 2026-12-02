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