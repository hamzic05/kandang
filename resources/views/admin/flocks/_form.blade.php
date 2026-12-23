@php
    $input = 'block w-full rounded-[10px] border border-garis-tua bg-white px-3.5 py-2.5 text-sm text-teks placeholder:text-teks-redup/70 focus:border-hijau focus:outline-2 focus:outline-hijau/25 aria-invalid:border-red-400';
    $label = 'mb-1.5 block text-sm font-semibold text-teks';
    $galat = 'mt-1 text-xs font-medium text-merah';
    $tombol = 'inline-flex items-center justify-center rounded-[10px] px-4 py-2.5 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hijau';
@endphp

<h3 class="font-display text-lg font-semibold text-tinta">
    {{ $flock->exists ? 'Ubah kelompok '.$flock->code : 'Tambah kelompok' }}
</h3>

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    <div>
        <label for="kelompok-kode" class="{{ $label }}">Kode kelompok</label>
        <input id="kelompok-kode" name="code" maxlength="30" placeholder="Contoh: FL-2611-01"
               value="{{ old('code', $flock->code) }}" class="{{ $input }}"
               @error('code') aria-invalid="true" @enderror>
        @error('code') <p class="{{ $galat }}">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="kelompok-galur" class="{{ $label }}">Galur (breed)</label>
        <input id="kelompok-galur" name="breed" maxlength="40" list="daftar-galur" placeholder="Contoh: Isa Brown"
               value="{{ old('breed', $flock->breed) }}" class="{{ $input }}"
               @error('breed') aria-invalid="true" @enderror>
        <datalist id="daftar-galur">
            <option value="Isa Brown">
            <option value="Lohmann Brown">
            <option value="Hy-Line Brown">
            <option value="Hisex Brown">
        </datalist>
        @error('breed') <p class="{{ $galat }}">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="kelompok-mulai" class="{{ $label }}">Tanggal mulai</label>
        <input id="kelompok-mulai" type="date" name="start_date"
               value="{{ old('start_date', $flock->start_date?->format('Y-m-d')) }}" class="{{ $input }}"
               @error('start_date') aria-invalid="true" @enderror>
        @error('start_date') <p class="{{ $galat }}">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="kelompok-populasi" class="{{ $label }}">Populasi awal</label>
        <div class="flex">
            <input id="kelompok-populasi" type="number" min="1" name="initial_population" inputmode="numeric" placeholder="600"
                   value="{{ old('initial_population', $flock->initial_population) }}" class="{{ $input }} rounded-r-none"
                   @error('initial_population') aria-invalid="true" @enderror>
            <span class="grid place-items-center rounded-r-[10px] border border-l-0 border-garis-tua bg-jalur px-3 text-sm text-teks-redup">ekor</span>
        </div>
        @error('initial_population') <p class="{{ $galat }}">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="kelompok-asal" class="{{ $label }}">Asal ayam <span class="font-normal text-teks-redup">(opsional)</span></label>
        <input id="kelompok-asal" name="source" maxlength="60" placeholder="Contoh: Hatchery Jaya, Blitar"
               value="{{ old('source', $flock->source) }}" class="{{ $input }}"
               @error('source') aria-invalid="true" @enderror>
        @error('source') <p class="{{ $galat }}">{{ $message }}</p> @enderror
    </div>
</div>

<div>
    <label for="kelompok-catatan" class="{{ $label }}">Catatan <span class="font-normal text-teks-redup">(opsional)</span></label>
    <textarea id="kelompok-catatan" name="notes" rows="2" maxlength="255" class="{{ $input }} resize-y"
              @error('notes') aria-invalid="true" @enderror>{{ old('notes', $flock->notes) }}</textarea>
    @error('notes') <p class="{{ $galat }}">{{ $message }}</p> @enderror
</div>

<div class="flex items-center justify-end gap-3">
    <a href="{{ route('admin.flocks.index') }}" class="{{ $tombol }} border border-garis-tua bg-white text-teks-lembut hover:bg-jalur">Batal</a>
    <button type="submit" class="{{ $tombol }} bg-hijau text-white hover:bg-tinta">Simpan kelompok</button>
</div>
