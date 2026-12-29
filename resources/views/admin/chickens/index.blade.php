@extends('admin.index')

@section('content')
    <x-partials.admin.header header="Informasi Ayam" title="Data Ayam"/>
    <x-partials.admin.breadcrumb />

    @php
        $input = 'block w-full rounded-[10px] border border-garis-tua bg-white px-3.5 py-2.5 text-sm text-teks placeholder:text-teks-redup/70 focus:border-hijau focus:outline-2 focus:outline-hijau/25 aria-invalid:border-red-400';
        $th = 'px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-teks-redup';
        $td = 'px-3 py-3 text-sm text-teks';

        $warna = [
            'aktif' => 'bg-hijau-muda text-hijau',
            'mati' => 'bg-merah-muda text-merah-tua',
            'dijual' => 'bg-kuning-muda text-kuning-tua',
            'afkir' => 'bg-jalur text-teks-lembut',
        ];
    @endphp

    <section data-inventory aria-label="Data ayam" class="rounded-2xl border border-garis bg-white p-[18px]">
        <header class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="font-display text-xl font-semibold text-tinta">Data ayam</h3>
                <p class="mt-0.5 text-sm text-teks-redup">Semua kandang. Pilih kandang di bawah untuk menyaring.</p>
            </div>

            <a href="{{ route('admin.chickens.create') }}"
                class="inline-flex items-center justify-center rounded-[10px] px-4 py-2.5 text-sm font-semibold transition-colors bg-hijau text-white hover:bg-tinta">
                + Daftarkan ayam
            </a>
        </header>

        @session('status')
            <div role="status" class="mb-4 rounded-lg bg-hijau/10 px-4 py-3 text-sm font-medium text-hijau">
                {{ $value }}
            </div>
        @endsession

        <!-- Ringkasan -->
        <div class="mb-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="rounded-kartu border border-garis bg-white px-4 py-3">
                <div class="text-sm text-teks-redup">Total ayam</div>
                <div class="angka-judul text-[28px] leading-tight text-tinta">
                    {{ number_format($ringkasan['total'], 0, ',', '.') }}
                </div>
            </div>

            <div class="rounded-kartu border border-garis bg-white px-4 py-3">
                <div class="text-sm text-teks-redup">Aktif</div>
                <div class="angka-judul text-[28px] leading-tight text-hijau">
                    {{ number_format($ringkasan['aktif'], 0, ',', '.') }}
                </div>
            </div>

            <div class="rounded-kartu border border-garis bg-white px-4 py-3">
                <div class="text-sm text-teks-redup">Sudah keluar</div>
                <div class="angka-judul text-[28px] leading-tight text-kuning-tua">
                    {{ number_format($ringkasan['keluar'], 0, ',', '.') }}
                </div>
            </div>

            <div class="rounded-kartu border border-garis bg-white px-4 py-3">
                <div class="text-sm text-teks-redup">Kamar kosong</div>
                <div class="angka-judul text-[28px] leading-tight text-tinta">
                    {{ number_format($ringkasan['kosong'], 0, ',', '.') }}
                </div>
            </div>
        </div>

        <!-- Kandang -->
        <div class="mb-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">

            @foreach ($houses as $h)
                @php
                    $warnaSlider = $h->persen >= 80
                        ? '#dc2626'
                        : ($h->persen >= 50 ? '#eab308' : '#16a34a');
                @endphp

                <a href="{{ route('admin.chickens.index', ['house_id' => $h->id]) }}"
                    class="block rounded-kartu border bg-white px-4 py-3 transition-all duration-300 hover:border-hijau
                    {{ request('house_id') == $h->id ? 'border-hijau ring-2 ring-hijau/25' : 'border-garis' }}">

                    <div class="flex items-baseline justify-between gap-2">
                        <span class="font-semibold text-tinta">{{ $h->name }}</span>
                        <span class="text-xs text-teks-redup">{{ $h->code }}</span>
                    </div>

                    <!-- Slider kapasitas -->
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-jalur">
                        <div class="h-full rounded-full transition-all duration-500"
                            style="width: {{ $h->persen }}%; background-color: {{ $warnaSlider }};">
                        </div>
                    </div>

                    <div class="mt-1.5 flex justify-between text-xs text-teks-redup">
                        <span>{{ $h->terisi_count }} terisi dari {{ $h->kuota }} kamar</span>
                        <span>{{ $h->kosong }} kosong</span>
                    </div>
                </a>
            @endforeach

        </div>

        <!-- Filter -->
        <form method="get" action="{{ route('admin.chickens.index') }}"
            class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-6">

            <div class="lg:col-span-2">
                <label for="f-cari" class="sr-only">Cari kode ayam</label>
                <input id="f-cari" type="search" name="q" value="{{ request('q') }}"
                    placeholder="Cari kode ayam" class="{{ $input }}">
            </div>

            <div>
                <label for="f-house" class="sr-only">Kandang</label>
                <select id="f-house" name="house_id" class="{{ $input }}">
                    <option value="">Semua kandang</option>
                    @foreach ($houses as $h)
                        <option value="{{ $h->id }}" @selected(request('house_id') == $h->id)>
                            {{ $h->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="f-flock" class="sr-only">Kelompok</label>
                <select id="f-flock" name="flock_id" class="{{ $input }}">
                    <option value="">Semua kelompok</option>
                    @foreach ($flocks as $f)
                        <option value="{{ $f->id }}" @selected(request('flock_id') == $f->id)>
                            {{ $f->code }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="f-status" class="sr-only">Status</label>
                <select id="f-status" name="status" class="{{ $input }}">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Chicken::STATUS as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>
                            {{ ucfirst($s) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                    class="inline-flex flex-1 items-center justify-center rounded-[10px] bg-hijau px-4 py-2.5 text-sm font-semibold text-white hover:bg-tinta">
                    Terapkan
                </button>

                <a href="{{ route('admin.chickens.index') }}"
                    class="inline-flex items-center justify-center rounded-[10px] border border-garis-tua bg-white px-4 py-2.5 text-sm font-semibold text-teks-lembut hover:bg-jalur">
                    Reset
                </a>
            </div>
        </form>

        <!-- Tabel ayam -->
        <div class="relative overflow-x-auto rounded-[10px] border border-garis">
            <table class="w-full min-w-[820px] border-collapse">
                <thead class="bg-krem">
                    <tr>
                        <th class="{{ $th }}">Kode ayam</th>
                        <th class="{{ $th }}">Kelompok</th>
                        <th class="{{ $th }}">Kandang</th>
                        <th class="{{ $th }}">Kamar</th>
                        <th class="{{ $th }}">Umur</th>
                        <th class="{{ $th }}">Masuk</th>
                        <th class="{{ $th }}">Status</th>
                        <th class="{{ $th }}"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($chickens as $ayam)
                        @php
                            $aktif = $ayam->status === 'aktif';
                            $acuan = $ayam->birth_date ?? $ayam->flock?->start_date;
                        @endphp

                        <tr class="border-t border-garis">
                            <td class="{{ $td }} font-semibold tabular-nums text-tinta">
                                {{ $ayam->tag_code }}
                            </td>

                            <td class="{{ $td }}">{{ $ayam->flock?->code ?? '-' }}</td>
                            <td class="{{ $td }}">{{ $ayam->zone?->houses?->name ?? '-' }}</td>

                            <td class="{{ $td }} tabular-nums {{ $aktif ? '' : 'text-teks-redup' }}">
                                {{ $ayam->zone?->code ?? '-' }}{{ $aktif ? '' : ' (bekas)' }}
                            </td>

                            <td class="{{ $td }} whitespace-nowrap">
                                {{ $acuan ? (int) $acuan->diffInWeeks(now()).' mgg' : '-' }}
                            </td>

                            <td class="{{ $td }} whitespace-nowrap">
                                {{ $ayam->arrival_date?->translatedFormat('d M Y') ?? '-' }}
                            </td>

                            <td class="{{ $td }}">
                                <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $warna[$ayam->status] ?? $warna['afkir'] }}">
                                    {{ ucfirst($ayam->status) }}
                                </span>
                            </td>

                            <td class="{{ $td }} whitespace-nowrap text-right">
                                <a href="{{ route('admin.chickens.edit', $ayam) }}"
                                    class="text-sm font-medium text-hijau hover:text-tinta">
                                    Ubah
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-3 py-8 text-center text-sm text-teks-redup">
                                Tidak ada ayam yang cocok. Klik "Daftarkan ayam" untuk menambah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $chickens->links() }}</div>
    </section>
@endsection
