@extends('admin.index')

@section('content')
    <x-partials.admin.header header="Informasi Kelompok Ayam" title="Detail Kelompok Ayam"/>
    <x-partials.admin.breadcrumb />

    @php
        $th = 'px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-teks-redup';
        $td = 'px-3 py-3 text-sm text-teks';
        $belum = max(0, $flock->initial_population - $flock->chickens_count);
        $persen = $flock->initial_population > 0
            ? min(100, (int) round($flock->chickens_count / $flock->initial_population * 100))
            : 0;
        $umur = (int) $flock->start_date->diffInWeeks(now());
    @endphp

    <section data-inventory aria-label="Detail kelompok" class="rounded-2xl border border-garis bg-white p-[18px]">
        <header class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="font-display text-xl font-semibold text-tinta">{{ $flock->code }}</h3>
                <p class="mt-0.5 text-sm text-teks-redup">{{ $flock->breed }} · umur {{ $umur }} minggu</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.flocks.index') }}" class="inline-flex items-center justify-center rounded-[10px] border border-garis-tua bg-white px-4 py-2.5 text-sm font-semibold text-teks-lembut transition-colors hover:bg-jalur focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hijau">Kembali</a>
                <a href="{{ route('admin.flocks.edit', $flock) }}" class="inline-flex items-center justify-center rounded-[10px] bg-hijau px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-tinta focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hijau">Ubah kelompok</a>
            </div>
        </header>

        @session('status')
            <div role="status" class="mb-4 rounded-lg bg-hijau/10 px-4 py-3 text-sm font-medium text-hijau">{{ $value }}</div>
        @endsession

        <div class="mb-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="rounded-kartu border border-garis bg-white px-4 py-3">
                <div class="text-sm text-teks-redup">Populasi awal</div>
                <div class="angka-judul text-[28px] leading-tight text-tinta">{{ number_format($flock->initial_population, 0, ',', '.') }}</div>
            </div>
            <div class="rounded-kartu border border-garis bg-white px-4 py-3">
                <div class="text-sm text-teks-redup">Sudah didaftarkan</div>
                <div class="angka-judul text-[28px] leading-tight text-tinta">{{ number_format($flock->chickens_count, 0, ',', '.') }}</div>
            </div>
            <div class="rounded-kartu border border-garis bg-white px-4 py-3">
                <div class="text-sm text-teks-redup">Ayam aktif</div>
                <div class="angka-judul text-[28px] leading-tight text-hijau">{{ number_format($flock->active_chickens_count, 0, ',', '.') }}</div>
            </div>
            <div class="rounded-kartu border border-garis bg-white px-4 py-3">
                <div class="text-sm text-teks-redup">Belum didaftarkan</div>
                <div class="angka-judul text-[28px] leading-tight text-kuning">{{ number_format($belum, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="mb-6 grid gap-4 rounded-[10px] border border-garis bg-krem/60 p-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <div class="text-xs text-teks-redup">Tanggal mulai</div>
                <div class="text-sm font-semibold text-teks">{{ $flock->start_date->translatedFormat('d F Y') }}</div>
            </div>
            <div>
                <div class="text-xs text-teks-redup">Galur</div>
                <div class="text-sm font-semibold text-teks">{{ $flock->breed }}</div>
            </div>
            <div>
                <div class="text-xs text-teks-redup">Asal ayam</div>
                <div class="text-sm font-semibold text-teks">{{ $flock->source ?? '-' }}</div>
            </div>
            <div>
                <div class="text-xs text-teks-redup">Pendaftaran</div>
                <div class="mt-1 flex items-center gap-2">
                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-jalur">
                        <div class="h-full rounded-full bg-hijau" style="width: {{ $persen }}%"></div>
                    </div>
                    <span class="text-xs tabular-nums text-teks-redup">{{ $persen }}%</span>
                </div>
            </div>
            @if ($flock->notes)
                <div class="sm:col-span-2 lg:col-span-4">
                    <div class="text-xs text-teks-redup">Catatan</div>
                    <div class="text-sm text-teks">{{ $flock->notes }}</div>
                </div>
            @endif
        </div>

        <h3 class="mb-3 font-display text-lg font-semibold text-tinta">Ayam dalam kelompok ini</h3>

        <div class="relative overflow-x-auto rounded-[10px] border border-garis">
            <table class="w-full min-w-[560px] border-collapse">
                <thead class="bg-krem">
                    <tr>
                        <th class="{{ $th }}">Kode ayam</th>
                        <th class="{{ $th }}">Posisi</th>
                        <th class="{{ $th }}">Masuk</th>
                        <th class="{{ $th }}">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($chickens as $ayam)
                        @php
                            $warna = match ($ayam->status) {
                                'aktif' => 'bg-hijau-muda text-tinta',
                                'mati' => 'bg-merah-muda text-merah-tua',
                                'dijual' => 'bg-kuning-muda text-kuning-tua',
                                default => 'bg-jalur text-teks-lembut',
                            };
                        @endphp
                        <tr class="border-t border-garis">
                            <td class="{{ $td }} whitespace-nowrap font-semibold tabular-nums text-tinta">{{ $ayam->tag_code }}</td>
                            <td class="{{ $td }}">{{ $ayam->zone_code ?? '-' }}</td>
                            <td class="{{ $td }} whitespace-nowrap">{{ $ayam->arrival_date ? \Illuminate\Support\Carbon::parse($ayam->arrival_date)->translatedFormat('d M Y') : '-' }}</td>
                            <td class="{{ $td }}">
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $warna }}">{{ ucfirst($ayam->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-3 py-8 text-center text-sm text-teks-redup">Belum ada ayam yang didaftarkan ke kelompok ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $chickens->links() }}</div>
    </section>
@endsection
