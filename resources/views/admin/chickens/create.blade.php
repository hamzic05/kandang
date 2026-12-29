@extends('admin.index')

@section('content')
    <x-partials.admin.header header="Informasi Ayam" title="Daftarkan Ayam"/>
    <x-partials.admin.breadcrumb />

    @php
        $input = 'block w-full rounded-[10px] border border-garis-tua bg-white px-3.5 py-2.5 text-sm text-teks
                  placeholder:text-teks-redup/70
                  focus:border-hijau focus:outline-2 focus:outline-hijau/25
                  aria-invalid:border-red-400';
        $label = 'mb-1.5 block text-sm font-semibold text-teks';
        $galat = 'mt-1 text-xs font-medium text-merah';
    @endphp

    <section data-inventory aria-label="Daftarkan ayam" class="rounded-2xl border border-garis bg-white p-[18px]">
        <form action="{{ route('admin.chickens.store') }}" method="post" class="max-w-3xl space-y-6">
            @csrf

            <!-- 1. Kelompok -->
            <div class="space-y-4">
                <h3 class="font-display text-xl font-semibold text-tinta">1. Kelompok ayam</h3>

                <div class="sm:max-w-md">
                    <label for="ay-flock" class="{{ $label }}">Kelompok</label>
                    <select id="ay-flock" name="flock_id" class="{{ $input }}" @error('flock_id') aria-invalid="true" @enderror>
                        <option value="">Pilih kelompok</option>
                        @foreach ($flocks as $f)
                            @php $sisa = max(0, $f->initial_population - $f->chickens_count); @endphp
                            <option value="{{ $f->id }}" data-kode="{{ $f->code }}" data-sisa="{{ $sisa }}" data-urut="{{ $f->chickens_count }}"
                                    @selected(old('flock_id') == $f->id) @disabled($sisa === 0)>
                                {{ $f->code }} · {{ $f->breed }} · terdaftar {{ $f->chickens_count }} dari {{ $f->initial_population }}
                            </option>
                        @endforeach
                    </select>
                    @error('flock_id') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                    <p class="mt-1 text-xs text-teks-redup">Belum ada kelompoknya? <a href="{{ route('admin.flocks.create') }}" class="font-medium text-hijau hover:text-tinta">Buat kelompok baru</a>.</p>
                </div>
            </div>

            <!-- 2. Penempatan -->
            <div class="space-y-4 border-t border-garis pt-6">
                <h3 class="font-display text-xl font-semibold text-tinta">2. Penempatan</h3>

                <div class="grid gap-4 sm:grid-cols-6">
                    <div class="sm:col-span-4">
                        <label for="ay-house" class="{{ $label }}">Kandang</label>
                        <select id="ay-house" name="house_id" class="{{ $input }}" @error('house_id') aria-invalid="true" @enderror>
                            <option value="">Pilih kandang</option>
                            @foreach ($houses as $h)
                                <option value="{{ $h->id }}" data-kosong="{{ $h->freeZones->pluck('code')->implode(',') }}"
                                        @selected(old('house_id') == $h->id) @disabled($h->freeZones->isEmpty())>
                                    {{ $h->name }} ({{ $h->code }}) · sisa {{ $h->freeZones->count() }} dari {{ $h->zones_count }} kamar
                                </option>
                            @endforeach
                        </select>
                        @error('house_id') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                        <p id="ay-info" class="mt-1 text-xs text-teks-redup">Pilih kandang untuk melihat kamar yang masih kosong.</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="ay-jumlah" class="{{ $label }}">Jumlah</label>
                        <div class="flex">
                            <input id="ay-jumlah" type="number" min="1" name="jumlah" value="{{ old('jumlah', 10) }}" inputmode="numeric"
                                   class="{{ $input }} rounded-r-none" @error('jumlah') aria-invalid="true" @enderror>
                            <span class="grid place-items-center rounded-r-[10px] border border-l-0 border-garis-tua bg-jalur px-3 text-sm text-teks-redup">ekor</span>
                        </div>
                        @error('jumlah') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div id="ay-peringatan" hidden class="rounded-[10px] border border-kuning-batang/50 bg-kuning-muda px-4 py-3 text-sm text-kuning-tua"></div>

                <div class="rounded-[10px] bg-krem px-4 py-3">
                    <div class="text-xs text-teks-redup">Yang akan dibuat</div>
                    <div class="mt-0.5 space-y-1">
                        <div>Kode ayam <span id="ay-prev-kode" class="font-display text-lg font-bold tabular-nums text-tinta">—</span></div>
                        <div>Kamar <span id="ay-prev-kamar" class="font-display text-lg font-bold tabular-nums text-tinta">—</span></div>
                    </div>
                    <p class="mt-1 text-xs text-teks-redup">Ayam mengisi kamar kosong dengan nomor terkecil lebih dulu, termasuk bekas ayam yang sudah mati atau keluar. Kode ayam permanen dan tidak dipakai ulang.</p>
                </div>
            </div>

            <!-- 3. Data ayam -->
            <div class="space-y-4 border-t border-garis pt-6">
                <h3 class="font-display text-xl font-semibold text-tinta">3. Data ayam</h3>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="ay-masuk" class="{{ $label }}">Tanggal masuk kandang</label>
                        <input id="ay-masuk" type="date" name="arrival_date" value="{{ old('arrival_date', now()->toDateString()) }}"
                               class="{{ $input }}" @error('arrival_date') aria-invalid="true" @enderror>
                        @error('arrival_date') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="ay-lahir" class="{{ $label }}">Tanggal menetas <span class="font-normal text-teks-redup">(opsional)</span></label>
                        <input id="ay-lahir" type="date" name="birth_date" value="{{ old('birth_date') }}"
                               class="{{ $input }}" @error('birth_date') aria-invalid="true" @enderror>
                        @error('birth_date') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="ay-notes" class="{{ $label }}">Catatan <span class="font-normal text-teks-redup">(opsional)</span></label>
                    <textarea id="ay-notes" name="notes" rows="3" maxlength="255" class="{{ $input }}" @error('notes') aria-invalid="true" @enderror>{{ old('notes') }}</textarea>
                    @error('notes') <p class="{{ $galat }}">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex items-center justify-between gap-3 border-t border-garis pt-4">
                <a href="{{ route('admin.chickens.index') }}" class="inline-flex items-center justify-center rounded-[10px] px-4 py-2.5 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hijau border border-garis-tua bg-white text-teks-lembut hover:bg-jalur">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center rounded-[10px] px-4 py-2.5 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hijau bg-hijau text-white hover:bg-tinta">Daftarkan ayam</button>
            </div>
        </form>

        <script>
            (function () {
                const $ = function (id) { return document.getElementById(id); };
                const flock = $('ay-flock'), house = $('ay-house'), jumlah = $('ay-jumlah');
                const kode = $('ay-prev-kode'), kamar = $('ay-prev-kamar'), info = $('ay-info'), peringatan = $('ay-peringatan');

                function pad(n) { return String(n).padStart(3, '0'); }

                function perbarui() {
                    const f = flock.selectedOptions[0], h = house.selectedOptions[0];
                    const n = parseInt(jumlah.value, 10) || 0;
                    const kosong = h.value && h.dataset.kosong ? h.dataset.kosong.split(',') : [];
                    const sisaFlock = f.value ? parseInt(f.dataset.sisa, 10) : null;
                    let pesan = '';

                    info.textContent = h.value ? 'Kamar kosong: ' + kosong.length + '.' : 'Pilih kandang untuk melihat kamar yang masih kosong.';

                    if (n > 0 && h.value && n > kosong.length) {
                        pesan = 'Kamar kosong di kandang ini hanya ' + kosong.length + '.';
                    } else if (n > 0 && sisaFlock !== null && n > sisaFlock) {
                        pesan = 'Kelompok ini hanya punya sisa ' + sisaFlock + ' ekor yang belum didaftarkan.';
                    }
                    peringatan.textContent = pesan;
                    peringatan.hidden = pesan === '';

                    if (f.value && n > 0) {
                        const awal = parseInt(f.dataset.urut, 10) + 1;
                        kode.textContent = n === 1
                            ? f.dataset.kode + '-' + pad(awal)
                            : f.dataset.kode + '-' + pad(awal) + ' – ' + f.dataset.kode + '-' + pad(awal + n - 1);
                    } else {
                        kode.textContent = '—';
                    }

                    const dipakai = kosong.slice(0, n);
                    kamar.textContent = dipakai.length
                        ? (dipakai.length > 8 ? dipakai.slice(0, 8).join(', ') + ' … (' + dipakai.length + ' kamar)' : dipakai.join(', '))
                        : '—';
                }

                [flock, house, jumlah].forEach(function (el) {
                    el.addEventListener('input', perbarui);
                    el.addEventListener('change', perbarui);
                });
                perbarui();
            })();
        </script>
    </section>
@endsection