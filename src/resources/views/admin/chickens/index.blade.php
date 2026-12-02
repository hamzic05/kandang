@extends('admin.index')

@section('content')
    <x-partials.admin.header header="Informasi Kelompok Ayam" title="Kelompok Ayam" />

    <x-partials.admin.breadcrumb />
    @if(session('success'))
        <div class="mb-4 rounded-lg bg-hijau/10 px-4 py-3 text-sm font-medium text-hijau">
            {{ session('success') }}
        </div>
    @endif
  <section data-inventory aria-label="Kelompok ayam" class="rounded-2xl border border-garis bg-white p-[18px]">

      <header class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
          <h3 class="font-display text-xl font-semibold text-tinta">Kelompok ayam</h3>
          <p class="mt-0.5 text-sm text-teks-redup">Satu kelompok = satu kiriman ayam yang masuk bersamaan.</p>
        </div>
        <button type="button" id="kl-buka" class="inline-flex items-center justify-center rounded-[10px] px-4 py-2.5 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hijau bg-hijau text-white hover:bg-tinta">+ Tambah kelompok</button>
      </header>

      <div id="kl-info" hidden role="status" class="mb-4 rounded-lg bg-hijau/10 px-4 py-3 text-sm font-medium text-hijau"></div>

      <div class="mb-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
        <div class="rounded-kartu border border-garis bg-white px-4 py-3">
        <div class="text-sm text-teks-redup">Jumlah kelompok</div>
        <div class="angka-judul text-[28px] leading-tight text-tinta">3</div>
      </div>
        <div class="rounded-kartu border border-garis bg-white px-4 py-3">
        <div class="text-sm text-teks-redup">Populasi awal</div>
        <div class="angka-judul text-[28px] leading-tight text-tinta">1200</div>
      </div>
        <div class="rounded-kartu border border-garis bg-white px-4 py-3">
        <div class="text-sm text-teks-redup">Sudah didaftarkan</div>
        <div class="angka-judul text-[28px] leading-tight text-tinta">800</div>
      </div>
        <div class="rounded-kartu border border-garis bg-white px-4 py-3">
        <div class="text-sm text-teks-redup">Ayam aktif</div>
        <div class="angka-judul text-[28px] leading-tight text-hijau">767</div>
      </div>
      </div>

      <!-- Form tambah / ubah (tersembunyi sampai dibuka) -->
      <form id="form-kelompok" action="#" method="post" novalidate hidden class="mb-6 space-y-4 rounded-[10px] border border-garis bg-krem/60 p-4">
        <h3 id="kl-judul" class="font-display text-lg font-semibold text-tinta">Tambah kelompok</h3>
        <input type="hidden" name="id" id="kl-id" value="">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
          <div>
            <label for="kl-code" class="mb-1.5 block text-sm font-semibold text-teks">Kode kelompok</label>
            <input id="kl-code" name="code" maxlength="30" placeholder="Contoh: FL-2611-01" class="block w-full rounded-[10px] border border-garis-tua bg-white px-3.5 py-2.5 text-sm text-teks placeholder:text-teks-redup/70 focus:border-hijau focus:outline-2 focus:outline-hijau/25 aria-invalid:border-red-400">
            <p data-galat="kl-code" hidden class="mt-1 text-xs font-medium text-merah">Kode wajib diisi.</p>
          </div>
          <div>
            <label for="kl-breed" class="mb-1.5 block text-sm font-semibold text-teks">Galur (breed)</label>
            <input id="kl-breed" name="breed" maxlength="40" list="kl-daftar-breed" placeholder="Contoh: Isa Brown" class="block w-full rounded-[10px] border border-garis-tua bg-white px-3.5 py-2.5 text-sm text-teks placeholder:text-teks-redup/70 focus:border-hijau focus:outline-2 focus:outline-hijau/25 aria-invalid:border-red-400">
            <datalist id="kl-daftar-breed"><option value="Isa Brown"><option value="Lohmann Brown"><option value="Hy-Line Brown"><option value="Hisex Brown"></datalist>
          </div>
          <div>
            <label for="kl-start" class="mb-1.5 block text-sm font-semibold text-teks">Tanggal mulai</label>
            <input id="kl-start" type="date" name="start_date" class="block w-full rounded-[10px] border border-garis-tua bg-white px-3.5 py-2.5 text-sm text-teks placeholder:text-teks-redup/70 focus:border-hijau focus:outline-2 focus:outline-hijau/25 aria-invalid:border-red-400">
            <p data-galat="kl-start" hidden class="mt-1 text-xs font-medium text-merah">Tanggal mulai wajib diisi.</p>
          </div>
          <div>
            <label for="kl-awal" class="mb-1.5 block text-sm font-semibold text-teks">Populasi awal</label>
            <div class="flex">
              <input id="kl-awal" type="number" min="1" name="initial_population" inputmode="numeric" placeholder="600" class="block w-full rounded-[10px] border border-garis-tua bg-white px-3.5 py-2.5 text-sm text-teks placeholder:text-teks-redup/70 focus:border-hijau focus:outline-2 focus:outline-hijau/25 aria-invalid:border-red-400 rounded-r-none">
              <span class="grid place-items-center rounded-r-[10px] border border-l-0 border-garis-tua bg-jalur px-3 text-sm text-teks-redup">ekor</span>
            </div>
            <p data-galat="kl-awal" hidden class="mt-1 text-xs font-medium text-merah">Populasi awal minimal 1 ekor.</p>
          </div>
          <div class="sm:col-span-2">
            <label for="kl-source" class="mb-1.5 block text-sm font-semibold text-teks">Asal ayam <span class="font-normal text-teks-redup">(opsional)</span></label>
            <input id="kl-source" name="source" maxlength="60" placeholder="Contoh: Hatchery Jaya, Blitar" class="block w-full rounded-[10px] border border-garis-tua bg-white px-3.5 py-2.5 text-sm text-teks placeholder:text-teks-redup/70 focus:border-hijau focus:outline-2 focus:outline-hijau/25 aria-invalid:border-red-400">
          </div>
        </div>
        <div>
          <label for="kl-notes" class="mb-1.5 block text-sm font-semibold text-teks">Catatan <span class="font-normal text-teks-redup">(opsional)</span></label>
          <textarea id="kl-notes" name="notes" rows="2" maxlength="255" class="block w-full rounded-[10px] border border-garis-tua bg-white px-3.5 py-2.5 text-sm text-teks placeholder:text-teks-redup/70 focus:border-hijau focus:outline-2 focus:outline-hijau/25 aria-invalid:border-red-400 resize-y"></textarea>
        </div>
        <div class="flex items-center justify-end gap-3">
          <button type="button" id="kl-batal" class="inline-flex items-center justify-center rounded-[10px] px-4 py-2.5 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hijau border border-garis-tua bg-white text-teks-lembut hover:bg-jalur">Batal</button>
          <button type="submit" class="inline-flex items-center justify-center rounded-[10px] px-4 py-2.5 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hijau bg-hijau text-white hover:bg-tinta">Simpan kelompok</button>
        </div>
      </form>

      <div class="relative overflow-x-auto rounded-[10px] border border-garis">
        <table class="w-full min-w-[820px] border-collapse">
          <thead class="bg-krem">
            <tr>
              <th class="px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-teks-redup">Kode</th><th class="px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-teks-redup">Galur</th><th class="px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-teks-redup">Mulai</th>
              <th class="px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-teks-redup text-right">Populasi awal</th><th class="px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-teks-redup">Terdaftar</th>
              <th class="px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-teks-redup text-right">Aktif</th><th class="px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-teks-redup">Asal</th><th class="px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-teks-redup"><span class="sr-only">Aksi</span></th>
            </tr>
          </thead>
          <tbody>
          <tr data-flock data-id="1" data-kode="FL-2606-01" data-breed="Isa Brown" data-start="2026-06-01" data-awal="600" data-source="Hatchery Jaya, Blitar" data-notes="Gelombang pertama" class="border-t border-garis">
            <td class="px-3 py-3 text-sm text-teks whitespace-nowrap font-semibold tabular-nums text-tinta">FL-2606-01</td>
            <td class="px-3 py-3 text-sm text-teks">Isa Brown</td>
            <td class="px-3 py-3 text-sm text-teks whitespace-nowrap">01 Jun 2026</td>
            <td class="px-3 py-3 text-sm text-teks text-right tabular-nums">600</td>
            <td class="px-3 py-3 text-sm text-teks min-w-[150px]">
              <div class="flex items-center gap-2">
                <div class="h-2 flex-1 overflow-hidden rounded-full bg-jalur"><div class="h-full rounded-full bg-hijau" style="width:50%"></div></div>
                <span class="text-xs tabular-nums text-teks-redup">300/600</span>
              </div>
            </td>
            <td class="px-3 py-3 text-sm text-teks text-right tabular-nums">296</td>
            <td class="px-3 py-3 text-sm text-teks">Hatchery Jaya, Blitar</td>
            <td class="px-3 py-3 text-sm text-teks whitespace-nowrap text-right">
              <a href="ayam.html?flock=FL-2606-01" class="text-sm font-medium text-hijau hover:text-tinta">Lihat ayam</a>
              <button type="button" data-ubah class="ml-3 text-sm font-medium text-teks-lembut hover:text-hijau">Ubah</button>
            </td>
          </tr>
          <tr data-flock data-id="2" data-kode="FL-2610-01" data-breed="Lohmann Brown" data-start="2026-10-15" data-awal="100" data-source="Hatchery Jaya, Blitar" data-notes="" class="border-t border-garis">
            <td class="px-3 py-3 text-sm text-teks whitespace-nowrap font-semibold tabular-nums text-tinta">FL-2610-01</td>
            <td class="px-3 py-3 text-sm text-teks">Lohmann Brown</td>
            <td class="px-3 py-3 text-sm text-teks whitespace-nowrap">15 Okt 2026</td>
            <td class="px-3 py-3 text-sm text-teks text-right tabular-nums">100</td>
            <td class="px-3 py-3 text-sm text-teks min-w-[150px]">
              <div class="flex items-center gap-2">
                <div class="h-2 flex-1 overflow-hidden rounded-full bg-jalur"><div class="h-full rounded-full bg-hijau" style="width:0%"></div></div>
                <span class="text-xs tabular-nums text-teks-redup">0/100</span>
              </div>
            </td>
            <td class="px-3 py-3 text-sm text-teks text-right tabular-nums">0</td>
            <td class="px-3 py-3 text-sm text-teks">Hatchery Jaya, Blitar</td>
            <td class="px-3 py-3 text-sm text-teks whitespace-nowrap text-right">
              <a href="ayam.html?flock=FL-2610-01" class="text-sm font-medium text-hijau hover:text-tinta">Lihat ayam</a>
              <button type="button" data-ubah class="ml-3 text-sm font-medium text-teks-lembut hover:text-hijau">Ubah</button>
            </td>
          </tr>
          <tr data-flock data-id="3" data-kode="FL-2603-01" data-breed="Hy-Line Brown" data-start="2026-03-02" data-awal="500" data-source="Peternak mitra, Kediri" data-notes="Sebagian dijual awal Nov" class="border-t border-garis">
            <td class="px-3 py-3 text-sm text-teks whitespace-nowrap font-semibold tabular-nums text-tinta">FL-2603-01</td>
            <td class="px-3 py-3 text-sm text-teks">Hy-Line Brown</td>
            <td class="px-3 py-3 text-sm text-teks whitespace-nowrap">02 Mar 2026</td>
            <td class="px-3 py-3 text-sm text-teks text-right tabular-nums">500</td>
            <td class="px-3 py-3 text-sm text-teks min-w-[150px]">
              <div class="flex items-center gap-2">
                <div class="h-2 flex-1 overflow-hidden rounded-full bg-jalur"><div class="h-full rounded-full bg-hijau" style="width:100%"></div></div>
                <span class="text-xs tabular-nums text-teks-redup">500/500</span>
              </div>
            </td>
            <td class="px-3 py-3 text-sm text-teks text-right tabular-nums">471</td>
            <td class="px-3 py-3 text-sm text-teks">Peternak mitra, Kediri</td>
            <td class="px-3 py-3 text-sm text-teks whitespace-nowrap text-right">
              <a href="ayam.html?flock=FL-2603-01" class="text-sm font-medium text-hijau hover:text-tinta">Lihat ayam</a>
              <button type="button" data-ubah class="ml-3 text-sm font-medium text-teks-lembut hover:text-hijau">Ubah</button>
            </td>
          </tr>
          </tbody>
        </table>
      </div>
      <p class="mt-3 text-xs text-teks-redup">"Terdaftar" menghitung ayam yang sudah dimasukkan ke posisi. Sisanya belum didaftarkan.</p>

      <script>
        (function () {
          const form = document.getElementById('form-kelompok');
          const $ = function (id) { return document.getElementById(id); };
          const judul = $('kl-judul'), info = $('kl-info');
          const f = { id: $('kl-id'), code: $('kl-code'), breed: $('kl-breed'), start: $('kl-start'), awal: $('kl-awal'), source: $('kl-source'), notes: $('kl-notes') };

          function buka(judulTeks) {
            form.hidden = false; judul.textContent = judulTeks; info.hidden = true;
            form.querySelectorAll('[data-galat]').forEach(function (p) { p.hidden = true; });
            form.querySelectorAll('[aria-invalid]').forEach(function (el) { el.removeAttribute('aria-invalid'); });
            f.code.focus();
          }
          function tutup() { form.hidden = true; }

          $('kl-buka').addEventListener('click', function () {
            form.reset(); f.id.value = '';
            f.start.value = new Date().toISOString().slice(0, 10);
            buka('Tambah kelompok');
          });
          $('kl-batal').addEventListener('click', tutup);

          document.querySelectorAll('[data-ubah]').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
              const d = tombol.closest('[data-flock]').dataset;
              f.id.value = d.id; f.code.value = d.kode; f.breed.value = d.breed; f.start.value = d.start;
              f.awal.value = d.awal; f.source.value = d.source; f.notes.value = d.notes;
              buka('Ubah kelompok ' + d.kode);
            });
          });

          // Validasi sebelum kirim (server tetap memeriksa ulang, termasuk kode unik)
          form.addEventListener('submit', function (e) {
            const kodeLain = Array.prototype.map.call(document.querySelectorAll('[data-flock]'), function (tr) {
              return tr.dataset.id === f.id.value ? null : tr.dataset.kode.toLowerCase();
            });
            const aturan = {
              'kl-code':  function (el) { return el.value.trim() === '' || kodeLain.indexOf(el.value.trim().toLowerCase()) !== -1; },
              'kl-start': function (el) { return el.value === ''; },
              'kl-awal':  function (el) { return !(parseInt(el.value, 10) >= 1); }
            };
            let pertama = null;
            Object.keys(aturan).forEach(function (id) {
              const el = $(id), salah = aturan[id](el);
              el.setAttribute('aria-invalid', salah);
              const p = form.querySelector('[data-galat="' + id + '"]');
              if (id === 'kl-code') p.textContent = el.value.trim() === '' ? 'Kode wajib diisi.' : 'Kode sudah dipakai kelompok lain.';
              p.hidden = !salah;
              if (salah && !pertama) pertama = el;
            });
            e.preventDefault();
            if (pertama) { pertama.focus(); return; }
            // Contoh saja: di aplikasi nyata, form dikirim ke server
            info.textContent = 'Kelompok ' + f.code.value.trim() + ' siap disimpan (contoh tampilan, belum terhubung ke server).';
            info.hidden = false; tutup();
          });
        })();
      </script>
    </section>
@endsection