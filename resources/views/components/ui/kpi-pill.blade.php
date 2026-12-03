{{--
    @component kpi-pill
    @description Komponen untuk menampilkan ringkasan metrik KPI (nilai + label) dalam satu baris bergaya pill dengan tema warna dinamis dari objek $tone
    
    @logic 
    - app/View/Components/ui/KpiPill.php
    
    @props
    - value (string|int) = digunakan untuk menampilkan angka/matriks KPI, default 0
    - label (string) = digunakan untuk menambahkan label di sebelah kanan value, default ''
    - tone (string) = valuenya digunakan untuk membuat objek Tone(enum), default = 'default'

    @attributes (opsional)
    -

    @example
    <x-ui.kpi-pill :value="$feeds->count()" label="item"></x-ui.kpi-pill>

--}}

<div data-dash="kpi-total" class="rounded-[10px] border {{ $tone->border() }}-tua px-4 py-2.5 text-sm whitespace-nowrap {{ $tone->bg() }} {{ $tone->text() }}">{{ $value }} {{ $label }}</div>