@extends('admin.index')

@section('content')
    <x-partials.admin.header header="Informasi Kelompok Ayam" title="Kelompok Ayam"/>
    <x-partials.admin.breadcrumb />

    @php
        $th = 'px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-teks-redup';
        $td = 'px-3 py-3 text-sm text-teks';
    @endphp

    <section data-inventory aria-label="Kelompok" class="rounded-2xl border border-garis bg-white p-[18px]">
        <header class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="font-display text-xl font-semibold text-tinta">Kelompok ayam</h3>
                <p class="mt-0.5 text-sm text-teks-redup">Satu kelompok = satu kiriman ayam yang masuk bersamaan.</p>
            </div>
            <a href="{{ route('admin.flocks.create') }}" class="inline-flex items-center justify-center rounded-[10px] px-4 py-2.5 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hijau bg-hijau text-white hover:bg-tinta">+ Tambah kelompok</a>
        </header>

        @session('status')
            <div role="status" class="mb-4 rounded-lg bg-hijau/10 px-4 py-3 text-sm font-medium text-hijau">{{ $value }}</div>
        @endsession

        @session('error')
            <div role="alert" class="mb-4 rounded-lg bg-merah-muda px-4 py-3 text-sm font-medium text-merah-tua">{{ $value }}</div>
        @endsession

        <div class="mb-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="rounded-kartu border border-garis bg-white px-4 py-3">
                <div class="text-sm text-teks-redup">Jumlah kelompok</div>
                <div class="angka-judul text-[28px] leading-tight text-tinta">{{ number_format($ringkasan['jumlah'], 0, ',', '.') }}</div>
            </div>
            <div class="rounded-kartu border border-garis bg-white px-4 py-3">
                <div class="text-sm text-teks-redup">Populasi awal</div>
                <div class="angka-judul text-[28px] leading-tight text-tinta">{{ number_format($ringkasan['populasi'], 0, ',', '.') }}</div>
            </div>
            <div class="rounded-kartu border border-garis bg-white px-4 py-3">
                <div class="text-sm text-teks-redup">Sudah didaftarkan</div>
                <div class="angka-judul text-[28px] leading-tight text-tinta">{{ number_format($ringkasan['terdaftar'], 0, ',', '.') }}</div>
            </div>
            <div class="rounded-kartu border border-garis bg-white px-4 py-3">
                <div class="text-sm text-teks-redup">Ayam aktif</div>
                <div class="angka-judul text-[28px] leading-tight text-hijau">{{ number_format($ringkasan['aktif'], 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="relative overflow-x-auto rounded-[10px] border border-garis">
            <table class="w-full min-w-[820px] border-collapse">
                <thead class="bg-krem">
                    <tr>
                        <th class="{{ $th }}">Kode</th>
                        <th class="{{ $th }}">Galur</th>
                        <th class="{{ $th }}">Mulai</th>
                        <th class="{{ $th }} text-right">Populasi awal</th>
                        <th class="{{ $th }}">Terdaftar</th>
                        <th class="{{ $th }} text-right">Aktif</th>
                        <th class="{{ $th }}">Asal</th>
                        <th class="{{ $th }}"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($flocks as $item)
                        @php
                            $persen = $item->initial_population > 0
                                ? min(100, (int) round($item->chickens_count / $item->initial_population * 100))
                                : 0;
                        @endphp
                        <tr class="border-t border-garis">
                            <td class="{{ $td }} whitespace-nowrap font-semibold tabular-nums">
                                <a href="{{ route('admin.flocks.show', $item) }}" class="text-tinta hover:text-hijau">{{ $item->code }}</a>
                            </td>
                            <td class="{{ $td }}">{{ $item->breed }}</td>
                            <td class="{{ $td }} whitespace-nowrap">{{ $item->start_date->translatedFormat('d M Y') }}</td>
                            <td class="{{ $td }} text-right tabular-nums">{{ number_format($item->initial_population, 0, ',', '.') }}</td>
                            <td class="{{ $td }} min-w-[150px]">
                                <div class="flex items-center gap-2">
                                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-jalur">
                                        <div class="h-full rounded-full bg-hijau" style="width: {{ $persen }}%"></div>
                                    </div>
                                    <span class="text-xs tabular-nums text-teks-redup">{{ $item->chickens_count }}/{{ $item->initial_population }}</span>
                                </div>
                            </td>
                            <td class="{{ $td }} text-right tabular-nums">{{ number_format($item->active_chickens_count, 0, ',', '.') }}</td>
                            <td class="{{ $td }}">{{ $item->source ?? '-' }}</td>
                            <td class="{{ $td }} whitespace-nowrap text-right">
                                <a href="{{ route('admin.flocks.show', $item) }}" class="text-sm font-medium text-hijau hover:text-tinta">Detail</a>
                                <a href="{{ route('admin.flocks.edit', $item) }}" class="ml-3 text-sm font-medium text-teks-lembut hover:text-hijau">Ubah</a>
                                @if ($item->chickens_count === 0)
                                    <form action="{{ route('admin.flocks.destroy', $item) }}" method="post" class="ml-3 inline"
                                          onsubmit="return confirm(@js('Hapus kelompok '.$item->code.'?'))">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-medium text-merah hover:text-merah-tua">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-3 py-8 text-center text-sm text-teks-redup">Belum ada kelompok. Klik "Tambah kelompok" untuk memulai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="mt-3 text-xs text-teks-redup">"Terdaftar" menghitung ayam yang sudah dimasukkan ke posisi. Sisanya belum didaftarkan.</p>
    </section>
@endsection
