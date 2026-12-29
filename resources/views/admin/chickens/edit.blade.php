@extends('admin.index')

@section('content')
    <x-partials.admin.header header="Informasi Ayam" title="Ubah Daftar Ayam"/>
    <x-partials.admin.breadcrumb />

    @php
        $input = 'block w-full rounded-[10px] border border-garis-tua bg-white px-3.5 py-2.5 text-sm text-teks
                  placeholder:text-teks-redup/70
                  focus:border-hijau focus:outline-2 focus:outline-hijau/25
                  aria-invalid:border-red-400';
        $label = 'mb-1.5 block text-sm font-semibold text-teks';
        $galat = 'mt-1 text-xs font-medium text-merah';
        $aktif = $chicken->status === 'aktif';
    @endphp

    <section data-inventory aria-label="Ubah ayam" class="rounded-2xl border border-garis bg-white p-[18px]">
        <header class="mb-5">
            <h3 class="font-display text-xl font-semibold text-tinta">{{ $chicken->tag_code }}</h3>
            <p class="mt-0.5 text-sm text-teks-redup">Kelompok {{ $chicken->flock?->code ?? '-' }}</p>
        </header>

        <form action="{{ route('admin.chickens.update', $chicken) }}" method="post" class="max-w-3xl space-y-6">
            @csrf
            @method('PUT')

            <!-- 1. Penempatan -->
            <div class="space-y-4">
                <h3 class="font-display text-xl font-semibold text-tinta">1. Penempatan</h3>

                @if ($aktif)
                    <div class="sm:max-w-md">
                        <label for="ed-kamar" class="{{ $label }}">Kamar</label>
                        <select id="ed-kamar" name="current_zone_id" class="{{ $input }}" @error('current_zone_id') aria-invalid="true" @enderror>
                            @foreach ($houses as $h)
                                @php
                                    $adaIni = $h->id === $chicken->zone?->house_id;
                                    $bebas = $h->freeZones;
                                @endphp
                                @if ($adaIni || $bebas->isNotEmpty())
                                    <optgroup label="{{ $h->name }} ({{ $h->code }})">
                                        @if ($adaIni)
                                            <option value="{{ $chicken->current_zone_id }}" @selected(old('current_zone_id', $chicken->current_zone_id) == $chicken->current_zone_id)>{{ $chicken->zone->code }} (sekarang)</option>
                                        @endif
                                        @foreach ($bebas as $kamar)
                                            <option value="{{ $kamar->id }}" @selected(old('current_zone_id') == $kamar->id)>{{ $kamar->code }} · kosong</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            @endforeach
                        </select>
                        @error('current_zone_id') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                        <p class="mt-1 text-xs text-teks-redup">Pilih kamar lain untuk memindahkan ayam. Hanya kamar kosong yang tampil.</p>
                    </div>
                @else
                    <input type="hidden" name="current_zone_id" value="{{ $chicken->current_zone_id }}">
                    <p class="text-sm text-teks">
    Kamar terakhir:
    <span class="font-semibold text-teks-utama">
        {{ $chicken->zone?->code ?? '-' }}
    </span>
    · {{ $chicken->zone?->houses?->name ?? '-' }}
</p>
                    @error('current_zone_id') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                @endif
            </div>

            <!-- 2. Status -->
            <div class="space-y-4 border-t border-garis pt-6">
                <h3 class="font-display text-xl font-semibold text-tinta">2. Status</h3>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="ed-status" class="{{ $label }}">Status</label>
                        <select id="ed-status" name="status" class="{{ $input }}" @error('status') aria-invalid="true" @enderror>
                            @foreach (\App\Models\Chicken::STATUS as $s)
                                <option value="{{ $s }}" @selected(old('status', $chicken->status) === $s)>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                        @error('status') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="ed-keluar" class="{{ $label }}">Tanggal keluar <span class="font-normal text-teks-redup">(isi bila mati, dijual, atau afkir)</span></label>
                        <input id="ed-keluar" type="date" name="exit_date" value="{{ old('exit_date', $chicken->exit_date?->format('Y-m-d')) }}"
                               class="{{ $input }}" @error('exit_date') aria-invalid="true" @enderror>
                        @error('exit_date') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- 3. Data ayam -->
            <div class="space-y-4 border-t border-garis pt-6">
                <h3 class="font-display text-xl font-semibold text-tinta">3. Data ayam</h3>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="ed-masuk" class="{{ $label }}">Tanggal masuk kandang</label>
                        <input id="ed-masuk" type="date" name="arrival_date" value="{{ old('arrival_date', $chicken->arrival_date?->format('Y-m-d')) }}"
                               class="{{ $input }}" @error('arrival_date') aria-invalid="true" @enderror>
                        @error('arrival_date') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="ed-lahir" class="{{ $label }}">Tanggal menetas <span class="font-normal text-teks-redup">(opsional)</span></label>
                        <input id="ed-lahir" type="date" name="birth_date" value="{{ old('birth_date', $chicken->birth_date?->format('Y-m-d')) }}"
                               class="{{ $input }}" @error('birth_date') aria-invalid="true" @enderror>
                        @error('birth_date') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="ed-notes" class="{{ $label }}">Catatan <span class="font-normal text-teks-redup">(opsional)</span></label>
                    <textarea id="ed-notes" name="notes" rows="3" maxlength="255" class="{{ $input }}" @error('notes') aria-invalid="true" @enderror>{{ old('notes', $chicken->notes) }}</textarea>
                    @error('notes') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex items-center justify-between gap-3 border-t border-garis pt-4">
                <a href="{{ route('admin.chickens.index') }}" class="inline-flex items-center justify-center rounded-[10px] px-4 py-2.5 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hijau border border-garis-tua bg-white text-teks-lembut hover:bg-jalur">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center rounded-[10px] px-4 py-2.5 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hijau bg-hijau text-white hover:bg-tinta">Simpan perubahan</button>
            </div>
        </form>
    </section>
@endsection